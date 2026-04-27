<?php

use yii\db\Migration;

class m231201_000002_create_whatsapp_accounts_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%whatsapp_accounts}}', [
            'id'              => $this->primaryKey(),
            'name'            => $this->string(150)->notNull(),
            'phone_number'    => $this->string(30)->notNull()->unique(),
            'phone_number_id' => $this->string(50)->notNull()->comment('Meta phone_number_id'),
            'waba_id'         => $this->string(50)->notNull()->comment('WhatsApp Business Account ID'),
            'app_id'          => $this->string(50)->null(),
            'app_secret'      => $this->string(100)->null(),
            'access_token'    => $this->text()->notNull(),
            'verify_token'    => $this->string(100)->notNull(),
            'webhook_secret'  => $this->string(100)->null(),
            'api_version'     => $this->string(10)->notNull()->defaultValue('v19.0'),
            'status'          => $this->tinyInteger()->notNull()->defaultValue(1)->comment('1=active,0=inactive'),
            'is_verified'     => $this->tinyInteger()->notNull()->defaultValue(0),
            'created_by'      => $this->integer()->notNull(),
            'created_at'      => $this->integer()->notNull(),
            'updated_at'      => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->createIndex('idx_wa_accounts_status', '{{%whatsapp_accounts}}', 'status');

        $this->addForeignKey(
            'fk_wa_accounts_created_by',
            '{{%whatsapp_accounts}}', 'created_by',
            '{{%users}}', 'id',
            'RESTRICT', 'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_wa_accounts_created_by', '{{%whatsapp_accounts}}');
        $this->dropTable('{{%whatsapp_accounts}}');
    }
}
