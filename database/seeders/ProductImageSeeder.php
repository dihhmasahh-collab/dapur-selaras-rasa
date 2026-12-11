<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        // Foto contoh diambil dari Wikimedia Commons (lihat IMAGE-CREDITS.md).
        // Ganti dengan foto asli produk melalui panel admin sebelum produksi.
        $images = [
            'lamaran-sederhana' => ['products/product-01.jpg', 'Hampers hantaran lamaran sederhana dengan rangkaian bunga dan kue'],
            'seserahan-elegan' => ['products/product-02.jpg', 'Hantaran seserahan pengantin elegan dengan aneka kue tampah'],
            'tumpeng-mini-10-porsi' => ['products/product-03.jpg', 'Tumpeng mini nasi kuning lengkap dengan lauk pauk'],
            'tumpeng-sedang-15-porsi' => ['products/product-04.jpg', 'Tumpeng perayaan ukuran sedang untuk acara syukuran'],
            'risoles-mayo' => ['products/product-05.jpg', 'Risoles mayo gurih dengan isian sayuran dan telur'],
            'lemper-ayam' => ['products/product-06.jpg', 'Lemper ayam kukus berbalut daun pisang'],
            'snack-box-standard' => ['products/product-07.jpg', 'Snack box berisi aneka kue basah dan kue kering'],
            'snack-box-premium' => ['products/product-08.jpg', 'Snack box premium dengan aneka kue kering'],
            'nasi-box-ayam-goreng' => ['products/product-09.jpg', 'Nasi box dengan ayam goreng, tempe, dan sayur'],
            'nasi-box-ayam-bakar' => ['products/product-10.jpg', 'Nasi box dengan ayam bakar, tempe, dan tahu'],
            'parsel-snack-keluarga' => ['products/product-11.jpg', 'Parsel buah dan camilan keluarga'],
            'parsel-premium' => ['products/product-12.jpg', 'Parsel buah premium untuk hadiah'],
        ];

        $disk = \Illuminate\Support\Facades\Storage::disk('public');

        foreach ($images as $slug => [$path, $alt]) {
            $product = Product::query()->where('slug', $slug)->first();
            if (! $product) {
                continue;
            }

            if (! $disk->exists($path)) {
                continue;
            }

            if (ProductImage::query()->where('product_id', $product->id)->exists()) {
                continue;
            }

            ProductImage::query()->create([
                'product_id' => $product->id,
                'path' => $path,
                'alt_text' => $alt,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }
    }
}
