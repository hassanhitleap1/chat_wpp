<?php

$params = require __DIR__ . '/params.php';
$db     = require __DIR__ . '/db.php';

$config = [
    'id'       => 'whatsapp-crm',
    'name'     => $params['appName'],
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log', 'queue'],
    'aliases'   => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => $_ENV['COOKIE_VALIDATION_KEY'] ?? 'change-me-please-in-env',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass'   => 'app\models\User',
            'enableAutoLogin' => true,
            'loginUrl'        => ['/site/login'],
            'identityCookie'  => ['name' => '_wcrm_identity', 'httpOnly' => true],
        ],
        'session' => [
            'name'      => 'wcrm_session',
            'savePath'  => '@runtime/sessions',
            'timeout'   => 86400,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets'    => [
                [
                    'class'          => 'yii\log\FileTarget',
                    'levels'         => ['error', 'warning'],
                    'logFile'        => '@runtime/logs/app.log',
                    'maxFileSize'    => 10240,
                    'maxLogFiles'    => 10,
                    'exportInterval' => 100,
                ],
            ],
        ],
        'db' => $db,
        'authManager' => [
            'class'           => 'yii\rbac\DbManager',
            'itemTable'       => '{{%auth_item}}',
            'itemChildTable'  => '{{%auth_item_child}}',
            'assignmentTable' => '{{%auth_assignment}}',
            'ruleTable'       => '{{%auth_rule}}',
        ],
        'queue' => [
            'class'     => \yii\queue\db\Queue::class,
            'db'        => 'db',
            'tableName' => '{{%queue}}',
            'channel'   => $_ENV['QUEUE_CHANNEL'] ?? 'default',
            'mutex'     => \yii\mutex\MysqlMutex::class,
            'ttr'       => (int)($_ENV['QUEUE_TTR'] ?? 300),
        ],
        'urlManager' => [
            'enablePrettyUrl'     => true,
            'showScriptName'      => false,
            'enableStrictParsing' => false,
            'rules'               => [
                'webhook/whatsapp/<account_id:\d+>' => 'webhook/index',
                '<controller>/<action>'              => '<controller>/<action>',
                '<controller>/<action>/<id:\d+>'     => '<controller>/<action>',
            ],
        ],
        'assetManager' => [
            'appendTimestamp' => true,
        ],
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class'          => 'yii\i18n\PhpMessageSource',
                    'basePath'       => '@app/messages',
                    'sourceLanguage' => 'en-US',
                    'fileMap'        => ['app' => 'app.php', 'app/error' => 'error.php'],
                ],
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    $config['bootstrap'][]           = 'debug';
    $config['modules']['debug']      = [
        'class'      => 'yii\debug\Module',
        'allowedIPs' => ['127.0.0.1', '::1'],
    ];
    $config['bootstrap'][]           = 'gii';
    $config['modules']['gii']        = [
        'class'      => 'yii\gii\Module',
        'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
