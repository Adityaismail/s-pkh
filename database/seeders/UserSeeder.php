<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['Admin Desa', 'admin@desa.id', Role::Admin],
            ['Kasi Kesejahteraan', 'kesra@desa.id', Role::KasiKesra],
            ['Kepala Desa', 'kades@desa.id', Role::Kades],
        ];

        foreach ($akun as [$name, $email, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => 'password-demo-123', // di-hash otomatis oleh cast
                    'role' => $role,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}