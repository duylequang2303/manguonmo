@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="hero-grid">
            <div>
                <span class="hero-badge"><i class="bi bi-lightning-charge-fill"></i> Miễn phí giao hàng từ 1.000.000 đ</span>
                <h1>Đồ công nghệ chính hãng,<br>giao nhanh trong 24h</h1>
                <p class="mb-4">Điện thoại, laptop và phụ kiện được chọn lọc kỹ. Đặt hàng online, theo dõi đơn hàng và thanh toán linh hoạt (COD hoặc chuyển khoản).</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-light btn-lg fw-semibold" href="{{ route('products.index') }}"><i class="bi bi-bag-fill"></i> Mua sắm ngay</a>
                    @guest
                        <a class="btn btn-outline-light btn-lg" href="{{ route('register') }}">Tạo tài khoản</a>
                    @endguest
                </div>
                <div class="hero-points">
                    <span><i class="bi bi-shield-check"></i> Bảo hành 12 tháng</span>
                    <span><i class="bi bi-arrow-repeat"></i> Đổi trả trong 7 ngày</span>
                    <span><i class="bi bi-headset"></i> Hỗ trợ 1900 0000</span>
                </div>
            </div>
            <div class="hero-media">
                <img src="{{ asset('assets/images/hero-shop.jpg') }}" alt="Bộ sưu tập thiết bị công nghệ của ShopOnline">
            </div>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <div class="section-head">
            <h2 class="section-title h4 mb-0">Danh mục sản phẩm</h2>
            <a class="btn btn-outline-brand btn-sm" href="{{ route('products.index') }}">Xem tất cả <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="category-strip">
            @foreach ($categories as $category)
                @php
                    $catName = mb_strtolower($category->name);
                    $catIcon = str_contains($catName, 'laptop') ? 'bi-laptop'
                        : (str_contains($catName, 'thoại') ? 'bi-phone'
                        : (str_contains($catName, 'kiện') ? 'bi-headphones' : 'bi-box2'));
                @endphp
                <a class="category-tile" href="{{ route('products.index', ['category' => $category->id]) }}">
                    <span class="icon"><i class="bi {{ $catIcon }}"></i></span>
                    <span>
                        <strong>{{ $category->name }}</strong>
                        <span>{{ $category->products_count }} sản phẩm</span>
                    </span>
                </a>
            @endforeach
        </div>
    @endif

    <div class="section-head">
        <h2 class="section-title h4 mb-0">Sản phẩm mới nhất</h2>
        <a class="btn btn-outline-brand btn-sm" href="{{ route('products.index') }}">Xem tất cả <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-12 col-sm-6 col-lg-3">
                @include('partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>

    @if ($products->isEmpty())
        <div class="empty-state card">
            <i class="bi bi-box-seam"></i>
            <p class="mt-2 mb-0">Cửa hàng chưa có sản phẩm nào đang bán.</p>
        </div>
    @endif
@endsection
