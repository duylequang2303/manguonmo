<?php

namespace App\Models;

use App\Core\Session;

class Cart
{
    public function items(): array
    {
        return Session::get('cart', []);
    }

    public function add(array $product, int $qty = 1): void
    {
        $cart = $this->items();
        $id = (int) $product['id'];
        $qty = max(1, $qty);

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'id' => $id,
                'name' => $product['name'],
                'price' => (float) $product['price'],
                'image' => $product['image'] ?? '',
                'qty' => $qty,
            ];
        }

        Session::set('cart', $cart);
    }

    public function update(int $id, int $qty): void
    {
        $cart = $this->items();
        if (!isset($cart[$id])) {
            return;
        }
        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id]['qty'] = $qty;
        }
        Session::set('cart', $cart);
    }

    public function remove(int $id): void
    {
        $cart = $this->items();
        unset($cart[$id]);
        Session::set('cart', $cart);
    }

    public function clear(): void
    {
        Session::remove('cart');
    }

    public function count(): int
    {
        $total = 0;
        foreach ($this->items() as $item) {
            $total += (int) $item['qty'];
        }
        return $total;
    }

    public function total(): float
    {
        $sum = 0;
        foreach ($this->items() as $item) {
            $sum += $item['price'] * $item['qty'];
        }
        return $sum;
    }
}
