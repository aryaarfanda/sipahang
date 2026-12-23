<?php

declare(strict_types=1);

function app_log(string $level, string $message, array $context = []): void
{
    $logDir = dirname(__DIR__, 2) . '/storage/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0775, true);
    }

    $safeContext = [];
    foreach ($context as $k => $v) {
        $lk = strtolower((string) $k);
        if (str_contains($lk, 'password') || str_contains($lk, 'token') || str_contains($lk, 'secret')) {
            $safeContext[$k] = '[REDACTED]';
        } else {
            $safeContext[$k] = $v;
        }
    }

    $line = sprintf(
        "[%s] [%s] %s%s\n",
        date('Y-m-d H:i:s'),
        strtoupper($level),
        $message,
        $safeContext ? ' ' . json_encode($safeContext, JSON_UNESCAPED_UNICODE) : ''
    );

    if (getenv('VERCEL') || getenv('VERCEL_ENV')) {
        error_log(rtrim($line));
        return;
    }

    $file = $logDir . '/app-' . date('Y-m-d') . '.log';
    @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
}

