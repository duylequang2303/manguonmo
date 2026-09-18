<?php
use App\Core\Auth;
use App\Core\Session;
$success = Session::flash('success');
$error = Session::flash('error');
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$basePath = rtrim(BASE_URL, '/');
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}
$currentPath = '/' . trim($currentPath, '/');
$isActive = static function (string $path) use ($currentPath): string {
    if ($path === '/admin') {
        return $currentPath === '/admin' ? 'active' : '';
    }
    return str_starts_with($currentPath, $path) ? 'active' : '';
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Quản trị') ?> | Admin</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div class="brand"><i class="bi bi-shop-window"></i> Admin Shop</div>
        <a class="<?= $isActive('/admin') ?>" href="<?= BASE_URL ?>/admin"><i class="bi bi-speedometer2"></i> Tổng quan</a>
        <a class="<?= $isActive('/admin/categories') ?>" href="<?= BASE_URL ?>/admin/categories"><i class="bi bi-tags"></i> Loại sản phẩm</a>
        <a class="<?= $isActive('/admin/products') ?>" href="<?= BASE_URL ?>/admin/products"><i class="bi bi-box-seam"></i> Sản phẩm</a>
        <a class="<?= $isActive('/admin/orders') ?>" href="<?= BASE_URL ?>/admin/orders"><i class="bi bi-receipt"></i> Đơn hàng</a>
        <a href="<?= BASE_URL ?>/" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Xem cửa hàng</a>
    </aside>
    <div>
        <header class="admin-header">
            <div class="admin-header-inner">
                <strong class="section-title mb-0"><?= htmlspecialchars($title ?? 'Quản trị') ?></strong>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted small"><i class="bi bi-person-circle"></i> <?= htmlspecialchars(Auth::user()['name'] ?? 'Admin') ?></span>
                    <form action="<?= BASE_URL ?>/logout" method="post" class="d-inline">
                        <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
                    </form>
                </div>
            </div>
        </header>
        <div class="admin-content">
            <?php if ($success): ?>
                <div class="alert alert-success d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2"><i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </div>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
