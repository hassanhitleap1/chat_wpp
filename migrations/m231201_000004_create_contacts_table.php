<?php

use yii\db\Migration;

class m231201_000004_create_contacts_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%contacts}}', [
            'id'           => $this->primaryKey(),
            'phone_number' => $this->string(30)->notNull()->unique(),
            'display_name' => $this->string(150)->null(),
            'avatar'       => $this->string(255)->null(),
            'account_id'   => $this->integer()->null(),
            'wa_id'        => $this->string(50)->null()->comment('WhatsApp contact ID'),
            'is_blocked'   => $this->tinyInteger()->notNull()->defaultValue(0),
            'last_seen_at' => $this->integer()->null(),
            'metadata'     => $this->json()->null(),
            'created_at'   => $this->integer()->notNull(),
            'updated_at'   => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->createIndex('idx_contacts_account_id',  '{{%contacts}}', 'account_id');
        $this->createIndex('idx_contacts_is_blocked',  '{{%contacts}}', 'is_blocked');

        $this->addForeignKey(
            'fk_contacts_account_id',
            '{{%contacts}}', 'account_id',
            '{{%whatsapp_accounts}}', 'id',
            'SET NULL', 'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_contacts_account_id', '{{%contacts}}');
        $this->dropTable('{{%contacts}}');
    }
}
