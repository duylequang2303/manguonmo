<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\LlmClient;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q'));
        $categoryId = $request->integer('category') ?: null;

        $products = Product::with('category')
            ->search($keyword)
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', [
            'title' => 'Sản phẩm',
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'keyword' => $keyword,
            'currentCategory' => $categoryId,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'title' => 'Thêm sản phẩm',
            'product' => null,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = $this->uploadImage($request) ?? '';

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Đã thêm sản phẩm.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'title' => 'Sửa sản phẩm',
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);

        if ($image = $this->uploadImage($request)) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $image;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Đã cập nhật sản phẩm.');
    }

    /**
     * Gợi ý mô tả sản phẩm bằng AI (RouterPlus gateway).
     */
    public function generateDescription(Request $request, LlmClient $llm): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'max:200'],
        ], [
            'name.required' => 'Vui lòng nhập tên sản phẩm trước khi gợi ý mô tả.',
        ]);

        $prompt = 'Tên sản phẩm: '.$data['name']."\n"
            .'Loại sản phẩm: '.($data['category'] ?? 'chưa xác định');

        try {
            $description = $llm->chat(
                'Bạn là nhân viên viết nội dung cho một cửa hàng bán lẻ trực tuyến tại Việt Nam. '
                .'Viết đoạn mô tả sản phẩm bằng tiếng Việt, 3 đến 4 câu, giọng thân thiện, '
                .'nêu ích lợi và điểm nổi bật, không bịa thông số kỹ thuật, không dùng markdown, '
                .'không mở đầu bằng "Đây là mô tả". Chỉ trả về đoạn mô tả.',
                $prompt,
                400
            );
        } catch (RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 502);
        }

        return response()->json(['description' => $description]);
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            return back()->with('error', 'Sản phẩm đã có trong đơn hàng nên không thể xóa. Hãy chuyển sang trạng thái "Ẩn" thay vì xóa.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Đã xóa sản phẩm.');
    }

    /**
     * @return array{category_id: int, name: string, description: string, price: float, quantity: int, status: int}
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'gt:0'],
            'quantity' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'in:0,1'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],
        ], [
            'name.required' => 'Vui lòng nhập tên, loại và giá hợp lệ.',
            'category_id.required' => 'Vui lòng nhập tên, loại và giá hợp lệ.',
            'category_id.exists' => 'Vui lòng nhập tên, loại và giá hợp lệ.',
            'price.required' => 'Vui lòng nhập tên, loại và giá hợp lệ.',
            'price.gt' => 'Giá bán phải lớn hơn 0.',
            'image.image' => 'Chỉ chấp nhận ảnh JPG, PNG, WEBP, GIF.',
            'image.mimes' => 'Chỉ chấp nhận ảnh JPG, PNG, WEBP, GIF.',
            'image.max' => 'Ảnh tối đa 2MB.',
        ]);

        return [
            'category_id' => (int) $data['category_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? '',
            'price' => (float) $data['price'],
            'quantity' => (int) ($data['quantity'] ?? 0),
            'status' => (int) ($data['status'] ?? 1),
        ];
    }

    private function uploadImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('products', 'public');
    }
}
