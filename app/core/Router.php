<?php

declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function get(string $pattern, string $controller, string $action): void
    {
        $this->add('GET', $pattern, $controller, $action);
    }

    public function post(string $pattern, string $controller, string $action): void
    {
        $this->add('POST', $pattern, $controller, $action);
    }

    private function add(string $method, string $pattern, string $controller, string $action): void
    {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'controller' => $controller,
            'action' => $action,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->normalizePath($uri);

        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }

            $regex = '#^' . preg_replace('#\{([a-zA-Z0-9_]+)\}#', '(?P<$1>[^/]+)', $route['pattern']) . '$#';
            if (preg_match($regex, $path, $matches)) {
                $params = [];
                foreach ($matches as $key => $val) {
                    if (is_string($key)) {
                        $params[$key] = $val;
                    }
                }

                $controllerName = $route['controller'];
                $action = $route['action'];
                $controllerFile = dirname(__DIR__) . '/controllers/' . $controllerName . '.php';

                if (!is_file($controllerFile)) {
                    $this->notFound("Controller {$controllerName} tidak ditemukan.");
                    return;
                }

                require_once $controllerFile;
                $controller = new $controllerName();
                $controller->{$action}(...array_values($params));
                return;
            }
        }

        $this->notFound("Halaman '{$path}' tidak ditemukan.");
    }

    private function normalizePath(string $uri): string
    {
        $path = (string) parse_url($uri, PHP_URL_PATH);
        $basePath = app_base_path();

        if ($basePath !== '' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
        }

        $path = '/' . trim($path, '/');
        return $path === '//' ? '/' : $path;
    }

    private function notFound(string $message): void
    {
        http_response_code(404);
        echo '<!DOCTYPE html><html lang="id" data-bs-theme="dark"><head><meta charset="utf-8"><title>404 - Tidak Ditemukan</title>';
        echo '<style>body{margin:0;font-family:Inter,system-ui,sans-serif;background:#0B0F19;color:#F8FAFC;display:flex;align-items:center;justify-content:center;min-height:100vh}';
        echo '.box{background:#1E293B;border:1px solid #263244;border-radius:12px;padding:32px;max-width:460px;text-align:center}';
        echo 'a{display:inline-block;margin-top:16px;padding:10px 18px;border-radius:8px;background:#4F46E5;color:#F8FAFC;text-decoration:none;font-weight:600}</style></head><body>';
        echo '<div class="box"><h1 style="margin:0 0 8px;font-size:28px">404</h1><p style="color:#94A3B8;margin:0">' . e($message) . '</p>';
        echo '<a href="' . e(url('/dashboard')) . '">Kembali ke Dashboard</a></div></body></html>';
    }
}

