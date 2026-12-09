<?php

namespace App\Support;

use App\Models\Order;
use Illuminate\Support\Str;

class OrderNumber
{
    public static function next(): string
    {
        $prefix = 'DSR-' . now()->format('ymd') . '-';

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $candidate = $prefix . strtoupper(Str::random(4));

            if (! Order::query()->where('order_number', $candidate)->exists()) {
                return $candidate;
            }
        }

        return $prefix . strtoupper(Str::random(8));
    }
}
