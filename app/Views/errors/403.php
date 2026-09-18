<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 | ShopOnline</title>
    <link rel="stylesheet" href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/assets/css/style.css">
</head>
<body>
<div class="container py-5">
    <div class="card text-center">
        <div class="card-body p-5">
            <div class="display-1 fw-bold text-danger">403</div>
            <h1 class="h4 mb-2">Không có quyền truy cập</h1>
            <p class="text-muted">Bạn không có quyền truy cập trang này.</p>
            <a class="btn btn-brand" href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/"><i class="bi bi-house"></i> Về trang chủ</a>
        </div>
    </div>
</div>
</body>
</html>
