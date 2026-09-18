<div class="toolbar">
    <h2 class="section-title h4 mb-0">Danh mục sản phẩm</h2>
    <form class="row g-2" method="get" action="<?= BASE_URL ?>/products">
        <div class="col-auto">
            <select class="form-select" name="category">
                <option value="">Tất cả loại</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= ((int) $currentCategory === (int) $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <input class="form-control" type="text" name="q" value="<?= htmlspecialchars($keyword) ?>" placeholder="Tìm sản phẩm...">
        </div>
        <div class="col-auto">
            <button class="btn btn-brand" type="submit"><i class="bi bi-search"></i> Tìm</button>
        </div>
    </form>
</div>

<div class="row g-4">
    <?php foreach ($products as $product): ?>
        <div class="col-12 col-sm-6 col-lg-3">
            <article class="product-card">
                <div class="product-thumb">
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    <?php else: ?>
                        <span><i class="bi bi-image fs-2 d-block mb-1"></i><?= htmlspecialchars($product['name']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <span class="category-chip"><?= htmlspecialchars($product['category_name'] ?? 'Sản phẩm') ?></span>
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="price mb-3"><?= number_format($product['price']) ?> đ</div>
                    <a class="btn btn-brand btn-sm w-100" href="<?= BASE_URL ?>/products/<?= (int) $product['id'] ?>">
                        <i class="bi bi-eye"></i> Xem chi tiết
                    </a>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<?php if (empty($products)): ?>
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <p class="mt-2 mb-0">Không có sản phẩm nào phù hợp.</p>
    </div>
<?php endif; ?>

<?php if (($pagination['last_page'] ?? 1) > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                <?php
                $query = http_build_query(array_filter([
                    'page' => $i,
                    'category' => $currentCategory ?: null,
                    'q' => $keyword !== '' ? $keyword : null,
                ]));
                ?>
                <li class="page-item <?= $i === (int) $pagination['page'] ? 'active' : '' ?>">
                    <?php if ($i === (int) $pagination['page']): ?>
                        <span class="page-link"><?= $i ?></span>
                    <?php else: ?>
                        <a class="page-link" href="<?= BASE_URL ?>/products?<?= $query ?>"><?= $i ?></a>
                    <?php endif; ?>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
