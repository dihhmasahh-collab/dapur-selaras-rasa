<?php

namespace App\Services;

use App\Models\Category;
use App\Models\DailyCapacity;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\SettingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CapacityService
{
    public function __construct(private readonly SettingService $settings)
    {
    }

    /**
     * Urutan resolusi: daily_capacities -> categories.default_daily_capacity
     * -> settings.capacity.default_daily -> tanpa batas (null).
     */
    public function resolveMax(int $categoryId, string $date): ?int
    {
        $row = DailyCapacity::query()
            ->where('category_id', $categoryId)
            ->whereDate('date', $date)
            ->first();

        if ($row !== null) {
            return $row->capacity_max;
        }

        return $this->fallbackMax($categoryId);
    }

    public function fallbackMax(int $categoryId): ?int
    {
        $category = Category::withTrashed()->find($categoryId);

        if ($category?->default_daily_capacity !== null) {
            return (int) $category->default_daily_capacity;
        }

        return $this->settings->int('capacity.default_daily');
    }

    /**
     * @return array{max:int|null,reserved:int,remaining:int|null,percent:float|null}
     */
    public function snapshot(int $categoryId, string $date): array
    {
        $row = DailyCapacity::query()
            ->where('category_id', $categoryId)
            ->whereDate('date', $date)
            ->first();

        $max = $row !== null ? $row->capacity_max : $this->fallbackMax($categoryId);
        $reserved = $row?->reserved_units ?? 0;

        if ($max === null) {
            return [
                'max' => null,
                'reserved' => $reserved,
                'remaining' => null,
                'percent' => null,
            ];
        }

        $remaining = max(0, $max - $reserved);
        $percent = $max > 0 ? round(($reserved / $max) * 100, 1) : 0.0;

        return [
            'max' => $max,
            'reserved' => $reserved,
            'remaining' => $remaining,
            'percent' => $percent,
        ];
    }

    /**
     * Validasi + tambah reserved_units. Harus dipanggil dalam transaksi checkout
     * yang sama dengan insert order. Baris dikunci urut category_id.
     */
    public function reserve(Order $order): void
    {
        $units = $this->orderUnits($order);

        foreach ($units as $categoryId => $quantity) {
            $row = $this->lockRow((int) $categoryId, $order->event_date->toDateString());

            if ($row->capacity_max !== null && $row->reserved_units + $quantity > $row->capacity_max) {
                $categoryName = Category::withTrashed()->find($categoryId)?->name ?? 'kategori';
                $remaining = max(0, $row->capacity_max - $row->reserved_units);

                throw ValidationException::withMessages([
                    'checkout' => "Kapasitas {$categoryName} pada tanggal tersebut tidak cukup. Sisa {$remaining} unit.",
                ]);
            }

            $row->reserved_units += $quantity;
            $row->save();
        }
    }

    /**
     * Kurangi reserved_units. Idempotensi dijaga pemanggil (OrderStatusService)
     * dengan status dibatalkan + row lock.
     */
    public function release(Order $order): void
    {
        $units = $this->orderUnits($order);

        foreach ($units as $categoryId => $quantity) {
            $row = $this->lockRow((int) $categoryId, $order->event_date->toDateString());

            $row->reserved_units = max(0, $row->reserved_units - $quantity);
            $row->save();
        }
    }

    /**
     * @return array<int, int> category_id => total capacity units
     */
    private function orderUnits(Order $order): array
    {
        $rows = OrderItem::query()
            ->where('order_id', $order->id)
            ->selectRaw('category_id, SUM(capacity_units) as total_units')
            ->groupBy('category_id')
            ->pluck('total_units', 'category_id')
            ->map(fn ($value) => (int) $value)
            ->all();

        ksort($rows);

        return $rows;
    }

    private function lockRow(int $categoryId, string $date): DailyCapacity
    {
        $fallback = $this->resolveMax($categoryId, $date);

        DB::table('daily_capacities')->insertOrIgnore([
            'date' => $date,
            'category_id' => $categoryId,
            'capacity_max' => $fallback,
            'reserved_units' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DailyCapacity::query()
            ->where('category_id', $categoryId)
            ->whereDate('date', $date)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /**
     * Rekonsiliasi reserved_units dari order non-batal untuk satu tanggal.
     */
    public function recalculate(string $date, ?int $categoryId = null): int
    {
        return DB::transaction(function () use ($date, $categoryId) {
            $query = OrderItem::query()
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->whereDate('orders.event_date', $date)
                ->where('orders.status', '!=', 'dibatalkan');

            if ($categoryId !== null) {
                $query->where('order_items.category_id', $categoryId);
            }

            $totals = $query
                ->selectRaw('order_items.category_id, SUM(order_items.capacity_units) as total_units')
                ->groupBy('order_items.category_id')
                ->pluck('total_units', 'order_items.category_id');

            $affected = 0;

            foreach ($totals as $id => $units) {
                $row = $this->lockRow((int) $id, $date);
                $row->reserved_units = max(0, (int) $units);
                $row->save();
                $affected++;
            }

            return $affected;
        });
    }
}
