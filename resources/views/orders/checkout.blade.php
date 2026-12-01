@extends('layouts.app')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Giỏ hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">Thanh toán</li>
        </ol>
    </nav>

    <h2 class="section-title h4 mb-3"><i class="bi bi-credit-card-2-front-fill text-brand"></i> Thanh toán</h2>

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <form class="card" method="post" action="{{ route('checkout') }}">
                @csrf
                <div class="card-body">
                    <h3 class="h5 mb-3">Thông tin giao hàng</h3>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label required" for="customer_name">Họ tên người nhận</label>
                            <input class="form-control" id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', $user->name) }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label required" for="phone">Số điện thoại</label>
                            <input class="form-control" id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="09xxxxxxxx" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label required" for="address">Địa chỉ giao hàng</label>
                            <input class="form-control" id="address" type="text" name="address" value="{{ old('address', $user->address) }}" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="note">Ghi chú đơn hàng</label>
                            <textarea class="form-control" id="note" name="note" rows="2" placeholder="Ví dụ: giao giờ hành chính, gọi trước khi giao...">{{ old('note') }}</textarea>
                        </div>
                    </div>

                    <h3 class="h5 mt-4 mb-3">Phương thức thanh toán</h3>
                    @foreach (\App\Models\Order::PAYMENT_LABELS as $value => $label)
                        <div class="form-check border rounded-3 p-3 mb-2 ps-5">
                            <input class="form-check-input" type="radio" name="payment_method" id="payment_{{ $value }}" value="{{ $value }}" @checked(old('payment_method', \App\Models\Order::PAYMENT_COD) === $value)>
                            <label class="form-check-label fw-semibold" for="payment_{{ $value }}">{{ $label }}</label>
                            @if ($value === \App\Models\Order::PAYMENT_BANK)
                                <div class="form-text">Chuyển khoản: Vietcombank - 0123 456 789 - SHOPONLINE. Nội dung: mã đơn hàng.</div>
                            @endif
                        </div>
                    @endforeach

                    <button class="btn btn-brand btn-lg mt-3" type="submit"><i class="bi bi-bag-check"></i> Đặt hàng</button>
                </div>
            </form>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card summary">
                <div class="card-body">
                    <h3 class="h5 mb-3">Đơn hàng của bạn</h3>
                    <ul class="list-group list-group-flush">
                        @foreach ($items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 gap-2">
                                <span>{{ $item['name'] }} <span class="text-muted">x{{ $item['qty'] }}</span></span>
                                <strong class="text-nowrap">{{ money($item['price'] * $item['qty']) }}</strong>
                            </li>
                        @endforeach
                    </ul>
                    <div class="summary-row mt-2"><span>Tạm tính</span><strong>{{ money($subtotal) }}</strong></div>
                    <div class="summary-row"><span>Phí vận chuyển</span><strong>{{ $shippingFee > 0 ? money($shippingFee) : 'Miễn phí' }}</strong></div>
                    <div class="summary-row total"><span>Tổng cộng</span><span class="price">{{ money($total) }}</span></div>
                    <a class="btn btn-outline-secondary w-100 mt-3" href="{{ route('cart.index') }}"><i class="bi bi-arrow-left"></i> Quay lại giỏ hàng</a>
                </div>
            </div>
        </div>
    </div>
@endsection
