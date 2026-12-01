@extends('layouts.admin')

@section('content')
    <div class="stats mb-4">
        <div class="card stat-card revenue">
            <div class="icon is-success"><i class="bi bi-cash-coin"></i></div>
            <div><b>{{ money($stats['revenue']) }}</b><span>Doanh thu đơn hoàn thành</span></div>
        </div>
        <div class="card stat-card">
            <div class="icon is-warning"><i class="bi bi-hourglass-split"></i></div>
            <div><b>{{ $stats['pending'] }}</b><span>Đơn chờ xử lý</span></div>
        </div>
        <div class="card stat-card">
            <div class="icon is-primary"><i class="bi bi-receipt-cutoff"></i></div>
            <div><b>{{ $stats['orders'] }}</b><span>Tổng đơn hàng</span></div>
        </div>
        <div class="card stat-card">
            <div class="icon is-primary"><i class="bi bi-box-seam"></i></div>
            <div><b>{{ $stats['products'] }}</b><span>Sản phẩm</span></div>
        </div>
        <div class="card stat-card">
            <div class="icon is-violet"><i class="bi bi-people"></i></div>
            <div><b>{{ $stats['users'] }}</b><span>Khách hàng</span></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="section-head mb-3">
                        <h3 class="h5 mb-0">Đơn hàng mới nhất</h3>
                        <a class="btn btn-outline-brand btn-sm" href="{{ route('admin.orders.index') }}">Xem tất cả</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                            <tr><th>Mã</th><th>Khách</th><th>Tổng</th><th>Trạng thái</th><th></th></tr>
                            </thead>
                            <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td><strong>{{ $order->code }}</strong></td>
                                    <td>{{ $order->customer_name }}</td>
                                    <td class="price">{{ money($order->total) }}</td>
                                    <td><span class="status status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                                    <td><a class="btn btn-sm btn-outline-brand" href="{{ route('admin.orders.show', $order) }}">Xem</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">Chưa có đơn hàng.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 class="h5 mb-3">Đơn hàng theo trạng thái</h3>
                    <div class="status-breakdown">
                        @foreach ($statusCounts as $status => $item)
                            <a class="item" href="{{ route('admin.orders.index', ['status' => $status]) }}">
                                <b>{{ $item['count'] }}</b>
                                <span class="status status-{{ $status }}">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h3 class="h5 mb-3"><i class="bi bi-exclamation-triangle-fill text-warning"></i> Sắp hết hàng</h3>
                    @if ($lowStock->isEmpty())
                        <p class="text-muted mb-0">Không có sản phẩm nào sắp hết.</p>
                    @else
                        <ul class="low-stock-list">
                            @foreach ($lowStock as $product)
                                <li>
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                    <div class="info">
                                        <div class="name">{{ $product->name }}</div>
                                        <span class="text-muted small">{{ money($product->price) }}</span>
                                    </div>
                                    <span class="qty">còn {{ $product->quantity }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <a class="btn btn-outline-brand btn-sm w-100 mt-3" href="{{ route('admin.products.index') }}">Quản lý kho</a>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 class="h5 mb-2">Xin chào, {{ auth()->user()->name }}!</h3>
                    <p class="text-muted mb-3">Bạn đang quản lý {{ $stats['categories'] }} loại sản phẩm và {{ $stats['products'] }} sản phẩm.</p>
                    <div class="d-grid gap-2">
                        <a class="btn btn-brand btn-sm" href="{{ route('admin.products.create') }}"><i class="bi bi-plus-lg"></i> Thêm sản phẩm</a>
                        <a class="btn btn-outline-brand btn-sm" href="{{ route('admin.orders.index', ['status' => \App\Models\Order::STATUS_PENDING]) }}"><i class="bi bi-hourglass-split"></i> Xử lý đơn chờ ({{ $stats['pending'] }})</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
