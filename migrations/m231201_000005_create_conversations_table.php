<?php

use yii\db\Migration;

class m231201_000005_create_conversations_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%conversations}}', [
            'id'              => $this->primaryKey(),
            'account_id'      => $this->integer()->notNull(),
            'contact_id'      => $this->integer()->notNull(),
            'assigned_to'     => $this->integer()->null()->comment('Agent user ID'),
            'status'          => "ENUM('open','pending','resolved','snoozed') NOT NULL DEFAULT 'open'",
            'last_message_at' => $this->integer()->null(),
            'unread_count'    => $this->integer()->notNull()->defaultValue(0),
            'is_archived'     => $this->tinyInteger()->notNull()->defaultValue(0),
            'created_at'      => $this->integer()->notNull(),
            'updated_at'      => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->createIndex('uq_conv_account_contact', '{{%conversations}}', ['account_id', 'contact_id'], true);
        $this->createIndex('idx_conv_status',          '{{%conversations}}', 'status');
        $this->createIndex('idx_conv_assigned_to',     '{{%conversations}}', 'assigned_to');
        $this->createIndex('idx_conv_last_message_at', '{{%conversations}}', 'last_message_at');

        $this->addForeignKey('fk_conv_account_id',  '{{%conversations}}', 'account_id',  '{{%whatsapp_accounts}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk_conv_contact_id',  '{{%conversations}}', 'contact_id',  '{{%contacts}}',          'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk_conv_assigned_to', '{{%conversations}}', 'assigned_to', '{{%users}}',             'id', 'SET NULL', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_conv_account_id',  '{{%conversations}}');
        $this->dropForeignKey('fk_conv_contact_id',  '{{%conversations}}');
        $this->dropForeignKey('fk_conv_assigned_to', '{{%conversations}}');
        $this->dropTable('{{%conversations}}');
    }
}
