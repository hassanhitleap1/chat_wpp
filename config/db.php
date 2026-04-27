<?php

return [
    'class'    => 'yii\db\Connection',
    'dsn'      => 'mysql:host=' . ($_ENV['DB_HOST'] ?? '127.0.0.1') . ';port=' . ($_ENV['DB_PORT'] ?? 3306) . ';dbname=' . ($_ENV['DB_NAME'] ?? 'whatsapp_crm'),
    'username' => $_ENV['DB_USER'] ?? 'root',
    'password' => $_ENV['DB_PASS'] ?? '',
    'charset'  => 'utf8mb4',
    'tablePrefix' => '',
    'enableSchemaCache' => YII_ENV_PROD,
    'schemaCacheDuration' => 3600,
    'schemaCache' => 'cache',
];
