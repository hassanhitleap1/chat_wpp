<?php

namespace app\models;

use yii\db\ActiveRecord;

class ConversationLabel extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%conversation_labels}}';
    }

    public function rules(): array
    {
        return [
            [['conversation_id', 'label_id'], 'required'],
            [['conversation_id', 'label_id', 'added_by'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'              => 'ID',
            'conversation_id' => 'Conversation',
            'label_id'        => 'Label',
            'added_by'        => 'Added By',
            'created_at'      => 'Created At',
        ];
    }

    public function getConversation(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Conversation::class, ['id' => 'conversation_id']);
    }

    public function getLabel(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Label::class, ['id' => 'label_id']);
    }

    public function getAddedBy(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'added_by']);
    }

    public function beforeSave($insert): bool
    {
        if ($insert && !$this->created_at) {
            $this->created_at = time();
        }
        return parent::beforeSave($insert);
    }
}
