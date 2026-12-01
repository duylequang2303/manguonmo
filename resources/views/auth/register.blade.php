@extends('layouts.app')

@section('content')
    <div class="row g-4 justify-content-center">
        <div class="col-12 col-md-7 col-lg-5">
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="section-title h4 mb-1"><i class="bi bi-person-plus text-brand"></i> Đăng ký tài khoản</h2>
                    <p class="text-muted small mb-4">Tạo tài khoản để đặt hàng nhanh hơn và quản lý đơn hàng cá nhân.</p>
                    <form class="form" method="post" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label required" for="name">Họ tên</label>
                            <input class="form-control" id="name" type="text" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required" for="email">Email</label>
                            <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="phone">Số điện thoại</label>
                                <input class="form-control" id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="09xxxxxxxx">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="address">Địa chỉ</label>
                                <input class="form-control" id="address" type="text" name="address" value="{{ old('address') }}">
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label required" for="password">Mật khẩu</label>
                                <input class="form-control" id="password" type="password" name="password" required minlength="6">
                                <div class="form-text">Tối thiểu 6 ký tự.</div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label required" for="password_confirm">Xác nhận mật khẩu</label>
                                <input class="form-control" id="password_confirm" type="password" name="password_confirmation" required minlength="6">
                            </div>
                        </div>
                        <button class="btn btn-brand w-100" type="submit">Đăng ký</button>
                    </form>
                    <p class="text-muted mt-3 mb-0">Đã có tài khoản? <a class="fw-semibold" href="{{ route('login') }}">Đăng nhập</a></p>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="auth-side">
                <strong><i class="bi bi-stars"></i> Quyền lợi thành viên</strong>
                <ul>
                    <li><i class="bi bi-check2"></i> Theo dõi trạng thái đơn hàng theo thời gian thực</li>
                    <li><i class="bi bi-check2"></i> Lưu thông tin giao hàng cho lần mua sau</li>
                    <li><i class="bi bi-check2"></i> Hủy đơn đang chờ xử lý chỉ với một cú nhấp</li>
                    <li><i class="bi bi-check2"></i> Nhận ưu đãi miễn phí vận chuyển</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
