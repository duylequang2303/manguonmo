<div class="card panel">
    <h2><?= $category ? 'Sua loai san pham' : 'Them loai san pham' ?></h2>
    <form class="form" method="post" action="<?= BASE_URL ?>/admin/categories<?= $category ? '/update/' . (int) $category['id'] : '' ?>">
        <label>Ten loai</label>
        <input type="text" name="name" value="<?= htmlspecialchars($category['name'] ?? '') ?>" required>
        <label>Trang thai</label>
        <select name="status">
            <option value="1" <?= ((int) ($category['status'] ?? 1) === 1) ? 'selected' : '' ?>>Hien</option>
            <option value="0" <?= ((int) ($category['status'] ?? 1) === 0) ? 'selected' : '' ?>>An</option>
        </select>
        <button type="submit">Luu</button>
    </form>
</div>
