<?php

declare(strict_types=1);

class Database
{
    private static ?PDO $instance = null;
    private static string $driver = 'mysql';

    public static function driver(): string
    {
        if (self::$instance === null) {
            $config = require dirname(__DIR__, 2) . '/config/database.php';
            self::$driver = strtolower((string) ($config['driver'] ?? 'mysql'));
        }
        return self::$driver;
    }

    public static function isPgsql(): bool
    {
        return self::driver() === 'pgsql';
    }

    public static function getInstance(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $config = require dirname(__DIR__, 2) . '/config/database.php';
        $driver = strtolower((string) ($config['driver'] ?? 'mysql'));
        self::$driver = $driver;

        $port = (int) $config['port'];

        if ($driver === 'pgsql') {
            $sslmode = (string) ($config['sslmode'] ?? 'require');
            $dsn = sprintf(
                'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
                $config['host'],
                $port > 0 ? $port : 5432,
                $config['database'],
                $sslmode
            );
            // Supavisor Transaction Pooler (port 6543) tidak mendukung server-side prepared statements.
            $emulatePrepares = ($port === 6543);
        } else {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $config['host'],
                $port > 0 ? $port : 3306,
                $config['database'],
                $config['charset']
            );
            $emulatePrepares = false;
        }

        try {
            $pdo = new PDO($dsn, (string) $config['username'], (string) $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => $emulatePrepares,
            ]);

            if ($driver === 'pgsql' && !empty($config['schema'])) {
                $schema = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $config['schema']);
                if ($schema !== '') {
                    $pdo->exec("SET search_path TO \"{$schema}\", public");
                }
            }

            self::$instance = $pdo;
        } catch (PDOException $e) {
            if (function_exists('app_log')) {
                app_log('ERROR', "Koneksi database ({$driver}) gagal: " . $e->getMessage());
            }
            throw new RuntimeException('Database tidak dapat diakses. Pastikan layanan database aktif dan konfigurasi benar.');
        }

        return self::$instance;
    }
}
