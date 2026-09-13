<?php
use App\Core\Auth;
use App\Core\Session;
use App\Models\Cart;
$cartCount = (new Cart())->count();
$success = Session::flash('success');
$error = Session::flash('error');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'ShopOnline') ?> | ShopOnline</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= BASE_URL ?>/">ShopOnline</a>
        <nav class="nav">
            <a href="<?= BASE_URL ?>/">Trang chu</a>
            <a href="<?= BASE_URL ?>/products">San pham</a>
            <a href="<?= BASE_URL ?>/cart">Gio hang <span class="badge"><?= $cartCount ?></span></a>
            <?php if (Auth::check()): ?>
                <a href="<?= BASE_URL ?>/orders">Don hang</a>
                <?php if (Auth::isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/admin">Admin</a>
                <?php endif; ?>
                <form action="<?= BASE_URL ?>/logout" method="post" style="display:inline;">
                    <button class="btn btn-sm btn-outline" type="submit">Dang xuat</button>
                </form>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login">Dang nhap</a>
                <a class="btn btn-sm" href="<?= BASE_URL ?>/register">Dang ky</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="site-main">
    <div class="container">
        <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?= $content ?>
    </div>
</main>
<footer class="site-footer">
    <div class="container">Website Ban hang Online - Do an PHP / XAMPP</div>
</footer>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
