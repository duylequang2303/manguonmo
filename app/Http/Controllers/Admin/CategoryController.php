<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'title' => 'Loại sản phẩm',
            'categories' => Category::withCount('products')->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'title' => 'Thêm loại sản phẩm',
            'category' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Category::create([
            'name' => $data['name'],
            'slug' => $this->slug($data['name']),
            'status' => (bool) ($data['status'] ?? true),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Đã thêm loại sản phẩm.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'title' => 'Sửa loại sản phẩm',
            'category' => $category,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validated($request);

        $category->update([
            'name' => $data['name'],
            'slug' => $this->slug($data['name']),
            'status' => (bool) ($data['status'] ?? true),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Đã cập nhật loại sản phẩm.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Loại sản phẩm đang có sản phẩm, không thể xóa. Hãy chuyển sản phẩm sang loại khác hoặc ẩn loại này.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Đã xóa loại sản phẩm.');
    }

    /**
     * @return array{name: string, status?: int|string}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'status' => ['nullable', 'in:0,1'],
        ], [
            'name.required' => 'Tên loại không được để trống.',
        ]);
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
            $slug = preg_replace('/['.$chars.']/u', $replacement, $slug);
        }
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);

        return trim($slug, '-') ?: 'category';
    }
}
