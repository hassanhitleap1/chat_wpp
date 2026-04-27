<?php

return [
    'appName'          => $_ENV['APP_NAME'] ?? 'WhatsApp CRM',
    'adminEmail'       => 'admin@example.com',
    'metaApiVersion'   => $_ENV['META_API_VERSION'] ?? 'v19.0',
    'mediaUploadPath'  => '@webroot/uploads/media',
    'mediaUploadUrl'   => '@web/uploads/media',
    'pollingInterval'  => 3000,   // ms — inbox message polling
    'listRefreshInterval' => 5000, // ms — conversation list refresh
];
