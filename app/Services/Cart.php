<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Validation\ValidationException;

class Cart
{
    private const SESSION_KEY = 'cart';

    /**
     * Giỏ hàng đã đồng bộ với dữ liệu sản phẩm hiện tại (giá, tồn kho, trạng thái).
     *
     * @return array<int, array{id: int, name: string, price: float, image: string, qty: int, stock: int}>
     */
    public function items(): array
    {
        $cart = $this->raw();

        if (empty($cart)) {
            return [];
        }

        $products = Product::active()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = [];
        $changed = false;

        foreach ($cart as $id => $row) {
            $product = $products->get($id);

            if (! $product || $product->quantity < 1) {
                $changed = true;

                continue;
            }

            $oldQty = (int) ($row['qty'] ?? 1);
            $qty = min($oldQty, $product->quantity);

            if ($qty !== $oldQty) {
                $changed = true;
            }

            $items[(int) $id] = [
                'id' => (int) $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => (string) $product->image,
                'qty' => $qty,
                'stock' => (int) $product->quantity,
            ];
        }

        if ($changed || count($items) !== count($cart)) {
            $this->save($items);
        }

        return $items;
    }

    /**
     * Thêm sản phẩm vào giỏ, tự giới hạn theo tồn kho.
     *
     * @throws ValidationException
     */
    public function add(Product $product, int $qty = 1): void
    {
        if (! $product->status) {
            throw ValidationException::withMessages(['cart' => 'Sản phẩm này hiện không được bán.']);
        }

        if ($product->quantity < 1) {
            throw ValidationException::withMessages(['cart' => 'Sản phẩm này đã hết hàng.']);
        }

        $cart = $this->raw();
        $current = (int) ($cart[$product->id]['qty'] ?? 0);
        $newQty = min($current + max(1, $qty), (int) $product->quantity);

        if ($newQty <= $current) {
            throw ValidationException::withMessages([
                'cart' => "Giỏ hàng đã có {$current} sản phẩm, kho chỉ còn {$product->quantity}.",
            ]);
        }

        $cart[$product->id] = [
            'id' => (int) $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'image' => (string) $product->image,
            'qty' => $newQty,
        ];

        $this->save($cart);
    }

    /**
     * Cập nhật số lượng. Trả về cảnh báo nếu bị giới hạn bởi tồn kho.
     */
    public function update(int $productId, int $qty): ?string
    {
        $cart = $this->raw();

        if (! isset($cart[$productId])) {
            return null;
        }

        if ($qty <= 0) {
            unset($cart[$productId]);
            $this->save($cart);

            return null;
        }

        $product = Product::active()->find($productId);

        if (! $product || $product->quantity < 1) {
            unset($cart[$productId]);
            $this->save($cart);

            return 'Một sản phẩm đã hết hàng và được bỏ khỏi giỏ.';
        }

        $cart[$productId]['qty'] = min($qty, (int) $product->quantity);
        $this->save($cart);

        return $qty > $product->quantity
            ? "\"{$product->name}\" chỉ còn {$product->quantity} sản phẩm."
            : null;
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        $this->save($cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum(array_map(fn (array $item): int => (int) $item['qty'], $this->items()));
    }

    public function subtotal(): float
    {
        $sum = 0.0;

        foreach ($this->items() as $item) {
            $sum += $item['price'] * $item['qty'];
        }

        return $sum;
    }

    public function shippingFee(): float
    {
        return Order::shippingFeeFor($this->subtotal());
    }

    public function total(): float
    {
        return $this->subtotal() + $this->shippingFee();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function raw(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private function save(array $items): void
    {
        session()->put(self::SESSION_KEY, $items);
    }
}
