<?php
use App\Core\Auth;
use App\Core\Session;
$success = Session::flash('success');
$error = Session::flash('error');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Admin') ?> | Admin</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div class="logo" style="color:#fff;margin-bottom:18px;">Admin Shop</div>
        <a href="<?= BASE_URL ?>/admin">Dashboard</a>
        <a href="<?= BASE_URL ?>/admin/categories">Loai san pham</a>
        <a href="<?= BASE_URL ?>/admin/products">San pham</a>
        <a href="<?= BASE_URL ?>/admin/orders">Don hang</a>
        <a href="<?= BASE_URL ?>/">Ve cua hang</a>
    </aside>
    <div>
        <header class="admin-header">
            <div class="admin-header-inner" style="padding:0 24px;">
                <strong><?= htmlspecialchars($title ?? 'Quan tri') ?></strong>
                <div><?= htmlspecialchars(Auth::user()['name'] ?? 'Admin') ?></div>
            </div>
        </header>
        <div class="admin-content">
            <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <?= $content ?>
        </div>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
