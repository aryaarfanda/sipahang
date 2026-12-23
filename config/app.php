<?php

declare(strict_types=1);

return [
    'name' => Env::get('APP_NAME', 'SiPahang'),
    'title' => Env::get('APP_TITLE', 'Sistem Analisis dan Prediksi Harga Bahan Pokok Provinsi Aceh'),
    'env' => Env::get('APP_ENV', 'local'),
    'debug' => Env::getBool('APP_DEBUG', false),
    'url' => rtrim((string) Env::get('APP_URL', 'http://localhost/sipahang/public'), '/'),
    'timezone' => Env::get('APP_TIMEZONE', 'Asia/Jakarta'),
    'session_name' => Env::get('SESSION_NAME', 'sipahang_session'),
    'session_driver' => strtolower((string) Env::get('SESSION_DRIVER', (getenv('VERCEL') || getenv('VERCEL_ENV')) ? 'database' : 'file')),
    'session_lifetime' => Env::getInt('SESSION_LIFETIME', 7200),
    'max_upload_mb' => Env::getInt('MAX_UPLOAD_MB', 5),
    'python' => [
        'url' => rtrim((string) Env::get('PYTHON_API_URL', 'http://127.0.0.1:5000'), '/'),
        'token' => (string) Env::get('PYTHON_API_TOKEN', ''),
        'timeout' => Env::getInt('PYTHON_API_TIMEOUT', 120),
    ],
    'research' => [
        'default_solar_type' => Env::get('DEFAULT_SOLAR_TYPE', 'Solar'),
        'regression_alpha' => (float) Env::get('REGRESSION_ALPHA', '0.05'),
        'min_regression_obs' => Env::getInt('MIN_REGRESSION_OBS', 12),
        'min_prophet_obs' => Env::getInt('MIN_PROPHET_OBS', 24),
        'default_train_ratio' => (float) Env::get('DEFAULT_TRAIN_RATIO', '0.8'),
    ],
];

