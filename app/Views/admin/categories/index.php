<div class="toolbar">
    <h2>Loai san pham</h2>
    <a class="btn" href="<?= BASE_URL ?>/admin/categories/create">Them loai</a>
</div>
<table class="table">
    <thead>
    <tr><th>ID</th><th>Ten</th><th>Slug</th><th>Trang thai</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($categories as $category): ?>
        <tr>
            <td><?= (int) $category['id'] ?></td>
            <td><?= htmlspecialchars($category['name']) ?></td>
            <td><?= htmlspecialchars($category['slug']) ?></td>
            <td><?= ((int) $category['status'] === 1) ? 'Hien' : 'An' ?></td>
            <td>
                <a class="btn btn-sm btn-outline" href="<?= BASE_URL ?>/admin/categories/edit/<?= (int) $category['id'] ?>">Sua</a>
                <form method="post" action="<?= BASE_URL ?>/admin/categories/delete/<?= (int) $category['id'] ?>" data-confirm="Xoa loai san pham nay?" style="display:inline;">
                    <button class="btn btn-sm btn-danger" type="submit">Xoa</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
