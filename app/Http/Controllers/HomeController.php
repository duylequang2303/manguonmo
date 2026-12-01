<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home.index', [
            'title' => 'Trang chủ',
            'products' => Product::with('category')->active()->latest('id')->take(8)->get(),
            'categories' => Category::active()
                ->withCount(['products' => fn ($query) => $query->where('status', true)])
                ->orderBy('name')
                ->get(),
        ]);
    }
}
