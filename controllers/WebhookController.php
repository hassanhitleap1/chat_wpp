<?php

namespace app\controllers;

use app\models\Contact;
use app\models\Conversation;
use app\models\Message;
use app\models\WhatsappAccount;
use app\services\WhatsAppService;
use Yii;
use yii\web\Controller;
use yii\web\Response;

class WebhookController extends Controller
{
    public bool $enableCsrfValidation = false;

    /**
     * Route: /webhook/whatsapp/<account_id>
     * GET  → verify token challenge
     * POST → receive webhook events
     */
    public function actionIndex(int $account_id): Response|string
    {
        $account = WhatsappAccount::findOne(['id' => $account_id, 'status' => WhatsappAccount::STATUS_ACTIVE]);

        if (!$account) {
            Yii::$app->response->statusCode = 404;
            return 'Account not found';
        }

        $request = Yii::$app->request;

        if ($request->isGet) {
            return $this->handleVerification($request, $account);
        }

        if ($request->isPost) {
            return $this->handlePayload($request, $account);
        }

        Yii::$app->response->statusCode = 405;
        return 'Method Not Allowed';
    }

    private function handleVerification(\yii\web\Request $request, WhatsappAccount $account): string
    {
        $mode      = $request->get('hub_mode') ?? $request->get('hub.mode');
        $token     = $request->get('hub_verify_token') ?? $request->get('hub.verify_token');
        $challenge = $request->get('hub_challenge') ?? $request->get('hub.challenge');

        if ($mode === 'subscribe' && $token === $account->verify_token) {
            $account->is_verified = 1;
            $account->save(false, ['is_verified']);
            Yii::$app->response->statusCode = 200;
            return (string)$challenge;
        }

        Yii::$app->response->statusCode = 403;
        return 'Forbidden';
    }

    private function handlePayload(\yii\web\Request $request, WhatsappAccount $account): Response
    {
        $rawBody  = $request->getRawBody();
        $signature = $request->getHeaders()->get('X-Hub-Signature-256') ?? '';

        if ($account->webhook_secret && !WhatsAppService::verifyWebhookSignature($rawBody, $signature, $account->webhook_secret)) {
            Yii::$app->response->statusCode = 401;
            Yii::$app->response->format = Response::FORMAT_JSON;
            return Yii::$app->response;
        }

        $payload = json_decode($rawBody, true);

        if (!isset($payload['object']) || $payload['object'] !== 'whatsapp_business_account') {
            Yii::$app->response->statusCode = 200;
            Yii::$app->response->format = Response::FORMAT_JSON;
            Yii::$app->response->data = ['status' => 'ignored'];
            return Yii::$app->response;
        }

        foreach ($payload['entry'] ?? [] as $entry) {
            foreach ($entry['changes'] ?? [] as $change) {
                $value = $change['value'] ?? [];

                foreach ($value['messages'] ?? [] as $message) {
                    $this->processIncomingMessage($message, $value, $account);
                }

                foreach ($value['statuses'] ?? [] as $status) {
                    $this->processStatusUpdate($status);
                }
            }
        }

        Yii::$app->response->statusCode = 200;
        Yii::$app->response->format = Response::FORMAT_JSON;
        Yii::$app->response->data = ['status' => 'ok'];
        return Yii::$app->response;
    }

    private function processIncomingMessage(array $msg, array $value, WhatsappAccount $account): void
    {
        $waMessageId = $msg['id'] ?? null;

        if ($waMessageId && Message::find()->where(['wa_message_id' => $waMessageId])->exists()) {
            return;
        }

        $from = $msg['from'] ?? null;
        if (!$from) {
            return;
        }

        // Find or create contact
        $contact = Contact::findOne(['phone_number' => $from]);
        if (!$contact) {
            $contact = new Contact();
            $contact->phone_number = $from;
            $contact->account_id   = $account->id;
            $contact->wa_id        = $from;

            $contactInfo = $value['contacts'][0] ?? [];
            $contact->display_name = $contactInfo['profile']['name'] ?? null;
            $contact->save(false);
        }

        // Find or create conversation
        $conversation = Conversation::findOne(['account_id' => $account->id, 'contact_id' => $contact->id]);
        if (!$conversation) {
            $conversation = new Conversation();
            $conversation->account_id = $account->id;
            $conversation->contact_id = $contact->id;
            $conversation->status     = Conversation::STATUS_OPEN;
            $conversation->save(false);
        }

        // Parse message body
        $type = $msg['type'] ?? 'unknown';
        $body = null;
        $mediaUrl = null;

        switch ($type) {
            case 'text':
                $body = $msg['text']['body'] ?? '';
                break;
            case 'image':
            case 'audio':
            case 'video':
            case 'document':
            case 'sticker':
                $mediaId  = $msg[$type]['id'] ?? null;
                if ($mediaId) {
                    $service = new WhatsAppService($account);
                    $mediaUrl = $service->downloadMedia($mediaId);
                }
                $body = $msg[$type]['caption'] ?? null;
                break;
            case 'location':
                $lat  = $msg['location']['latitude']  ?? '';
                $lon  = $msg['location']['longitude'] ?? '';
                $body = "📍 Location: {$lat}, {$lon}";
                break;
            case 'reaction':
                $body = $msg['reaction']['emoji'] ?? '👍';
                $type = 'reaction';
                break;
        }

        $message                  = new Message();
        $message->conversation_id = $conversation->id;
        $message->account_id      = $account->id;
        $message->wa_message_id   = $waMessageId;
        $message->direction       = Message::DIRECTION_INBOUND;
        $message->type            = $type;
        $message->body            = $body;
        $message->media_url       = $mediaUrl;
        $message->status          = Message::STATUS_DELIVERED;
        $message->metadata        = ['raw' => $msg];
        $message->save(false);

        $conversation->last_message_at = time();
        $conversation->unread_count    = (int)$conversation->unread_count + 1;
        $conversation->status          = Conversation::STATUS_OPEN;
        $conversation->save(false, ['last_message_at', 'unread_count', 'status']);

        // Send read receipt asynchronously via service
        $service = new WhatsAppService($account);
        $service->markAsRead($waMessageId);
    }

    private function processStatusUpdate(array $status): void
    {
        $waMessageId   = $status['id']     ?? null;
        $newStatus     = $status['status'] ?? null;

        if (!$waMessageId || !$newStatus) {
            return;
        }

        $statusMap = [
            'sent'      => Message::STATUS_SENT,
            'delivered' => Message::STATUS_DELIVERED,
            'read'      => Message::STATUS_READ,
            'failed'    => Message::STATUS_FAILED,
        ];

        $mappedStatus = $statusMap[$newStatus] ?? null;
        if (!$mappedStatus) {
            return;
        }

        $message = Message::findOne(['wa_message_id' => $waMessageId]);
        if ($message) {
            $message->status = $mappedStatus;
            if ($newStatus === 'failed') {
                $message->error_message = $status['errors'][0]['title'] ?? 'Unknown failure';
            }
            $message->save(false, ['status', 'error_message', 'updated_at']);
        }
    }
}
