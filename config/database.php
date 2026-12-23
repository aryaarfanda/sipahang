<?php

declare(strict_types=1);

return [
    'driver' => strtolower((string) Env::get('DB_DRIVER', 'mysql')),
    'host' => Env::get('DB_HOST', '127.0.0.1'),
    'port' => Env::getInt('DB_PORT', 3306),
    'database' => Env::get('DB_NAME', 'db_prediksi_bahan_pokok'),
    'username' => Env::get('DB_USER', 'root'),
    'password' => Env::get('DB_PASS', ''),
    'charset' => Env::get('DB_CHARSET', 'utf8mb4'),
    'sslmode' => Env::get('DB_SSLMODE', 'require'),
    'schema' => Env::get('DB_SCHEMA', 'public'),
];
