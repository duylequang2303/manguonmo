@php($cartCount = app(\App\Services\Cart::class)->count())
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Trang chủ' }} | ShopOnline</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}?v={{ filemtime(public_path('assets/css/fonts.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
</head>
<body>
<header class="site-header">
    <nav class="navbar navbar-expand-lg container py-2">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}" aria-label="ShopOnline - về trang chủ">
            @include('partials.logo')
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Sản phẩm</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Đơn hàng của tôi</a></li>
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Quản trị</a></li>
                    @endif
                @endauth
            </ul>

            <form class="header-search me-lg-3 mb-2 mb-lg-0" method="get" action="{{ route('products.index') }}">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input class="form-control" type="search" name="q" value="{{ request()->routeIs('products.index') ? request('q') : '' }}" placeholder="Tìm sản phẩm..." aria-label="Tìm sản phẩm">
                <button class="visually-hidden" type="submit">Tìm</button>
            </form>

            <div class="d-flex align-items-center gap-2 pb-2 pb-lg-0">
                <a class="btn btn-outline-brand btn-sm position-relative" href="{{ route('cart.index') }}">
                    <i class="bi bi-bag"></i> Giỏ hàng
                    <span class="cart-badge">{{ $cartCount }}</span>
                </a>
                @auth
                    <span class="user-pill d-none d-xl-inline-flex"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="post" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm btn-icon" type="submit" aria-label="Đăng xuất"><i class="bi bi-box-arrow-right"></i></button>
                    </form>
                @else
                    <a class="btn btn-outline-brand btn-sm" href="{{ route('login') }}">Đăng nhập</a>
                    <a class="btn btn-brand btn-sm" href="{{ route('register') }}">Đăng ký</a>
                @endauth
            </div>
        </div>
    </nav>
</header>

<main class="site-main py-4">
    <div class="container">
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
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-lg-4">
                <div class="footer-brand mb-2">@include('partials.logo')</div>
                <p class="mb-0">Website bán hàng online: quản lý sản phẩm, giỏ hàng, đơn hàng và tài khoản khách hàng.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Mua sắm</h6>
                <ul>
                    <li><a href="{{ route('products.index') }}">Tất cả sản phẩm</a></li>
                    <li><a href="{{ route('cart.index') }}">Giỏ hàng</a></li>
                    <li><a href="{{ route('orders.index') }}">Đơn hàng của tôi</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Hỗ trợ</h6>
                <ul>
                    <li><i class="bi bi-telephone"></i> 1900 0000</li>
                    <li><i class="bi bi-envelope"></i> hotro@shoponline.vn</li>
                    <li><i class="bi bi-truck"></i> Miễn phí giao hàng từ 1.000.000 đ</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>© {{ date('Y') }} ShopOnline - Đồ án website bán hàng.</span>
            <span>Xây dựng bằng Laravel {{ app()->version() }}</span>
        </div>
    </div>
</footer>

<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
</body>
</html>
