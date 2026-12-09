<?php

namespace Tests\Feature\Concerns;

use App\Models\Address;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CustomOrder;
use App\Models\DeliveryArea;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Voucher;
use App\Support\SettingService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

trait BuildsShopData
{
    protected function customerUser(array $attributes = []): User
    {
        $user = User::factory()->create(array_merge([
            'role' => 'customer',
            'is_active' => true,
        ], $attributes));

        Customer::query()->create(['user_id' => $user->id]);

        return $user->fresh('customer');
    }

    protected function adminUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'admin',
            'is_active' => true,
        ], $attributes));
    }

    protected function makeCategory(array $attributes = []): Category
    {
        $n = Category::query()->count() + 1;

        return Category::query()->create(array_merge([
            'name' => 'Kategori ' . $n,
            'slug' => 'kategori-' . $n . '-' . Str::lower(Str::random(5)),
            'capacity_unit' => 'porsi',
            'default_daily_capacity' => null,
            'sort_order' => $n,
            'is_active' => true,
        ], $attributes));
    }

    protected function makeProduct(?Category $category = null, array $attributes = []): Product
    {
        $category ??= $this->makeCategory();

        $product = Product::query()->create(array_merge([
            'category_id' => $category->id,
            'name' => 'Produk ' . Str::random(6),
            'slug' => 'produk-' . Str::lower(Str::random(10)),
            'price_base' => 50000,
            'capacity_units' => 1,
            'min_order' => 1,
            'is_active' => true,
        ], $attributes));

        ProductVariant::query()->create([
            'product_id' => $product->id,
            'name' => 'Standar',
            'price_adjustment' => 0,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return $product->fresh(['variants', 'category']);
    }

    protected function defaultVariant(Product $product): ProductVariant
    {
        return $product->variants()->orderBy('sort_order')->firstOrFail();
    }

    protected function makeDeliveryArea(array $attributes = []): DeliveryArea
    {
        $n = DeliveryArea::query()->count() + 1;

        return DeliveryArea::query()->create(array_merge([
            'name' => 'Area ' . $n,
            'shipping_cost' => 10000,
            'is_active' => true,
        ], $attributes));
    }

    protected function makeAddress(Customer $customer, array $attributes = []): Address
    {
        return Address::query()->create(array_merge([
            'customer_id' => $customer->id,
            'recipient_name' => 'Penerima',
            'phone' => '081234567890',
            'address_line' => 'Jl. Contoh No. 1',
            'is_default' => false,
        ], $attributes));
    }

    protected function makeVoucher(array $attributes = []): Voucher
    {
        return Voucher::query()->create(array_merge([
            'code' => 'PROMO' . Str::upper(Str::random(6)),
            'type' => 'fixed',
            'value' => 10000,
            'min_purchase' => 0,
            'max_discount' => null,
            'quota' => null,
            'used_count' => 0,
            'per_customer_limit' => null,
            'starts_at' => null,
            'expires_at' => null,
            'is_active' => true,
        ], $attributes));
    }

    protected function makeOrder(Customer $customer, array $attributes = []): Order
    {
        $total = (float) ($attributes['total_amount'] ?? 100000);

        return Order::query()->create(array_merge([
            'order_number' => 'ORD-' . Str::upper(Str::random(10)),
            'customer_id' => $customer->id,
            'event_date' => CarbonImmutable::today()->addDays(3)->toDateString(),
            'delivery_method' => 'pickup',
            'recipient_name' => $customer->user?->name ?? 'Pelanggan',
            'recipient_phone' => '081234567890',
            'payment_scheme' => 'full',
            'payment_method' => 'bank_transfer',
            'subtotal' => $total,
            'discount_amount' => 0,
            'shipping_cost' => 0,
            'total_amount' => $total,
            'amount_paid' => 0,
            'status' => Order::PENDING_PAYMENT,
            'payment_due_at' => now()->addHours(24),
        ], $attributes));
    }

    protected function addOrderItem(Order $order, Product $product, int $quantity = 1, float $unitPrice = 50000): OrderItem
    {
        $variant = $this->defaultVariant($product);

        return OrderItem::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'category_id' => $product->category_id,
            'product_name' => $product->name,
            'variant_name' => $variant->name,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'line_total' => $unitPrice * $quantity,
            'capacity_units' => max(1, (int) $product->capacity_units) * $quantity,
        ]);
    }

    protected function makeCustomOrder(Customer $customer, array $attributes = []): CustomOrder
    {
        return CustomOrder::query()->create(array_merge([
            'customer_id' => $customer->id,
            'event_type' => 'Pernikahan',
            'product_type' => 'Hantaran',
            'quantity' => 10,
            'budget' => 2000000,
            'event_date' => CarbonImmutable::today()->addDays(10)->toDateString(),
            'theme' => 'Minimalis',
            'description' => 'Butuh hantaran elegan untuk acara pernikahan.',
            'status' => CustomOrder::WAITING,
        ], $attributes));
    }

    protected function setSetting(string $key, mixed $value): void
    {
        app(SettingService::class)->set($key, $value);
    }
}
