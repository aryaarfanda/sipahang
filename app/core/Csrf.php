<?php

declare(strict_types=1);

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['_csrf_token'];
    }

    public static function field(): string
    {
        $token = e(self::token());
        return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
    }

    public static function verify(?string $token = null): bool
    {
        $provided = $token ?? ($_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        $expected = $_SESSION['_csrf_token'] ?? '';

        if ($provided === '' || $expected === '') {
            return false;
        }
        return hash_equals((string) $expected, (string) $provided);
    }

    public static function requireValid(): void
    {
        if (!self::verify()) {
            app_log('WARNING', 'CSRF token tidak valid pada ' . ($_SERVER['REQUEST_URI'] ?? '-'));
            http_response_code(419);
            Flash::set('error', 'Sesi keamanan formulir telah kedaluwarsa. Silakan ulangi permintaan Anda.');
            $referer = $_SERVER['HTTP_REFERER'] ?? '';
            if ($referer !== '' && str_starts_with($referer, app_base_url())) {
                header('Location: ' . $referer);
                exit;
            }
            redirect('/dashboard');
        }
    }
}

