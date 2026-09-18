<div class="card auth-box">
    <div class="card-body">
        <h2 class="section-title h4 mb-3"><i class="bi bi-person-plus text-brand"></i> Đăng ký tài khoản</h2>
        <form class="form" method="post" action="<?= BASE_URL ?>/register">
            <div class="mb-3">
                <label class="form-label">Họ tên</label>
                <input class="form-control" type="text" name="name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input class="form-control" type="text" name="phone">
            </div>
            <div class="mb-3">
                <label class="form-label">Địa chỉ</label>
                <input class="form-control" type="text" name="address">
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input class="form-control" type="password" name="password" required minlength="6">
            </div>
            <div class="mb-3">
                <label class="form-label">Xác nhận mật khẩu</label>
                <input class="form-control" type="password" name="password_confirm" required minlength="6">
            </div>
            <button class="btn btn-brand w-100" type="submit">Đăng ký</button>
        </form>
        <p class="text-muted mt-3 mb-0">Đã có tài khoản? <a href="<?= BASE_URL ?>/login">Đăng nhập</a></p>
    </div>
</div>
