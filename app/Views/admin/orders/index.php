<?php
$statusLabels = [
    'pending' => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
];
?>
<h2 class="section-title h4 mb-3"><i class="bi bi-receipt text-brand"></i> Quản lý đơn hàng</h2>

<div class="table-wrap">
    <table class="table align-middle">
        <thead>
        <tr><th>Mã</th><th>Khách hàng</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày đặt</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><strong>#<?= (int) $order['id'] ?></strong></td>
                <td><?= htmlspecialchars($order['customer_name']) ?></td>
                <td class="price"><?= number_format($order['total']) ?> đ</td>
                <td><span class="status status-<?= htmlspecialchars($order['status']) ?>"><?= htmlspecialchars($statusLabels[$order['status']] ?? $order['status']) ?></span></td>
                <td><?= htmlspecialchars($order['created_at']) ?></td>
                <td><a class="btn btn-sm btn-outline-brand" href="<?= BASE_URL ?>/admin/orders/<?= (int) $order['id'] ?>">Chi tiết</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($orders)): ?>
    <div class="empty-state"><i class="bi bi-receipt-cutoff"></i><p class="mt-2 mb-0">Chưa có đơn hàng nào.</p></div>
<?php endif; ?>
