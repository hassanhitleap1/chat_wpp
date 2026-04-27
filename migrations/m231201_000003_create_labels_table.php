<?php

use yii\db\Migration;

class m231201_000003_create_labels_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%labels}}', [
            'id'          => $this->primaryKey(),
            'name'        => $this->string(100)->notNull(),
            'color'       => $this->string(7)->notNull()->defaultValue('#25D366'),
            'description' => $this->string(255)->null(),
            'account_id'  => $this->integer()->null()->comment('NULL = global label'),
            'created_by'  => $this->integer()->notNull(),
            'created_at'  => $this->integer()->notNull(),
            'updated_at'  => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->addForeignKey(
            'fk_labels_account_id',
            '{{%labels}}', 'account_id',
            '{{%whatsapp_accounts}}', 'id',
            'SET NULL', 'CASCADE'
        );
        $this->addForeignKey(
            'fk_labels_created_by',
            '{{%labels}}', 'created_by',
            '{{%users}}', 'id',
            'RESTRICT', 'CASCADE'
        );

        $now = time();
        $seeds = [
            ['name' => 'New',       'color' => '#3B82F6', 'description' => 'New conversation'],
            ['name' => 'VIP',       'color' => '#F59E0B', 'description' => 'High-priority contact'],
            ['name' => 'Support',   'color' => '#EF4444', 'description' => 'Support request'],
            ['name' => 'Sales',     'color' => '#8B5CF6', 'description' => 'Sales opportunity'],
            ['name' => 'Follow-up', 'color' => '#F97316', 'description' => 'Needs follow-up'],
        ];

        foreach ($seeds as $label) {
            $this->insert('{{%labels}}', array_merge($label, [
                'account_id' => null,
                'created_by' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_labels_account_id', '{{%labels}}');
        $this->dropForeignKey('fk_labels_created_by', '{{%labels}}');
        $this->dropTable('{{%labels}}');
    }
}
