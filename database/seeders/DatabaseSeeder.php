<?php

namespace Database\Seeders;

use App\Models\Ekstrakurikuler;
use App\Models\Galeri;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            BeritaSeeder::class,
            EkstrakurikulerSeeder::class,
            GaleriSeeder::class
        ]);
    }
}
