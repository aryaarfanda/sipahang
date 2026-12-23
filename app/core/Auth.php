<?php

declare(strict_types=1);

class Auth
{
    public static function startSession(string $name, int $lifetime, string $driver = 'file'): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if ($driver === 'database' && class_exists('DbSessionHandler')) {
            $handler = new DbSessionHandler();
            session_set_save_handler($handler, true);
        }

        session_name($name);
        $forwardedProto = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $forwardedProto === 'https';

        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => $isHttps,
        ]);

        session_start();
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['auth_user'] = [
            'id_user' => (int) $user['id_user'],
            'username' => (string) $user['username'],
            'nama_lengkap' => (string) $user['nama_lengkap'],
        ];
        $_SESSION['auth_logged_in_at'] = time();
    }

    public static function check(): bool
    {
        return isset($_SESSION['auth_user']['id_user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['auth_user'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['auth_user']['id_user']) ? (int) $_SESSION['auth_user']['id_user'] : null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }
        session_destroy();
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            Flash::set('warning', 'Silakan login terlebih dahulu untuk mengakses halaman administrator.');
            redirect('/login');
        }
    }
}

