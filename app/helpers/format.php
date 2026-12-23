<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function app_base_path(): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = str_replace('\\', '/', dirname($scriptName));
    if ($dir === '/' || $dir === '.' || $dir === '\\') {
        return '';
    }
    return rtrim($dir, '/');
}

function app_base_url(): string
{
    $forwardedProto = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
    $scheme = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $forwardedProto === 'https') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . app_base_path();
}

function url(string $path = '/'): string
{
    $path = '/' . ltrim($path, '/');
    return app_base_path() . ($path === '/' ? '/' : $path);
}

function asset(string $path): string
{
    return app_base_path() . '/assets/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        header('Location: ' . $path);
    } else {
        header('Location: ' . url($path));
    }
    exit;
}

function current_route_path(): string
{
    $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $base = app_base_path();
    if ($base !== '' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base));
    }
    return '/' . trim($path, '/');
}

function is_active_nav(string $prefix): bool
{
    $current = current_route_path();
    if ($prefix === '/dashboard') {
        return $current === '/' || $current === '/dashboard';
    }
    return $current === $prefix || str_starts_with($current, $prefix . '/');
}

function format_rupiah(mixed $amount): string
{
    if ($amount === null || $amount === '') {
        return '-';
    }
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function format_number_id(mixed $value, int $decimals = 2): string
{
    if ($value === null || $value === '') {
        return '-';
    }
    return number_format((float) $value, $decimals, ',', '.');
}

function format_periode_id(?string $date): string
{
    if (!$date) {
        return '-';
    }
    static $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $ts = strtotime($date);
    if ($ts === false) {
        return e($date);
    }
    return $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

function format_periode_short(?string $date): string
{
    if (!$date) {
        return '-';
    }
    static $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $ts = strtotime($date);
    if ($ts === false) {
        return e($date);
    }
    return $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/**
 * Normalisasi input periode 'YYYY-MM' atau 'YYYY-MM-DD' menjadi 'YYYY-MM-01'.
 */
function normalize_periode(?string $input): ?string
{
    $raw = trim((string) $input);
    if ($raw === '') {
        return null;
    }

    if (preg_match('/^(\d{4})-(\d{2})$/', $raw, $m)) {
        $year = (int) $m[1];
        $month = (int) $m[2];
        if (checkdate($month, 1, $year)) {
            return sprintf('%04d-%02d-01', $year, $month);
        }
        return null;
    }

    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $raw, $m)) {
        $year = (int) $m[1];
        $month = (int) $m[2];
        if (checkdate($month, 1, $year)) {
            return sprintf('%04d-%02d-01', $year, $month);
        }
        return null;
    }

    return null;
}

function format_datetime_id(?string $dt): string
{
    if (!$dt) {
        return '-';
    }
    $ts = strtotime($dt);
    if ($ts === false) {
        return e($dt);
    }
    return date('d/m/Y H:i', $ts);
}

function status_badge_html(string $status): string
{
    return match ($status) {
        'success' => '<span class="badge-status badge-success"><i data-lucide="check-circle-2"></i> Berhasil</span>',
        'processing' => '<span class="badge-status badge-info"><i data-lucide="loader-2"></i> Diproses</span>',
        'pending' => '<span class="badge-status badge-warning"><i data-lucide="clock"></i> Menunggu</span>',
        'failed' => '<span class="badge-status badge-danger"><i data-lucide="x-circle"></i> Gagal</span>',
        'aktif' => '<span class="badge-status badge-success">Aktif</span>',
        'nonaktif' => '<span class="badge-status badge-muted">Nonaktif</span>',
        default => '<span class="badge-status badge-muted">' . e($status) . '</span>',
    };
}

function commodity_color(int $id): string
{
    $palette = [
        1 => '#6366F1', // Beras Super I - Indigo
        2 => '#10B981', // Gula Pasir Lokal - Emerald
        3 => '#F59E0B', // Minyak Goreng - Amber
        4 => '#38BDF8', // Telur Ayam Ras - Sky
        5 => '#F43F5E', // Bawang Merah - Rose
    ];
    return $palette[$id] ?? '#8B5CF6';
}

