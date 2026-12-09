<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\DeliveryArea;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CustomerDemoSeeder extends Seeder
{
    public function run(): void
    {
        $name = trim((string) config('demo-customer.name'));
        $email = strtolower(trim((string) config('demo-customer.email')));
        $phone = config('demo-customer.phone') ?: null;
        $password = (string) config('demo-customer.password');

        if (
            $name === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            throw new RuntimeException(
                'Nama atau email pelanggan demo tidak valid.'
            );
        }

        if (strlen($password) < 12) {
            throw new RuntimeException(
                'Password pelanggan demo minimal 12 karakter.'
            );
        }

        DB::transaction(function () use (
            $name,
            $email,
            $phone,
            $password
        ) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'phone' => $phone,
                    'password' => $password,
                    'role' => 'customer',
                    'is_active' => true,
                ]
            );

            if ($user->role !== 'customer') {
                throw new RuntimeException(
                    'Email pelanggan demo sudah digunakan oleh role lain.'
                );
            }

            // Buat profil customer.
            $customer = $user->customer()->firstOrCreate([]);

            // Buat keranjang pelanggan.
            $cart = $customer->cart()->firstOrCreate([]);

            // Ambil area pengiriman dummy.
            $area = DeliveryArea::where('is_active', true)
                ->orderBy('id')
                ->first();

            if (!$area) {
                throw new RuntimeException(
                    'DeliveryAreaSeeder harus dijalankan terlebih dahulu.'
                );
            }

            // Buat alamat pengiriman dummy.
            $address = Address::withTrashed()->firstOrCreate(
                [
                    'customer_id' => $customer->id,
                    'label' => 'Alamat Demo',
                ],
                [
                    'delivery_area_id' => $area->id,
                    'recipient_name' => $name,
                    'phone' => $phone ?? '00000000000',
                    'address_line' => 'Jl. Contoh No. 123, Alamat Simulasi',
                    'postal_code' => '00000',
                    'is_default' => true,
                ]
            );

            if ($address->trashed()) {
                $address->restore();
            }

            // Ambil varian produk yang sudah dibuat ProductSeeder.
            $variant = ProductVariant::where('is_active', true)
                ->orderBy('id')
                ->first();

            if (!$variant) {
                throw new RuntimeException(
                    'ProductSeeder harus dijalankan terlebih dahulu.'
                );
            }

            // Masukkan produk dummy ke keranjang.
            $cart->items()->firstOrCreate(
                ['product_variant_id' => $variant->id],
                ['quantity' => 2]
            );
        });
    }
}
