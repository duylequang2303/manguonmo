<?php
$statusLabels = [
    'pending' => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
];
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/orders">Đơn hàng của tôi</a></li>
        <li class="breadcrumb-item active" aria-current="page">Đơn #<?= (int) $order['id'] ?></li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2 class="section-title h4 mb-0">Đơn hàng #<?= (int) $order['id'] ?></h2>
    <span class="status status-<?= htmlspecialchars($order['status']) ?>"><?= htmlspecialchars($statusLabels[$order['status']] ?? $order['status']) ?></span>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-4"><span class="text-muted d-block small">Người nhận</span><strong><?= htmlspecialchars($order['customer_name']) ?></strong></div>
            <div class="col-12 col-md-4"><span class="text-muted d-block small">Điện thoại</span><strong><?= htmlspecialchars($order['phone']) ?></strong></div>
            <div class="col-12 col-md-4"><span class="text-muted d-block small">Địa chỉ</span><strong><?= htmlspecialchars($order['address']) ?></strong></div>
        </div>
    </div>
</div>

<div class="table-wrap">
    <table class="table align-middle">
        <thead>
        <tr><th>Sản phẩm</th><th>Giá</th><th>SL</th><th>Thành tiền</th></tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td><?= number_format($item['price']) ?> đ</td>
                <td><?= (int) $item['qty'] ?></td>
                <td class="price"><?= number_format($item['subtotal']) ?> đ</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr>
            <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
            <td class="price fs-5"><?= number_format($order['total']) ?> đ</td>
        </tr>
        </tfoot>
    </table>
</div>
