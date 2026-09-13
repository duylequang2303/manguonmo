<h2>Don hang #<?= (int) $order['id'] ?></h2>
<p>Khach: <?= htmlspecialchars($order['customer_name']) ?> (<?= htmlspecialchars($order['customer_email'] ?? '') ?>)</p>
<p>Dien thoai: <?= htmlspecialchars($order['phone']) ?></p>
<p>Dia chi: <?= htmlspecialchars($order['address']) ?></p>
<p>Ghi chu: <?= htmlspecialchars($order['note'] ?? '') ?></p>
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
<form class="form" method="post" action="<?= BASE_URL ?>/admin/orders/<?= (int) $order['id'] ?>/status" style="max-width:280px;">
    <label>Cap nhat trang thai</label>
    <select name="status">
        <?php foreach (['pending', 'confirmed', 'shipping', 'completed', 'cancelled'] as $st): ?>
            <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Luu trang thai</button>
</form>
