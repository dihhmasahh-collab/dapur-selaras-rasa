<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Bagaimana cara memesan di Dapur Selaras Rasa?',
                'answer' => "Pilih produk di halaman Katalog, masukkan ke keranjang, lalu lanjutkan ke checkout. Isi alamat dan area pengiriman, pilih metode pembayaran, lalu kirim pesanan. Setelah itu unggah bukti transfer pada halaman pesanan.",
            ],
            [
                'question' => 'Metode pembayaran apa yang tersedia?',
                'answer' => "Pembayaran dilakukan melalui transfer bank ke rekening yang tampil di halaman pembayaran. Anda bisa memilih bayar penuh atau DP 50% saat checkout. Pembayaran di tempat (COD) belum tersedia.",
            ],
            [
                'question' => 'Berapa lama batas waktu pembayaran?',
                'answer' => "Pesanan dengan transfer bank harus dibayar dalam 24 jam sejak checkout. Jika belum ada bukti pembayaran sampai batas waktu, pesanan dibatalkan otomatis agar kapasitas dapur bisa dipakai pelanggan lain.",
            ],
            [
                'question' => 'Area mana saja yang dilayani dan berapa ongkirnya?',
                'answer' => "Cibubur & sekitar Rp10.000; Jakarta Timur (Ciracas, Cipayung, Pondok Gede) Rp15.000; Depok & Bekasi Rp20.000; Jakarta Pusat, Selatan, Barat & Utara Rp30.000. Untuk area di luar daftar, silakan hubungi kami via WhatsApp.",
            ],
            [
                'question' => 'Apakah bisa custom order untuk acara tertentu?',
                'answer' => "Bisa. Gunakan menu Custom Order di akun Anda, jelaskan kebutuhan acara dan unggah foto referensi bila ada. Tim kami akan mengirim penawaran sebelum pesanan dibuat.",
            ],
            [
                'question' => 'Berapa lama sebelumnya sebaiknya memesan?',
                'answer' => "Untuk kue, snack box, dan nasi box disarankan 2-3 hari sebelumnya. Untuk tumpeng, hantaran, dan pesanan hajatan besar disarankan 5-7 hari sebelumnya karena kapasitas harian terbatas.",
            ],
            [
                'question' => 'Kapan jam operasional dan bagaimana menghubungi kami?',
                'answer' => "Kami melayani Senin - Sabtu, 08.00 - 20.00 WIB. Untuk pertanyaan cepat, hubungi WhatsApp kami melalui tombol yang tersedia di halaman Kontak.",
            ],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::query()->firstOrCreate(
                ['question' => $faq['question']],
                [
                    'answer' => $faq['answer'],
                    'is_published' => true,
                    'sort_order' => $index,
                ]
            );
        }
    }
}
