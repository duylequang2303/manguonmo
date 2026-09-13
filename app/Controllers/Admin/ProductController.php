<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->view('admin/products/index', [
            'title' => 'San pham',
            'products' => (new Product())->allWithCategory(),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->view('admin/products/form', [
            'title' => 'Them san pham',
            'product' => null,
            'categories' => (new Category())->all(),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $data = $this->validated();
        if ($data === null) {
            $this->redirect('/admin/products/create');
        }
        $data['image'] = $this->uploadImage() ?? '';
        (new Product())->create($data);
        Session::flash('success', 'Da them san pham.');
        $this->redirect('/admin/products');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $product = (new Product())->find((int) $id);
        if (!$product) {
            Session::flash('error', 'Khong tim thay san pham.');
            $this->redirect('/admin/products');
        }

        $this->view('admin/products/form', [
            'title' => 'Sua san pham',
            'product' => $product,
            'categories' => (new Category())->all(),
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        $data = $this->validated();
        if ($data === null) {
            $this->redirect('/admin/products/edit/' . $id);
        }

        $image = $this->uploadImage();
        if ($image) {
            $data['image'] = $image;
        }

        (new Product())->update((int) $id, $data);
        Session::flash('success', 'Da cap nhat san pham.');
        $this->redirect('/admin/products');
    }

    public function destroy(string $id): void
    {
        $this->requireAdmin();
        (new Product())->delete((int) $id);
        Session::flash('success', 'Da xoa san pham.');
        $this->redirect('/admin/products');
    }

    private function validated(): ?array
    {
        $name = trim($_POST['name'] ?? '');
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $price = (float) ($_POST['price'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $status = (int) ($_POST['status'] ?? 1);

        if ($name === '' || $categoryId <= 0 || $price <= 0) {
            Session::flash('error', 'Vui long nhap ten, loai va gia hop le.');
            return null;
        }

        return [
            'category_id' => $categoryId,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'quantity' => $quantity,
            'status' => $status,
        ];
    }

    private function uploadImage(): ?string
    {
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $type = mime_content_type($_FILES['image']['tmp_name']);
        if (!in_array($type, $allowed, true)) {
            Session::flash('error', 'Chi chap nhan anh JPG, PNG, WEBP, GIF.');
            return null;
        }

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('p_', true) . '.' . strtolower($ext);
        $targetDir = dirname(__DIR__, 3) . '/public/assets/images/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $filename);
        return $filename;
    }
}
