@extends('layouts.app')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Sản phẩm</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category_id]) }}">{{ $product->category->name ?? 'Sản phẩm' }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="detail-media">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <span class="category-chip">{{ $product->category->name ?? 'Sản phẩm' }}</span>
            <h1 class="section-title h3 mt-2 mb-3">{{ $product->name }}</h1>

            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="detail-price">{{ money($product->price) }}</div>
                @if ($product->is_in_stock)
                    <span class="status status-completed"><i class="bi bi-check2-circle"></i> Còn hàng</span>
                @else
                    <span class="status status-cancelled"><i class="bi bi-x-circle"></i> Hết hàng</span>
                @endif
            </div>

            <div class="detail-meta mb-4">
                <span><i class="bi bi-box-seam"></i> Tồn kho: <strong>{{ $product->quantity }}</strong> sản phẩm</span>
                <span><i class="bi bi-truck"></i> Miễn phí giao hàng cho đơn từ {{ money(\App\Models\Order::FREE_SHIPPING_FROM) }}, phí ship {{ money(\App\Models\Order::SHIPPING_FEE) }}.</span>
                <span><i class="bi bi-arrow-repeat"></i> Đổi trả trong 7 ngày nếu lỗi từ nhà sản xuất.</span>
            </div>

            @if ($product->is_in_stock)
                <form class="row g-2 align-items-end mb-4" method="post" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="col-auto">
                        <label class="form-label" for="qty">Số lượng</label>
                        <input class="form-control qty-input" id="qty" type="number" name="qty" value="1" min="1" max="{{ $product->quantity }}">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-brand" type="submit"><i class="bi bi-bag-plus-fill"></i> Thêm vào giỏ</button>
                    </div>
                    <div class="col-auto">
                        <a class="btn btn-outline-brand" href="{{ route('cart.index') }}"><i class="bi bi-bag"></i> Xem giỏ hàng</a>
                    </div>
                </form>
                @if ($product->is_low_stock)
                    <div class="alert alert-info mb-0"><i class="bi bi-exclamation-circle"></i> Sản phẩm sắp hết, chỉ còn {{ $product->quantity }} chiếc.</div>
                @endif
            @else
                <div class="alert alert-danger mb-0"><i class="bi bi-exclamation-triangle"></i> Sản phẩm tạm hết hàng. Vui lòng chọn sản phẩm khác.</div>
            @endif
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h2 class="h5 mb-3">Mô tả sản phẩm</h2>
            <p class="mb-0 text-muted-2">{!! nl2br(e($product->description ?? 'Đang cập nhật mô tả.')) !!}</p>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <div class="section-head mt-5">
            <h2 class="section-title h5 mb-0">Sản phẩm cùng loại</h2>
            <a class="btn btn-outline-brand btn-sm" href="{{ route('products.index', ['category' => $product->category_id]) }}">Xem thêm</a>
        </div>
        <div class="row g-4">
            @foreach ($related as $item)
                <div class="col-12 col-sm-6 col-lg-3">
                    @include('partials.product-card', ['product' => $item])
                </div>
            @endforeach
        </div>
    @endif
@endsection
