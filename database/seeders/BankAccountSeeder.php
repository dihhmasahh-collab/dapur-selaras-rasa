<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    public function run(): void
    {
        // DATA REKENING DUMMY UNTUK DEMO.
        // Bukan rekening asli dan tidak boleh digunakan untuk transfer.
        
        BankAccount::updateOrCreate(
            [
                'bank_name' => 'BANK DEMO (SIMULASI)',
                'account_number' => '000000000000',
            ],
            [
                'account_holder' => 'DAPUR SELARAS RASA - DATA SIMULASI',
                'is_active' => false,
                'sort_order' => 99,
            ]
        );
    }
}
