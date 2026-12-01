@extends('layouts.admin')

@section('content')
    <div class="section-head">
        <h2 class="section-title h4 mb-0">Quản lý sản phẩm</h2>
        <a class="btn btn-brand" href="{{ route('admin.products.create') }}"><i class="bi bi-plus-lg"></i> Thêm sản phẩm</a>
    </div>

    <div class="filter-bar">
        <form class="row g-2" method="get" action="{{ route('admin.products.index') }}">
            <div class="col-12 col-md-4">
                <input class="form-control" type="text" name="q" value="{{ $keyword }}" placeholder="Tìm theo tên sản phẩm...">
            </div>
            <div class="col-6 col-md-3">
                <select class="form-select" name="category">
                    <option value="">Tất cả loại</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((int) $currentCategory === $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-brand" type="submit"><i class="bi bi-search"></i> Lọc</button>
            </div>
            @if ($keyword || $currentCategory)
                <div class="col-auto">
                    <a class="btn btn-outline-secondary" href="{{ route('admin.products.index') }}">Bỏ lọc</a>
                </div>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table class="table align-middle">
            <thead>
            <tr><th></th><th>Tên</th><th>Loại</th><th>Giá</th><th>Kho</th><th>Trạng thái</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td><img class="table-thumb" src="{{ $product->image_url }}" alt="{{ $product->name }}"></td>
                    <td>
                        <strong>{{ $product->name }}</strong>
                        <div class="text-muted small">#{{ $product->id }}</div>
                    </td>
                    <td>{{ $product->category->name ?? '—' }}</td>
                    <td class="price">{{ money($product->price) }}</td>
                    <td>
                        @if ($product->quantity < 1)
                            <span class="status status-cancelled">Hết hàng</span>
                        @elseif ($product->is_low_stock)
                            <span class="status status-pending">{{ $product->quantity }} sắp hết</span>
                        @else
                            <span>{{ $product->quantity }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($product->status)
                            <span class="status status-completed">Hiển thị</span>
                        @else
                            <span class="status status-cancelled">Đã ẩn</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-brand" href="{{ route('admin.products.edit', $product) }}"><i class="bi bi-pencil-square"></i> Sửa</a>
                        <form method="post" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Xóa sản phẩm này?" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger btn-icon" type="submit" aria-label="Xóa"><i class="bi bi-trash3"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Không có sản phẩm nào.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($products->hasPages())
        <nav class="mt-4">{{ $products->links() }}</nav>
    @endif
@endsection
