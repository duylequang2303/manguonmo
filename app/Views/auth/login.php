<div class="card auth-box">
    <div class="card-body">
        <h2 class="section-title h4 mb-3"><i class="bi bi-box-arrow-in-right text-brand"></i> Đăng nhập</h2>
        <form class="form" method="post" action="<?= BASE_URL ?>/login">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input class="form-control" type="password" name="password" required>
            </div>
            <button class="btn btn-brand w-100" type="submit">Đăng nhập</button>
        </form>
        <p class="text-muted mt-3 mb-2">Chưa có tài khoản? <a href="<?= BASE_URL ?>/register">Đăng ký ngay</a></p>
        <div class="alert alert-secondary small mb-0">
            <strong>Tài khoản demo</strong><br>
            Quản trị: admin@shop.local / password<br>
            Khách hàng: customer@shop.local / password
        </div>
    </div>
</div>
