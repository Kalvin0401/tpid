<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KecamatanSeeder::class,
            KomoditasSeeder::class,
            UserSeeder::class,
            HargaKomoditasSeeder::class,
            UserSeeder::class,
        ]);
    }
}
