<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'cart_items';

    public function items(): Collection
    {
        $cart = collect(Session::get(self::SESSION_KEY, []));

        if ($cart->isEmpty()) {
            return collect();
        }

        $products = Product::query()
            ->whereIn('id', $cart->keys()->all())
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        return $cart->map(function ($quantity, $productId) use ($products) {
            $product = $products->get((int) $productId);

            if (!$product) {
                return null;
            }

            $unitPrice = $product->effective_price;
            $quantity = min((int) $quantity, max(0, (int) $product->stock));

            if ($quantity <= 0) {
                return null;
            }

            return [
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $unitPrice * $quantity,
            ];
        })->filter()->values();
    }

    public function add(Product $product, int $quantity = 1): void
    {
        if ($product->stock <= 0) {
            return;
        }

        $cart = Session::get(self::SESSION_KEY, []);
        $current = (int) ($cart[$product->id] ?? 0);
        $newQuantity = min($current + max(1, $quantity), (int) $product->stock);

        $cart[$product->id] = $newQuantity;
        Session::put(self::SESSION_KEY, $cart);
    }

    public function update(int $productId, int $quantity): void
    {
        $cart = Session::get(self::SESSION_KEY, []);

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $product = Product::find($productId);

            if ($product) {
                if ((int) $product->stock <= 0) {
                    unset($cart[$productId]);
                } else {
                    $cart[$productId] = min($quantity, (int) $product->stock);
                }
            }
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = Session::get(self::SESSION_KEY, []);
        unset($cart[$productId]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function subtotal(): int
    {
        return (int) $this->items()->sum('line_total');
    }

    public function count(): int
    {
        return (int) collect(Session::get(self::SESSION_KEY, []))->sum();
    }
}
