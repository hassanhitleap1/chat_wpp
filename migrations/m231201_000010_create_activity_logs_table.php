<?php

use yii\db\Migration;

class m231201_000010_create_activity_logs_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%activity_logs}}', [
            'id'              => $this->primaryKey(),
            'user_id'         => $this->integer()->null(),
            'conversation_id' => $this->integer()->null(),
            'account_id'      => $this->integer()->null(),
            'action'          => $this->string(100)->notNull(),
            'description'     => $this->text()->null(),
            'ip_address'      => $this->string(45)->null(),
            'user_agent'      => $this->string(500)->null(),
            'created_at'      => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->createIndex('idx_al_user_id',         '{{%activity_logs}}', 'user_id');
        $this->createIndex('idx_al_conversation_id', '{{%activity_logs}}', 'conversation_id');
        $this->createIndex('idx_al_account_id',      '{{%activity_logs}}', 'account_id');
        $this->createIndex('idx_al_action',          '{{%activity_logs}}', 'action');
        $this->createIndex('idx_al_created_at',      '{{%activity_logs}}', 'created_at');

        $this->addForeignKey('fk_al_user_id',    '{{%activity_logs}}', 'user_id',    '{{%users}}',             'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk_al_account_id', '{{%activity_logs}}', 'account_id', '{{%whatsapp_accounts}}', 'id', 'SET NULL', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_al_user_id',    '{{%activity_logs}}');
        $this->dropForeignKey('fk_al_account_id', '{{%activity_logs}}');
        $this->dropTable('{{%activity_logs}}');
    }
}
