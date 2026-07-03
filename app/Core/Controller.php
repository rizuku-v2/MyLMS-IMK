<?php

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = 'layouts.app'): void
    {
        View::render($view, $data, $layout);
    }

    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function model(string $name): Model
    {
        $class = "App\\Models\\{$name}";
        return new $class();
    }

    protected function verifyCsrf(): void
    {
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            exit('Sesi kedaluwarsa atau token tidak valid. Muat ulang halaman lalu coba lagi.');
        }
    }

    protected function notFound(): void
    {
        http_response_code(404);
        View::render('errors.404');
    }
}
