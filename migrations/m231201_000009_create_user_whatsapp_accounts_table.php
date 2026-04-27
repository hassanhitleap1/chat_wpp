<?php

use yii\db\Migration;

class m231201_000009_create_user_whatsapp_accounts_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%user_whatsapp_accounts}}', [
            'id'         => $this->primaryKey(),
            'user_id'    => $this->integer()->notNull(),
            'account_id' => $this->integer()->notNull(),
            'can_send'   => $this->tinyInteger()->notNull()->defaultValue(1),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->createIndex('uq_user_account', '{{%user_whatsapp_accounts}}', ['user_id', 'account_id'], true);

        $this->addForeignKey('fk_uwa_user_id',    '{{%user_whatsapp_accounts}}', 'user_id',    '{{%users}}',             'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_uwa_account_id', '{{%user_whatsapp_accounts}}', 'account_id', '{{%whatsapp_accounts}}', 'id', 'CASCADE', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_uwa_user_id',    '{{%user_whatsapp_accounts}}');
        $this->dropForeignKey('fk_uwa_account_id', '{{%user_whatsapp_accounts}}');
        $this->dropTable('{{%user_whatsapp_accounts}}');
    }
}
