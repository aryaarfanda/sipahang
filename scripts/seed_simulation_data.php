<?php

declare(strict_types=1);

/**
 * Script OPSIONAL untuk mengisi DATA SIMULASI (bukan data penelitian aktual)
 * guna menguji alur dashboard, Regresi Linier Berganda, dan Prophet.
 *
 * Cara pakai:
 *   php scripts/seed_simulation_data.php --confirm
 *   php scripts/seed_simulation_data.php --clear-simulasi
 */

if (PHP_SAPI !== 'cli') {
    exit("Script ini hanya dapat dijalankan melalui CLI.\n");
}

$root = dirname(__DIR__);
require_once $root . '/app/core/Env.php';
Env::load($root . '/.env');
require_once $root . '/app/core/Database.php';

$label = '[SIMULASI] Data Uji Sistem (Bukan Data Aktual)';
$args = $argv;

$pdo = Database::getInstance();

if (in_array('--clear-simulasi', $args, true)) {
    $pdo->beginTransaction();
    $c1 = $pdo->prepare("DELETE FROM tb_inflasi WHERE sumber_data LIKE '[SIMULASI]%'");
    $c1->execute();
    $c2 = $pdo->prepare("DELETE FROM tb_solar WHERE sumber_data LIKE '[SIMULASI]%'");
    $c2->execute();
    $c3 = $pdo->prepare("DELETE FROM tb_harga_pokok WHERE sumber_data LIKE '[SIMULASI]%'");
    $c3->execute();
    $pdo->commit();
    echo "[OK] Seluruh baris berlabel [SIMULASI] berhasil dihapus (data asli tetap aman).\n";
    exit(0);
}

if (!in_array('--confirm', $args, true)) {
    echo "Script ini akan mengisi DATA SIMULASI (Jan 2020 - Des 2024, 60 bulan) untuk pengujian sistem.\n";
    echo "Seluruh baris ditandai dengan sumber_data = '{$label}'.\n";
    echo "Jalankan ulang dengan flag --confirm untuk melanjutkan, atau --clear-simulasi untuk menghapusnya.\n";
    exit(0);
}

// Deterministic pseudo-random helper so simulation is reproducible
mt_srand(20200101);

$start = new DateTimeImmutable('2020-01-01');
$months = 60; // Jan 2020 - Dec 2024

$commodities = $pdo->query('SELECT id_komoditas, nama_komoditas FROM tb_komoditas ORDER BY id_komoditas ASC')->fetchAll();
if (empty($commodities)) {
    fwrite(STDERR, "[ERROR] tb_komoditas kosong. Jalankan scripts/setup_db.php terlebih dahulu.\n");
    exit(1);
}

$baseProfiles = [
    'Beras Super I' => ['base' => 11800, 'trend' => 38, 'amp' => 220, 'inf_beta' => 280, 'solar_beta' => 0.55, 'noise' => 140],
    'Gula Pasir Lokal' => ['base' => 13200, 'trend' => 45, 'amp' => 350, 'inf_beta' => 240, 'solar_beta' => 0.42, 'noise' => 180],
    'Minyak Goreng Kemasan Bermerk I' => ['base' => 14000, 'trend' => 55, 'amp' => 600, 'inf_beta' => 450, 'solar_beta' => 0.70, 'noise' => 250],
    'Telur Ayam Ras Segar' => ['base' => 24500, 'trend' => 65, 'amp' => 1200, 'inf_beta' => 520, 'solar_beta' => 0.85, 'noise' => 450],
    'Bawang Merah Sedang' => ['base' => 28000, 'trend' => 70, 'amp' => 4200, 'inf_beta' => 900, 'solar_beta' => 1.10, 'noise' => 950],
];

$pdo->beginTransaction();
try {
    $insInf = $pdo->prepare(
        'INSERT INTO tb_inflasi (periode, nilai_inflasi, sumber_data)
         VALUES (:p, :v, :s)
         ON DUPLICATE KEY UPDATE nilai_inflasi = nilai_inflasi'
    );
    $insSol = $pdo->prepare(
        'INSERT INTO tb_solar (periode, jenis_bbm, harga, sumber_data)
         VALUES (:p, :j, :h, :s)
         ON DUPLICATE KEY UPDATE harga = harga'
    );
    $insHarga = $pdo->prepare(
        'INSERT INTO tb_harga_pokok (id_komoditas, periode, harga, sumber_data)
         VALUES (:k, :p, :h, :s)
         ON DUPLICATE KEY UPDATE harga = harga'
    );

    $solarType = Env::get('DEFAULT_SOLAR_TYPE', 'Solar');

    for ($i = 0; $i < $months; $i++) {
        $dt = $start->modify("+{$i} months");
        $periode = $dt->format('Y-m-d');
        $monthNum = (int) $dt->format('n');

        // Synthetic MoM inflation (%)
        $inf = 0.22 + 0.28 * sin(2 * M_PI * $monthNum / 12) + (mt_rand(-20, 25) / 100);
        if ($periode === '2022-09-01') {
            $inf = 1.15;
        }
        $inf = round($inf, 2);

        // Synthetic Solar price step (simulating policy adjustment)
        $solar = ($periode >= '2022-09-01') ? 6800.00 : 5150.00;

        $insInf->execute(['p' => $periode, 'v' => $inf, 's' => $label]);
        $insSol->execute(['p' => $periode, 'j' => $solarType, 'h' => $solar, 's' => $label]);

        foreach ($commodities as $c) {
            $prof = $baseProfiles[$c['nama_komoditas']] ?? ['base' => 15000, 'trend' => 40, 'amp' => 400, 'inf_beta' => 200, 'solar_beta' => 0.4, 'noise' => 200];
            $seasonal = $prof['amp'] * sin(2 * M_PI * ($monthNum - 2) / 12);
            $noise = mt_rand(-$prof['noise'], $prof['noise']);
            $solarDelta = $solar - 5150;
            $price = $prof['base'] + ($prof['trend'] * $i) + $seasonal + ($prof['inf_beta'] * $inf) + ($prof['solar_beta'] * $solarDelta) + $noise;
            $price = max(1000, round($price / 50) * 50);

            $insHarga->execute([
                'k' => $c['id_komoditas'],
                'p' => $periode,
                'h' => $price,
                's' => $label,
            ]);
        }
    }

    $pdo->commit();
    echo "[OK] Data simulasi 60 bulan (Jan 2020 - Des 2024) berhasil dimasukkan.\n";
    echo "[CATATAN] Seluruh baris berlabel '{$label}' (bukan data penelitian aktual).\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, "[ERROR] " . $e->getMessage() . "\n");
    exit(1);
}

