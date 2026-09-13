<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Session;

class AuthMiddleware
{
    public function handle(): bool
    {
        if (!Auth::check()) {
            Session::flash('error', 'Vui long dang nhap de tiep tuc.');
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        return true;
    }
}
