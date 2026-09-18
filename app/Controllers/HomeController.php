<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(): void
    {
        $productModel = new Product();
        $categoryModel = new Category();
        $result = $productModel->paginate(1, 8);

        $this->view('home/index', [
            'title' => 'Trang chủ',
            'products' => $result['items'],
            'categories' => $categoryModel->allActive(),
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->view('errors/404', ['title' => 'Không tìm thấy trang']);
    }
}
