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
            'title' => 'Loai san pham',
            'categories' => (new Category())->all(),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->view('admin/categories/form', [
            'title' => 'Them loai san pham',
            'category' => null,
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $name = trim($_POST['name'] ?? '');
        $status = (int) ($_POST['status'] ?? 1);

        if ($name === '') {
            Session::flash('error', 'Ten loai khong duoc de trong.');
            $this->redirect('/admin/categories/create');
        }

        (new Category())->create([
            'name' => $name,
            'slug' => $this->slug($name),
            'status' => $status,
        ]);
        Session::flash('success', 'Da them loai san pham.');
        $this->redirect('/admin/categories');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $category = (new Category())->find((int) $id);
        if (!$category) {
            Session::flash('error', 'Khong tim thay loai san pham.');
            $this->redirect('/admin/categories');
        }

        $this->view('admin/categories/form', [
            'title' => 'Sua loai san pham',
            'category' => $category,
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        $name = trim($_POST['name'] ?? '');
        $status = (int) ($_POST['status'] ?? 1);

        if ($name === '') {
            Session::flash('error', 'Ten loai khong duoc de trong.');
            $this->redirect('/admin/categories/edit/' . $id);
        }

        (new Category())->update((int) $id, [
            'name' => $name,
            'slug' => $this->slug($name),
            'status' => $status,
        ]);
        Session::flash('success', 'Da cap nhat loai san pham.');
        $this->redirect('/admin/categories');
    }

    public function destroy(string $id): void
    {
        $this->requireAdmin();
        (new Category())->delete((int) $id);
        Session::flash('success', 'Da xoa loai san pham.');
        $this->redirect('/admin/categories');
    }

    private function slug(string $name): string
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
        return trim($slug, '-') ?: 'category';
    }
}
