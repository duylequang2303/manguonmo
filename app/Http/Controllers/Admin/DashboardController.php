<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard.index', [
            'title' => 'Trang tổng quan',
            'stats' => [
                'products' => Product::count(),
                'categories' => Category::count(),
                'orders' => Order::count(),
                'users' => User::where('role', User::ROLE_CUSTOMER)->count(),
                'revenue' => (float) Order::where('status', Order::STATUS_COMPLETED)->sum('total'),
                'pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            ],
            'statusCounts' => collect(Order::STATUS_LABELS)
                ->mapWithKeys(fn (string $label, string $status): array => [
                    $status => [
                        'label' => $label,
                        'count' => Order::where('status', $status)->count(),
                    ],
                ])
                ->all(),
            'lowStock' => Product::active()->lowStock()->orderBy('quantity')->take(5)->get(),
            'recentOrders' => Order::with('user')->latest('id')->take(6)->get(),
        ]);
    }
}
