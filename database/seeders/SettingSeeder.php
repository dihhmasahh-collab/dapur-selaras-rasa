<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        // DATA KONTAK DUMMY UNTUK DEMO KULIAH.
        // Nomor/email/alamat di bawah BUKAN data asli; ganti lewat panel admin
        // (Pengaturan) bila ingin memakai kontak sungguhan.
        $settings = [
            [
                'key' => 'store_name',
                'value' => 'Dapur Selaras Rasa',
                'group' => 'business',
                'type' => 'string',
            ],
            [
                'key' => 'brand_tagline',
                'value' => 'Masakan rumahan khas Bangka untuk momen istimewa',
                'group' => 'business',
                'type' => 'string',
            ],
            [
                'key' => 'brand_description',
                'value' => 'Dapur Selaras Rasa menyajikan hidangan rumahan khas Bangka — dari tumpeng, kue-kuean, snack box, nasi box, hingga hantaran dan parsel. Dibuat segar setiap hari dengan bahan pilihan untuk acara keluarga, kantor, dan hajatan Anda.',
                'group' => 'business',
                'type' => 'text',
            ],
            [
                'key' => 'whatsapp_number',
                'value' => '6281234567890',
                'group' => 'contact',
                'type' => 'string',
            ],
            [
                'key' => 'contact_email',
                'value' => 'halo@daparselarasrasa.id',
                'group' => 'contact',
                'type' => 'string',
            ],
            [
                'key' => 'business_address',
                'value' => 'Jl. Merdeka No. 123, Kel. Bintang, Kec. Rangkui, Pangkalpinang, Bangka Belitung 33142 (alamat dummy)',
                'group' => 'contact',
                'type' => 'text',
            ],
            [
                'key' => 'instagram_url',
                'value' => 'https://www.instagram.com/daparselarasrasa',
                'group' => 'contact',
                'type' => 'string',
            ],
            [
                'key' => 'operational_hours',
                'value' => 'Senin - Sabtu, 08.00 - 20.00 WIB',
                'group' => 'contact',
                'type' => 'string',
            ],
            [
                'key' => 'payment.dp_percentage',
                'value' => '50',
                'group' => 'payment',
                'type' => 'decimal',
            ],
            [
                'key' => 'capacity.default_daily',
                'value' => '50',
                'group' => 'capacity',
                'type' => 'integer',
            ],
            [
                'key' => 'cod_enabled',
                'value' => 'false',
                'group' => 'payment',
                'type' => 'boolean',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
