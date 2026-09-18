<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $this->view('admin/dashboard/index', [
            'title' => 'Trang tổng quan',
            'stats' => [
                'products' => count((new Product())->all()),
                'categories' => count((new Category())->all()),
                'orders' => count((new Order())->all()),
                'users' => count((new User())->all()),
            ],
        ], 'layouts/admin');
    }
}
