<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SettingSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            ProductImageSeeder::class,
            GallerySeeder::class,
            FaqSeeder::class,
            TestimonialSeeder::class,
            DeliveryAreaSeeder::class,
            VoucherSeeder::class,
            BankAccountSeeder::class,
            ReviewDemoSeeder::class,
            CustomerDemoSeeder::class,
        ]);
    }
}
