<h2 class="section-title h4 mb-3"><i class="bi bi-cart3 text-brand"></i> Giỏ hàng của bạn</h2>
<?php if (empty($items)): ?>
    <div class="empty-state card">
        <i class="bi bi-cart-x"></i>
        <p class="mt-2 mb-3">Giỏ hàng đang trống.</p>
        <a class="btn btn-brand" href="<?= BASE_URL ?>/products"><i class="bi bi-bag"></i> Mua sắm ngay</a>
    </div>
<?php else: ?>
    <form method="post" action="<?= BASE_URL ?>/cart/update">
        <div class="table-wrap">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tạm tính</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                        <td><?= number_format($item['price']) ?> đ</td>
                        <td><input class="form-control form-control-sm" type="number" name="qty[<?= (int) $item['id'] ?>]" value="<?= (int) $item['qty'] ?>" min="1" style="width:90px;"></td>
                        <td class="price"><?= number_format($item['price'] * $item['qty']) ?> đ</td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger" form="remove-<?= (int) $item['id'] ?>" type="submit">
                                <i class="bi bi-trash"></i> Xóa
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                    <td class="price fs-5"><?= number_format($total) ?> đ</td>
                    <td></td>
                </tr>
                </tfoot>
            </table>
        </div>
        <div class="toolbar mt-3">
            <a class="btn btn-outline-brand" href="<?= BASE_URL ?>/products"><i class="bi bi-arrow-left"></i> Tiếp tục mua</a>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-brand" type="submit"><i class="bi bi-arrow-repeat"></i> Cập nhật</button>
                <a class="btn btn-brand" href="<?= BASE_URL ?>/checkout"><i class="bi bi-credit-card"></i> Thanh toán</a>
            </div>
        </div>
    </form>
    <?php foreach ($items as $item): ?>
        <form id="remove-<?= (int) $item['id'] ?>" method="post" action="<?= BASE_URL ?>/cart/remove">
            <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
        </form>
    <?php endforeach; ?>
<?php endif; ?>
