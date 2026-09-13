<section class="hero">
    <h1>ShopOnline</h1>
    <p>Website ban hang don gian: san pham, gio hang, don hang, tai khoan Customer / Admin.</p>
</section>

<div class="toolbar">
    <h2>San pham noi bat</h2>
    <a class="btn btn-outline" href="<?= BASE_URL ?>/products">Xem tat ca</a>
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
                <p>
                    <a class="btn btn-sm" href="<?= BASE_URL ?>/products/<?= (int) $product['id'] ?>">Chi tiet</a>
                </p>
            </div>
        </article>
    <?php endforeach; ?>
</div>
