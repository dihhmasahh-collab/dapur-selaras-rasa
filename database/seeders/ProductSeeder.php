<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // DATA DUMMY UNTUK DEMO DAN TESTING
        $products = [
            // HANTARAN
            [
                'category' => 'hantaran',
                'name' => 'Lamaran Sederhana',
                'slug' => 'lamaran-sederhana',
                'description' => 'Paket hantaran sederhana untuk acara lamaran.',
                'price_base' => 350000,
                'capacity_units' => 1,
                'min_order' => 1,
            ],
            [
                'category' => 'hantaran',
                'name' => 'Seserahan Elegan',
                'slug' => 'seserahan-elegan',
                'description' => 'Paket seserahan elegan dengan pilihan isi yang menarik.',
                'price_base' => 650000,
                'capacity_units' => 1,
                'min_order' => 1,
            ],

            // TUMPENG
            [
                'category' => 'tumpeng',
                'name' => 'Tumpeng Mini (10 Porsi)',
                'slug' => 'tumpeng-mini-10-porsi',
                'description' => 'Tumpeng mini untuk acara keluarga dan perayaan kecil.',
                'price_base' => 250000,
                'capacity_units' => 10,
                'min_order' => 1,
            ],
            [
                'category' => 'tumpeng',
                'name' => 'Tumpeng Sedang (15 Porsi)',
                'slug' => 'tumpeng-sedang-15-porsi',
                'description' => 'Tumpeng ukuran sedang untuk acara bersama.',
                'price_base' => 375000,
                'capacity_units' => 15,
                'min_order' => 1,
            ],

            // KUE-KUEAN
            [
                'category' => 'kue-kuean',
                'name' => 'Risoles Mayo',
                'slug' => 'risoles-mayo',
                'description' => 'Risoles dengan isian mayo yang lezat.',
                'price_base' => 6000,
                'capacity_units' => 1,
                'min_order' => 10,
            ],
            [
                'category' => 'kue-kuean',
                'name' => 'Lemper Ayam',
                'slug' => 'lemper-ayam',
                'description' => 'Lemper berisi ayam dengan cita rasa gurih.',
                'price_base' => 7000,
                'capacity_units' => 1,
                'min_order' => 10,
            ],

            // SNACK BOX
            [
                'category' => 'snack-box',
                'name' => 'Snack Box Standard',
                'slug' => 'snack-box-standard',
                'description' => 'Paket snack untuk rapat dan acara sederhana.',
                'price_base' => 18000,
                'capacity_units' => 1,
                'min_order' => 1,
            ],
            [
                'category' => 'snack-box',
                'name' => 'Snack Box Premium',
                'slug' => 'snack-box-premium',
                'description' => 'Paket snack pilihan dengan variasi menu premium.',
                'price_base' => 25000,
                'capacity_units' => 1,
                'min_order' => 1,
            ],

            // NASI BOX
            [
                'category' => 'nasi-box',
                'name' => 'Nasi Box Ayam Goreng',
                'slug' => 'nasi-box-ayam-goreng',
                'description' => 'Nasi kotak dengan lauk ayam goreng dan pelengkap.',
                'price_base' => 25000,
                'capacity_units' => 1,
                'min_order' => 1,
            ],
            [
                'category' => 'nasi-box',
                'name' => 'Nasi Box Ayam Bakar',
                'slug' => 'nasi-box-ayam-bakar',
                'description' => 'Nasi kotak dengan lauk ayam bakar dan pelengkap.',
                'price_base' => 30000,
                'capacity_units' => 1,
                'min_order' => 1,
            ],

            // PARSEL
            [
                'category' => 'parsel',
                'name' => 'Parsel Snack Keluarga',
                'slug' => 'parsel-snack-keluarga',
                'description' => 'Paket parsel berisi pilihan makanan ringan.',
                'price_base' => 250000,
                'capacity_units' => 1,
                'min_order' => 1,
            ],
            [
                'category' => 'parsel',
                'name' => 'Parsel Premium',
                'slug' => 'parsel-premium',
                'description' => 'Paket parsel premium untuk hadiah dan acara spesial.',
                'price_base' => 450000,
                'capacity_units' => 1,
                'min_order' => 1,
            ],
        ];

        foreach ($products as $data) {
            $category = Category::where(
                'slug',
                $data['category']
            )->first();

            if (!$category) {
                throw new RuntimeException(
                    "Kategori {$data['category']} tidak ditemukan."
                );
            }

            unset($data['category']);

            $product = Product::withTrashed()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    ...$data,
                    'category_id' => $category->id,
                    'is_active' => true,
                    'meta_title' => $data['name'] . ' - Dapur Selaras Rasa',
                ]
            );

            // Pulihkan produk jika sebelumnya di-soft-delete.
            if ($product->trashed()) {
                $product->restore();
            }

            // Setiap produk diberi varian default.
            // CartItem membutuhkan product_variant_id.
            $product->variants()->updateOrCreate(
                ['name' => 'Reguler'],
                [
                    'price_adjustment' => 0,
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );
        }
    }
}
