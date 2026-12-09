<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        // DATA DUMMY PROMO UNTUK DEMO DAN TESTING
        $vouchers = [
            [
                'code' => 'DSRHEMAT10',
                'type' => 'percent',
                'value' => 10,
                'min_purchase' => 100000,
                'max_discount' => 25000,
                'quota' => 100,
                'per_customer_limit' => 1,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'DSRHEMAT20K',
                'type' => 'fixed',
                'value' => 20000,
                'min_purchase' => 150000,
                'max_discount' => null,
                'quota' => 50,
                'per_customer_limit' => 1,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(6),
                'is_active' => true,
            ],
        ];

        foreach ($vouchers as $data) {
            $voucher = Voucher::withTrashed()->firstOrCreate(
                ['code' => $data['code']],
                $data
            );

            if ($voucher->trashed()) {
                $voucher->restore();
            }
        }
    }
}
