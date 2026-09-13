<?php if (!isset($content)): ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>404</title>
    <link rel="stylesheet" href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/assets/css/style.css">
</head>
<body>
<div class="container" style="padding:48px 0;">
<?php endif; ?>
    <div class="card" style="padding:32px;text-align:center;">
        <h1>404</h1>
        <p>Trang khong ton tai.</p>
        <a class="btn" href="<?= BASE_URL ?>/">Ve trang chu</a>
    </div>
<?php if (!isset($content)): ?>
</div>
</body>
</html>
<?php endif; ?>
