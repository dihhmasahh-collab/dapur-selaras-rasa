<?php

namespace App\Services;

use App\Models\Address;
use App\Models\BlockedDate;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use App\Models\User;
use App\Support\OrderNumber;
use App\Support\SettingService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private readonly CapacityService $capacity,
        private readonly VoucherService $vouchers,
        private readonly PricingService $pricing,
        private readonly CartService $cart,
        private readonly SettingService $settings,
        private readonly AuditLogService $audit,
        private readonly NotificationService $notifications
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function placeOrder(Customer $customer, array $data): Order
    {
        return DB::transaction(function () use ($customer, $data) {
            $cart = Cart::query()
                ->where('customer_id', $customer->id)
                ->with(['items.variant.product.category'])
                ->lockForUpdate()
                ->first();

            if ($cart === null || $cart->items->isEmpty()) {
                throw ValidationException::withMessages(['checkout' => 'Keranjang belanja masih kosong.']);
            }

            $eventDate = CarbonImmutable::parse((string) $data['event_date'])->startOfDay();

            if ($eventDate->lt(CarbonImmutable::today())) {
                throw ValidationException::withMessages(['event_date' => 'Tanggal acara tidak boleh di masa lalu.']);
            }

            if (BlockedDate::query()->whereDate('date', $eventDate->toDateString())->where('is_closed', true)->exists()) {
                throw ValidationException::withMessages(['event_date' => 'Tanggal tersebut ditutup untuk pesanan. Silakan pilih tanggal lain.']);
            }

            $lines = [];
            $subtotal = 0.0;

            foreach ($cart->items as $item) {
                /** @var ProductVariant|null $variant */
                $variant = $item->variant;
                $product = $variant?->product;

                if ($variant === null || $product === null || ! $variant->is_active || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'checkout' => 'Salah satu produk di keranjang sudah tidak tersedia. Hapus produk tersebut lalu coba lagi.',
                    ]);
                }

                $quantity = (int) $item->quantity;

                if ($quantity < (int) $product->min_order) {
                    throw ValidationException::withMessages([
                        'checkout' => "Minimal pesanan untuk {$product->name} adalah {$product->min_order}.",
                    ]);
                }

                $unitPrice = round((float) $product->price_base + (float) $variant->price_adjustment, 2);
                $lineTotal = round($unitPrice * $quantity, 2);

                $lines[] = [
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'category_id' => $product->category_id,
                    'product_name' => $product->name,
                    'variant_name' => $variant->name,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                    'capacity_units' => max(1, (int) $product->capacity_units) * $quantity,
                ];

                $subtotal += $lineTotal;
            }

            $deliveryMethod = (string) ($data['delivery_method'] ?? 'delivery');
            $deliveryArea = null;
            $shipping = 0.0;

            if ($deliveryMethod === 'delivery') {
                $deliveryArea = DeliveryArea::query()
                    ->where('is_active', true)
                    ->find($data['delivery_area_id'] ?? null);

                if ($deliveryArea === null) {
                    throw ValidationException::withMessages(['delivery_area_id' => 'Pilih area pengiriman yang tersedia.']);
                }

                $shipping = round((float) $deliveryArea->shipping_cost, 2);
            } else {
                $deliveryMethod = 'pickup';
            }

            [$recipientName, $recipientPhone, $deliveryAddress] = $this->recipient($customer, $data, $deliveryMethod);

            $voucher = $this->vouchers->validate(
                $data['voucher_code'] ?? null,
                $customer,
                $subtotal,
                true
            );

            $discount = $this->vouchers->discountFor($voucher, $subtotal);
            $total = $this->pricing->grandTotal($subtotal, $discount, $shipping);

            $paymentMethod = (string) ($data['payment_method'] ?? 'bank_transfer');

            if (! array_key_exists($paymentMethod, config('shop.payment_methods', []))) {
                throw ValidationException::withMessages(['payment_method' => 'Metode pembayaran tidak valid.']);
            }

            if ($paymentMethod === 'cod' && ! $this->settings->bool('cod_enabled', false)) {
                throw ValidationException::withMessages(['payment_method' => 'Pembayaran COD sedang tidak tersedia.']);
            }

            $paymentScheme = (string) ($data['payment_scheme'] ?? 'full');

            if ($paymentMethod === 'cod') {
                $paymentScheme = 'full';
            }

            if (! array_key_exists($paymentScheme, config('shop.payment_schemes', []))) {
                throw ValidationException::withMessages(['payment_scheme' => 'Skema pembayaran tidak valid.']);
            }

            $dpPercentage = null;

            if ($paymentScheme === 'dp') {
                $dpPercentage = $this->pricing->configuredDpPercentage() ?? 50.0;
            }

            $order = Order::query()->create([
                'order_number' => OrderNumber::next(),
                'customer_id' => $customer->id,
                'voucher_id' => $voucher?->id,
                'delivery_area_id' => $deliveryArea?->id,
                'event_date' => $eventDate->toDateString(),
                'delivery_method' => $deliveryMethod,
                'recipient_name' => $recipientName,
                'recipient_phone' => $recipientPhone,
                'delivery_address' => $deliveryAddress,
                'payment_scheme' => $paymentScheme,
                'dp_percentage' => $dpPercentage,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'shipping_cost' => $shipping,
                'total_amount' => $total,
                'amount_paid' => 0,
                'status' => 'menunggu_pembayaran',
                'notes' => $data['notes'] ?? null,
                'payment_method' => $paymentMethod,
                'payment_due_at' => $paymentMethod === 'cod'
                    ? null
                    : now()->addHours((int) config('shop.payment_due_hours', 24)),
            ]);

            foreach ($lines as $line) {
                $order->items()->create($line);
            }

            if ($voucher !== null) {
                $this->vouchers->recordUsage($order, $voucher, $subtotal);
            }

            $this->capacity->reserve($order);

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => 'menunggu_pembayaran',
                'changed_by_user_id' => $customer->user_id,
                'note' => 'Pesanan dibuat.',
            ]);

            $this->audit->record('order.created', $order, null, [
                'order_number' => $order->order_number,
                'total_amount' => $order->total_amount,
                'payment_method' => $order->payment_method,
            ], $customer->user);

            $this->notifications->toAdmins(
                'Pesanan baru diterima',
                'Pesanan ' . $order->order_number . ' dari ' . $recipientName . ' menunggu pembayaran.',
                ['order_id' => $order->id],
                'order'
            );

            if ($customer->user !== null) {
                $this->notifications->toUser(
                    $customer->user,
                    'Pesanan berhasil dibuat',
                    'Pesanan ' . $order->order_number . ' berhasil dibuat. Segera selesaikan pembayaran.',
                    ['order_id' => $order->id],
                    'order'
                );
            }

            $this->cart->clear($customer);

            return $order->fresh(['items', 'deliveryArea']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{0:string,1:string,2:?string}
     */
    private function recipient(Customer $customer, array $data, string $deliveryMethod): array
    {
        $address = null;

        if (! empty($data['address_id'])) {
            $address = Address::query()
                ->where('customer_id', $customer->id)
                ->find($data['address_id']);

            if ($address === null) {
                throw ValidationException::withMessages(['address_id' => 'Alamat tidak ditemukan.']);
            }
        }

        $name = trim((string) ($data['recipient_name'] ?? $address?->recipient_name ?? $customer->user?->name ?? ''));
        $phone = trim((string) ($data['recipient_phone'] ?? $address?->phone ?? $customer->user?->phone ?? ''));
        $line = trim((string) ($data['delivery_address'] ?? $address?->address_line ?? ''));

        if ($name === '' || $phone === '') {
            throw ValidationException::withMessages([
                'recipient_name' => 'Nama dan nomor telepon penerima wajib diisi.',
            ]);
        }

        if ($deliveryMethod === 'delivery' && $line === '') {
            throw ValidationException::withMessages([
                'delivery_address' => 'Alamat pengiriman wajib diisi untuk metode kirim.',
            ]);
        }

        return [$name, $phone, $line === '' ? null : $line];
    }
}
