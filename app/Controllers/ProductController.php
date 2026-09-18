<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $categoryId = isset($_GET['category']) ? (int) $_GET['category'] : null;
        $keyword = trim($_GET['q'] ?? '');

        $result = (new Product())->paginate($page, 8, $categoryId ?: null, $keyword);

        $this->view('products/index', [
            'title' => 'Sản phẩm',
            'products' => $result['items'],
            'pagination' => $result,
            'categories' => (new Category())->allActive(),
            'currentCategory' => $categoryId,
            'keyword' => $keyword,
        ]);
    }

    public function show(string $id): void
    {
        $product = (new Product())->findWithCategory((int) $id);
        if (!$product) {
            http_response_code(404);
            $this->view('errors/404', ['title' => 'Không tìm thấy sản phẩm']);
            return;
        }

        $this->view('products/show', [
            'title' => $product['name'],
            'product' => $product,
        ]);
    }
}
