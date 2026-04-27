<?php

namespace app\models;

use yii\db\ActiveRecord;

class UserWhatsappAccount extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%user_whatsapp_accounts}}';
    }

    public function rules(): array
    {
        return [
            [['user_id', 'account_id'], 'required'],
            [['user_id', 'account_id'], 'integer'],
            [['can_send'], 'boolean'],
            [['can_send'], 'default', 'value' => 1],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'         => 'ID',
            'user_id'    => 'User',
            'account_id' => 'Account',
            'can_send'   => 'Can Send',
        ];
    }

    public function getUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getAccount(): \yii\db\ActiveQuery
    {
        return $this->hasOne(WhatsappAccount::class, ['id' => 'account_id']);
    }
}
