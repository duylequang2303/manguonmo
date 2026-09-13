<h2>Gio hang</h2>
<?php if (empty($items)): ?>
    <p class="muted">Gio hang dang trong. <a href="<?= BASE_URL ?>/products">Mua sam ngay</a></p>
<?php else: ?>
    <form method="post" action="<?= BASE_URL ?>/cart/update">
        <table class="table">
            <thead>
            <tr>
                <th>San pham</th>
                <th>Gia</th>
                <th>So luong</th>
                <th>Tam tinh</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= number_format($item['price']) ?> d</td>
                    <td><input type="number" name="qty[<?= (int) $item['id'] ?>]" value="<?= (int) $item['qty'] ?>" min="1" style="width:80px;"></td>
                    <td><?= number_format($item['price'] * $item['qty']) ?> d</td>
                    <td>
                        <button class="btn btn-sm btn-danger" form="remove-<?= (int) $item['id'] ?>" type="submit">Xoa</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div class="toolbar">
            <strong>Tong: <?= number_format($total) ?> d</strong>
            <div>
                <button type="submit">Cap nhat</button>
                <a class="btn" href="<?= BASE_URL ?>/checkout">Thanh toan</a>
            </div>
        </div>
    </form>
    <?php foreach ($items as $item): ?>
        <form id="remove-<?= (int) $item['id'] ?>" method="post" action="<?= BASE_URL ?>/cart/remove">
            <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
        </form>
    <?php endforeach; ?>
<?php endif; ?>
