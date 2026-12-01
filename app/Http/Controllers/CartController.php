<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly Cart $cart) {}

    public function index(): View
    {
        return view('cart.index', [
            'title' => 'Giỏ hàng',
            'items' => $this->cart->items(),
            'subtotal' => $this->cart->subtotal(),
            'shippingFee' => $this->cart->shippingFee(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::active()->find($data['product_id']);

        if (! $product) {
            return back()->with('error', 'Sản phẩm không hợp lệ hoặc đã ngừng bán.');
        }

        $this->cart->add($product, (int) ($data['qty'] ?? 1));

        return redirect()->route('cart.index')
            ->with('success', "Đã thêm \"{$product->name}\" vào giỏ hàng.");
    }

    public function update(Request $request): RedirectResponse
    {
        $warnings = [];

        foreach ((array) $request->input('qty', []) as $productId => $qty) {
            $warning = $this->cart->update((int) $productId, (int) $qty);

            if ($warning) {
                $warnings[] = $warning;
            }
        }

        if ($warnings) {
            return redirect()->route('cart.index')->with('error', implode(' ', $warnings));
        }

        return redirect()->route('cart.index')->with('success', 'Đã cập nhật giỏ hàng.');
    }

    public function remove(Request $request): RedirectResponse
    {
        $this->cart->remove($request->integer('product_id'));

        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ.');
    }
}
