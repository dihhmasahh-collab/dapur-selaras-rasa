<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    public function run(): void
    {
        // DATA REKENING DUMMY UNTUK DEMO KULIAH.
        // Nomor rekening di bawah fiktif dan TIDAK boleh dipakai untuk transfer.
        $accounts = [
            [
                'bank_name' => 'Bank Mandiri',
                'account_number' => '1230001234567',
                'account_holder' => 'Dapur Selaras Rasa (dummy)',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'bank_name' => 'Bank Central Asia (BCA)',
                'account_number' => '8730012345',
                'account_holder' => 'Dapur Selaras Rasa (dummy)',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'bank_name' => 'Bank Sumsel Babel',
                'account_number' => '0123456789',
                'account_holder' => 'Dapur Selaras Rasa (dummy)',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'bank_name' => 'DANA (e-wallet)',
                'account_number' => '081234567890',
                'account_holder' => 'Dapur Selaras Rasa (dummy)',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($accounts as $account) {
            BankAccount::updateOrCreate(
                [
                    'bank_name' => $account['bank_name'],
                    'account_number' => $account['account_number'],
                ],
                $account
            );
        }
    }
}
