<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProfilPerusahaanSeeder::class,
            LayananSeeder::class,
            ArtikelSeeder::class,
            GaleriSeeder::class,
        ]);
    }
}
