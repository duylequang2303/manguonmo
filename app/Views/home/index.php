<section class="hero">
    <h1>Chào mừng đến với ShopOnline</h1>
    <p class="mb-4">Website bán hàng đơn giản gồm: sản phẩm, giỏ hàng, đặt hàng và tài khoản Khách hàng / Quản trị viên.</p>
    <a class="btn btn-light btn-lg" href="<?= BASE_URL ?>/products"><i class="bi bi-bag"></i> Mua sắm ngay</a>
</section>

<div class="toolbar">
    <h2 class="section-title h4 mb-0">Sản phẩm nổi bật</h2>
    <a class="btn btn-outline-brand" href="<?= BASE_URL ?>/products">Xem tất cả <i class="bi bi-arrow-right"></i></a>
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
