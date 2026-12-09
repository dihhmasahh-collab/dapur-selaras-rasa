<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Customer;
use App\Models\ProductVariant;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function forCustomer(Customer $customer): Cart
    {
        return Cart::query()->firstOrCreate(['customer_id' => $customer->id]);
    }

    public function itemCount(Customer $customer): int
    {
        $cart = Cart::query()->where('customer_id', $customer->id)->first();

        if ($cart === null) {
            return 0;
        }

        return (int) $cart->items()->sum('quantity');
    }

    public function add(Customer $customer, int $variantId, int $quantity): void
    {
        $variant = ProductVariant::query()
            ->with('product')
            ->where('is_active', true)
            ->find($variantId);

        if ($variant === null || $variant->product === null || ! $variant->product->is_active) {
            throw ValidationException::withMessages(['variant' => 'Produk tidak tersedia.']);
        }

        $quantity = max(1, min(999, $quantity));
        $cart = $this->forCustomer($customer);

        $item = $cart->items()->where('product_variant_id', $variant->id)->first();

        if ($item !== null) {
            $item->quantity = min(999, $item->quantity + $quantity);
            $item->save();

            return;
        }

        $cart->items()->create([
            'product_variant_id' => $variant->id,
            'quantity' => $quantity,
        ]);
    }

    public function update(Customer $customer, int $itemId, int $quantity): void
    {
        $cart = $this->forCustomer($customer);
        $item = $cart->items()->findOrFail($itemId);

        if ($quantity <= 0) {
            $item->delete();

            return;
        }

        $item->quantity = min(999, $quantity);
        $item->save();
    }

    public function remove(Customer $customer, int $itemId): void
    {
        $cart = $this->forCustomer($customer);
        $cart->items()->whereKey($itemId)->delete();
    }

    public function clear(Customer $customer): void
    {
        $cart = Cart::query()->where('customer_id', $customer->id)->first();

        if ($cart !== null) {
            $cart->items()->delete();
        }
    }
}
