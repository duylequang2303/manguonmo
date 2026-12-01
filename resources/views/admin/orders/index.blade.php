@extends('layouts.admin')

@section('content')
    <div class="section-head">
        <h2 class="section-title h4 mb-0"><i class="bi bi-receipt text-brand"></i> Quản lý đơn hàng</h2>
    </div>

    <div class="filter-bar">
        <div class="chip-row mb-3">
            <a class="chip {{ $status === '' ? 'active' : '' }}" href="{{ route('admin.orders.index', array_filter(['q' => $keyword])) }}">Tất cả</a>
            @foreach (\App\Models\Order::STATUS_LABELS as $value => $label)
                <a class="chip {{ $status === $value ? 'active' : '' }}" href="{{ route('admin.orders.index', array_filter(['status' => $value, 'q' => $keyword])) }}">
                    {{ $label }} <span class="count">{{ $statusCounts[$value] }}</span>
                </a>
            @endforeach
        </div>
        <form class="row g-2" method="get" action="{{ route('admin.orders.index') }}">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="col-12 col-md-5">
                <input class="form-control" type="text" name="q" value="{{ $keyword }}" placeholder="Tìm theo mã đơn, tên khách hoặc số điện thoại...">
            </div>
            <div class="col-auto">
                <button class="btn btn-brand" type="submit"><i class="bi bi-search"></i> Tìm</button>
            </div>
            @if ($keyword || $status)
                <div class="col-auto">
                    <a class="btn btn-outline-secondary" href="{{ route('admin.orders.index') }}">Bỏ lọc</a>
                </div>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table class="table align-middle">
            <thead>
            <tr><th>Mã</th><th>Khách hàng</th><th>SP</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày đặt</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><strong>{{ $order->code }}</strong></td>
                    <td>
                        <div class="fw-semibold">{{ $order->customer_name }}</div>
                        <div class="text-muted small">{{ $order->phone }}</div>
                    </td>
                    <td>{{ $order->items_count }}</td>
                    <td class="price">{{ money($order->total) }}</td>
                    <td><span class="status status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                    <td class="text-nowrap">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                    <td><a class="btn btn-sm btn-outline-brand" href="{{ route('admin.orders.show', $order) }}">Chi tiết</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Không có đơn hàng nào phù hợp.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($orders->hasPages())
        <nav class="mt-4">{{ $orders->links() }}</nav>
    @endif
@endsection
