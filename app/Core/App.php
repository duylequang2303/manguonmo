<?php

namespace App\Core;

class App
{
    public function run(): void
    {
        Session::start();
        date_default_timezone_set('Asia/Ho_Chi_Minh');

        $router = new Router();
        require dirname(__DIR__, 2) . '/routes/web.php';

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $router->dispatch($method, $uri);
    }
}
