-- Insert test data ke users table
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Toko', 'admin@poultry.local', NOW(), '$2y$12$oDqWn4L3Q2s5y8q9pK2r7eJxZ8a5b3c9d7e6f5g4h3i2j1k0l9m8', 'admin', NULL, NOW(), NOW()),
(2, 'Pembeli Biasa', 'user@poultry.local', NOW(), '$2y$12$oDqWn4L3Q2s5y8q9pK2r7eJxZ8a5b3c9d7e6f5g4h3i2j1k0l9m8', 'user', NULL, NOW(), NOW());

-- Insert test data ke products table
INSERT INTO `products` (`id`, `nama`, `harga`, `deskripsi`, `stok`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Ayam Broiler Premium', 75000, 'Ayam broiler pilihan, daging lembut dan berkualitas tinggi.', 50, NULL, NOW(), NOW()),
(2, 'Ayam Kampung Segar', 95000, 'Ayam kampung asli yang dipelihara secara tradisional.', 30, NULL, NOW(), NOW()),
(3, 'Telur Ayam Segar', 35000, 'Telur ayam segar dari unggas pilihan.', 8, NULL, NOW(), NOW()),
(4, 'Daging Ayam Potong', 85000, 'Daging ayam yang sudah dipotong sesuai kebutuhan.', 0, NULL, NOW(), NOW());

-- Insert test data ke umkm table
INSERT INTO `umkm` (`id`, `nama`, `deskripsi`, `alamat`, `no_hp`, `created_at`, `updated_at`) VALUES
(1, 'Asiyah Poultry Shop', 'Toko unggas berkualitas tinggi dengan harga terjangkau.', 'Jl. Merdeka No. 45, Jakarta Selatan', '+6281234567890', NOW(), NOW());
