<?php

namespace App\Core\Middleware;

use App\Core\Auth;
use App\Core\View;

final class RoleMiddleware
{
    public function __construct(private string $role) {}

    public function handle(): void
    {
        if (!Auth::check()) {
            redirect(base_url('login'));
        }
        if (!Auth::is($this->role)) {
            http_response_code(403);
            View::render('errors.403');
            exit;
        }
    }
}
