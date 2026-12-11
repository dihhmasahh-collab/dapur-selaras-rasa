<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        // Data kontak pribadi (WhatsApp, email, alamat) sengaja dibiarkan kosong.
        // Isi melalui panel admin agar tidak tersimpan di repositori publik.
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
                'value' => null,
                'group' => 'contact',
                'type' => 'string',
            ],
            [
                'key' => 'contact_email',
                'value' => null,
                'group' => 'contact',
                'type' => 'string',
            ],
            [
                'key' => 'business_address',
                'value' => null,
                'group' => 'contact',
                'type' => 'text',
            ],
            [
                'key' => 'instagram_url',
                'value' => null,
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
