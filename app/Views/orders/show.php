<h2>Don hang #<?= (int) $order['id'] ?></h2>
<p>Nguoi nhan: <?= htmlspecialchars($order['customer_name']) ?></p>
<p>Dien thoai: <?= htmlspecialchars($order['phone']) ?></p>
<p>Dia chi: <?= htmlspecialchars($order['address']) ?></p>
<p>Trang thai: <span class="status status-<?= htmlspecialchars($order['status']) ?>"><?= htmlspecialchars($order['status']) ?></span></p>
<table class="table">
    <thead>
    <tr><th>San pham</th><th>Gia</th><th>SL</th><th>Subtotal</th></tr>
    </thead>
    <tbody>
    <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['product_name']) ?></td>
            <td><?= number_format($item['price']) ?> d</td>
            <td><?= (int) $item['qty'] ?></td>
            <td><?= number_format($item['subtotal']) ?> d</td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p><strong>Tong: <?= number_format($order['total']) ?> d</strong></p>
