<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class, // Creates all parent categories & subcategories
            HardwareSeeder::class, // Seeds PVC & PPRC pipes & fittings
            ProductSeeder::class,  // Seeds One Piece Basin & Sanitary items
        ]);
    }
}
