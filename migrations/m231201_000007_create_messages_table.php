<?php

use yii\db\Migration;

class m231201_000007_create_messages_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%messages}}', [
            'id'              => $this->primaryKey(),
            'conversation_id' => $this->integer()->notNull(),
            'account_id'      => $this->integer()->notNull(),
            'wa_message_id'   => $this->string(100)->null()->unique()->comment('Meta message ID'),
            'direction'       => "ENUM('inbound','outbound') NOT NULL",
            'type'            => "ENUM('text','image','audio','video','document','location','template','sticker','reaction','unknown') NOT NULL DEFAULT 'text'",
            'body'            => $this->text()->null(),
            'media_url'       => $this->string(500)->null(),
            'media_mime_type' => $this->string(100)->null(),
            'media_size'      => $this->integer()->null(),
            'status'          => "ENUM('pending','sent','delivered','read','failed') NOT NULL DEFAULT 'pending'",
            'error_message'   => $this->text()->null(),
            'sent_by'         => $this->integer()->null()->comment('NULL for inbound'),
            'metadata'        => $this->json()->null(),
            'created_at'      => $this->integer()->notNull(),
            'updated_at'      => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->createIndex('idx_messages_conv_time',      '{{%messages}}', ['conversation_id', 'created_at']);
        $this->createIndex('idx_messages_account_id',     '{{%messages}}', 'account_id');
        $this->createIndex('idx_messages_status',         '{{%messages}}', 'status');

        $this->addForeignKey('fk_msg_conversation_id', '{{%messages}}', 'conversation_id', '{{%conversations}}',      'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk_msg_account_id',      '{{%messages}}', 'account_id',      '{{%whatsapp_accounts}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk_msg_sent_by',         '{{%messages}}', 'sent_by',          '{{%users}}',            'id', 'SET NULL', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_msg_conversation_id', '{{%messages}}');
        $this->dropForeignKey('fk_msg_account_id',      '{{%messages}}');
        $this->dropForeignKey('fk_msg_sent_by',         '{{%messages}}');
        $this->dropTable('{{%messages}}');
    }
}
