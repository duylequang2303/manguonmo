<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/products">Sản phẩm</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
    </ol>
</nav>

<article class="card">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-12 col-md-5">
                <div class="product-thumb lg">
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    <?php else: ?>
                        <span><i class="bi bi-image fs-1 d-block mb-2"></i><?= htmlspecialchars($product['name']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-12 col-md-7">
                <span class="category-chip"><?= htmlspecialchars($product['category_name'] ?? 'Sản phẩm') ?></span>
                <h1 class="section-title h3 mt-2"><?= htmlspecialchars($product['name']) ?></h1>
                <p class="text-muted"><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>
                <div class="price fs-3 mb-2"><?= number_format($product['price']) ?> đ</div>
                <p class="text-muted">
                    <i class="bi bi-box-seam"></i> Tồn kho: <strong><?= (int) $product['quantity'] ?></strong> sản phẩm
                </p>
                <form class="row g-2 align-items-end" method="post" action="<?= BASE_URL ?>/cart/add">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <div class="col-auto">
                        <label class="form-label" for="qty">Số lượng</label>
                        <input class="form-control" id="qty" type="number" name="qty" value="1" min="1" style="width:110px;">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-brand" type="submit"><i class="bi bi-cart-plus"></i> Thêm vào giỏ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</article>
