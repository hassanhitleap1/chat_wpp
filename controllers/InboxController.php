<?php

namespace app\controllers;

use app\jobs\SendMessageJob;
use app\models\ActivityLog;
use app\models\Conversation;
use app\models\ConversationLabel;
use app\models\ConversationNote;
use app\models\Label;
use app\models\Message;
use app\models\User;
use app\models\search\ConversationSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class InboxController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['conversations.view']],
                ],
            ],
            'verbs' => [
                'class'   => VerbFilter::class,
                'actions' => [
                    'send'          => ['POST'],
                    'assign'        => ['POST'],
                    'update-status' => ['POST'],
                    'add-label'     => ['POST'],
                    'remove-label'  => ['POST'],
                    'add-note'      => ['POST'],
                    'delete-note'   => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        /** @var User $user */
        $user        = Yii::$app->user->identity;
        $accountIds  = $user->isSuperAdmin() || $user->isAdmin()
            ? null
            : array_column($user->getWhatsappAccounts()->select('id')->asArray()->all(), 'id');

        $searchModel  = new ConversationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $accountIds ?? []);

        $labels = Label::find()->orderBy('name')->all();
        $agents = User::active()->andWhere(['role' => [User::ROLE_AGENT, User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN]])->all();

        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
            'labels'       => $labels,
            'agents'       => $agents,
        ]);
    }

    public function actionView(int $id): string
    {
        $conversation = $this->findConversation($id);

        // Mark inbound messages as read
        Message::updateAll(
            ['status' => Message::STATUS_READ],
            ['conversation_id' => $id, 'direction' => Message::DIRECTION_INBOUND, 'status' => Message::STATUS_DELIVERED]
        );

        if ($conversation->unread_count > 0) {
            $conversation->unread_count = 0;
            $conversation->save(false, ['unread_count']);
        }

        $messages = Message::find()
            ->where(['conversation_id' => $id])
            ->orderBy(['created_at' => SORT_ASC])
            ->all();

        $notes  = $conversation->notes;
        $labels = Label::find()->orderBy('name')->all();
        $agents = User::active()->andWhere(['role' => [User::ROLE_AGENT, User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN]])->all();

        return $this->render('view', [
            'conversation' => $conversation,
            'messages'     => $messages,
            'notes'        => $notes,
            'labels'       => $labels,
            'agents'       => $agents,
        ]);
    }

    public function actionSend(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->user->can('messages.send')) {
            return $this->jsonError('You do not have permission to send messages.');
        }

        $conversation = $this->findConversation($id);
        $body         = trim((string)Yii::$app->request->post('body', ''));

        if (empty($body)) {
            return $this->jsonError('Message body cannot be empty.');
        }

        $message                  = new Message();
        $message->conversation_id = $id;
        $message->account_id      = $conversation->account_id;
        $message->direction       = Message::DIRECTION_OUTBOUND;
        $message->type            = Message::TYPE_TEXT;
        $message->body            = $body;
        $message->status          = Message::STATUS_PENDING;
        $message->sent_by         = Yii::$app->user->id;

        if (!$message->save()) {
            return $this->jsonError('Failed to save message.');
        }

        $conversation->last_message_at = time();
        $conversation->save(false, ['last_message_at']);

        Yii::$app->queue->push(new SendMessageJob(['message_id' => $message->id]));

        return [
            'success'    => true,
            'message'    => 'Message queued.',
            'data'       => [
                'id'         => $message->id,
                'body'       => $message->body,
                'status'     => $message->status,
                'created_at' => $message->created_at,
                'time'       => date('H:i', $message->created_at),
            ],
        ];
    }

    public function actionPoll(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $lastId  = (int)Yii::$app->request->get('last_id', 0);
        $conversation = $this->findConversation($id);

        $query = Message::find()
            ->where(['conversation_id' => $id])
            ->andWhere(['>', 'id', $lastId])
            ->orderBy(['created_at' => SORT_ASC]);

        $messages = [];
        foreach ($query->all() as $msg) {
            $messages[] = [
                'id'         => $msg->id,
                'direction'  => $msg->direction,
                'type'       => $msg->type,
                'body'       => $msg->body,
                'status'     => $msg->status,
                'is_note'    => $msg->isNote(),
                'sent_by'    => $msg->sentByUser ? $msg->sentByUser->getDisplayName() : null,
                'created_at' => $msg->created_at,
                'time'       => date('H:i', $msg->created_at),
                'status_icon'=> $msg->getStatusIcon(),
                'media_url'  => $msg->media_url,
                'media_type' => $msg->type,
            ];
        }

        return ['success' => true, 'data' => ['messages' => $messages]];
    }

    public function actionAssign(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->user->can('conversations.assign')) {
            return $this->jsonError('Forbidden');
        }

        $conversation  = $this->findConversation($id);
        $agentId       = Yii::$app->request->post('agent_id');
        $agent         = $agentId ? User::findOne($agentId) : null;

        $conversation->assigned_to = $agent ? $agent->id : null;
        $conversation->save(false, ['assigned_to']);

        ActivityLog::log('conversation.assign',
            "Assigned conversation #{$id} to " . ($agent ? $agent->getDisplayName() : 'nobody'),
            $id, $conversation->account_id
        );

        return ['success' => true, 'message' => 'Assigned.', 'data' => ['agent_name' => $agent ? $agent->getDisplayName() : 'Unassigned']];
    }

    public function actionUpdateStatus(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $conversation = $this->findConversation($id);
        $status       = Yii::$app->request->post('status');

        if (!in_array($status, [Conversation::STATUS_OPEN, Conversation::STATUS_PENDING, Conversation::STATUS_RESOLVED, Conversation::STATUS_SNOOZED])) {
            return $this->jsonError('Invalid status.');
        }

        $conversation->status = $status;
        $conversation->save(false, ['status', 'updated_at']);

        ActivityLog::log('conversation.status', "Changed conversation #{$id} status to {$status}", $id, $conversation->account_id);

        return ['success' => true, 'message' => 'Status updated.', 'data' => ['status' => $status, 'label' => ucfirst($status)]];
    }

    public function actionAddLabel(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $conversation = $this->findConversation($id);
        $labelId      = (int)Yii::$app->request->post('label_id');
        $label        = Label::findOne($labelId);

        if (!$label) {
            return $this->jsonError('Label not found.');
        }

        $existing = ConversationLabel::findOne(['conversation_id' => $id, 'label_id' => $labelId]);
        if ($existing) {
            return ['success' => true, 'message' => 'Label already attached.'];
        }

        $cl = new ConversationLabel();
        $cl->conversation_id = $id;
        $cl->label_id        = $labelId;
        $cl->added_by        = Yii::$app->user->id;
        $cl->save();

        return ['success' => true, 'message' => 'Label added.', 'data' => ['label_id' => $labelId, 'label_name' => $label->name, 'label_color' => $label->color]];
    }

    public function actionRemoveLabel(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $labelId = (int)Yii::$app->request->post('label_id');
        ConversationLabel::deleteAll(['conversation_id' => $id, 'label_id' => $labelId]);

        return ['success' => true, 'message' => 'Label removed.'];
    }

    public function actionAddNote(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->user->can('notes.create')) {
            return $this->jsonError('Forbidden');
        }

        $conversation = $this->findConversation($id);
        $body         = trim((string)Yii::$app->request->post('body', ''));

        if (empty($body)) {
            return $this->jsonError('Note body cannot be empty.');
        }

        $note                  = new ConversationNote();
        $note->conversation_id = $id;
        $note->author_id       = Yii::$app->user->id;
        $note->body            = $body;

        if (!$note->save()) {
            return $this->jsonError('Failed to save note.');
        }

        /** @var User $author */
        $author = Yii::$app->user->identity;

        return [
            'success' => true,
            'message' => 'Note added.',
            'data'    => [
                'id'          => $note->id,
                'body'        => $note->body,
                'author_name' => $author->getDisplayName(),
                'initials'    => $author->getInitials(),
                'created_at'  => $note->created_at,
                'time'        => date('H:i d M', $note->created_at),
            ],
        ];
    }

    public function actionDeleteNote(int $noteId): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->user->can('notes.delete')) {
            return $this->jsonError('Forbidden');
        }

        $note = ConversationNote::findOne($noteId);
        if (!$note) {
            return $this->jsonError('Note not found.');
        }

        $note->delete();
        return ['success' => true, 'message' => 'Note deleted.'];
    }

    private function findConversation(int $id): Conversation
    {
        $conversation = Conversation::findOne($id);
        if (!$conversation) {
            throw new NotFoundHttpException('Conversation not found.');
        }
        return $conversation;
    }

    private function jsonError(string $message): array
    {
        return ['success' => false, 'message' => $message, 'data' => []];
    }
}
