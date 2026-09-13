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
            'title' => 'Gio hang',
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
            Session::flash('error', 'San pham khong hop le.');
            $this->redirect('/products');
        }

        (new Cart())->add($product, $qty);
        Session::flash('success', 'Da them vao gio hang.');
        $this->redirect('/cart');
    }

    public function update(): void
    {
        $qtys = $_POST['qty'] ?? [];
        $cart = new Cart();
        foreach ($qtys as $id => $qty) {
            $cart->update((int) $id, (int) $qty);
        }
        Session::flash('success', 'Da cap nhat gio hang.');
        $this->redirect('/cart');
    }

    public function remove(): void
    {
        $id = (int) ($_POST['product_id'] ?? 0);
        (new Cart())->remove($id);
        Session::flash('success', 'Da xoa san pham khoi gio.');
        $this->redirect('/cart');
    }
}
