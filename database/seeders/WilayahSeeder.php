<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(WilayahSeeder::class);

        if (app()->isProduction()) {
            $this->command->warn('Seeder demo tidak dijalankan di production.');

            return;
        }

        $this->call(UserSeeder::class);
        
        $path = database_path('data/wilayah.csv');

        if (! is_file($path)) {
            $this->command->warn('database/data/wilayah.csv tidak ditemukan, data wilayah dilewati.');

            return;
        }

        $this->command->call('wilayah:import', [
            'file' => $path,
            '--sumber' => 'seeder',
        ]);
    }
}