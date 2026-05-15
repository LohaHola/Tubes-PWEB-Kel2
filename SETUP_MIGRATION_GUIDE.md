# 🚀 PANDUAN SETUP & MIGRATION LENGKAP

## Quick Start

Jalankan perintah ini di terminal (PowerShell/CMD) di folder project:

```bash
cd c:\laragon\www\tubes-pweb
php artisan migrate:fresh
```

Jika berhasil, database akan dibuat dengan semua tables termasuk `umkm`.

---

## ⚠️ Jika Ada Error "PARSE ERROR" di Tinker

Ini adalah issue yang diketahui di beberapa setup Laragon dengan versi tertentu.

### ❌ JANGAN:
- Jangan gunakan `php artisan tinker` langsung
- Jangan jalankan command di dalam PsyShell

### ✅ SOLUSI 1 (Recommended): Bypass Tinker

```bash
# Buka artisan tanpa tinker
# Di file artisan di root project, comment line Tinker atau gunakan:

# Method A: Gunakan file SQL langsung
mysql -u root db_tubes_pweb < database/test-data.sql

# Method B: Gunakan phpMyAdmin
# 1. Buka http://localhost/phpmyadmin
# 2. Select database: db_tubes_pweb
# 3. Import file: database/test-data.sql
```

### ✅ SOLUSI 2: Fix Tinker

```bash
# 1. Hapus tinker vendor folder
rm -Recurse -Force .\vendor\psy

# 2. Jalankan migrations
php artisan migrate:fresh

# 3. Import SQL test data
mysql -u root db_tubes_pweb < database/test-data.sql

# 4. Reinstall tinker
composer require laravel/tinker
```

### ✅ SOLUSI 3: Upgrade Laragon

```bash
# Download versi terbaru dari https://laragon.org
# Install ulang
# Atau:
# 1. Update PHP ke versi terbaru
# 2. Update Composer
# 3. Run composer install ulang
composer install
```

---

## ✅ Cara Verifikasi Semua Berhasil

### 1. Check Database dan Tables

```bash
# Buka MySQL CLI atau phpMyAdmin
# Verify tables exist:
SHOW TABLES;
# Output harus mencakup:
# - users
# - products
# - umkm
# - sales
# - profiles
# - migrations
```

### 2. Check Test Data Terisi

```bash
# Buka phpMyAdmin atau MySQL
USE db_tubes_pweb;

# Check users
SELECT * FROM users;
# Expected: 2 rows (admin + user biasa)

# Check products
SELECT * FROM products;
# Expected: 4 rows dengan data produk

# Check umkm
SELECT * FROM umkm;
# Expected: 1 row dengan data Asiyah Poultry Shop
```

### 3. Test di Browser

1. Buka http://localhost:8000
2. Login dengan `admin@poultry.local` / `password123`
3. Verifikasi: Langsung redirect ke /admin (bukan /dashboard)
4. Lihat navbar: Ada menu "Produk" atau "Kelola Produk"?
5. Klik "Tambah Produk" → Form harus muncul

---

## 📊 Database Structure

### Users Table
```
- id (INT, PK)
- name (VARCHAR)
- email (VARCHAR, UNIQUE)
- email_verified_at (TIMESTAMP, nullable)
- password (VARCHAR)
- role (VARCHAR) → 'admin' atau 'user'
- remember_token (VARCHAR, nullable)
- created_at, updated_at
```

### Products Table
```
- id (INT, PK)
- nama (VARCHAR)
- harga (INT)
- deskripsi (TEXT)
- stok (INT)
- gambar (VARCHAR, nullable)
- created_at, updated_at
```

### UMKM Table (BARU)
```
- id (INT, PK)
- nama (VARCHAR)
- deskripsi (TEXT)
- alamat (VARCHAR)
- no_hp (VARCHAR)
- created_at, updated_at
```

### Sales Table
```
- id (INT, PK)
- product_id (INT, FK)
- jumlah_terjual (INT)
- tanggal (DATE)
- created_at, updated_at
```

### Profiles Table
```
- id (INT, PK)
- user_id (INT, FK)
- phone (VARCHAR, nullable)
- address (TEXT, nullable)
- created_at, updated_at
```

---

## 🔄 Workflow Lengkap

```
1. Buka Terminal/PowerShell
   ↓
2. cd c:\laragon\www\tubes-pweb
   ↓
3. Pilih salah satu:

   OPTION A (Normal - jika tidak ada error):
   $ php artisan migrate:fresh
   ↓
   Database siap ✅

   OPTION B (Jika ada Tinker error):
   $ mysql -u root db_tubes_pweb < database/test-data.sql
   ↓
   Database + data test siap ✅

   OPTION C (Via phpMyAdmin):
   1. Open http://localhost/phpmyadmin
   2. Select db_tubes_pweb
   3. Import > test-data.sql
   ↓
   Database + data test siap ✅
   ↓
4. Jalankan server:
   $ php artisan serve
   ↓
5. Buka browser:
   http://localhost:8000
   ↓
6. Test login dengan:
   Email: admin@poultry.local
   Pass: password123
   ↓
7. Verifikasi redirect ke /admin ✅
```

---

## 🐛 Troubleshooting

### Error: "Unknown database 'db_tubes_pweb'"
```bash
# Solution: MySQL belum running
# Cek:
# 1. Laragon sudah started?
# 2. MySQL service running?
# 3. Coba restart Laragon
```

### Error: "PARSE ERROR from Tinker"
```bash
# Solution: Lihat "JIKA ADA ERROR TINKER" di atas
# Gunakan SOLUSI 1, 2, atau 3
```

### Admin tidak redirect ke /admin
```bash
# Check:
# 1. Role field di users table berisi 'admin'?
# 2. app/Http/Middleware/AdminMiddleware.php ada?
# 3. Middleware registered di kernel?
# 4. Route auth middleware applied?
```

### Tombol back di profile tidak muncul
```bash
# Check:
# 1. File resources/views/profile/edit.blade.php ada?
# 2. Tombol sudah di-add di akhir file?
# 3. Cache blade di-clear: php artisan view:clear
```

---

## 📱 Login Credentials Test

| Role | Email | Password | Expected Action |
|------|-------|----------|-----------------|
| Admin | admin@poultry.local | password123 | → /admin panel |
| User | user@poultry.local | password123 | → /dashboard |

---

## ✨ Features Yang Sudah Perbaiki

1. ✅ UMKM Table Created
2. ✅ Admin Redirect to /admin
3. ✅ Profile Back Button
4. ✅ Admin Blocked from Shopping
5. ✅ Admin Can Add Products
6. ✅ Test Data Available

---

**Selamat! Aplikasi siap untuk di-test dan digunakan! 🎉**
