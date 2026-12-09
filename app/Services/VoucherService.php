<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Voucher;
use App\Models\VoucherUsage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VoucherService
{
    public const FIELD = 'voucher';

    public function findActiveByCode(string $code, bool $lock = false): ?Voucher
    {
        $query = Voucher::query()
            ->whereRaw('UPPER(code) = ?', [mb_strtoupper(trim($code))]);

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    /**
     * Validasi penuh dan kembalikan voucher. Null bila kode kosong.
     */
    public function validate(?string $code, Customer $customer, float $subtotal, bool $lock = false): ?Voucher
    {
        $code = trim((string) $code);

        if ($code === '') {
            return null;
        }

        $voucher = $this->findActiveByCode($code, $lock);

        if ($voucher === null) {
            throw ValidationException::withMessages([self::FIELD => 'Kode voucher tidak ditemukan.']);
        }

        $now = now();

        if (! $voucher->is_active) {
            throw ValidationException::withMessages([self::FIELD => 'Voucher sedang tidak aktif.']);
        }

        if ($voucher->starts_at !== null && $voucher->starts_at->isAfter($now)) {
            throw ValidationException::withMessages([self::FIELD => 'Voucher belum dapat digunakan.']);
        }

        if ($voucher->expires_at !== null && $voucher->expires_at->isBefore($now)) {
            throw ValidationException::withMessages([self::FIELD => 'Voucher sudah kedaluwarsa.']);
        }

        if ($voucher->quota !== null && $voucher->used_count >= $voucher->quota) {
            throw ValidationException::withMessages([self::FIELD => 'Kuota voucher sudah habis.']);
        }

        if ($subtotal + 0.001 < (float) $voucher->min_purchase) {
            throw ValidationException::withMessages([
                self::FIELD => 'Minimal pembelian untuk voucher ini adalah ' . rupiah($voucher->min_purchase) . '.',
            ]);
        }

        if ($voucher->per_customer_limit !== null
            && $this->activeUsageCount($voucher->id, $customer->id) >= $voucher->per_customer_limit) {
            throw ValidationException::withMessages([
                self::FIELD => 'Batas pemakaian voucher ini untuk akun Anda sudah tercapai.',
            ]);
        }

        return $voucher;
    }

    public function activeUsageCount(int $voucherId, int $customerId): int
    {
        return VoucherUsage::query()
            ->where('voucher_id', $voucherId)
            ->where('customer_id', $customerId)
            ->whereNull('released_at')
            ->count();
    }

    public function discountFor(?Voucher $voucher, float $subtotal): float
    {
        if ($voucher === null || $subtotal <= 0) {
            return 0.0;
        }

        if ($voucher->type === 'percent') {
            $discount = $subtotal * ((float) $voucher->value / 100);

            if ($voucher->max_discount !== null) {
                $discount = min($discount, (float) $voucher->max_discount);
            }
        } else {
            $discount = (float) $voucher->value;
        }

        return round(max(0, min($discount, $subtotal)), 2);
    }

    /**
     * Catat pemakaian + increment used_count. Dipanggil dalam transaksi checkout.
     * Validasi kuota/batas pelanggan diulang setelah row lock.
     */
    public function recordUsage(Order $order, Voucher $voucher, float $subtotal): VoucherUsage
    {
        $locked = Voucher::query()->whereKey($voucher->id)->lockForUpdate()->firstOrFail();

        if (! $locked->is_active) {
            throw ValidationException::withMessages([self::FIELD => 'Voucher sedang tidak aktif.']);
        }

        if ($locked->quota !== null && $locked->used_count >= $locked->quota) {
            throw ValidationException::withMessages([self::FIELD => 'Kuota voucher sudah habis.']);
        }

        if ($locked->per_customer_limit !== null
            && $this->activeUsageCount($locked->id, $order->customer_id) >= $locked->per_customer_limit) {
            throw ValidationException::withMessages([
                self::FIELD => 'Batas pemakaian voucher ini untuk akun Anda sudah tercapai.',
            ]);
        }

        if ($subtotal + 0.001 < (float) $locked->min_purchase) {
            throw ValidationException::withMessages([
                self::FIELD => 'Minimal pembelian voucher belum terpenuhi.',
            ]);
        }

        $usage = VoucherUsage::query()->create([
            'voucher_id' => $locked->id,
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'used_at' => now(),
            'released_at' => null,
        ]);

        $locked->increment('used_count');

        return $usage;
    }

    /**
     * Lepas voucher order secara idempoten. Baris usage tidak dihapus.
     */
    public function releaseForOrder(Order $order): bool
    {
        $usage = VoucherUsage::query()
            ->where('order_id', $order->id)
            ->whereNull('released_at')
            ->first();

        if ($usage === null) {
            return false;
        }

        $affected = VoucherUsage::query()
            ->whereKey($usage->id)
            ->whereNull('released_at')
            ->update(['released_at' => now()]);

        if ($affected !== 1) {
            return false;
        }

        DB::table('vouchers')
            ->where('id', $usage->voucher_id)
            ->update([
                'used_count' => DB::raw('GREATEST(used_count - 1, 0)'),
                'updated_at' => now(),
            ]);

        return true;
    }
}
