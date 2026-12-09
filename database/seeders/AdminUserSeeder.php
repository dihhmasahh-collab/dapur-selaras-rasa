<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = trim((string) config('initial-admin.name'));
        $email = strtolower(trim((string) config('initial-admin.email')));

        if (
            $name === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            throw new RuntimeException(
                'Konfigurasi nama atau email admin belum valid.'
            );
        }

        DB::transaction(function () use ($name, $email) {
            $user = User::where('email', $email)->first();

            if ($user) {
                if ($user->role !== 'admin') {
                    throw new RuntimeException(
                        'Email sudah digunakan oleh akun non-admin.'
                    );
                }
            } else {
                $password = (string) config('initial-admin.password');

                if (strlen($password) < 12) {
                    throw new RuntimeException(
                        'Password admin minimal 12 karakter.'
                    );
                }

                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'role' => 'admin',
                    'is_active' => true,
                ]);
            }

            $user->admin()->firstOrCreate([]);
        });
    }
}
