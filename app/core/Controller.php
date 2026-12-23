<?php

declare(strict_types=1);

abstract class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'app'): void
    {
        $viewsDir = dirname(__DIR__) . '/views';
        $viewFile = $viewsDir . '/' . $view . '.php';
        $layoutFile = $viewsDir . '/layouts/' . $layout . '.php';

        if (!is_file($viewFile)) {
            throw new RuntimeException("View '{$view}' tidak ditemukan.");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        if (!is_file($layoutFile)) {
            echo $content;
            return;
        }

        require $layoutFile;
    }

    protected function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $path): never
    {
        redirect($path);
    }
}

