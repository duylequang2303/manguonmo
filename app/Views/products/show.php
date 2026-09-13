<article class="card">
    <div class="card-body grid grid-2">
        <div class="product-thumb" style="height:280px;">
            <?php if (!empty($product['image'])): ?>
                <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($product['image']) ?>" alt="" style="height:280px;object-fit:cover;">
            <?php else: ?>
                <?= htmlspecialchars($product['name']) ?>
            <?php endif; ?>
        </div>
        <div>
            <div class="muted"><?= htmlspecialchars($product['category_name'] ?? '') ?></div>
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <p><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>
            <div class="price"><?= number_format($product['price']) ?> d</div>
            <p class="muted">Ton kho: <?= (int) $product['quantity'] ?></p>
            <form class="form" method="post" action="<?= BASE_URL ?>/cart/add" style="max-width:240px;">
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <label>So luong</label>
                <input type="number" name="qty" value="1" min="1">
                <button type="submit">Them vao gio</button>
            </form>
        </div>
    </div>
</article>
