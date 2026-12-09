<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentVerificationService
{
    public function __construct(
        private readonly PricingService $pricing,
        private readonly FileService $files,
        private readonly AuditLogService $audit,
        private readonly NotificationService $notifications
    ) {
    }

    /**
     * Pelanggan mengirim bukti pembayaran. Nominal selalu dihitung server.
     */
    public function submitProof(Order $order, User $actor, UploadedFile $proof, ?string $note = null): Payment
    {
        return DB::transaction(function () use ($order, $actor, $proof, $note) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->isCancelled()) {
                throw ValidationException::withMessages(['proof' => 'Pesanan sudah dibatalkan.']);
            }

            if ($locked->isFullyPaid()) {
                throw ValidationException::withMessages(['proof' => 'Pesanan sudah lunas.']);
            }

            if ($locked->payment_method === 'cod') {
                throw ValidationException::withMessages(['proof' => 'Pesanan COD tidak memerlukan bukti transfer.']);
            }

            if (! in_array($locked->status, ['menunggu_pembayaran', 'pembayaran_diverifikasi', 'dikonfirmasi'], true)) {
                throw ValidationException::withMessages(['proof' => 'Bukti pembayaran tidak dapat dikirim pada status ini.']);
            }

            if ($locked->payments()->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['proof' => 'Masih ada bukti pembayaran yang menunggu verifikasi.']);
            }

            [$stage, $amount] = $this->nextStage($locked);

            $path = $this->files->storePrivate($proof, 'payment-proofs');

            $payment = Payment::query()->create([
                'order_id' => $locked->id,
                'method' => $locked->payment_method,
                'stage' => $stage,
                'amount' => $amount,
                'proof_path' => $path,
                'status' => 'pending',
                'paid_at' => now(),
            ]);

            $this->audit->record('payment.submitted', $payment, null, [
                'order_number' => $locked->order_number,
                'stage' => $stage,
                'amount' => $amount,
            ], $actor);

            $this->notifications->toAdmins(
                'Bukti pembayaran baru',
                'Pesanan ' . $locked->order_number . ' mengirim bukti pembayaran ' . rupiah($amount) . '.',
                ['order_id' => $locked->id, 'payment_id' => $payment->id],
                'payment'
            );

            return $payment;
        });
    }

    /**
     * Admin mencatat pelunasan COD (tunai di tempat).
     */
    public function recordCodSettlement(Order $order, User $admin, ?string $note = null): Payment
    {
        return DB::transaction(function () use ($order, $admin, $note) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isCod()) {
                throw ValidationException::withMessages(['payment' => 'Pesanan ini bukan COD.']);
            }

            if ($locked->isCancelled()) {
                throw ValidationException::withMessages(['payment' => 'Pesanan sudah dibatalkan.']);
            }

            $amount = $locked->remainingAmount();

            if ($amount <= 0) {
                throw ValidationException::withMessages(['payment' => 'Pesanan sudah lunas.']);
            }

            $payment = Payment::query()->create([
                'order_id' => $locked->id,
                'method' => 'cod',
                'stage' => 'full',
                'amount' => $amount,
                'status' => 'verified',
                'verified_by_user_id' => $admin->id,
                'verified_at' => now(),
                'paid_at' => now(),
            ]);

            $locked->amount_paid = round((float) $locked->amount_paid + $amount, 2);
            $locked->save();

            $this->recordHistory($locked, $locked->status, $locked->status, $admin, 'Pelunasan COD dicatat.');
            $this->audit->record('payment.cod_settled', $payment, null, [
                'order_number' => $locked->order_number,
                'amount' => $amount,
                'note' => $note,
            ], $admin);

            $user = $locked->customer?->user;

            if ($user !== null) {
                $this->notifications->toUser(
                    $user,
                    'Pembayaran COD dicatat',
                    'Pelunasan COD pesanan ' . $locked->order_number . ' sebesar ' . rupiah($amount) . ' telah dicatat.',
                    ['order_id' => $locked->id],
                    'payment'
                );
            }

            return $payment;
        });
    }

    public function verify(Payment $payment, User $admin): void
    {
        DB::transaction(function () use ($payment, $admin) {
            $lockedPayment = Payment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                throw ValidationException::withMessages(['payment' => 'Pembayaran ini sudah diproses.']);
            }

            $order = Order::query()->whereKey($lockedPayment->order_id)->lockForUpdate()->firstOrFail();

            if ($order->isCancelled()) {
                throw ValidationException::withMessages(['payment' => 'Pesanan sudah dibatalkan.']);
            }

            $lockedPayment->status = 'verified';
            $lockedPayment->verified_by_user_id = $admin->id;
            $lockedPayment->verified_at = now();
            $lockedPayment->paid_at = $lockedPayment->paid_at ?? now();
            $lockedPayment->rejection_reason = null;
            $lockedPayment->save();

            $order->amount_paid = round(min(
                (float) $order->total_amount,
                (float) $order->amount_paid + (float) $lockedPayment->amount
            ), 2);
            $order->save();

            $from = $order->status;

            if ($order->status === 'menunggu_pembayaran') {
                $order->status = 'pembayaran_diverifikasi';
                $order->save();
            }

            $this->recordHistory(
                $order,
                $from,
                $order->status,
                $admin,
                'Pembayaran ' . $lockedPayment->stage . ' diverifikasi sebesar ' . rupiah($lockedPayment->amount) . '.'
            );

            $this->audit->record('payment.verified', $lockedPayment, ['status' => 'pending'], [
                'status' => 'verified',
                'amount' => $lockedPayment->amount,
                'order_number' => $order->order_number,
            ], $admin);

            $user = $order->customer?->user;

            if ($user !== null) {
                $this->notifications->toUser(
                    $user,
                    'Pembayaran diverifikasi',
                    'Pembayaran pesanan ' . $order->order_number . ' sebesar ' . rupiah($lockedPayment->amount) . ' telah diverifikasi.',
                    ['order_id' => $order->id, 'payment_id' => $lockedPayment->id],
                    'payment'
                );
            }
        });
    }

    public function reject(Payment $payment, User $admin, string $reason): void
    {
        $reason = trim($reason);

        if (mb_strlen($reason) < 3) {
            throw ValidationException::withMessages(['rejection_reason' => 'Alasan penolakan minimal 3 karakter.']);
        }

        DB::transaction(function () use ($payment, $admin, $reason) {
            $lockedPayment = Payment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                throw ValidationException::withMessages(['payment' => 'Pembayaran ini sudah diproses.']);
            }

            $lockedPayment->status = 'rejected';
            $lockedPayment->verified_by_user_id = $admin->id;
            $lockedPayment->verified_at = now();
            $lockedPayment->rejection_reason = $reason;
            $lockedPayment->save();

            $order = $lockedPayment->order;

            $this->audit->record('payment.rejected', $lockedPayment, ['status' => 'pending'], [
                'status' => 'rejected',
                'reason' => $reason,
            ], $admin);

            $user = $order?->customer?->user;

            if ($user !== null) {
                $this->notifications->toUser(
                    $user,
                    'Bukti pembayaran ditolak',
                    'Bukti pembayaran pesanan ' . $order->order_number . ' ditolak. Alasan: ' . $reason,
                    ['order_id' => $order->id],
                    'payment'
                );
            }
        });
    }

    /**
     * @return array{0:string,1:float}
     */
    public function nextStage(Order $order): array
    {
        if ($order->payment_scheme === 'full') {
            return ['full', $order->remainingAmount()];
        }

        if ((float) $order->amount_paid <= 0) {
            return ['dp', $this->pricing->firstPaymentAmount($order)];
        }

        return ['settlement', $order->remainingAmount()];
    }

    private function recordHistory(Order $order, ?string $from, string $to, User $actor, string $note): void
    {
        OrderStatusHistory::query()->create([
            'order_id' => $order->id,
            'from_status' => $from,
            'to_status' => $to,
            'changed_by_user_id' => $actor->id,
            'note' => $note,
        ]);
    }
}
