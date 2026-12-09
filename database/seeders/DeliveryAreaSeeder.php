<?php

namespace Database\Seeders;

use App\Models\DeliveryArea;
use Illuminate\Database\Seeder;

class DeliveryAreaSeeder extends Seeder
{
    public function run(): void
    {
        // DATA DUMMY ONGKIR UNTUK DEMO
        $areas = [
            [
                'name' => 'Zona 1 - Dekat',
                'shipping_cost' => 10000,
                'is_active' => true,
            ],
            [
                'name' => 'Zona 2 - Menengah',
                'shipping_cost' => 15000,
                'is_active' => true,
            ],
            [
                'name' => 'Zona 3 - Jauh',
                'shipping_cost' => 20000,
                'is_active' => true,
            ],
        ];

        foreach ($areas as $data) {
            $area = DeliveryArea::withTrashed()->firstOrCreate(
                ['name' => $data['name']],
                [
                    'shipping_cost' => $data['shipping_cost'],
                    'is_active' => $data['is_active'],
                ]
            );

            if ($area->trashed()) {
                $area->restore();
            }
        }
    }
}
