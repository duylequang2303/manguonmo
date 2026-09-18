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
            Session::flash('error', 'Giỏ hàng đang trống.');
            $this->redirect('/cart');
        }

        $this->view('orders/checkout', [
            'title' => 'Thanh toán',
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
            Session::flash('error', 'Giỏ hàng đang trống.');
            $this->redirect('/cart');
        }

        $name = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $note = trim($_POST['note'] ?? '');

        if ($name === '' || $phone === '' || $address === '') {
            Session::flash('error', 'Vui lòng nhập đầy đủ thông tin giao hàng.');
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
        Session::flash('success', 'Đặt hàng thành công. Mã đơn #' . $orderId);
        $this->redirect('/orders');
    }

    public function index(): void
    {
        $this->requireAuth();
        $orders = (new Order())->byUser(Auth::id());
        $this->view('orders/index', [
            'title' => 'Đơn hàng của tôi',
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
            $this->view('errors/404', ['title' => 'Không tìm thấy đơn hàng']);
            return;
        }

        $this->view('orders/show', [
            'title' => 'Đơn hàng #' . $order['id'],
            'order' => $order,
            'items' => $orderModel->itemsOf((int) $id),
        ]);
    }
}
