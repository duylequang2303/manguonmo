@extends('layouts.app')

@section('content')
    <h2 class="section-title h4 mb-3"><i class="bi bi-bag text-brand"></i> Giỏ hàng của bạn</h2>

    @if (empty($items))
        <div class="empty-state card">
            <i class="bi bi-bag-x"></i>
            <p class="mt-2 mb-3">Giỏ hàng đang trống.</p>
            <a class="btn btn-brand" href="{{ route('products.index') }}"><i class="bi bi-bag"></i> Mua sắm ngay</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <form method="post" action="{{ route('cart.update') }}" id="cart-form">
                    @csrf
                    <div class="table-wrap">
                        <table class="table align-middle cart-table">
                            <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Tạm tính</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img class="cart-thumb" src="{{ $item['image'] ? asset('storage/'.$item['image']) : asset('assets/images/product-placeholder.svg') }}" alt="{{ $item['name'] }}">
                                            <div>
                                                <a class="fw-semibold text-reset" href="{{ route('products.show', $item['id']) }}">{{ $item['name'] }}</a>
                                                <div class="stock-note {{ $item['stock'] <= \App\Models\Product::LOW_STOCK_THRESHOLD ? 'low' : '' }}">
                                                    Kho còn {{ $item['stock'] }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ money($item['price']) }}</td>
                                    <td>
                                        <input class="form-control form-control-sm" type="number" name="qty[{{ $item['id'] }}]" value="{{ $item['qty'] }}" min="1" max="{{ $item['stock'] }}" style="width:92px;">
                                    </td>
                                    <td class="price">{{ money($item['price'] * $item['qty']) }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger btn-icon" form="remove-{{ $item['id'] }}" type="submit" aria-label="Xóa sản phẩm">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="toolbar mt-3">
                        <a class="btn btn-outline-brand" href="{{ route('products.index') }}"><i class="bi bi-arrow-left"></i> Tiếp tục mua</a>
                        <button class="btn btn-outline-brand" type="submit"><i class="bi bi-arrow-repeat"></i> Cập nhật giỏ hàng</button>
                    </div>
                </form>

                @foreach ($items as $item)
                    <form id="remove-{{ $item['id'] }}" method="post" action="{{ route('cart.remove') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                    </form>
                @endforeach
            </div>

            <div class="col-12 col-lg-4">
                <div class="card summary">
                    <div class="card-body">
                        <h3 class="h5 mb-3">Tóm tắt đơn hàng</h3>
                        <div class="summary-row"><span>Tạm tính</span><strong>{{ money($subtotal) }}</strong></div>
                        <div class="summary-row">
                            <span>Phí vận chuyển</span>
                            <strong>{{ $shippingFee > 0 ? money($shippingFee) : 'Miễn phí' }}</strong>
                        </div>
                        <div class="summary-row total"><span>Tổng cộng</span><span class="price">{{ money($total) }}</span></div>

                        @if ($shippingFee > 0)
                            <div class="free-ship-hint mt-3">
                                <i class="bi bi-truck"></i> Mua thêm {{ money(\App\Models\Order::FREE_SHIPPING_FROM - $subtotal) }} để được miễn phí giao hàng.
                            </div>
                        @else
                            <div class="free-ship-hint mt-3"><i class="bi bi-check2-circle"></i> Đơn hàng của bạn được miễn phí giao hàng.</div>
                        @endif

                        <a class="btn btn-brand w-100 mt-3" href="{{ route('checkout') }}"><i class="bi bi-credit-card-2-front-fill"></i> Tiến hành thanh toán</a>
                        <a class="btn btn-outline-secondary w-100 mt-2" href="{{ route('products.index') }}">Mua thêm sản phẩm</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
