<?php

namespace App\Core;

final class App
{
    public function run(): void
    {
        Session::start();

        $router = new Router();
        $register = require BASE_PATH . '/app/routes/web.php';
        $register($router);

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $router->dispatch($method, $this->resolveUri());
    }

    private function resolveUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
        $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($base !== '/' && $base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        return '/' . ltrim($uri, '/');
    }
}
