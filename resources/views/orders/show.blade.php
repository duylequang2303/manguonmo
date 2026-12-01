@extends('layouts.app')

@php
    $flow = [
        \App\Models\Order::STATUS_PENDING => ['label' => 'Chờ xử lý', 'icon' => 'bi-hourglass-split'],
        \App\Models\Order::STATUS_CONFIRMED => ['label' => 'Đã xác nhận', 'icon' => 'bi-check2'],
        \App\Models\Order::STATUS_SHIPPING => ['label' => 'Đang giao', 'icon' => 'bi-truck'],
        \App\Models\Order::STATUS_COMPLETED => ['label' => 'Hoàn thành', 'icon' => 'bi-bag-check-fill'],
    ];
    $flowKeys = array_keys($flow);
    $currentIndex = array_search($order->status, $flowKeys, true);
    $isCancelled = $order->status === \App\Models\Order::STATUS_CANCELLED;
@endphp

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Đơn hàng của tôi</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $order->code }}</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h2 class="section-title h4 mb-1">Đơn hàng {{ $order->code }}</h2>
            <span class="text-muted small">Đặt lúc {{ $order->created_at?->format('d/m/Y H:i') }}</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="status status-{{ $order->status }}">{{ $order->status_label }}</span>
            @if ($order->can_be_cancelled && $order->user_id === auth()->id())
                <form method="post" action="{{ route('orders.cancel', $order) }}" data-confirm="Bạn chắc chắn muốn hủy đơn {{ $order->code }}?">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-x-circle"></i> Hủy đơn</button>
                </form>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            @if ($isCancelled)
                <div class="alert alert-danger mb-0"><i class="bi bi-x-circle"></i> Đơn hàng này đã bị hủy. Số lượng sản phẩm đã được hoàn lại kho.</div>
            @else
                <div class="timeline">
                    @foreach ($flow as $status => $step)
                        @php($stepIndex = array_search($status, $flowKeys, true))
                        <div class="timeline-step {{ $stepIndex < $currentIndex ? 'done' : '' }} {{ $stepIndex === $currentIndex ? 'current' : '' }}">
                            <div class="dot"><i class="bi {{ $step['icon'] }}"></i></div>
                            {{ $step['label'] }}
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="info-grid">
                <div><div class="label">Người nhận</div><div class="value">{{ $order->customer_name }}</div></div>
                <div><div class="label">Điện thoại</div><div class="value">{{ $order->phone }}</div></div>
                <div><div class="label">Địa chỉ</div><div class="value">{{ $order->address }}</div></div>
                <div><div class="label">Thanh toán</div><div class="value">{{ $order->payment_method_label }}</div></div>
                <div><div class="label">Ghi chú</div><div class="value">{{ $order->note ?: '—' }}</div></div>
            </div>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table align-middle">
            <thead>
            <tr><th>Sản phẩm</th><th>Giá</th><th>SL</th><th>Thành tiền</th></tr>
            </thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ money($item->price) }}</td>
                    <td>{{ $item->qty }}</td>
                    <td class="price">{{ money($item->subtotal) }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
            <tr>
                <td colspan="3" class="text-end text-muted">Tạm tính</td>
                <td>{{ money($order->subtotal) }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-end text-muted">Phí vận chuyển</td>
                <td>{{ $order->shipping_fee > 0 ? money($order->shipping_fee) : 'Miễn phí' }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                <td class="price fs-5">{{ money($order->total) }}</td>
            </tr>
            </tfoot>
        </table>
    </div>
@endsection
