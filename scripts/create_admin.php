<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit("Script ini hanya dapat dijalankan melalui CLI.\n");
}

$root = dirname(__DIR__);
require_once $root . '/app/core/Env.php';
Env::load($root . '/.env');
require_once $root . '/app/core/Database.php';

$options = getopt('', ['username::', 'password::', 'name::']);
$username = trim((string) ($options['username'] ?? 'admin'));
$password = (string) ($options['password'] ?? '');
$namaLengkap = trim((string) ($options['name'] ?? 'Administrator Penelitian'));

if ($password === '') {
    fwrite(STDERR, "[ERROR] Wajib menyertakan argumen --password=\"<PasswordKuatMinimal8Karakter>\".\n");
    fwrite(STDERR, "Contoh: php scripts/create_admin.php --username=admin --password=\"GantiPasswordAnda123!\"\n");
    exit(1);
}

if ($username === '' || strlen($password) < 8) {
    fwrite(STDERR, "[ERROR] Username wajib diisi dan password minimal 8 karakter.\n");
    exit(1);
}

try {
    $pdo = Database::getInstance();
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('SELECT id_user FROM tb_users WHERE username = :u LIMIT 1');
    $stmt->execute(['u' => $username]);
    $existing = $stmt->fetchColumn();

    if ($existing) {
        $upd = $pdo->prepare('UPDATE tb_users SET password = :p, nama_lengkap = :n WHERE id_user = :id');
        $upd->execute(['p' => $hash, 'n' => $namaLengkap, 'id' => $existing]);
        echo "[OK] Akun administrator '{$username}' diperbarui.\n";
    } else {
        $ins = $pdo->prepare('INSERT INTO tb_users (username, password, nama_lengkap) VALUES (:u, :p, :n)');
        $ins->execute(['u' => $username, 'p' => $hash, 'n' => $namaLengkap]);
        echo "[OK] Akun administrator '{$username}' berhasil dibuat.\n";
    }
} catch (Throwable $e) {
    fwrite(STDERR, "[ERROR] " . $e->getMessage() . "\n");
    exit(1);
}

