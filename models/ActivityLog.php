<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * @property int    $id
 * @property int    $user_id
 * @property int    $conversation_id
 * @property int    $account_id
 * @property string $action
 * @property string $description
 * @property string $ip_address
 * @property string $user_agent
 * @property int    $created_at
 */
class ActivityLog extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%activity_logs}}';
    }

    public function rules(): array
    {
        return [
            [['action'], 'required'],
            [['action'], 'string', 'max' => 100],
            [['description'], 'string'],
            [['ip_address'], 'string', 'max' => 45],
            [['user_agent'], 'string', 'max' => 500],
            [['user_id', 'conversation_id', 'account_id'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'              => 'ID',
            'user_id'         => 'User',
            'conversation_id' => 'Conversation',
            'account_id'      => 'Account',
            'action'          => 'Action',
            'description'     => 'Description',
            'ip_address'      => 'IP Address',
            'user_agent'      => 'User Agent',
            'created_at'      => 'Created At',
        ];
    }

    public function getUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function beforeSave($insert): bool
    {
        if ($insert && !$this->created_at) {
            $this->created_at = time();
        }
        return parent::beforeSave($insert);
    }

    public static function log(
        string  $action,
        ?string $description     = null,
        ?int    $conversationId  = null,
        ?int    $accountId       = null
    ): void {
        $request = Yii::$app->request;
        $log = new self();
        $log->user_id         = Yii::$app->user->isGuest ? null : Yii::$app->user->id;
        $log->action          = $action;
        $log->description     = $description;
        $log->conversation_id = $conversationId;
        $log->account_id      = $accountId;
        $log->ip_address      = $request instanceof \yii\web\Request ? $request->userIP : null;
        $log->user_agent      = $request instanceof \yii\web\Request ? substr((string)$request->userAgent, 0, 500) : null;
        $log->save(false);
    }
}
