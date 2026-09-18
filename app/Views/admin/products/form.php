<div class="card" style="max-width:660px;">
    <div class="card-body p-4">
        <h2 class="section-title h4 mb-3"><?= $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h2>
        <form class="form" method="post" enctype="multipart/form-data" action="<?= BASE_URL ?>/admin/products<?= $product ? '/update/' . (int) $product['id'] : '' ?>">
            <div class="mb-3">
                <label class="form-label">Tên sản phẩm</label>
                <input class="form-control" type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Loại sản phẩm</label>
                <select class="form-select" name="category_id" required>
                    <option value="">-- Chọn loại --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= ((int) ($product['category_id'] ?? 0) === (int) $cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Giá (VNĐ)</label>
                    <input class="form-control" type="number" name="price" min="0" step="1000" value="<?= htmlspecialchars($product['price'] ?? '') ?>" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Số lượng</label>
                    <input class="form-control" type="number" name="quantity" min="0" value="<?= htmlspecialchars($product['quantity'] ?? 0) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Hình ảnh</label>
                <input class="form-control" type="file" name="image" accept="image/*">
            </div>
            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select class="form-select" name="status">
                    <option value="1" <?= ((int) ($product['status'] ?? 1) === 1) ? 'selected' : '' ?>>Hiển thị</option>
                    <option value="0" <?= ((int) ($product['status'] ?? 1) === 0) ? 'selected' : '' ?>>Ẩn</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-brand" type="submit"><i class="bi bi-save"></i> Lưu</button>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/admin/products">Hủy</a>
            </div>
        </form>
    </div>
</div>
