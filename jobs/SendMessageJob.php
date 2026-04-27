<?php

namespace app\jobs;

use app\models\Message;
use app\services\WhatsAppService;
use Yii;
use yii\base\BaseObject;
use yii\queue\JobInterface;

class SendMessageJob extends BaseObject implements JobInterface
{
    public int $message_id;

    public function execute($queue): void
    {
        $message = Message::findOne($this->message_id);

        if (!$message) {
            Yii::warning("SendMessageJob: message #{$this->message_id} not found.", __CLASS__);
            return;
        }

        if ($message->status !== Message::STATUS_PENDING) {
            return;
        }

        $conversation = $message->conversation;
        $contact      = $conversation->contact;
        $account      = $conversation->account;

        if (!$account || !$contact) {
            $this->markFailed($message, 'Missing account or contact');
            return;
        }

        $service  = new WhatsAppService($account);
        $result   = $service->sendTextMessage($contact->phone_number, $message->body);

        if ($result['success']) {
            $message->status        = Message::STATUS_SENT;
            $message->wa_message_id = $result['wa_message_id'];
        } else {
            $this->markFailed($message, $result['error']);
        }

        $message->save(false);
    }

    private function markFailed(Message $message, ?string $error): void
    {
        $message->status        = Message::STATUS_FAILED;
        $message->error_message = $error;
        Yii::error("SendMessageJob failed for message #{$message->id}: {$error}", __CLASS__);
    }
}
