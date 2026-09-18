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
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/admin/orders">Quản lý đơn hàng</a></li>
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
            <div class="col-12 col-md-6"><span class="text-muted d-block small">Khách hàng</span><strong><?= htmlspecialchars($order['customer_name']) ?></strong> (<?= htmlspecialchars($order['customer_email'] ?? '') ?>)</div>
            <div class="col-12 col-md-6"><span class="text-muted d-block small">Điện thoại</span><strong><?= htmlspecialchars($order['phone']) ?></strong></div>
            <div class="col-12 col-md-6"><span class="text-muted d-block small">Địa chỉ</span><strong><?= htmlspecialchars($order['address']) ?></strong></div>
            <div class="col-12 col-md-6"><span class="text-muted d-block small">Ghi chú</span><strong><?= htmlspecialchars($order['note'] ?: '—') ?></strong></div>
        </div>
    </div>
</div>

<div class="table-wrap mb-4">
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

<div class="card" style="max-width:340px;">
    <div class="card-body">
        <h3 class="h6 mb-3">Cập nhật trạng thái</h3>
        <form class="form" method="post" action="<?= BASE_URL ?>/admin/orders/<?= (int) $order['id'] ?>/status">
            <div class="mb-3">
                <select class="form-select" name="status">
                    <?php foreach ($statusLabels as $st => $label): ?>
                        <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-brand" type="submit"><i class="bi bi-save"></i> Lưu trạng thái</button>
        </form>
    </div>
</div>
