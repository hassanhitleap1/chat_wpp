<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int    $id
 * @property string $name
 * @property string $phone_number
 * @property string $phone_number_id
 * @property string $waba_id
 * @property string $app_id
 * @property string $app_secret
 * @property string $access_token
 * @property string $verify_token
 * @property string $webhook_secret
 * @property string $api_version
 * @property int    $status
 * @property int    $is_verified
 * @property int    $created_by
 * @property int    $created_at
 * @property int    $updated_at
 */
class WhatsappAccount extends ActiveRecord
{
    const STATUS_ACTIVE   = 1;
    const STATUS_INACTIVE = 0;

    public static function tableName(): string
    {
        return '{{%whatsapp_accounts}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['name', 'phone_number', 'phone_number_id', 'waba_id', 'access_token', 'verify_token'], 'required'],
            [['name'], 'string', 'max' => 150],
            [['phone_number'], 'string', 'max' => 30],
            [['phone_number_id', 'waba_id', 'app_id'], 'string', 'max' => 50],
            [['app_secret', 'verify_token', 'webhook_secret'], 'string', 'max' => 100],
            [['api_version'], 'string', 'max' => 10],
            [['api_version'], 'default', 'value' => 'v19.0'],
            [['access_token'], 'string'],
            [['phone_number'], 'unique'],
            [['status'], 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['is_verified'], 'boolean'],
            [['created_by'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'              => 'ID',
            'name'            => 'Account Name',
            'phone_number'    => 'Phone Number',
            'phone_number_id' => 'Phone Number ID (Meta)',
            'waba_id'         => 'WhatsApp Business Account ID',
            'app_id'          => 'Meta App ID',
            'app_secret'      => 'Meta App Secret',
            'access_token'    => 'Permanent Access Token',
            'verify_token'    => 'Webhook Verify Token',
            'webhook_secret'  => 'Webhook Secret',
            'api_version'     => 'API Version',
            'status'          => 'Status',
            'is_verified'     => 'Verified',
            'created_by'      => 'Created By',
            'created_at'      => 'Created At',
            'updated_at'      => 'Updated At',
        ];
    }

    public function getCreatedBy(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getConversations(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Conversation::class, ['account_id' => 'id']);
    }

    public function getUsers(): \yii\db\ActiveQuery
    {
        return $this->hasMany(User::class, ['id' => 'user_id'])
            ->viaTable('{{%user_whatsapp_accounts}}', ['account_id' => 'id']);
    }

    public function getStatusLabel(): string
    {
        return $this->status === self::STATUS_ACTIVE ? 'Active' : 'Inactive';
    }
}
