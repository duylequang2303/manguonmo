<h2>Don hang cua toi</h2>
<table class="table">
    <thead>
    <tr>
        <th>Ma</th>
        <th>Ngay</th>
        <th>Tong</th>
        <th>Trang thai</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $order): ?>
        <tr>
            <td>#<?= (int) $order['id'] ?></td>
            <td><?= htmlspecialchars($order['created_at']) ?></td>
            <td><?= number_format($order['total']) ?> d</td>
            <td><span class="status status-<?= htmlspecialchars($order['status']) ?>"><?= htmlspecialchars($order['status']) ?></span></td>
            <td><a href="<?= BASE_URL ?>/orders/<?= (int) $order['id'] ?>">Chi tiet</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php if (empty($orders)): ?>
    <p class="muted">Ban chua co don hang nao.</p>
<?php endif; ?>
