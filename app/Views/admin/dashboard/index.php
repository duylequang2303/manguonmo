<div class="stats mb-4">
    <div class="card stat-card">
        <div class="icon"><i class="bi bi-box-seam"></i></div>
        <div><b><?= (int) $stats['products'] ?></b><span>Sản phẩm</span></div>
    </div>
    <div class="card stat-card">
        <div class="icon" style="background:#fef3c7;color:#b45309;"><i class="bi bi-tags"></i></div>
        <div><b><?= (int) $stats['categories'] ?></b><span>Loại sản phẩm</span></div>
    </div>
    <div class="card stat-card">
        <div class="icon" style="background:#dbeafe;color:#1d4ed8;"><i class="bi bi-receipt"></i></div>
        <div><b><?= (int) $stats['orders'] ?></b><span>Đơn hàng</span></div>
    </div>
    <div class="card stat-card">
        <div class="icon" style="background:#dcfce7;color:#166534;"><i class="bi bi-people"></i></div>
        <div><b><?= (int) $stats['users'] ?></b><span>Người dùng</span></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h3 class="h5 mb-2">Xin chào, <?= htmlspecialchars(\App\Core\Auth::user()['name'] ?? 'Quản trị viên') ?>!</h3>
        <p class="text-muted mb-0">Đây là trang tổng quan quản trị. Bạn có thể quản lý loại sản phẩm, sản phẩm và đơn hàng của cửa hàng.</p>
    </div>
</div>
