<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        // DATA TESTIMONI DUMMY UNTUK DEMO KULIAH.
        // Nama dan isi testimoni fiktif, bukan pelanggan sungguhan.
        $items = [
            [
                'name' => 'Rina Kartika',
                'rating' => 5,
                'content' => 'Tumpeng mini-nya datang tepat waktu dan penataannya rapi banget. Keluarga sampai mengira pesan dari katering besar. Untuk syukuran 30 orang, porsinya pas dan rasanya konsisten.',
            ],
            [
                'name' => 'Andi Saputra',
                'rating' => 5,
                'content' => 'Pesan 50 snack box untuk rapat kantor, semuanya masih hangat saat tiba. Risoles mayo dan lempernya paling cepat habis. Adminnya juga responsif saat saya minta ubah jumlah H-2.',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'rating' => 5,
                'content' => 'Hantaran lamaran pesanan saya dikerjakan detail, bunganya segar dan warna wrapping-nya sesuai permintaan. Banyak yang tanya bikin di mana. Recommended untuk acara keluarga.',
            ],
            [
                'name' => 'Bayu Pratama',
                'rating' => 4,
                'content' => 'Nasi box ayam bakarnya enak, sambalnya khas Bangka dan tidak terlalu pedas. Pengiriman sempat telat 15 menit dari estimasi, tapi sudah dikabari lebih dulu lewat WhatsApp.',
            ],
            [
                'name' => 'Melati Anggraini',
                'rating' => 5,
                'content' => 'Pesan custom order menu diet untuk acara arisan, dibalas cepat lengkap dengan rincian harga. Semua tamu suka, dan saya suka karena bisa atur tanggal pengiriman sendiri.',
            ],
            [
                'name' => 'Hendra Wijaya',
                'rating' => 5,
                'content' => 'Parsel buah premium-nya rapi dan isinya segar, tidak ada yang lembek. Cocok untuk kiriman ke relasi kerja. Konfirmasi pembayaran dan resi juga jelas, jadi tenang.',
            ],
        ];

        foreach ($items as $item) {
            Testimonial::withTrashed()->firstOrCreate(
                ['name' => $item['name'], 'content' => $item['content']],
                [
                    'rating' => $item['rating'],
                    'is_published' => true,
                ]
            );
        }
    }
}
