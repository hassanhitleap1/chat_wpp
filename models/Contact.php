<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int    $id
 * @property string $phone_number
 * @property string $display_name
 * @property string $avatar
 * @property int    $account_id
 * @property string $wa_id
 * @property int    $is_blocked
 * @property int    $last_seen_at
 * @property array  $metadata
 * @property int    $created_at
 * @property int    $updated_at
 */
class Contact extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%contacts}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['phone_number'], 'required'],
            [['phone_number'], 'string', 'max' => 30],
            [['phone_number'], 'unique'],
            [['display_name'], 'string', 'max' => 150],
            [['avatar'], 'string', 'max' => 255],
            [['wa_id'], 'string', 'max' => 50],
            [['is_blocked'], 'boolean'],
            [['is_blocked'], 'default', 'value' => 0],
            [['account_id', 'last_seen_at'], 'integer'],
            [['metadata'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'           => 'ID',
            'phone_number' => 'Phone Number',
            'display_name' => 'Name',
            'avatar'       => 'Avatar',
            'account_id'   => 'Account',
            'wa_id'        => 'WhatsApp ID',
            'is_blocked'   => 'Blocked',
            'last_seen_at' => 'Last Seen',
            'created_at'   => 'Created At',
            'updated_at'   => 'Updated At',
        ];
    }

    public function getAccount(): \yii\db\ActiveQuery
    {
        return $this->hasOne(WhatsappAccount::class, ['id' => 'account_id']);
    }

    public function getConversations(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Conversation::class, ['contact_id' => 'id']);
    }

    public function getDisplayName(): string
    {
        return $this->display_name ?: $this->phone_number;
    }

    public function getInitials(): string
    {
        $name = $this->getDisplayName();
        $parts = explode(' ', trim($name));
        $initials = strtoupper(substr($parts[0], 0, 1));
        if (count($parts) > 1) {
            $initials .= strtoupper(substr(end($parts), 0, 1));
        }
        return $initials ?: '?';
    }
}
