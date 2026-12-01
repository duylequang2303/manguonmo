@extends('layouts.admin')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Quản lý đơn hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $order->code }}</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h2 class="section-title h4 mb-1">Đơn hàng {{ $order->code }}</h2>
            <span class="text-muted small">Đặt lúc {{ $order->created_at?->format('d/m/Y H:i') }}</span>
        </div>
        <span class="status status-{{ $order->status }}">{{ $order->status_label }}</span>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="info-grid">
                        <div><div class="label">Khách hàng</div><div class="value">{{ $order->customer_name }}<div class="text-muted small">{{ $order->user->email ?? '' }}</div></div></div>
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
        </div>

        <div class="col-12 col-xl-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="h6 mb-2">Xử lý đơn hàng</h3>
                    @php($next = $order->nextStatuses())
                    @if (empty($next))
                        <p class="text-muted small mb-0">Đơn hàng đã ở trạng thái cuối, không thể chuyển tiếp.</p>
                    @else
                        <p class="text-muted small">Chỉ hiển thị các bước hợp lệ tiếp theo của đơn hàng.</p>
                        <div class="action-stack">
                            @foreach ($next as $value => $label)
                                <form method="post" action="{{ route('admin.orders.status', $order) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="{{ $value }}">
                                    <button class="btn btn-sm w-100 {{ $value === \App\Models\Order::STATUS_CANCELLED ? 'btn-outline-danger' : 'btn-brand' }}"
                                            type="submit"
                                            @if ($value === \App\Models\Order::STATUS_CANCELLED) data-confirm="Hủy đơn {{ $order->code }}? Số lượng sẽ được hoàn lại kho." @endif>
                                        @if ($value === \App\Models\Order::STATUS_CANCELLED)
                                            <i class="bi bi-x-circle"></i> {{ $label }}
                                        @else
                                            <i class="bi bi-arrow-right-circle"></i> Chuyển sang: {{ $label }}
                                        @endif
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif

                    <hr class="my-3">
                    <div class="d-flex justify-content-between small text-muted">
                        <span>Trạng thái hiện tại</span>
                        <span class="status status-{{ $order->status }}">{{ $order->status_label }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
