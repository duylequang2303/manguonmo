<h2>Thanh toan</h2>
<div class="grid grid-2">
    <div class="card">
        <div class="card-body">
            <h3>Thong tin giao hang</h3>
            <form class="form" method="post" action="<?= BASE_URL ?>/checkout">
                <label>Ho ten</label>
                <input type="text" name="customer_name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                <label>So dien thoai</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                <label>Dia chi</label>
                <input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>" required>
                <label>Ghi chu</label>
                <textarea name="note" rows="3"></textarea>
                <button type="submit">Dat hang</button>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h3>Don hang</h3>
            <?php foreach ($items as $item): ?>
                <p><?= htmlspecialchars($item['name']) ?> x <?= (int) $item['qty'] ?> - <?= number_format($item['price'] * $item['qty']) ?> d</p>
            <?php endforeach; ?>
            <strong>Tong: <?= number_format($total) ?> d</strong>
        </div>
    </div>
</div>
