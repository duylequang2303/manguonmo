@extends('layouts.app')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Sản phẩm</li>
        </ol>
    </nav>

    <div class="section-head">
        <div>
            <h2 class="section-title h4 mb-1">Danh sách sản phẩm</h2>
            <span class="result-count">{{ $products->total() }} sản phẩm phù hợp</span>
        </div>
    </div>

    <div class="filter-bar">
        <div class="chip-row mb-3">
            <a class="chip {{ ! $currentCategory ? 'active' : '' }}" href="{{ route('products.index', array_filter(['q' => $keyword, 'sort' => $sort])) }}">Tất cả</a>
            @foreach ($categories as $cat)
                <a class="chip {{ (int) $currentCategory === $cat->id ? 'active' : '' }}"
                   href="{{ route('products.index', array_filter(['category' => $cat->id, 'q' => $keyword, 'sort' => $sort])) }}">
                    {{ $cat->name }} <span class="count">{{ $cat->products_count }}</span>
                </a>
            @endforeach
        </div>

        <form class="row g-2 align-items-center" method="get" action="{{ route('products.index') }}">
            @if ($currentCategory)
                <input type="hidden" name="category" value="{{ $currentCategory }}">
            @endif
            <div class="col-12 col-md-5">
                <input class="form-control" type="text" name="q" value="{{ $keyword }}" placeholder="Tìm theo tên hoặc mô tả sản phẩm...">
            </div>
            <div class="col-6 col-md-3">
                <select class="form-select" name="sort" aria-label="Sắp xếp">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <button class="btn btn-brand w-100" type="submit"><i class="bi bi-search"></i> Lọc</button>
            </div>
            @if ($keyword || $currentCategory || $sort !== 'newest')
                <div class="col-12 col-md-2">
                    <a class="btn btn-outline-secondary w-100" href="{{ route('products.index') }}">Bỏ lọc</a>
                </div>
            @endif
        </form>
    </div>

    @if ($products->isEmpty())
        <div class="empty-state card">
            <i class="bi bi-search"></i>
            <p class="mt-2 mb-3">Không tìm thấy sản phẩm nào phù hợp.</p>
            <a class="btn btn-brand btn-sm" href="{{ route('products.index') }}">Xem tất cả sản phẩm</a>
        </div>
    @else
        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-12 col-sm-6 col-lg-4">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>

        @if ($products->hasPages())
            <nav class="mt-4">
                {{ $products->links() }}
            </nav>
        @endif
    @endif
@endsection
