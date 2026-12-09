<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\DailyCapacity;
use App\Models\Order;
use App\Models\Voucher;
use Carbon\CarbonImmutable;
use Tests\Feature\Concerns\BuildsShopData;

class CartCheckoutTest extends FeatureTestCase
{
    use BuildsShopData;

    private function futureDate(int $days = 5): string
    {
        return CarbonImmutable::today()->addDays($days)->toDateString();
    }

    public function test_guest_cannot_add_to_cart(): void
    {
        $product = $this->makeProduct();

        $this->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 1,
        ])->assertRedirect(route('login'));
    }

    public function test_customer_can_add_product_to_cart(): void
    {
        $user = $this->customerUser();
        $product = $this->makeProduct();

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 3,
        ])->assertRedirect(route('customer.cart'));

        $this->assertDatabaseHas('cart_items', [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 3,
        ]);
    }

    public function test_inactive_variant_cannot_be_added(): void
    {
        $user = $this->customerUser();
        $product = $this->makeProduct();
        $variant = $this->defaultVariant($product);
        $variant->update(['is_active' => false]);

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertSessionHasErrors('variant');
    }

    public function test_checkout_creates_order_and_reserves_capacity(): void
    {
        $user = $this->customerUser();
        $category = $this->makeCategory(['default_daily_capacity' => 10]);
        $product = $this->makeProduct($category, ['price_base' => 50000, 'capacity_units' => 1, 'min_order' => 2]);

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 3,
        ]);

        $response = $this->actingAs($user)->post(route('customer.checkout.store'), [
            'event_date' => $this->futureDate(),
            'delivery_method' => 'pickup',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'payment_method' => 'bank_transfer',
            'payment_scheme' => 'full',
        ]);

        $order = Order::query()->latest('id')->firstOrFail();
        $response->assertRedirect(route('customer.orders.show', $order));

        $this->assertSame(150000.0, (float) $order->subtotal);
        $this->assertSame(150000.0, (float) $order->total_amount);
        $this->assertSame('menunggu_pembayaran', $order->status);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'quantity' => 3]);

        $capacity = DailyCapacity::query()
            ->where('category_id', $category->id)
            ->whereDate('date', $this->futureDate())
            ->firstOrFail();
        $this->assertSame(10, $capacity->capacity_max);
        $this->assertSame(3, $capacity->reserved_units);

        $this->assertSame(0, CartItem::query()->count());
    }

    public function test_checkout_applies_fixed_voucher(): void
    {
        $user = $this->customerUser();
        $product = $this->makeProduct(null, ['price_base' => 50000, 'min_order' => 1]);
        $voucher = $this->makeVoucher(['code' => 'HEMAT10', 'type' => 'fixed', 'value' => 10000]);

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)->post(route('customer.checkout.store'), [
            'event_date' => $this->futureDate(),
            'delivery_method' => 'pickup',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'payment_method' => 'bank_transfer',
            'payment_scheme' => 'full',
            'voucher_code' => 'hemat10',
        ])->assertRedirect();

        $order = Order::query()->latest('id')->firstOrFail();
        $this->assertSame(10000.0, (float) $order->discount_amount);
        $this->assertSame(90000.0, (float) $order->total_amount);
        $this->assertSame($voucher->id, $order->voucher_id);
        $this->assertSame(1, $voucher->fresh()->used_count);
        $this->assertDatabaseHas('voucher_usages', ['order_id' => $order->id, 'voucher_id' => $voucher->id]);
    }

    public function test_checkout_rejects_voucher_below_minimum(): void
    {
        $user = $this->customerUser();
        $product = $this->makeProduct(null, ['price_base' => 50000, 'min_order' => 1]);
        $this->makeVoucher(['code' => 'MINIMAL', 'min_purchase' => 200000]);

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post(route('customer.checkout.store'), [
            'event_date' => $this->futureDate(),
            'delivery_method' => 'pickup',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'payment_method' => 'bank_transfer',
            'payment_scheme' => 'full',
            'voucher_code' => 'MINIMAL',
        ])->assertSessionHasErrors('voucher');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_fails_when_capacity_is_insufficient(): void
    {
        $user = $this->customerUser();
        $category = $this->makeCategory(['default_daily_capacity' => 1]);
        $product = $this->makeProduct($category, ['capacity_units' => 1, 'min_order' => 1]);

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)->post(route('customer.checkout.store'), [
            'event_date' => $this->futureDate(),
            'delivery_method' => 'pickup',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'payment_method' => 'bank_transfer',
            'payment_scheme' => 'full',
        ])->assertSessionHasErrors('checkout');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_checkout_rejects_quantity_below_product_minimum(): void
    {
        $user = $this->customerUser();
        $product = $this->makeProduct(null, ['min_order' => 2]);

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post(route('customer.checkout.store'), [
            'event_date' => $this->futureDate(),
            'delivery_method' => 'pickup',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'payment_method' => 'bank_transfer',
            'payment_scheme' => 'full',
        ])->assertSessionHasErrors('checkout');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_rejects_past_event_date(): void
    {
        $user = $this->customerUser();
        $product = $this->makeProduct();

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post(route('customer.checkout.store'), [
            'event_date' => CarbonImmutable::yesterday()->toDateString(),
            'delivery_method' => 'pickup',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'payment_method' => 'bank_transfer',
            'payment_scheme' => 'full',
        ])->assertSessionHasErrors('event_date');
    }

    public function test_checkout_hides_cod_when_disabled(): void
    {
        $user = $this->customerUser();
        $product = $this->makeProduct();

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post(route('customer.checkout.store'), [
            'event_date' => $this->futureDate(),
            'delivery_method' => 'pickup',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'payment_method' => 'cod',
            'payment_scheme' => 'full',
        ])->assertSessionHasErrors('payment_method');
    }

    public function test_checkout_accepts_cod_when_enabled(): void
    {
        $this->setSetting('cod_enabled', '1');

        $user = $this->customerUser();
        $product = $this->makeProduct();

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post(route('customer.checkout.store'), [
            'event_date' => $this->futureDate(),
            'delivery_method' => 'pickup',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'payment_method' => 'cod',
            'payment_scheme' => 'dp',
        ])->assertRedirect();

        $order = Order::query()->latest('id')->firstOrFail();
        $this->assertSame('cod', $order->payment_method);
        $this->assertSame('full', $order->payment_scheme);
        $this->assertNull($order->payment_due_at);
    }

    public function test_checkout_uses_delivery_area_shipping_cost(): void
    {
        $user = $this->customerUser();
        $product = $this->makeProduct(null, ['price_base' => 50000, 'min_order' => 1]);
        $area = $this->makeDeliveryArea(['shipping_cost' => 15000]);

        $this->actingAs($user)->post(route('customer.cart.add'), [
            'product_variant_id' => $this->defaultVariant($product)->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post(route('customer.checkout.store'), [
            'event_date' => $this->futureDate(),
            'delivery_method' => 'delivery',
            'delivery_area_id' => $area->id,
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081234567890',
            'delivery_address' => 'Jl. Pengiriman No. 2',
            'payment_method' => 'bank_transfer',
            'payment_scheme' => 'full',
        ])->assertRedirect();

        $order = Order::query()->latest('id')->firstOrFail();
        $this->assertSame(15000.0, (float) $order->shipping_cost);
        $this->assertSame(65000.0, (float) $order->total_amount);
    }
}
