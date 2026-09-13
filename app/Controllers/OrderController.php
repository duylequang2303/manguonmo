<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\Cart;
use App\Models\Order;

class OrderController extends Controller
{
    public function checkout(): void
    {
        $this->requireAuth();
        $cart = new Cart();
        if ($cart->count() === 0) {
            Session::flash('error', 'Gio hang trong.');
            $this->redirect('/cart');
        }

        $this->view('orders/checkout', [
            'title' => 'Thanh toan',
            'items' => $cart->items(),
            'total' => $cart->total(),
            'user' => Auth::user(),
        ]);
    }

    public function place(): void
    {
        $this->requireAuth();
        $cart = new Cart();
        if ($cart->count() === 0) {
            Session::flash('error', 'Gio hang trong.');
            $this->redirect('/cart');
        }

        $name = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $note = trim($_POST['note'] ?? '');

        if ($name === '' || $phone === '' || $address === '') {
            Session::flash('error', 'Vui long nhap day du thong tin giao hang.');
            $this->redirect('/checkout');
        }

        $orderId = (new Order())->createWithItems([
            'user_id' => Auth::id(),
            'customer_name' => $name,
            'phone' => $phone,
            'address' => $address,
            'note' => $note,
            'total' => $cart->total(),
            'status' => 'pending',
        ], $cart->items());

        $cart->clear();
        Session::flash('success', 'Dat hang thanh cong. Ma don #' . $orderId);
        $this->redirect('/orders');
    }

    public function index(): void
    {
        $this->requireAuth();
        $orders = (new Order())->byUser(Auth::id());
        $this->view('orders/index', [
            'title' => 'Don hang cua toi',
            'orders' => $orders,
        ]);
    }

    public function show(string $id): void
    {
        $this->requireAuth();
        $orderModel = new Order();
        $order = $orderModel->find((int) $id);

        if (!$order || ((int) $order['user_id'] !== Auth::id() && !Auth::isAdmin())) {
            http_response_code(404);
            $this->view('errors/404', ['title' => 'Khong tim thay don hang']);
            return;
        }

        $this->view('orders/show', [
            'title' => 'Don hang #' . $order['id'],
            'order' => $order,
            'items' => $orderModel->itemsOf((int) $id),
        ]);
    }
}
