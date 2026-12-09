<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderStatusService
{
    public function __construct(
        private readonly CapacityService $capacity,
        private readonly VoucherService $vouchers,
        private readonly PricingService $pricing,
        private readonly AuditLogService $audit,
        private readonly NotificationService $notifications
    ) {
    }

    public function canCancel(Order $order, ?User $actor, string $source = 'customer'): bool
    {
        if ($order->status === 'dibatalkan') {
            return false;
        }

        if ($source === 'system') {
            return $order->status === 'menunggu_pembayaran';
        }

        if ($actor?->isAdmin()) {
            return in_array($order->status, config('shop.cancellable_by_admin', []), true);
        }

        if ($actor?->isCustomer() && (int) $actor->customer?->id === (int) $order->customer_id) {
            return in_array($order->status, config('shop.cancellable_by_customer', []), true);
        }

        return false;
    }

    /**
     * Status berikut yang boleh dipilih admin pada UI.
     *
     * @return list<string>
     */
    public function nextStatuses(Order $order): array
    {
        $allowed = config('shop.order_transitions.' . $order->status, []);

        $allowed = array_values(array_filter($allowed, function (string $status) use ($order) {
            if ($status === 'pembayaran_diverifikasi') {
                return $order->payment_method === 'cod';
            }

            if ($status === 'dikonfirmasi' && $order->status === 'menunggu_pembayaran') {
                return $order->payment_method === 'cod';
            }

            if ($status === 'selesai') {
                return $this->pricing->isFullyPaid($order);
            }

            return true;
        }));

        return $allowed;
    }

    public function transition(
        Order $order,
        string $to,
        ?User $actor = null,
        ?string $note = null,
        string $source = 'admin'
    ): void {
        if (! array_key_exists($to, config('shop.order_statuses', []))) {
            throw ValidationException::withMessages(['status' => 'Status tujuan tidak dikenal.']);
        }

        if ($to === 'dibatalkan') {
            throw ValidationException::withMessages(['status' => 'Gunakan aksi pembatalan untuk status dibatalkan.']);
        }

        DB::transaction(function () use ($order, $to, $actor, $note, $source) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === $to) {
                return;
            }

            $allowed = config('shop.order_transitions.' . $locked->status, []);

            if (! in_array($to, $allowed, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Transisi status dari ' . status_label($locked->status) . ' ke ' . status_label($to) . ' tidak diizinkan.',
                ]);
            }

            if ($to === 'pembayaran_diverifikasi' && $locked->payment_method !== 'cod') {
                if ((float) $locked->amount_paid + 0.01 < $this->pricing->firstPaymentAmount($locked)) {
                    throw ValidationException::withMessages([
                        'status' => 'Pembayaran pertama belum diverifikasi.',
                    ]);
                }
            }

            if ($to === 'dikonfirmasi' && $locked->status === 'menunggu_pembayaran'
                && $locked->payment_method !== 'cod') {
                throw ValidationException::withMessages([
                    'status' => 'Verifikasi pembayaran terlebih dahulu sebelum mengonfirmasi pesanan.',
                ]);
            }

            if ($to === 'selesai' && ! $this->pricing->isFullyPaid($locked)) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan belum lunas. Selesaikan pembayaran terlebih dahulu.',
                ]);
            }

            $from = $locked->status;
            $locked->status = $to;
            $locked->save();

            $this->recordHistory($locked, $from, $to, $actor, $note);
            $this->audit->record('order.status_changed', $locked, ['status' => $from], ['status' => $to], $actor);

            $user = $locked->customer?->user;

            if ($user !== null) {
                $this->notifications->toUser(
                    $user,
                    'Status pesanan diperbarui',
                    'Pesanan ' . $locked->order_number . ' kini berstatus ' . status_label($to) . '.',
                    ['order_id' => $locked->id, 'status' => $to],
                    'order'
                );
            }

            $order->setRawAttributes($locked->getAttributes(), true);
        });
    }

    public function cancel(Order $order, ?User $actor, string $reason, string $source = 'customer'): void
    {
        $reason = trim($reason);

        if (mb_strlen($reason) < 5) {
            throw ValidationException::withMessages([
                'cancellation_reason' => 'Alasan pembatalan minimal 5 karakter.',
            ]);
        }

        DB::transaction(function () use ($order, $actor, $reason, $source) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === 'dibatalkan') {
                return;
            }

            if (! $this->canCancel($locked, $actor, $source)) {
                throw ValidationException::withMessages([
                    'cancellation_reason' => 'Pesanan ini tidak dapat dibatalkan pada status ' . status_label($locked->status) . '.',
                ]);
            }

            $from = $locked->status;

            $this->capacity->release($locked);
            $this->vouchers->releaseForOrder($locked);

            $locked->forceFill([
                'status' => 'dibatalkan',
                'cancelled_at' => now(),
                'cancelled_by_user_id' => $actor?->id,
                'cancellation_reason' => $reason,
            ])->save();

            $this->recordHistory($locked, $from, 'dibatalkan', $actor, $reason);
            $this->audit->record(
                'order.cancelled',
                $locked,
                ['status' => $from],
                ['status' => 'dibatalkan', 'reason' => $reason, 'source' => $source],
                $actor
            );

            $user = $locked->customer?->user;

            if ($user !== null) {
                $this->notifications->toUser(
                    $user,
                    'Pesanan dibatalkan',
                    'Pesanan ' . $locked->order_number . ' telah dibatalkan. Alasan: ' . $reason,
                    ['order_id' => $locked->id],
                    'order'
                );
            }

            $this->notifications->toAdmins(
                'Pesanan dibatalkan',
                'Pesanan ' . $locked->order_number . ' dibatalkan (' . $source . '). Alasan: ' . $reason,
                ['order_id' => $locked->id],
                'order'
            );

            $order->setRawAttributes($locked->getAttributes(), true);
        });
    }

    private function recordHistory(
        Order $order,
        ?string $from,
        string $to,
        ?User $actor,
        ?string $note
    ): void {
        OrderStatusHistory::query()->create([
            'order_id' => $order->id,
            'from_status' => $from,
            'to_status' => $to,
            'changed_by_user_id' => $actor?->id,
            'note' => $note,
        ]);
    }
}
