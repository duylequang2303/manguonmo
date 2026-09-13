<h2>Quan ly don hang</h2>
<table class="table">
    <thead>
    <tr><th>Ma</th><th>Khach hang</th><th>Tong</th><th>Trang thai</th><th>Ngay</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $order): ?>
        <tr>
            <td>#<?= (int) $order['id'] ?></td>
            <td><?= htmlspecialchars($order['customer_name']) ?></td>
            <td><?= number_format($order['total']) ?> d</td>
            <td><span class="status status-<?= htmlspecialchars($order['status']) ?>"><?= htmlspecialchars($order['status']) ?></span></td>
            <td><?= htmlspecialchars($order['created_at']) ?></td>
            <td><a href="<?= BASE_URL ?>/admin/orders/<?= (int) $order['id'] ?>">Chi tiet</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
