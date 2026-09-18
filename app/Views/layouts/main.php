<?php
use App\Core\Auth;
use App\Core\Session;
use App\Models\Cart;
$cartCount = (new Cart())->count();
$success = Session::flash('success');
$error = Session::flash('error');
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$basePath = rtrim(BASE_URL, '/');
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}
$currentPath = '/' . trim($currentPath, '/');
$isActive = static function (string $path) use ($currentPath): string {
    if ($path === '/') {
        return $currentPath === '/' ? 'active' : '';
    }
    return str_starts_with($currentPath, $path) ? 'active' : '';
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Trang chủ') ?> | ShopOnline</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <nav class="navbar navbar-expand-lg container py-0">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>/">
            <i class="bi bi-bag-heart-fill"></i> ShopOnline
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link <?= $isActive('/') ?>" href="<?= BASE_URL ?>/">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link <?= $isActive('/products') ?>" href="<?= BASE_URL ?>/products">Sản phẩm</a></li>
                <li class="nav-item">
                    <a class="nav-link position-relative <?= $isActive('/cart') ?>" href="<?= BASE_URL ?>/cart">
                        <i class="bi bi-cart3"></i> Giỏ hàng
                        <span class="cart-badge"><?= (int) $cartCount ?></span>
                    </a>
                </li>
                <?php if (Auth::check()): ?>
                    <li class="nav-item"><a class="nav-link <?= $isActive('/orders') ?>" href="<?= BASE_URL ?>/orders">Đơn hàng</a></li>
                    <?php if (Auth::isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link <?= $isActive('/admin') ?>" href="<?= BASE_URL ?>/admin"><i class="bi bi-speedometer2"></i> Quản trị</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2 pb-2 pb-lg-0">
                <?php if (Auth::check()): ?>
                    <span class="text-muted small d-none d-lg-inline">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars(Auth::user()['name'] ?? '') ?>
                    </span>
                    <form action="<?= BASE_URL ?>/logout" method="post" class="d-inline">
                        <button class="btn btn-outline-brand btn-sm" type="submit"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-outline-brand btn-sm" href="<?= BASE_URL ?>/login">Đăng nhập</a>
                    <a class="btn btn-brand btn-sm" href="<?= BASE_URL ?>/register">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
<main class="site-main py-4">
    <div class="container">
        <?php if ($success): ?>
            <div class="alert alert-success d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2"><i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </div>
</main>
<footer class="site-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div><span class="footer-brand"><i class="bi bi-bag-heart-fill"></i> ShopOnline</span> - Website bán hàng đơn giản</div>
        <div class="small">Đồ án PHP / XAMPP &copy; <?= date('Y') ?></div>
    </div>
</footer>
<script src="<?= BASE_URL ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
