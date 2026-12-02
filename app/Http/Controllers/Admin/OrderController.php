<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $keyword = trim((string) $request->query('q'));

        // Mã hiển thị DH00007 chỉ là id 7 được format, nên phải tách số để tìm theo id.
        $orderId = preg_match('/^(?:dh)?\s*0*(\d+)$/i', $keyword, $matches) ? (int) $matches[1] : null;

        $orders = Order::with('user')
            ->withCount('items')
            ->when(array_key_exists($status, Order::STATUS_LABELS), fn ($query) => $query->where('status', $status))
            ->when($keyword !== '', function ($query) use ($keyword, $orderId) {
                $query->where(function ($query) use ($keyword, $orderId) {
                    $query->where('customer_name', 'like', '%'.$keyword.'%')
                        ->orWhere('phone', 'like', '%'.$keyword.'%');

                    if ($orderId !== null) {
                        $query->orWhere('id', $orderId);
                    }
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'title' => 'Đơn hàng',
            'orders' => $orders,
            'status' => $status,
            'keyword' => $keyword,
            'statusCounts' => collect(Order::STATUS_LABELS)
                ->mapWithKeys(fn (string $label, string $value): array => [
                    $value => Order::where('status', $value)->count(),
                ])
                ->all(),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'title' => 'Đơn hàng '.$order->code,
            'order' => $order->load('user', 'items'),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUS_LABELS))],
        ], [
            'status.required' => 'Trạng thái không hợp lệ.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ]);

        if (! $order->canTransitionTo($data['status'])) {
            return back()->with('error', "Không thể chuyển từ \"{$order->status_label}\" sang \"".Order::STATUS_LABELS[$data['status']].'".');
        }

        DB::transaction(function () use ($order, $data) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! $locked->canTransitionTo($data['status'])) {
                return;
            }

            $locked->update(['status' => $data['status']]);

            if ($data['status'] === Order::STATUS_CANCELLED) {
                $locked->restoreStock();
            }
        });

        $message = $data['status'] === Order::STATUS_CANCELLED
            ? 'Đã hủy đơn hàng và hoàn lại số lượng vào kho.'
            : 'Đã cập nhật trạng thái đơn hàng.';

        return redirect()->route('admin.orders.show', $order)->with('success', $message);
    }
}
