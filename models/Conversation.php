<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int    $id
 * @property int    $account_id
 * @property int    $contact_id
 * @property int    $assigned_to
 * @property string $status
 * @property int    $last_message_at
 * @property int    $unread_count
 * @property int    $is_archived
 * @property int    $created_at
 * @property int    $updated_at
 */
class Conversation extends ActiveRecord
{
    const STATUS_OPEN     = 'open';
    const STATUS_PENDING  = 'pending';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_SNOOZED  = 'snoozed';

    public static function tableName(): string
    {
        return '{{%conversations}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['account_id', 'contact_id'], 'required'],
            [['account_id', 'contact_id', 'assigned_to', 'last_message_at', 'unread_count'], 'integer'],
            [['status'], 'in', 'range' => [self::STATUS_OPEN, self::STATUS_PENDING, self::STATUS_RESOLVED, self::STATUS_SNOOZED]],
            [['status'], 'default', 'value' => self::STATUS_OPEN],
            [['unread_count'], 'default', 'value' => 0],
            [['is_archived'], 'boolean'],
            [['is_archived'], 'default', 'value' => 0],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'              => 'ID',
            'account_id'      => 'Account',
            'contact_id'      => 'Contact',
            'assigned_to'     => 'Assigned To',
            'status'          => 'Status',
            'last_message_at' => 'Last Message',
            'unread_count'    => 'Unread',
            'is_archived'     => 'Archived',
            'created_at'      => 'Created At',
            'updated_at'      => 'Updated At',
        ];
    }

    public static function getStatusList(): array
    {
        return [
            self::STATUS_OPEN     => 'Open',
            self::STATUS_PENDING  => 'Pending',
            self::STATUS_RESOLVED => 'Resolved',
            self::STATUS_SNOOZED  => 'Snoozed',
        ];
    }

    public function getStatusLabel(): string
    {
        return self::getStatusList()[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_OPEN     => 'badge-open',
            self::STATUS_PENDING  => 'badge-pending',
            self::STATUS_RESOLVED => 'badge-resolved',
            self::STATUS_SNOOZED  => 'badge-snoozed',
            default               => 'bg-secondary',
        };
    }

    // ── Relations ────────────────────────────────────────────────────────────

    public function getAccount(): \yii\db\ActiveQuery
    {
        return $this->hasOne(WhatsappAccount::class, ['id' => 'account_id']);
    }

    public function getContact(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Contact::class, ['id' => 'contact_id']);
    }

    public function getAssignedAgent(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'assigned_to']);
    }

    public function getMessages(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Message::class, ['conversation_id' => 'id'])->orderBy(['created_at' => SORT_ASC]);
    }

    public function getLastMessage(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Message::class, ['conversation_id' => 'id'])->orderBy(['created_at' => SORT_DESC]);
    }

    public function getNotes(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ConversationNote::class, ['conversation_id' => 'id'])->orderBy(['created_at' => SORT_ASC]);
    }

    public function getConversationLabels(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ConversationLabel::class, ['conversation_id' => 'id']);
    }

    public function getLabels(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Label::class, ['id' => 'label_id'])
            ->viaTable('{{%conversation_labels}}', ['conversation_id' => 'id']);
    }
}
