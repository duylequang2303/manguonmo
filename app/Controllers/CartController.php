<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function index(): void
    {
        $cart = new Cart();
        $this->view('cart/index', [
            'title' => 'Giỏ hàng',
            'items' => $cart->items(),
            'total' => $cart->total(),
        ]);
    }

    public function add(): void
    {
        $id = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['qty'] ?? 1));
        $product = (new Product())->find($id);

        if (!$product || (int) $product['status'] !== 1) {
            Session::flash('error', 'Sản phẩm không hợp lệ.');
            $this->redirect('/products');
        }

        (new Cart())->add($product, $qty);
        Session::flash('success', 'Đã thêm vào giỏ hàng.');
        $this->redirect('/cart');
    }

    public function update(): void
    {
        $qtys = $_POST['qty'] ?? [];
        $cart = new Cart();
        foreach ($qtys as $id => $qty) {
            $cart->update((int) $id, (int) $qty);
        }
        Session::flash('success', 'Đã cập nhật giỏ hàng.');
        $this->redirect('/cart');
    }

    public function remove(): void
    {
        $id = (int) ($_POST['product_id'] ?? 0);
        (new Cart())->remove($id);
        Session::flash('success', 'Đã xóa sản phẩm khỏi giỏ.');
        $this->redirect('/cart');
    }
}
