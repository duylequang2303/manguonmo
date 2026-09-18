<h2 class="section-title h4 mb-3"><i class="bi bi-credit-card text-brand"></i> Thanh toán</h2>
<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-body">
                <h3 class="h5 mb-3">Thông tin giao hàng</h3>
                <form class="form" method="post" action="<?= BASE_URL ?>/checkout">
                    <div class="mb-3">
                        <label class="form-label">Họ tên</label>
                        <input class="form-control" type="text" name="customer_name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input class="form-control" type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <input class="form-control" type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" name="note" rows="3" placeholder="Ví dụ: giao giờ hành chính..."></textarea>
                    </div>
                    <button class="btn btn-brand" type="submit"><i class="bi bi-check2-circle"></i> Đặt hàng</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-body">
                <h3 class="h5 mb-3">Đơn hàng của bạn</h3>
                <ul class="list-group list-group-flush">
                    <?php foreach ($items as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><?= htmlspecialchars($item['name']) ?> <span class="text-muted">x<?= (int) $item['qty'] ?></span></span>
                            <strong><?= number_format($item['price'] * $item['qty']) ?> đ</strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <span class="fw-semibold">Tổng cộng</span>
                    <span class="price fs-4"><?= number_format($total) ?> đ</span>
                </div>
            </div>
        </div>
    </div>
</div>
