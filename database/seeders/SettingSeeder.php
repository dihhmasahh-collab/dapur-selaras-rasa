<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'whatsapp_number',
                'value' => null,
                'group' => 'contact',
                'type' => 'string',
            ],
            [
                'key' => 'payment.dp_percentage',
                'value' => null,
                'group' => 'payment',
                'type' => 'decimal',
            ],
            [
                'key' => 'capacity.default_daily',
                'value' => null,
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
