<?php
$statusLabels = [
    'pending' => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
];
?>
<h2 class="section-title h4 mb-3"><i class="bi bi-receipt text-brand"></i> Đơn hàng của tôi</h2>

<?php if (empty($orders)): ?>
    <div class="empty-state card">
        <i class="bi bi-receipt-cutoff"></i>
        <p class="mt-2 mb-3">Bạn chưa có đơn hàng nào.</p>
        <a class="btn btn-brand" href="<?= BASE_URL ?>/products"><i class="bi bi-bag"></i> Mua sắm ngay</a>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="table align-middle">
            <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong>#<?= (int) $order['id'] ?></strong></td>
                    <td><?= htmlspecialchars($order['created_at']) ?></td>
                    <td class="price"><?= number_format($order['total']) ?> đ</td>
                    <td><span class="status status-<?= htmlspecialchars($order['status']) ?>"><?= htmlspecialchars($statusLabels[$order['status']] ?? $order['status']) ?></span></td>
                    <td><a class="btn btn-sm btn-outline-brand" href="<?= BASE_URL ?>/orders/<?= (int) $order['id'] ?>">Chi tiết</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
