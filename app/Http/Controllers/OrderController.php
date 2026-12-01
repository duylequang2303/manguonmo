<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\Cart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(private readonly Cart $cart) {}

    public function checkout(): View|RedirectResponse
    {
        $items = $this->cart->items();

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống.');
        }

        return view('orders.checkout', [
            'title' => 'Thanh toán',
            'items' => $items,
            'subtotal' => $this->cart->subtotal(),
            'shippingFee' => $this->cart->shippingFee(),
            'total' => $this->cart->total(),
            'user' => auth()->user(),
        ]);
    }

    public function place(Request $request): RedirectResponse
    {
        $items = $this->cart->items();

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^(0|\+84)\d{9}$/'],
            'address' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT_LABELS))],
        ], [
            'customer_name.required' => 'Vui lòng nhập họ tên người nhận.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.regex' => 'Số điện thoại không hợp lệ (10 số, bắt đầu bằng 0 hoặc +84).',
            'address.required' => 'Vui lòng nhập địa chỉ giao hàng.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in' => 'Phương thức thanh toán không hợp lệ.',
        ]);

        $order = DB::transaction(function () use ($data, $items) {
            $products = Product::whereIn('id', array_keys($items))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lines = [];
            $subtotal = 0.0;

            foreach ($items as $item) {
                $product = $products->get($item['id']);

                if (! $product || ! $product->status) {
                    throw ValidationException::withMessages([
                        'cart' => "Sản phẩm \"{$item['name']}\" không còn được bán.",
                    ]);
                }

                if ($product->quantity < $item['qty']) {
                    throw ValidationException::withMessages([
                        'cart' => "Sản phẩm \"{$product->name}\" chỉ còn {$product->quantity} trong kho.",
                    ]);
                }

                $price = (float) $product->price;
                $subtotal += $price * $item['qty'];

                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'qty' => $item['qty'],
                    'subtotal' => $price * $item['qty'],
                ];
            }

            $shippingFee = Order::shippingFeeFor($subtotal);

            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'note' => $data['note'] ?? '',
                'shipping_fee' => $shippingFee,
                'payment_method' => $data['payment_method'],
                'total' => $subtotal + $shippingFee,
                'status' => Order::STATUS_PENDING,
            ]);

            $order->items()->createMany($lines);

            foreach ($items as $item) {
                $products->get($item['id'])->decrement('quantity', $item['qty']);
            }

            return $order;
        });

        $this->cart->clear();

        return redirect()->route('orders.show', $order)
            ->with('success', "Đặt hàng thành công. Mã đơn {$order->code}.");
    }

    public function index(): View
    {
        return view('orders.index', [
            'title' => 'Đơn hàng của tôi',
            'orders' => auth()->user()->orders()->withCount('items')->latest('id')->paginate(10),
        ]);
    }

    public function show(Order $order): View
    {
        abort_unless(
            $order->user_id === auth()->id() || auth()->user()->isAdmin(),
            404
        );

        return view('orders.show', [
            'title' => 'Đơn hàng '.$order->code,
            'order' => $order->load('items'),
        ]);
    }

    public function cancel(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if (! $order->can_be_cancelled) {
            return back()->with('error', 'Chỉ có thể hủy đơn đang chờ xử lý.');
        }

        DB::transaction(function () use ($order) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Order::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'order' => 'Đơn hàng đã được xử lý, không thể hủy.',
                ]);
            }

            $locked->update(['status' => Order::STATUS_CANCELLED]);
            $locked->restoreStock();
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Đã hủy đơn hàng và hoàn lại số lượng vào kho.');
    }
}
