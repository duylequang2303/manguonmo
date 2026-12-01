@php($pendingOrders = \App\Models\Order::where('status', \App\Models\Order::STATUS_PENDING)->count())
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Quản trị' }} | Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}?v={{ filemtime(public_path('assets/css/fonts.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div class="brand">@include('partials.logo', ['light' => true])<span class="brand-tag">Admin</span></div>
        <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2"></i> Tổng quan</a>
        <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="bi bi-collection"></i> Loại sản phẩm</a>
        <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i> Sản phẩm</a>
        <a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-receipt-cutoff"></i> Đơn hàng
            @if ($pendingOrders > 0)
                <span class="badge-count">{{ $pendingOrders }}</span>
            @endif
        </a>
        <a href="{{ route('home') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Xem cửa hàng</a>
    </aside>
    <div>
        <header class="admin-header">
            <div class="admin-header-inner">
                <strong class="section-title mb-0">{{ $title ?? 'Quản trị' }}</strong>
                <div class="d-flex align-items-center gap-3">
                    <span class="user-pill d-none d-md-inline-flex"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="post" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
                    </form>
                </div>
            </div>
        </header>
        <div class="admin-content">
            @if (session('success'))
                <div class="alert alert-success d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger d-flex align-items-center gap-2"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center gap-2"><i class="bi bi-exclamation-triangle-fill"></i> {{ $errors->first() }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
</body>
</html>
