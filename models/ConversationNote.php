<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int    $id
 * @property int    $conversation_id
 * @property int    $author_id
 * @property string $body
 * @property int    $is_pinned
 * @property int    $created_at
 * @property int    $updated_at
 */
class ConversationNote extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%conversation_notes}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['conversation_id', 'author_id', 'body'], 'required'],
            [['conversation_id', 'author_id'], 'integer'],
            [['body'], 'string'],
            [['is_pinned'], 'boolean'],
            [['is_pinned'], 'default', 'value' => 0],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'              => 'ID',
            'conversation_id' => 'Conversation',
            'author_id'       => 'Author',
            'body'            => 'Note',
            'is_pinned'       => 'Pinned',
            'created_at'      => 'Created At',
            'updated_at'      => 'Updated At',
        ];
    }

    public function getConversation(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Conversation::class, ['id' => 'conversation_id']);
    }

    public function getAuthor(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'author_id']);
    }
}
