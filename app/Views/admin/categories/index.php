<div class="toolbar">
    <h2 class="section-title h4 mb-0">Quản lý loại sản phẩm</h2>
    <a class="btn btn-brand" href="<?= BASE_URL ?>/admin/categories/create"><i class="bi bi-plus-lg"></i> Thêm loại</a>
</div>

<div class="table-wrap">
    <table class="table align-middle">
        <thead>
        <tr><th>ID</th><th>Tên loại</th><th>Slug</th><th>Trạng thái</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= (int) $category['id'] ?></td>
                <td><strong><?= htmlspecialchars($category['name']) ?></strong></td>
                <td class="text-muted"><?= htmlspecialchars($category['slug']) ?></td>
                <td>
                    <?php if ((int) $category['status'] === 1): ?>
                        <span class="status status-completed">Hiển thị</span>
                    <?php else: ?>
                        <span class="status status-cancelled">Đã ẩn</span>
                    <?php endif; ?>
                </td>
                <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-brand" href="<?= BASE_URL ?>/admin/categories/edit/<?= (int) $category['id'] ?>"><i class="bi bi-pencil"></i> Sửa</a>
                    <form method="post" action="<?= BASE_URL ?>/admin/categories/delete/<?= (int) $category['id'] ?>" data-confirm="Xóa loại sản phẩm này?" class="d-inline">
                        <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i> Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($categories)): ?>
    <div class="empty-state"><i class="bi bi-tags"></i><p class="mt-2 mb-0">Chưa có loại sản phẩm nào.</p></div>
<?php endif; ?>
