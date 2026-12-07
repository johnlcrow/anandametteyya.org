<?php

declare(strict_types=1);

namespace App;

/**
 * Minimal router. Routes are registered as path patterns where
 * {name} matches one URL segment, e.g. '/{slug}'.
 */
final class Router
{
    /** @var array<string, array<int, array{pattern: string, handler: callable}>> */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, callable $handler): void
    {
        $pattern = preg_replace('#\{([a-z_][a-z0-9_]*)\}#i', '(?P<$1>[^/]+)', rtrim($path, '/') ?: '/');
        $this->routes[$method][] = [
            'pattern' => '#^' . $pattern . '$#',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = rawurldecode(parse_url($uri, PHP_URL_PATH) ?? '/');
        $path = rtrim($path, '/') ?: '/';

        // Treat HEAD like GET.
        $method = $method === 'HEAD' ? 'GET' : $method;

        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['pattern'], $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                ($route['handler'])(...$params);
                return;
            }
        }

        self::notFound();
    }

    public static function notFound(): never
    {
        http_response_code(404);
        View::render('errors/404', ['title' => 'Page not found']);
        exit;
    }
}
