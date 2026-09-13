<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->view('admin/orders/index', [
            'title' => 'Don hang',
            'orders' => (new Order())->allWithUser(),
        ], 'layouts/admin');
    }

    public function show(string $id): void
    {
        $this->requireAdmin();
        $orderModel = new Order();
        $order = $orderModel->findWithUser((int) $id);
        if (!$order) {
            Session::flash('error', 'Khong tim thay don hang.');
            $this->redirect('/admin/orders');
        }

        $this->view('admin/orders/show', [
            'title' => 'Don hang #' . $order['id'],
            'order' => $order,
            'items' => $orderModel->itemsOf((int) $id),
        ], 'layouts/admin');
    }

    public function updateStatus(string $id): void
    {
        $this->requireAdmin();
        $status = $_POST['status'] ?? 'pending';
        $allowed = ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            Session::flash('error', 'Trang thai khong hop le.');
            $this->redirect('/admin/orders/' . $id);
        }

        (new Order())->update((int) $id, ['status' => $status]);
        Session::flash('success', 'Da cap nhat trang thai don hang.');
        $this->redirect('/admin/orders/' . $id);
    }
}
