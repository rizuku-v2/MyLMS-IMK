<?php

namespace App\Core\Middleware;

use App\Core\Auth;

final class AuthMiddleware
{
    public function handle(): void
    {
        if (!Auth::check()) {
            redirect(base_url('login'));
        }
    }
}
