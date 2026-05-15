<?php

namespace Database\Seeders;

use App\Models\Umkm;
use Illuminate\Database\Seeder;

class UmkmSeeder extends Seeder
{
    /**
     * Profil publik Asiyah Poultry (halaman resume Tentang UMKM).
     */
    public function run(): void
    {
        $payload = [
            'nama' => 'Asiyah Poultry Shop',
            'tagline' => 'Mitra unggas segar dan kebutuhan peternakan modern untuk rumah tangga maupun bisnis.',
            'deskripsi' => "Asiyah Poultry Shop adalah UMKM yang berfokus pada penyediaan produk unggas berkualitas—mulai dari ayam segar, telur, hingga perlengkapan peternakan skala rumahan.\n\nKami membangun kepercayaan melalui standar kebersihan, rantai dingin sederhana yang konsisten, dan layanan responsif melalui WhatsApp agar pelanggan merasa aman dan terlayani.",
            'visi' => 'Menjadi toko unggas lokal pilihan utama yang menghubungkan peternak kecil dengan konsumen akhir secara adil dan berkelanjutan.',
            'misi' => "- Menyediakan produk unggas segar dengan harga transparan setiap hari.\n- Memberi edukasi singkat kepada pelanggan tentang penyimpanan dan penanganan aman.\n- Memperkuat hubungan dengan supplier lokal untuk kualitas yang stabil.",
            'layanan' => "- Penjualan eceran & grosir kecil untuk ayam potong dan telur\n- Pre-order untuk acara keluarga atau usaha katering\n- Konsultasi ringkas kebutuhan pakan dan vitamin dasar untuk peternak pemula",
            'pencapaian' => "- Melayani ratusan pelanggan tetap di wilayah operasional\n- Kemitraan dengan peternak rakyat untuk pasokan bergilir\n- Komitmen layanan same-day untuk pesanan sebelum batas waktu yang ditetapkan",
            'alamat' => 'Jl. Merdeka No. 45, Jakarta Selatan',
            'no_hp' => '6281234567890',
        ];

        $row = Umkm::where('slug', Umkm::ASIYAH_SLUG)->first()
            ?? Umkm::where('nama', 'like', '%Asiyah%')->first();

        if ($row) {
            $row->fill(array_merge($payload, ['slug' => Umkm::ASIYAH_SLUG]))->save();

            return;
        }

        Umkm::create(array_merge($payload, ['slug' => Umkm::ASIYAH_SLUG]));
    }
}
