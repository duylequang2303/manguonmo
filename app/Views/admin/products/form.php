<div class="card" style="max-width:640px;padding:24px;">
    <h2><?= $product ? 'Sua san pham' : 'Them san pham' ?></h2>
    <form class="form" method="post" enctype="multipart/form-data" action="<?= BASE_URL ?>/admin/products<?= $product ? '/update/' . (int) $product['id'] : '' ?>">
        <label>Ten san pham</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" required>
        <label>Loai san pham</label>
        <select name="category_id" required>
            <option value="">-- Chon loai --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= ((int) ($product['category_id'] ?? 0) === (int) $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label>Gia</label>
        <input type="number" name="price" min="0" step="1000" value="<?= htmlspecialchars($product['price'] ?? '') ?>" required>
        <label>So luong</label>
        <input type="number" name="quantity" min="0" value="<?= htmlspecialchars($product['quantity'] ?? 0) ?>">
        <label>Mo ta</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        <label>Hinh anh</label>
        <input type="file" name="image" accept="image/*">
        <label>Trang thai</label>
        <select name="status">
            <option value="1" <?= ((int) ($product['status'] ?? 1) === 1) ? 'selected' : '' ?>>Hien</option>
            <option value="0" <?= ((int) ($product['status'] ?? 1) === 0) ? 'selected' : '' ?>>An</option>
        </select>
        <button type="submit">Luu</button>
    </form>
</div>
