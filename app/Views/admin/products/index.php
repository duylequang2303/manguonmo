<div class="toolbar">
    <h2>San pham</h2>
    <a class="btn" href="<?= BASE_URL ?>/admin/products/create">Them san pham</a>
</div>
<table class="table">
    <thead>
    <tr><th>ID</th><th>Ten</th><th>Loai</th><th>Gia</th><th>SL</th><th>Trang thai</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($products as $product): ?>
        <tr>
            <td><?= (int) $product['id'] ?></td>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td><?= htmlspecialchars($product['category_name'] ?? '') ?></td>
            <td><?= number_format($product['price']) ?> d</td>
            <td><?= (int) $product['quantity'] ?></td>
            <td><?= ((int) $product['status'] === 1) ? 'Hien' : 'An' ?></td>
            <td>
                <a class="btn btn-sm btn-outline" href="<?= BASE_URL ?>/admin/products/edit/<?= (int) $product['id'] ?>">Sua</a>
                <form method="post" action="<?= BASE_URL ?>/admin/products/delete/<?= (int) $product['id'] ?>" data-confirm="Xoa san pham nay?" style="display:inline;">
                    <button class="btn btn-sm btn-danger" type="submit">Xoa</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
