<div class="toolbar">
    <h2 class="section-title h4 mb-0">Quản lý sản phẩm</h2>
    <a class="btn btn-brand" href="<?= BASE_URL ?>/admin/products/create"><i class="bi bi-plus-lg"></i> Thêm sản phẩm</a>
</div>

<div class="table-wrap">
    <table class="table align-middle">
        <thead>
        <tr><th>ID</th><th>Tên</th><th>Loại</th><th>Giá</th><th>SL</th><th>Trạng thái</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= (int) $product['id'] ?></td>
                <td><strong><?= htmlspecialchars($product['name']) ?></strong></td>
                <td><?= htmlspecialchars($product['category_name'] ?? '') ?></td>
                <td class="price"><?= number_format($product['price']) ?> đ</td>
                <td><?= (int) $product['quantity'] ?></td>
                <td>
                    <?php if ((int) $product['status'] === 1): ?>
                        <span class="status status-completed">Hiển thị</span>
                    <?php else: ?>
                        <span class="status status-cancelled">Đã ẩn</span>
                    <?php endif; ?>
                </td>
                <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-brand" href="<?= BASE_URL ?>/admin/products/edit/<?= (int) $product['id'] ?>"><i class="bi bi-pencil"></i> Sửa</a>
                    <form method="post" action="<?= BASE_URL ?>/admin/products/delete/<?= (int) $product['id'] ?>" data-confirm="Xóa sản phẩm này?" class="d-inline">
                        <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i> Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($products)): ?>
    <div class="empty-state"><i class="bi bi-box"></i><p class="mt-2 mb-0">Chưa có sản phẩm nào.</p></div>
<?php endif; ?>
