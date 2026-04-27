<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int    $id
 * @property string $name
 * @property string $color
 * @property string $description
 * @property int    $account_id
 * @property int    $created_by
 * @property int    $created_at
 * @property int    $updated_at
 */
class Label extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%labels}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 100],
            [['color'], 'string', 'max' => 7],
            [['color'], 'match', 'pattern' => '/^#[0-9A-Fa-f]{6}$/', 'message' => 'Color must be a valid hex code (e.g. #25D366)'],
            [['color'], 'default', 'value' => '#25D366'],
            [['description'], 'string', 'max' => 255],
            [['account_id', 'created_by'], 'integer'],
            [['account_id'], 'exist', 'skipOnError' => true, 'targetClass' => WhatsappAccount::class, 'targetAttribute' => ['account_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'          => 'ID',
            'name'        => 'Label Name',
            'color'       => 'Color',
            'description' => 'Description',
            'account_id'  => 'Account',
            'created_by'  => 'Created By',
            'created_at'  => 'Created At',
            'updated_at'  => 'Updated At',
        ];
    }

    public function getAccount(): \yii\db\ActiveQuery
    {
        return $this->hasOne(WhatsappAccount::class, ['id' => 'account_id']);
    }

    public function getCreatedBy(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getConversationLabels(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ConversationLabel::class, ['label_id' => 'id']);
    }

    public function getConversationCount(): int
    {
        return (int) $this->getConversationLabels()->count();
    }
}
