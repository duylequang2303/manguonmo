<div class="card auth-box">
    <h2>Dang ky tai khoan</h2>
    <form class="form" method="post" action="<?= BASE_URL ?>/register">
        <label>Ho ten</label>
        <input type="text" name="name" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>So dien thoai</label>
        <input type="text" name="phone">
        <label>Dia chi</label>
        <input type="text" name="address">
        <label>Mat khau</label>
        <input type="password" name="password" required minlength="6">
        <label>Xac nhan mat khau</label>
        <input type="password" name="password_confirm" required minlength="6">
        <button type="submit">Dang ky</button>
    </form>
</div>
