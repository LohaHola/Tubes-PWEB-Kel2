<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    /**
     * Data uji: sama dengan seed default aplikasi (idempotent lewat firstOrCreate).
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            UmkmSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
