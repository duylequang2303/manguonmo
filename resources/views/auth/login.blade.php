@extends('layouts.app')

@section('content')
    <div class="card auth-box">
        <div class="card-body">
            <h2 class="section-title h4 mb-1"><i class="bi bi-box-arrow-in-right text-brand"></i> Đăng nhập</h2>
            <p class="text-muted small mb-4">Đăng nhập để đặt hàng và theo dõi đơn hàng của bạn.</p>
            <form class="form" method="post" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label required" for="email">Email</label>
                    <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label required" for="password">Mật khẩu</label>
                    <input class="form-control" id="password" type="password" name="password" required>
                </div>
                <button class="btn btn-brand w-100" type="submit">Đăng nhập</button>
            </form>
            <p class="text-muted mt-3 mb-3">Chưa có tài khoản? <a class="fw-semibold" href="{{ route('register') }}">Đăng ký ngay</a></p>
            <div class="alert alert-info small mb-0">
                <strong>Tài khoản demo</strong><br>
                Quản trị: admin@shop.local / password<br>
                Khách hàng: customer@shop.local / password
            </div>
        </div>
    </div>
@endsection
