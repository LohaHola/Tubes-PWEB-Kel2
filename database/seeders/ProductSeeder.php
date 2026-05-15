<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Data produk contoh sebelum penambahan manual.
     */
    public function run(): void
    {
        $rows = [
            [
                'nama' => 'Ayam Broiler Premium',
                'harga' => 75000,
                'deskripsi' => 'Ayam broiler pilihan, daging lembut dan berkualitas tinggi.',
                'stok' => 50,
            ],
            [
                'nama' => 'Ayam Kampung Segar',
                'harga' => 95000,
                'deskripsi' => 'Ayam kampung asli yang dipelihara secara tradisional.',
                'stok' => 30,
            ],
            [
                'nama' => 'Telur Ayam Segar',
                'harga' => 35000,
                'deskripsi' => 'Telur ayam segar dari unggas pilihan.',
                'stok' => 80,
            ],
            [
                'nama' => 'Daging Ayam Potong',
                'harga' => 85000,
                'deskripsi' => 'Daging ayam potong segar, siap olah.',
                'stok' => 25,
            ],
        ];

        foreach ($rows as $data) {
            Product::firstOrCreate(
                ['nama' => $data['nama']],
                $data
            );
        }
    }
}
