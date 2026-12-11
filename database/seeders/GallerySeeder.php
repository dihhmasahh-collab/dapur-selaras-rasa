<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['category' => 'tumpeng', 'title' => 'Tumpeng mini untuk syukuran keluarga', 'image_path' => 'products/product-03.jpg'],
            ['category' => 'tumpeng', 'title' => 'Tumpeng perayaan ukuran sedang', 'image_path' => 'products/product-04.jpg'],
            ['category' => 'hantaran', 'title' => 'Hantaran lamaran sederhana', 'image_path' => 'products/product-01.jpg'],
            ['category' => 'hantaran', 'title' => 'Seserahan pengantin elegan', 'image_path' => 'products/product-02.jpg'],
            ['category' => 'kue-kuean', 'title' => 'Risoles mayo hangat', 'image_path' => 'products/product-05.jpg'],
            ['category' => 'kue-kuean', 'title' => 'Lemper ayam kukus', 'image_path' => 'products/product-06.jpg'],
            ['category' => 'snack-box', 'title' => 'Snack box premium', 'image_path' => 'products/product-08.jpg'],
            ['category' => 'nasi-box', 'title' => 'Nasi box ayam bakar', 'image_path' => 'products/product-10.jpg'],
            ['category' => 'parsel', 'title' => 'Parsel buah premium', 'image_path' => 'products/product-12.jpg'],
            ['category' => 'parsel', 'title' => 'Parsel camilan keluarga', 'image_path' => 'products/product-11.jpg'],
        ];

        foreach ($items as $index => $item) {
            $category = Category::query()->where('slug', $item['category'])->first();

            Gallery::withTrashed()->firstOrCreate(
                ['image_path' => $item['image_path']],
                [
                    'category_id' => $category?->id,
                    'title' => $item['title'],
                    'is_published' => true,
                    'sort_order' => $index,
                ]
            );
        }
    }
}
