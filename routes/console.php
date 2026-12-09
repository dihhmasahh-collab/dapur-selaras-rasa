<?php

use App\Models\Order;
use App\Services\CapacityService;
use App\Services\OrderStatusService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('orders:auto-cancel', function (OrderStatusService $statuses) {
    $cancelled = 0;
    $failed = 0;

    Order::query()
        ->where('status', 'menunggu_pembayaran')
        ->where('amount_paid', 0)
        ->where('payment_method', '!=', 'cod')
        ->whereNotNull('payment_due_at')
        ->where('payment_due_at', '<=', now())
        ->whereDoesntHave('payments', fn ($query) => $query->where('status', 'pending'))
        ->select('id')
        ->chunkById(100, function ($orders) use ($statuses, &$cancelled, &$failed) {
            foreach ($orders as $order) {
                try {
                    $statuses->cancel(
                        $order,
                        null,
                        'Dibatalkan otomatis karena pembayaran melewati batas 24 jam.',
                        'system'
                    );
                    $cancelled++;
                } catch (\Throwable $exception) {
                    $failed++;
                    report($exception);
                }
            }
        });

    $this->info("Auto-cancel selesai. Dibatalkan: {$cancelled}. Gagal: {$failed}.");

    return self::SUCCESS;
})->purpose('Batalkan otomatis pesanan menunggu pembayaran yang melewati batas waktu');

Artisan::command('capacity:recalculate {date?}', function (CapacityService $capacity) {
    $date = (string) ($this->argument('date') ?? now()->toDateString());
    $affected = $capacity->recalculate($date);

    $this->info("Rekonsiliasi kapasitas {$date}: {$affected} kategori diperbarui.");

    return self::SUCCESS;
})->purpose('Rekonsiliasi reserved_units kapasitas harian dari pesanan aktif');

Schedule::command('orders:auto-cancel')->everyTenMinutes()->withoutOverlapping();
Schedule::command('capacity:recalculate')->dailyAt('01:00')->withoutOverlapping();
