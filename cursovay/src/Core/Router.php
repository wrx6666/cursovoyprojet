<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $routes;

    public function __construct()
    {
        /** @var array<string, array<string, array{0: class-string, 1: string}>> $routes */
        $routes = require dirname(__DIR__, 2) . '/config/routes.php';
        $this->routes = $routes;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = rtrim($path, '/') ?: '/';

        $methodRoutes = $this->routes[$method] ?? [];

        foreach ($methodRoutes as $pattern => $handler) {
            $params = $this->match($pattern, $path);
            if ($params === null) {
                continue;
            }

            [$class, $action] = $handler;
            $controller = new $class();
            $controller->$action(...array_values($params));

            return;
        }

        http_response_code(404);
        View::render('errors/404', [
            'title' => 'Страница не найдена',
            'bodyClass' => 'page-inner',
        ]);
    }

    /** @return array<string, string>|null */
    private function match(string $pattern, string $path): ?array
    {
        $regex = preg_replace('#\{([a-zA-Z_]+)\}#', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        if (!preg_match($regex, $path, $matches)) {
            return null;
        }

        $params = [];
        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $params[$key] = $value;
            }
        }

        return $params;
    }
}
