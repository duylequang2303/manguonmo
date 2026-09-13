<div class="card auth-box">
    <h2>Dang nhap</h2>
    <form class="form" method="post" action="<?= BASE_URL ?>/login">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Mat khau</label>
        <input type="password" name="password" required>
        <button type="submit">Dang nhap</button>
    </form>
    <p class="muted">Chua co tai khoan? <a href="<?= BASE_URL ?>/register">Dang ky</a></p>
    <p class="muted">Admin: admin@shop.local / password<br>Customer: customer@shop.local / password</p>
</div>
