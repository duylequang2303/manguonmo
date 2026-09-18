<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->view('admin/categories/index', [
            'title' => 'Loại sản phẩm',
            'categories' => (new Category())->all(),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->view('admin/categories/form', [
            'title' => 'Thêm loại sản phẩm',
            'category' => null,
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $name = trim($_POST['name'] ?? '');
        $status = (int) ($_POST['status'] ?? 1);

        if ($name === '') {
            Session::flash('error', 'Tên loại không được để trống.');
            $this->redirect('/admin/categories/create');
        }

        (new Category())->create([
            'name' => $name,
            'slug' => $this->slug($name),
            'status' => $status,
        ]);
        Session::flash('success', 'Đã thêm loại sản phẩm.');
        $this->redirect('/admin/categories');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $category = (new Category())->find((int) $id);
        if (!$category) {
            Session::flash('error', 'Không tìm thấy loại sản phẩm.');
            $this->redirect('/admin/categories');
        }

        $this->view('admin/categories/form', [
            'title' => 'Sửa loại sản phẩm',
            'category' => $category,
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        $name = trim($_POST['name'] ?? '');
        $status = (int) ($_POST['status'] ?? 1);

        if ($name === '') {
            Session::flash('error', 'Tên loại không được để trống.');
            $this->redirect('/admin/categories/edit/' . $id);
        }

        (new Category())->update((int) $id, [
            'name' => $name,
            'slug' => $this->slug($name),
            'status' => $status,
        ]);
        Session::flash('success', 'Đã cập nhật loại sản phẩm.');
        $this->redirect('/admin/categories');
    }

    public function destroy(string $id): void
    {
        $this->requireAdmin();
        (new Category())->delete((int) $id);
        Session::flash('success', 'Đã xóa loại sản phẩm.');
        $this->redirect('/admin/categories');
    }

    private function slug(string $name): string
    {
        $map = [
            'a' => 'áàảãạăắằẳẵặâấầẩẫậ',
            'e' => 'éèẻẽẹêếềểễệ',
            'i' => 'íìỉĩị',
            'o' => 'óòỏõọôốồổỗộơớờởỡợ',
            'u' => 'úùủũụưứừửữự',
            'y' => 'ýỳỷỹỵ',
            'd' => 'đ',
        ];

        $slug = mb_strtolower(trim($name), 'UTF-8');
        foreach ($map as $replacement => $chars) {
            $slug = preg_replace('/[' . $chars . ']/u', $replacement, $slug);
        }
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
        return trim($slug, '-') ?: 'category';
    }
}
