<?php
declare(strict_types=1);

final class Router {
    private array $routes = [];

    public function get(string $pattern, callable $handler): void {
        $this->routes[] = ['GET', $pattern, $handler];
    }

    public function post(string $pattern, callable $handler): void {
        $this->routes[] = ['POST', $pattern, $handler];
    }

    public function dispatch(string $uri, string $method): void {
        $uri = '/' . trim($uri, '/');

        foreach ($this->routes as [$m, $pattern, $handler]) {
            if ($m !== $method) continue;

            $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
            $regex = '#^' . rtrim($regex, '/') . '$#';

            if (preg_match($regex, $uri, $matches)) {
                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);
                $handler($params);
                return;
            }
        }

        http_response_code(404);
        require dirname(__DIR__) . '/views/pages/404.php';
    }
}
