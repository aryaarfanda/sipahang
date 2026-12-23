<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit("Script ini hanya dapat dijalankan melalui CLI.\n");
}

$root = dirname(__DIR__);
require_once $root . '/app/core/Env.php';
Env::load($root . '/.env');

$host = Env::get('DB_HOST', '127.0.0.1');
$port = Env::getInt('DB_PORT', 3306);
$user = Env::get('DB_USER', 'root');
$pass = Env::get('DB_PASS', '');
$charset = Env::get('DB_CHARSET', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};charset={$charset}",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    echo "[INFO] Menjalankan database/schema.sql ...\n";
    $schemaSql = file_get_contents($root . '/database/schema.sql');
    if ($schemaSql === false) {
        throw new RuntimeException('Gagal membaca database/schema.sql');
    }
    $pdo->exec($schemaSql);
    echo "[OK] Schema berhasil diterapkan (10 tabel).\n";

    echo "[INFO] Menjalankan database/seed.sql ...\n";
    $seedSql = file_get_contents($root . '/database/seed.sql');
    if ($seedSql === false) {
        throw new RuntimeException('Gagal membaca database/seed.sql');
    }
    $pdo->exec($seedSql);
    echo "[OK] 5 komoditas master berhasil disiapkan.\n";

    $dbName = Env::get('DB_NAME', 'db_prediksi_bahan_pokok');
    $tables = $pdo->query("SHOW TABLES FROM `{$dbName}`")->fetchAll(PDO::FETCH_COLUMN);
    echo "[INFO] Daftar tabel di `{$dbName}` (" . count($tables) . "):\n";
    foreach ($tables as $t) {
        echo "  - {$t}\n";
    }
} catch (Throwable $e) {
    fwrite(STDERR, "[ERROR] " . $e->getMessage() . "\n");
    exit(1);
}

