<?php

use yii\db\Migration;

class m231201_000001_create_users_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%users}}', [
            'id'             => $this->primaryKey(),
            'username'       => $this->string(50)->notNull()->unique(),
            'email'          => $this->string(150)->notNull()->unique(),
            'password_hash'  => $this->string(255)->notNull(),
            'auth_key'       => $this->string(32)->notNull(),
            'access_token'   => $this->string(255)->null(),
            'role'           => "ENUM('super_admin','admin','agent','viewer') NOT NULL DEFAULT 'agent'",
            'status'         => $this->tinyInteger()->notNull()->defaultValue(1)->comment('1=active,0=inactive,2=banned'),
            'full_name'      => $this->string(150)->null(),
            'avatar'         => $this->string(255)->null(),
            'last_login_at'  => $this->integer()->null(),
            'created_by'     => $this->integer()->null(),
            'created_at'     => $this->integer()->notNull(),
            'updated_at'     => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->createIndex('idx_users_status', '{{%users}}', 'status');
        $this->createIndex('idx_users_role',   '{{%users}}', 'role');

        $this->addForeignKey(
            'fk_users_created_by',
            '{{%users}}', 'created_by',
            '{{%users}}', 'id',
            'SET NULL', 'CASCADE'
        );

        $now          = time();
        $passwordHash = Yii::$app->security->generatePasswordHash('Admin@123');
        $authKey      = Yii::$app->security->generateRandomString(32);

        $this->insert('{{%users}}', [
            'username'      => 'superadmin',
            'email'         => 'admin@example.com',
            'password_hash' => $passwordHash,
            'auth_key'      => $authKey,
            'role'          => 'super_admin',
            'status'        => 1,
            'full_name'     => 'Super Admin',
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_users_created_by', '{{%users}}');
        $this->dropTable('{{%users}}');
    }
}
