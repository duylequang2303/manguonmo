@extends('layouts.app')

@section('content')
    <div class="section-head">
        <h2 class="section-title h4 mb-0"><i class="bi bi-receipt text-brand"></i> Đơn hàng của tôi</h2>
        <a class="btn btn-outline-brand btn-sm" href="{{ route('products.index') }}"><i class="bi bi-bag"></i> Tiếp tục mua sắm</a>
    </div>

    @if ($orders->isEmpty())
        <div class="empty-state card">
            <i class="bi bi-receipt-cutoff"></i>
            <p class="mt-2 mb-3">Bạn chưa có đơn hàng nào.</p>
            <a class="btn btn-brand" href="{{ route('products.index') }}"><i class="bi bi-bag"></i> Mua sắm ngay</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong></td>
                        <td>{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->items_count }} sản phẩm</td>
                        <td class="price">{{ money($order->total) }}</td>
                        <td><span class="status status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-brand" href="{{ route('orders.show', $order) }}">Chi tiết</a>
                            @if ($order->can_be_cancelled)
                                <form method="post" action="{{ route('orders.cancel', $order) }}" data-confirm="Bạn chắc chắn muốn hủy đơn {{ $order->code }}?" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hủy</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <nav class="mt-4">{{ $orders->links() }}</nav>
        @endif
    @endif
@endsection
