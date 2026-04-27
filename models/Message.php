<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int    $id
 * @property int    $conversation_id
 * @property int    $account_id
 * @property string $wa_message_id
 * @property string $direction
 * @property string $type
 * @property string $body
 * @property string $media_url
 * @property string $media_mime_type
 * @property int    $media_size
 * @property string $status
 * @property string $error_message
 * @property int    $sent_by
 * @property array  $metadata
 * @property int    $created_at
 * @property int    $updated_at
 */
class Message extends ActiveRecord
{
    const DIRECTION_INBOUND  = 'inbound';
    const DIRECTION_OUTBOUND = 'outbound';

    const TYPE_TEXT     = 'text';
    const TYPE_IMAGE    = 'image';
    const TYPE_AUDIO    = 'audio';
    const TYPE_VIDEO    = 'video';
    const TYPE_DOCUMENT = 'document';
    const TYPE_LOCATION = 'location';
    const TYPE_TEMPLATE = 'template';
    const TYPE_STICKER  = 'sticker';
    const TYPE_REACTION = 'reaction';
    const TYPE_UNKNOWN  = 'unknown';

    const STATUS_PENDING   = 'pending';
    const STATUS_SENT      = 'sent';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_READ      = 'read';
    const STATUS_FAILED    = 'failed';

    public static function tableName(): string
    {
        return '{{%messages}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['conversation_id', 'account_id', 'direction'], 'required'],
            [['conversation_id', 'account_id', 'sent_by', 'media_size'], 'integer'],
            [['wa_message_id'], 'string', 'max' => 100],
            [['wa_message_id'], 'unique'],
            [['direction'], 'in', 'range' => [self::DIRECTION_INBOUND, self::DIRECTION_OUTBOUND]],
            [['type'], 'in', 'range' => [self::TYPE_TEXT, self::TYPE_IMAGE, self::TYPE_AUDIO, self::TYPE_VIDEO, self::TYPE_DOCUMENT, self::TYPE_LOCATION, self::TYPE_TEMPLATE, self::TYPE_STICKER, self::TYPE_REACTION, self::TYPE_UNKNOWN]],
            [['type'], 'default', 'value' => self::TYPE_TEXT],
            [['status'], 'in', 'range' => [self::STATUS_PENDING, self::STATUS_SENT, self::STATUS_DELIVERED, self::STATUS_READ, self::STATUS_FAILED]],
            [['status'], 'default', 'value' => self::STATUS_PENDING],
            [['media_url'], 'string', 'max' => 500],
            [['media_mime_type'], 'string', 'max' => 100],
            [['body', 'error_message'], 'string'],
            [['metadata'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'              => 'ID',
            'conversation_id' => 'Conversation',
            'account_id'      => 'Account',
            'wa_message_id'   => 'WA Message ID',
            'direction'       => 'Direction',
            'type'            => 'Type',
            'body'            => 'Message',
            'media_url'       => 'Media URL',
            'status'          => 'Status',
            'sent_by'         => 'Sent By',
            'created_at'      => 'Time',
            'updated_at'      => 'Updated At',
        ];
    }

    public function getConversation(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Conversation::class, ['id' => 'conversation_id']);
    }

    public function getSentByUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'sent_by']);
    }

    public function isInbound(): bool  { return $this->direction === self::DIRECTION_INBOUND; }
    public function isOutbound(): bool { return $this->direction === self::DIRECTION_OUTBOUND; }
    public function isNote(): bool     { return isset($this->metadata['is_note']) && $this->metadata['is_note']; }

    public function getStatusIcon(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING   => '<span class="status-icon pending">🕐</span>',
            self::STATUS_SENT      => '<span class="status-icon sent">✓</span>',
            self::STATUS_DELIVERED => '<span class="status-icon delivered">✓✓</span>',
            self::STATUS_READ      => '<span class="status-icon read" style="color:#53bdeb">✓✓</span>',
            self::STATUS_FAILED    => '<span class="status-icon failed text-danger">✗</span>',
            default                => '',
        };
    }
}
