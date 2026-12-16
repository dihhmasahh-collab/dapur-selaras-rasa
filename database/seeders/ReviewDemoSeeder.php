<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReviewDemoSeeder extends Seeder
{
    /**
     * DATA ULASAN DUMMY UNTUK DEMO KULIAH.
     *
     * Ulasan di aplikasi ini hanya bisa dibuat dari pesanan berstatus
     * "selesai", jadi seeder ini membuat pelanggan + pesanan selesai dummy
     * beserta satu ulasan untuk tiap pesanan.
     */
    public function run(): void
    {
        $area = DeliveryArea::query()->where('is_active', true)->orderBy('id')->first();

        if (! $area) {
            throw new RuntimeException('DeliveryAreaSeeder harus dijalankan terlebih dahulu.');
        }

        $items = [
            [
                'name' => 'Rina Kartika',
                'email' => 'rina.kartika@demo.local',
                'product' => 'tumpeng-mini-10-porsi',
                'quantity' => 1,
                'rating' => 5,
                'days_ago' => 34,
                'comment' => 'Tumpengnya rapi dan datang tepat waktu, lauknya masih hangat. Sambal terinya paling disukai tamu syukuran.',
            ],
            [
                'name' => 'Andi Saputra',
                'email' => 'andi.saputra@demo.local',
                'product' => 'risoles-mayo',
                'quantity' => 50,
                'rating' => 5,
                'days_ago' => 27,
                'comment' => 'Pesan 50 pcs untuk rapat kantor, kulitnya tidak berminyak dan mayo-nya banyak. Semua habis sebelum rapat selesai.',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@demo.local',
                'product' => 'seserahan-elegan',
                'quantity' => 1,
                'rating' => 5,
                'days_ago' => 21,
                'comment' => 'Seserahannya detail dan wrapping rapi, saya boleh minta warna pita. Banyak yang bertanya pesan di mana.',
            ],
            [
                'name' => 'Bayu Pratama',
                'email' => 'bayu.pratama@demo.local',
                'product' => 'nasi-box-ayam-bakar',
                'quantity' => 30,
                'rating' => 4,
                'days_ago' => 15,
                'comment' => 'Ayam bakarnya empuk dan bumbu meresap. Pengiriman lewat 15 menit dari estimasi, tapi admin sudah kabari lebih dulu.',
            ],
            [
                'name' => 'Melati Anggraini',
                'email' => 'melati.anggraini@demo.local',
                'product' => 'snack-box-premium',
                'quantity' => 40,
                'rating' => 5,
                'days_ago' => 9,
                'comment' => 'Snack box premium isinya variatif, ada risoles, lemper, dan kue basah. Kotaknya rapi jadi enak dibagikan ke tamu arisan.',
            ],
            [
                'name' => 'Hendra Wijaya',
                'email' => 'hendra.wijaya@demo.local',
                'product' => 'parsel-premium',
                'quantity' => 1,
                'rating' => 5,
                'days_ago' => 4,
                'comment' => 'Parselnya segar semua, tidak ada buah yang lembek. Cocok untuk kiriman ke relasi kerja dan kartu ucapannya rapi.',
            ],
        ];

        DB::transaction(function () use ($items, $area) {
            foreach ($items as $index => $item) {
                $product = Product::query()->where('slug', $item['product'])->first();

                if (! $product) {
                    throw new RuntimeException('Produk '.$item['product'].' belum ada. Jalankan ProductSeeder dulu.');
                }

                $user = User::firstOrCreate(
                    ['email' => $item['email']],
                    [
                        'name' => $item['name'],
                        'phone' => null,
                        'password' => 'UlasanDemo2026#',
                        'role' => 'customer',
                        'is_active' => true,
                    ]
                );

                $customer = Customer::query()->firstOrCreate(['user_id' => $user->id]);

                $eventDate = now()->subDays($item['days_ago'] + 3);
                $quantity = (int) $item['quantity'];
                $unitPrice = (float) $product->price_base;
                $total = $unitPrice * $quantity;

                $order = Order::query()->firstOrCreate(
                    ['order_number' => 'DEMO-ULASAN-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)],
                    [
                        'customer_id' => $customer->id,
                        'delivery_area_id' => $area->id,
                        'event_date' => $eventDate,
                        'delivery_method' => 'delivery',
                        'recipient_name' => $item['name'],
                        'recipient_phone' => '62812000000'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                        'delivery_address' => 'Jl. Contoh No. '.($index + 1).', Pangkalpinang (alamat dummy)',
                        'payment_scheme' => 'full',
                        'dp_percentage' => null,
                        'subtotal' => $total,
                        'discount_amount' => 0,
                        'shipping_cost' => 0,
                        'total_amount' => $total,
                        'amount_paid' => $total,
                        'status' => Order::COMPLETED,
                        'notes' => 'Pesanan dummy untuk data ulasan demo.',
                        'payment_method' => 'bank_transfer',
                    ]
                );

                OrderItem::query()->firstOrCreate(
                    [
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'category_id' => $product->category_id,
                        'product_name' => $product->name,
                        'variant_name' => null,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'line_total' => $total,
                        'capacity_units' => (int) $product->capacity_units * $quantity,
                    ]
                );

                $review = Review::query()->firstOrCreate(
                    ['order_id' => $order->id],
                    [
                        'rating' => $item['rating'],
                        'comment' => $item['comment'],
                        'is_published' => true,
                    ]
                );

                $createdAt = now()->subDays($item['days_ago']);

                if ($review->created_at === null || $review->created_at->gt($createdAt)) {
                    $review->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
                }
            }
        });
    }
}
