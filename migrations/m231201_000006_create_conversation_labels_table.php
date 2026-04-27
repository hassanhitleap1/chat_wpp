<?php

use yii\db\Migration;

class m231201_000006_create_conversation_labels_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%conversation_labels}}', [
            'id'              => $this->primaryKey(),
            'conversation_id' => $this->integer()->notNull(),
            'label_id'        => $this->integer()->notNull(),
            'added_by'        => $this->integer()->null(),
            'created_at'      => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->createIndex('uq_conv_label', '{{%conversation_labels}}', ['conversation_id', 'label_id'], true);

        $this->addForeignKey('fk_cl_conversation_id', '{{%conversation_labels}}', 'conversation_id', '{{%conversations}}', 'id', 'CASCADE',  'CASCADE');
        $this->addForeignKey('fk_cl_label_id',        '{{%conversation_labels}}', 'label_id',        '{{%labels}}',        'id', 'CASCADE',  'CASCADE');
        $this->addForeignKey('fk_cl_added_by',        '{{%conversation_labels}}', 'added_by',        '{{%users}}',         'id', 'SET NULL', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_cl_conversation_id', '{{%conversation_labels}}');
        $this->dropForeignKey('fk_cl_label_id',        '{{%conversation_labels}}');
        $this->dropForeignKey('fk_cl_added_by',        '{{%conversation_labels}}');
        $this->dropTable('{{%conversation_labels}}');
    }
}
