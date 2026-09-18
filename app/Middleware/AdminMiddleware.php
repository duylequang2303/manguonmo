<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Session;

class AdminMiddleware
{
    public function handle(): bool
    {
        if (!Auth::check()) {
            Session::flash('error', 'Vui lòng đăng nhập.');
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        if (!Auth::isAdmin()) {
            http_response_code(403);
            require dirname(__DIR__) . '/Views/errors/403.php';
            exit;
        }

        return true;
    }
}
