<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public const SORTS = [
        'newest' => 'Mới nhất',
        'price_asc' => 'Giá thấp đến cao',
        'price_desc' => 'Giá cao đến thấp',
        'name' => 'Tên A - Z',
    ];

    public function index(Request $request): View
    {
        $categoryId = $request->integer('category') ?: null;
        $keyword = trim((string) $request->query('q'));
        $sort = (string) $request->query('sort', 'newest');

        if (! array_key_exists($sort, self::SORTS)) {
            $sort = 'newest';
        }

        $products = Product::with('category')
            ->active()
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->search($keyword)
            ->when($sort === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when($sort === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when($sort === 'name', fn ($query) => $query->orderBy('name'))
            ->when($sort === 'newest', fn ($query) => $query->latest('id'))
            ->paginate(9)
            ->withQueryString();

        return view('products.index', [
            'title' => 'Sản phẩm',
            'products' => $products,
            'categories' => Category::active()->withCount(['products' => fn ($query) => $query->where('status', true)])->orderBy('name')->get(),
            'currentCategory' => $categoryId,
            'keyword' => $keyword,
            'sort' => $sort,
            'sorts' => self::SORTS,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->status, 404);

        return view('products.show', [
            'title' => $product->name,
            'product' => $product->load('category'),
            'related' => Product::active()
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)
                ->orderByDesc('id')
                ->take(4)
                ->get(),
        ]);
    }
}
