<?php

declare(strict_types=1);

$root = dirname(__DIR__);

// Load helpers & core
require_once $root . '/app/core/Env.php';
Env::load($root . '/.env');

$appConfig = require $root . '/config/app.php';
date_default_timezone_set((string) $appConfig['timezone']);

if ($appConfig['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
}

require_once $root . '/app/helpers/logger.php';
require_once $root . '/app/helpers/format.php';

// Simple class autoloader for core, models, and services
spl_autoload_register(static function (string $class) use ($root): void {
    foreach (['app/core', 'app/models', 'app/services'] as $dir) {
        $file = $root . '/' . $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

Auth::startSession(
    (string) $appConfig['session_name'],
    (int) $appConfig['session_lifetime'],
    (string) ($appConfig['session_driver'] ?? 'file')
);

$router = new Router();

// Auth
$router->get('/login', 'AuthController', 'showLogin');
$router->post('/login', 'AuthController', 'login');
$router->post('/logout', 'AuthController', 'logout');

// Dashboard
$router->get('/', 'DashboardController', 'index');
$router->get('/dashboard', 'DashboardController', 'index');

// Data Inflasi
$router->get('/inflasi', 'InflationController', 'index');
$router->post('/inflasi', 'InflationController', 'store');
$router->post('/inflasi/{id}/update', 'InflationController', 'update');
$router->post('/inflasi/{id}/delete', 'InflationController', 'delete');
$router->post('/inflasi/import', 'InflationController', 'importCsv');

// Data Solar
$router->get('/solar', 'SolarController', 'index');
$router->post('/solar', 'SolarController', 'store');
$router->post('/solar/{id}/update', 'SolarController', 'update');
$router->post('/solar/{id}/delete', 'SolarController', 'delete');
$router->post('/solar/import', 'SolarController', 'importCsv');

// Data Komoditas
$router->get('/komoditas', 'CommodityController', 'index');
$router->post('/komoditas', 'CommodityController', 'store');
$router->post('/komoditas/{id}/update', 'CommodityController', 'update');
$router->post('/komoditas/{id}/delete', 'CommodityController', 'delete');

// Data Harga Bahan Pokok
$router->get('/harga', 'PriceController', 'index');
$router->post('/harga', 'PriceController', 'store');
$router->post('/harga/{id}/update', 'PriceController', 'update');
$router->post('/harga/{id}/delete', 'PriceController', 'delete');
$router->post('/harga/import', 'PriceController', 'importCsv');
$router->post('/harga/import/preview', 'PriceController', 'previewImport');
$router->post('/harga/import/confirm', 'PriceController', 'confirmImport');
$router->post('/harga/clear-simulation', 'PriceController', 'clearSimulation');

// Analisis Regresi Linier Berganda
$router->get('/regresi', 'RegressionController', 'index');
$router->post('/regresi/run', 'RegressionController', 'run');
$router->get('/regresi/hasil/{id}', 'RegressionController', 'show');

// Prediksi Prophet
$router->get('/prediksi', 'ForecastController', 'index');
$router->post('/prediksi/run', 'ForecastController', 'run');
$router->get('/prediksi/hasil/{id}', 'ForecastController', 'show');

// Riwayat Analisis & Prediksi
$router->get('/riwayat', 'HistoryController', 'index');

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $e) {
    app_log('ERROR', 'Unhandled exception: ' . $e->getMessage(), ['trace' => $e->getFile() . ':' . $e->getLine()]);
    http_response_code(500);
    $detail = $appConfig['debug'] ? e($e->getMessage()) : 'Terjadi gangguan pada server. Silakan coba beberapa saat lagi.';
    echo '<!DOCTYPE html><html lang="id" data-bs-theme="dark"><head><meta charset="utf-8"><title>500 - Kesalahan Server</title>';
    echo '<style>body{margin:0;font-family:Inter,system-ui,sans-serif;background:#0B0F19;color:#F8FAFC;display:flex;align-items:center;justify-content:center;min-height:100vh}';
    echo '.box{background:#1E293B;border:1px solid #263244;border-radius:12px;padding:32px;max-width:520px;text-align:center}';
    echo 'a{display:inline-block;margin-top:16px;padding:10px 18px;border-radius:8px;background:#4F46E5;color:#F8FAFC;text-decoration:none;font-weight:600}</style></head><body>';
    echo '<div class="box"><h1 style="margin:0 0 8px;font-size:28px;color:#EF4444">Kesalahan Sistem</h1>';
    echo '<p style="color:#CBD5E1;margin:0">' . $detail . '</p>';
    echo '<a href="' . e(url('/dashboard')) . '">Kembali ke Dashboard</a></div></body></html>';
}

