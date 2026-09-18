<div class="card panel">
    <div class="card-body p-4">
        <h2 class="section-title h4 mb-3"><?= $category ? 'Sửa loại sản phẩm' : 'Thêm loại sản phẩm' ?></h2>
        <form class="form" method="post" action="<?= BASE_URL ?>/admin/categories<?= $category ? '/update/' . (int) $category['id'] : '' ?>">
            <div class="mb-3">
                <label class="form-label">Tên loại</label>
                <input class="form-control" type="text" name="name" value="<?= htmlspecialchars($category['name'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select class="form-select" name="status">
                    <option value="1" <?= ((int) ($category['status'] ?? 1) === 1) ? 'selected' : '' ?>>Hiển thị</option>
                    <option value="0" <?= ((int) ($category['status'] ?? 1) === 0) ? 'selected' : '' ?>>Ẩn</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-brand" type="submit"><i class="bi bi-save"></i> Lưu</button>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/admin/categories">Hủy</a>
            </div>
        </form>
    </div>
</div>
