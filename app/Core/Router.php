<?php

namespace App\Core;

final class Router
{
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, array $action, array $middleware = []): void
    {
        $this->routes['GET'][$this->normalize($path)] = compact('action', 'middleware');
    }

    public function post(string $path, array $action, array $middleware = []): void
    {
        $this->routes['POST'][$this->normalize($path)] = compact('action', 'middleware');
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->normalize($uri);
        $route = $this->routes[$method][$path] ?? null;

        if ($route === null) {
            http_response_code(404);
            View::render('errors.404');
            return;
        }

        foreach ($route['middleware'] as $middleware) {
            if (is_array($middleware)) {
                $class = array_shift($middleware);
                (new $class(...$middleware))->handle();
            } else {
                (new $middleware())->handle();
            }
        }

        [$controller, $action] = $route['action'];
        (new $controller())->$action();
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
