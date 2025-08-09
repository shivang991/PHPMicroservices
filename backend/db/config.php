<?php

namespace App\Config;

return [
    'app_db' => [
        'driver' => 'pdo_mysql',
        'host' => $_ENV['APP_DB_HOST'],
        'dbname' => $_ENV['APP_DB_NAME'],
        'user' => $_ENV['APP_DB_USER'],
        'password' => $_ENV['APP_DB_PASSWORD'],
    ]
];
