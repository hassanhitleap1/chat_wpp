<?php

use yii\db\Migration;

class m231201_000008_create_conversation_notes_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%conversation_notes}}', [
            'id'              => $this->primaryKey(),
            'conversation_id' => $this->integer()->notNull(),
            'author_id'       => $this->integer()->notNull(),
            'body'            => $this->text()->notNull(),
            'is_pinned'       => $this->tinyInteger()->notNull()->defaultValue(0),
            'created_at'      => $this->integer()->notNull(),
            'updated_at'      => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->createIndex('idx_notes_conversation_id', '{{%conversation_notes}}', 'conversation_id');

        $this->addForeignKey('fk_notes_conversation_id', '{{%conversation_notes}}', 'conversation_id', '{{%conversations}}', 'id', 'CASCADE',  'CASCADE');
        $this->addForeignKey('fk_notes_author_id',       '{{%conversation_notes}}', 'author_id',       '{{%users}}',         'id', 'RESTRICT', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_notes_conversation_id', '{{%conversation_notes}}');
        $this->dropForeignKey('fk_notes_author_id',       '{{%conversation_notes}}');
        $this->dropTable('{{%conversation_notes}}');
    }
}
