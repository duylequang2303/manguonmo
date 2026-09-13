<div class="toolbar">
    <h2>Danh muc san pham</h2>
    <form class="search" method="get" action="<?= BASE_URL ?>/products">
        <select name="category">
            <option value="">Tat ca loai</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= ((int) $currentCategory === (int) $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="q" value="<?= htmlspecialchars($keyword) ?>" placeholder="Tim san pham...">
        <button type="submit">Tim</button>
    </form>
</div>

<div class="grid grid-4">
    <?php foreach ($products as $product): ?>
        <article class="card">
            <div class="product-thumb">
                <?php if (!empty($product['image'])): ?>
                    <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($product['image']) ?>" alt="">
                <?php else: ?>
                    <?= htmlspecialchars($product['name']) ?>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="muted"><?= htmlspecialchars($product['category_name'] ?? '') ?></div>
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <div class="price"><?= number_format($product['price']) ?> d</div>
                <a class="btn btn-sm" href="<?= BASE_URL ?>/products/<?= (int) $product['id'] ?>">Chi tiet</a>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php if (empty($products)): ?>
    <p class="muted">Khong co san pham nao.</p>
<?php endif; ?>

<?php if (($pagination['last_page'] ?? 1) > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
            <?php
            $query = http_build_query(array_filter([
                'page' => $i,
                'category' => $currentCategory ?: null,
                'q' => $keyword !== '' ? $keyword : null,
            ]));
            ?>
            <?php if ($i === (int) $pagination['page']): ?>
                <span><?= $i ?></span>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/products?<?= $query ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
<?php endif; ?>
