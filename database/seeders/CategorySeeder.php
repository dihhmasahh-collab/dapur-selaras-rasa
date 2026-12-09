<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // DATA DUMMY UNTUK KEPERLUAN DEMO DAN TESTING
        $categories = [
            [
                'name' => 'Hantaran',
                'slug' => 'hantaran',
                'description' => 'Berbagai paket hantaran untuk lamaran, pernikahan, wisuda, dan acara lainnya.',
                'capacity_unit' => 'paket',
                'default_daily_capacity' => 10,
                'sort_order' => 1,
                'is_active' => true,
                'meta_title' => 'Hantaran Dapur Selaras Rasa',
            ],
            [
                'name' => 'Tumpeng',
                'slug' => 'tumpeng',
                'description' => 'Aneka pilihan tumpeng untuk acara keluarga dan berbagai perayaan.',
                'capacity_unit' => 'porsi',
                'default_daily_capacity' => 100,
                'sort_order' => 2,
                'is_active' => true,
                'meta_title' => 'Tumpeng Dapur Selaras Rasa',
            ],
            [
                'name' => 'Kue-Kuean',
                'slug' => 'kue-kuean',
                'description' => 'Berbagai pilihan kue tradisional dan modern.',
                'capacity_unit' => 'pcs',
                'default_daily_capacity' => 300,
                'sort_order' => 3,
                'is_active' => true,
                'meta_title' => 'Kue Dapur Selaras Rasa',
            ],
            [
                'name' => 'Snack Box',
                'slug' => 'snack-box',
                'description' => 'Paket snack untuk rapat, acara kantor, dan kegiatan lainnya.',
                'capacity_unit' => 'box',
                'default_daily_capacity' => 80,
                'sort_order' => 4,
                'is_active' => true,
                'meta_title' => 'Snack Box Dapur Selaras Rasa',
            ],
            [
                'name' => 'Nasi Box',
                'slug' => 'nasi-box',
                'description' => 'Paket nasi kotak dengan berbagai pilihan menu.',
                'capacity_unit' => 'box',
                'default_daily_capacity' => 100,
                'sort_order' => 5,
                'is_active' => true,
                'meta_title' => 'Nasi Box Dapur Selaras Rasa',
            ],
            [
                'name' => 'Parsel',
                'slug' => 'parsel',
                'description' => 'Paket parsel untuk hadiah dan berbagai acara spesial.',
                'capacity_unit' => 'paket',
                'default_daily_capacity' => 20,
                'sort_order' => 6,
                'is_active' => true,
                'meta_title' => 'Parsel Dapur Selaras Rasa',
            ],
        ];

        foreach ($categories as $data) {
            $category = Category::withTrashed()->updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            // Aktifkan kembali kategori jika sebelumnya di-soft-delete.
            if ($category->trashed()) {
                $category->restore();
            }
        }
    }
}
