<?php

namespace App\Services;

use App\Models\CustomOrder;
use App\Models\CustomOrderFile;
use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use App\Support\OrderNumber;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomOrderService
{
    public function __construct(
        private readonly FileService $files,
        private readonly AuditLogService $audit,
        private readonly NotificationService $notifications
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $uploads
     */
    public function create(Customer $customer, array $data, array $uploads = []): CustomOrder
    {
        return DB::transaction(function () use ($customer, $data, $uploads) {
            $customOrder = CustomOrder::query()->create([
                'customer_id' => $customer->id,
                'event_type' => $data['event_type'],
                'product_type' => $data['product_type'],
                'quantity' => max(1, (int) ($data['quantity'] ?? 1)),
                'budget' => $data['budget'] ?? null,
                'event_date' => $data['event_date'] ?? null,
                'theme' => $data['theme'] ?? null,
                'description' => $data['description'],
                'status' => CustomOrder::WAITING,
            ]);

            foreach ($uploads as $file) {
                $path = $this->files->storePrivate($file, 'custom-order-files/' . $customer->id);

                CustomOrderFile::query()->create([
                    'custom_order_id' => $customOrder->id,
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'size_bytes' => $file->getSize(),
                ]);
            }

            $this->audit->record('custom_order.created', $customOrder, null, [
                'event_type' => $customOrder->event_type,
                'product_type' => $customOrder->product_type,
                'quantity' => $customOrder->quantity,
            ], $customer->user);

            $this->notifications->toAdmins(
                'Pengajuan custom order baru',
                ($customer->user?->name ?? 'Pelanggan') . ' mengajukan custom order ' . $customOrder->event_type . '.',
                ['custom_order_id' => $customOrder->id],
                'custom_order'
            );

            return $customOrder->fresh('files');
        });
    }

    public function offer(CustomOrder $customOrder, User $admin, float $price, ?string $note): void
    {
        if ($price <= 0) {
            throw ValidationException::withMessages(['offer_price' => 'Harga penawaran harus lebih dari 0.']);
        }

        DB::transaction(function () use ($customOrder, $admin, $price, $note) {
            $locked = CustomOrder::query()->whereKey($customOrder->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== CustomOrder::WAITING) {
                throw ValidationException::withMessages(['offer_price' => 'Penawaran hanya dapat dikirim pada status menunggu penawaran.']);
            }

            $locked->forceFill([
                'offer_price' => $price,
                'offer_note' => $note,
                'status' => CustomOrder::OFFERED,
                'offered_at' => now(),
            ])->save();

            $this->audit->record('custom_order.offered', $locked, ['status' => CustomOrder::WAITING], [
                'status' => CustomOrder::OFFERED,
                'offer_price' => $price,
            ], $admin);

            $user = $locked->customer?->user;

            if ($user !== null) {
                $this->notifications->toUser(
                    $user,
                    'Penawaran custom order tersedia',
                    'Admin mengirim penawaran ' . rupiah($price) . ' untuk custom order Anda. Silakan tinjau dan beri respons.',
                    ['custom_order_id' => $locked->id],
                    'custom_order'
                );
            }
        });
    }

    public function respond(CustomOrder $customOrder, User $actor, bool $accept, ?string $note = null): void
    {
        DB::transaction(function () use ($customOrder, $actor, $accept, $note) {
            $locked = CustomOrder::query()->whereKey($customOrder->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== CustomOrder::OFFERED) {
                throw ValidationException::withMessages(['response' => 'Penawaran ini sudah tidak dapat direspons.']);
            }

            $from = $locked->status;
            $locked->status = $accept ? CustomOrder::ACCEPTED : CustomOrder::REJECTED;
            $locked->responded_at = now();
            $locked->save();

            $this->audit->record('custom_order.responded', $locked, ['status' => $from], [
                'status' => $locked->status,
                'note' => $note,
            ], $actor);

            $this->notifications->toAdmins(
                $accept ? 'Penawaran custom order disetujui' : 'Penawaran custom order ditolak',
                'Pelanggan ' . ($actor->name) . ' ' . ($accept ? 'menyetujui' : 'menolak') . ' penawaran custom order #' . $locked->id . '.',
                ['custom_order_id' => $locked->id],
                'custom_order'
            );
        });
    }

    /**
     * Konversi custom order yang disetujui menjadi order. Total = offer_price.
     *
     * @param  array<string, mixed>  $data
     */
    public function convert(CustomOrder $customOrder, User $actor, array $data): Order
    {
        return DB::transaction(function () use ($customOrder, $actor, $data) {
            $locked = CustomOrder::query()->whereKey($customOrder->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== CustomOrder::ACCEPTED) {
                throw ValidationException::withMessages(['convert' => 'Custom order belum disetujui.']);
            }

            if ($locked->order()->exists()) {
                throw ValidationException::withMessages(['convert' => 'Custom order ini sudah dikonversi menjadi pesanan.']);
            }

            if ($locked->offer_price === null || (float) $locked->offer_price <= 0) {
                throw ValidationException::withMessages(['convert' => 'Harga penawaran belum ditetapkan.']);
            }

            $customer = $locked->customer;

            if ($customer === null) {
                throw ValidationException::withMessages(['convert' => 'Data pelanggan tidak ditemukan.']);
            }

            $eventDate = $locked->event_date;
            $eventValue = $data['event_date'] ?? $eventDate?->toDateString();

            if (empty($eventValue)) {
                throw ValidationException::withMessages(['event_date' => 'Tanggal acara wajib diisi.']);
            }

            $date = CarbonImmutable::parse($eventValue)->startOfDay();

            if ($date->lt(CarbonImmutable::today())) {
                throw ValidationException::withMessages(['event_date' => 'Tanggal acara tidak boleh di masa lalu.']);
            }

            $deliveryMethod = ($data['delivery_method'] ?? 'delivery') === 'pickup' ? 'pickup' : 'delivery';
            $area = null;

            if ($deliveryMethod === 'delivery') {
                $area = DeliveryArea::query()->where('is_active', true)->find($data['delivery_area_id'] ?? null);

                if ($area === null) {
                    throw ValidationException::withMessages(['delivery_area_id' => 'Pilih area pengiriman yang tersedia.']);
                }
            }

            $paymentMethod = (string) ($data['payment_method'] ?? 'bank_transfer');

            if (! array_key_exists($paymentMethod, config('shop.payment_methods', []))) {
                throw ValidationException::withMessages(['payment_method' => 'Metode pembayaran tidak valid.']);
            }

            $total = round((float) $locked->offer_price, 2);

            $order = Order::query()->create([
                'order_number' => OrderNumber::next(),
                'customer_id' => $customer->id,
                'custom_order_id' => $locked->id,
                'delivery_area_id' => $area?->id,
                'event_date' => $date->toDateString(),
                'delivery_method' => $deliveryMethod,
                'recipient_name' => $data['recipient_name'] ?? $customer->user?->name ?? 'Pelanggan',
                'recipient_phone' => $data['recipient_phone'] ?? $customer->user?->phone ?? '-',
                'delivery_address' => $deliveryMethod === 'delivery' ? ($data['delivery_address'] ?? null) : null,
                'payment_scheme' => 'full',
                'dp_percentage' => null,
                'subtotal' => $total,
                'discount_amount' => 0,
                'shipping_cost' => 0,
                'total_amount' => $total,
                'amount_paid' => 0,
                'status' => 'menunggu_pembayaran',
                'notes' => 'Konversi custom order #' . $locked->id . '. ' . ($locked->description ?? ''),
                'payment_method' => $paymentMethod,
                'payment_due_at' => $paymentMethod === 'cod'
                    ? null
                    : now()->addHours((int) config('shop.payment_due_hours', 24)),
            ]);

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => 'menunggu_pembayaran',
                'changed_by_user_id' => $actor->id,
                'note' => 'Dibuat dari custom order #' . $locked->id . '.',
            ]);

            $this->audit->record('custom_order.converted', $locked, null, [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'total_amount' => $total,
            ], $actor);

            $this->notifications->toAdmins(
                'Custom order dikonversi',
                'Custom order #' . $locked->id . ' menjadi pesanan ' . $order->order_number . '.',
                ['order_id' => $order->id, 'custom_order_id' => $locked->id],
                'order'
            );

            return $order;
        });
    }

    public function cancel(CustomOrder $customOrder, User $actor, string $reason): void
    {
        $reason = trim($reason);

        if (mb_strlen($reason) < 5) {
            throw ValidationException::withMessages(['reason' => 'Alasan pembatalan minimal 5 karakter.']);
        }

        DB::transaction(function () use ($customOrder, $actor, $reason) {
            $locked = CustomOrder::query()->whereKey($customOrder->id)->lockForUpdate()->firstOrFail();

            if (! $locked->canBeCancelled()) {
                throw ValidationException::withMessages(['reason' => 'Custom order ini tidak dapat dibatalkan.']);
            }

            $from = $locked->status;
            $locked->status = CustomOrder::CANCELLED;
            $locked->responded_at = now();
            $locked->save();

            $this->audit->record('custom_order.cancelled', $locked, ['status' => $from], [
                'status' => CustomOrder::CANCELLED,
                'reason' => $reason,
            ], $actor);

            $this->notifications->toAdmins(
                'Custom order dibatalkan',
                'Custom order #' . $locked->id . ' dibatalkan. Alasan: ' . $reason,
                ['custom_order_id' => $locked->id],
                'custom_order'
            );
        });
    }
}
