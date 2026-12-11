<?php

namespace Database\Seeders;

use App\Models\DeliveryArea;
use Illuminate\Database\Seeder;

class DeliveryAreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            [
                'name' => 'Cibubur & Sekitar',
                'shipping_cost' => 10000,
                'is_active' => true,
            ],
            [
                'name' => 'Jakarta Timur (Ciracas, Cipayung, Pondok Gede)',
                'shipping_cost' => 15000,
                'is_active' => true,
            ],
            [
                'name' => 'Depok & Bekasi',
                'shipping_cost' => 20000,
                'is_active' => true,
            ],
            [
                'name' => 'Jakarta Pusat, Selatan, Barat & Utara',
                'shipping_cost' => 30000,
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
