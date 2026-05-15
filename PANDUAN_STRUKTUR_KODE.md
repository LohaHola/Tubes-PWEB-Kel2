# 📚 PANDUAN LENGKAP STRUKTUR KODE PROYEK LARAVEL

Dokumen ini menjelaskan secara detail bagaimana struktur, cara kerja, dan komponen-komponen utama dalam proyek **Asiyah Poultry Shop** yang dibangun dengan **Laravel 13**.

---

## 📋 DAFTAR ISI

1. [Gambaran Umum Proyek](#gambaran-umum-proyek)
2. [Struktur Folder dan Fungsinya](#struktur-folder-dan-fungsinya)
3. [Arsitektur MVC (Model-View-Controller)](#arsitektur-mvc)
4. [Cara Kerja Routing](#cara-kerja-routing)
5. [Database dan Models](#database-dan-models)
6. [Controllers dan Business Logic](#controllers-dan-business-logic)
7. [Views dan Template Engine Blade](#views-dan-template-engine-blade)
8. [Asset Building (Vite dan Tailwind CSS)](#asset-building)
9. [Cara Setup dan Menjalankan Aplikasi](#cara-setup-dan-menjalankan)
10. [Alur Request HTTP](#alur-request-http)
11. [Konvensi dan Best Practices](#konvensi-dan-best-practices)

---

## 🎯 GAMBARAN UMUM PROYEK

**Nama Proyek:** Asiyah Poultry Shop  
**Framework:** Laravel 13 (PHP Framework modern)  
**Bahasa Pemrograman:** PHP 8.3+  
**Database:** MySQL/MariaDB (melalui Eloquent ORM)  
**Frontend:** Blade (template engine Laravel), Tailwind CSS, Alpine.js, Vite  
**Testing:** Pest PHP  

**Deskripsi:**  
Aplikasi e-commerce untuk toko produk ayam/unggas (poultry shop) dengan fitur:
- Marketplace publik untuk melihat produk
- Dashboard untuk user terdaftar
- Panel admin untuk mengelola produk, penjualan, dan user
- Sistem autentikasi dan role-based access control

---

## 📁 STRUKTUR FOLDER DAN FUNGSINYA

### Struktur Utama

```
tubes-pweb/
│
├── app/                          # Kode aplikasi utama (PHP)
│   ├── Http/                     # Logika HTTP (Controllers, Middleware, Requests)
│   │   ├── Controllers/          # Controller - menangani business logic
│   │   ├── Middleware/           # Middleware - filter request
│   │   └── Requests/             # Form Request Validation
│   │
│   ├── Models/                   # Model Eloquent - representasi database
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Sale.php
│   │   ├── Umkm.php
│   │   └── Profile.php
│   │
│   ├── Providers/                # Service Provider - konfigurasi layanan
│   │   └── AppServiceProvider.php
│   │
│   └── View/
│       └── Components/           # Reusable Blade components
│
├── bootstrap/                    # File bootstrap aplikasi
│   ├── app.php                   # Inisialisasi aplikasi
│   ├── providers.php             # Daftar service provider
│   └── cache/                    # Cache untuk konfigurasi
│
├── config/                       # File konfigurasi (.env based)
│   ├── app.php                   # Konfigurasi aplikasi
│   ├── auth.php                  # Konfigurasi autentikasi
│   ├── database.php              # Konfigurasi database
│   ├── mail.php                  # Konfigurasi email
│   └── ... (file konfigurasi lainnya)
│
├── database/                     # Database migrations dan seeders
│   ├── migrations/               # Migrasi database (membuat tabel)
│   │   ├── *_create_users_table.php
│   │   ├── *_create_products_table.php
│   │   ├── *_create_sales_table.php
│   │   ├── *_add_role_to_users_table.php
│   │   └── ... (migrasi lainnya)
│   │
│   ├── factories/                # Factory untuk testing
│   │   └── UserFactory.php
│   │
│   └── seeders/                  # Seeder untuk mengisi data dummy
│       └── DatabaseSeeder.php
│
├── public/                       # Root folder web server (akses publik)
│   ├── index.php                 # Entry point aplikasi (pintu masuk)
│   ├── build/                    # Assets yang sudah di-build (CSS, JS)
│   │   └── manifest.json         # Mapping untuk asset versioning
│   └── robots.txt
│
├── resources/                    # Assets dan views (belum di-compile)
│   ├── css/
│   │   └── app.css               # CSS utama (Tailwind)
│   │
│   ├── js/
│   │   └── app.js                # JavaScript utama
│   │
│   └── views/                    # Blade templates (UI)
│       ├── welcome.blade.php     # Homepage
│       ├── dashboard.blade.php   # Dashboard user
│       ├── layouts/              # Layout template reusable
│       │   └── app.blade.php     # Layout utama (header, nav, footer)
│       ├── admin/                # Views untuk admin
│       │   ├── products/         # CRUD produk admin
│       │   └── users/            # Manajemen user
│       ├── user/                 # Views untuk user biasa
│       │   ├── home.blade.php
│       │   ├── produk.blade.php
│       │   └── detail.blade.php
│       ├── auth/                 # Views login/register
│       ├── profile/              # Edit profil user
│       └── components/           # Reusable component blade
│
├── routes/                       # Definisi routes (URL mapping)
│   ├── web.php                   # Routes untuk web (HTTP)
│   ├── auth.php                  # Routes autentikasi (login/register)
│   └── console.php               # Commands untuk CLI
│
├── storage/                      # File penyimpanan runtime
│   ├── app/                      # Upload file user
│   │   ├── public/               # File publik
│   │   └── private/              # File private
│   ├── framework/                # Cache, session, logs
│   └── logs/                     # Application logs
│
├── tests/                        # Testing code
│   ├── Feature/                  # Feature tests (test workflow)
│   └── Unit/                     # Unit tests (test function)
│
├── vendor/                       # Vendor packages (PHP dependencies)
│   └── (ribuan file dari composer packages)
│
├── .env                          # Environment variables (RAHASIA, jangan di-git)
├── .env.example                  # Template .env (untuk dokumentasi)
├── .gitignore                    # File/folder yang diabaikan git
├── artisan                       # CLI tool Laravel (PHP artisan)
├── composer.json                 # PHP dependencies manifest
├── composer.lock                 # Lockfile untuk composer
├── package.json                  # Node.js dependencies manifest
├── package-lock.json             # Lockfile untuk npm
├── tailwind.config.js            # Konfigurasi Tailwind CSS
├── postcss.config.js             # Konfigurasi PostCSS
├── vite.config.js                # Konfigurasi Vite bundler
├── phpunit.xml                   # Konfigurasi unit testing
├── README.md                     # Dokumentasi project
└── PANDUAN_STRUKTUR_KODE.md      # File ini
```

---

## 🏗️ ARSITEKTUR MVC (MODEL-VIEW-CONTROLLER)

MVC adalah pola desain yang memisahkan aplikasi menjadi 3 bagian:

```
┌─────────────────────────────────────────────────────────────┐
│                    BROWSER (User)                           │
└─────────────────────┬───────────────────────────────────────┘
                      │ HTTP Request
                      ▼
┌─────────────────────────────────────────────────────────────┐
│                    ROUTER (routes/web.php)                  │
│   Mencocokkan URL dengan Controller & Method                │
└─────────────────────┬───────────────────────────────────────┘
                      │
                      ▼
┌─────────────────────────────────────────────────────────────┐
│              CONTROLLER (app/Http/Controllers/)              │
│  • Menerima request dari user                               │
│  • Mengambil data dari Model                                │
│  • Mengirim data ke View                                    │
│  • Berisi business logic aplikasi                           │
└─────────────────────┬──────────────────┬────────────────────┘
                      │                  │
         ┌────────────▼──────────────┐  │
         │  MODEL (app/Models/)      │  │
         │ • Product.php             │  │
         │ • User.php                │  │
         │ • Sale.php                │  │
         │                           │  │
         │ Interaksi dengan Database │  │
         └───────────────────────────┘  │
                                        │
         ┌──────────────────────────────▼─┐
         │   VIEW (resources/views/)      │
         │ • Blade template (.blade.php) │
         │ • HTML + CSS + JavaScript     │
         │ • Menampilkan data ke user    │
         └──────────────┬─────────────────┘
                        │
                        ▼
              ┌──────────────────┐
              │  BROWSER Display │
              │   HTML Response  │
              └──────────────────┘
```

### Contoh Alur Concrete:

**User membuka halaman produk:**

```
1. Browser: GET /produk
   ↓
2. Router (web.php): GET /produk → ProductController@publicIndex
   ↓
3. Controller (ProductController.php):
   - Memanggil Product::all() ke database
   - Mendapatkan list produk
   - Return view('user.produk', compact('products'))
   ↓
4. Model (Product.php):
   - Query ke database
   - Return collection produk
   ↓
5. View (resources/views/user/produk.blade.php):
   - Menerima $products dari controller
   - Loop untuk menampilkan setiap produk
   - Generate HTML
   ↓
6. Browser: Display halaman produk dengan CSS dari Tailwind
```

---

## 🛣️ CARA KERJA ROUTING

**File: `routes/web.php`**

Routing adalah pemetaan URL → Controller Method. Setiap request HTTP diterima routing terlebih dahulu.

### Struktur Route Dasar

```php
// Syntax dasar:
Route::HTTP_METHOD('/url', [ControllerName::class, 'methodName']);

// Contoh:
Route::get('/produk', [ProductController::class, 'publicIndex']);
```

### Jenis-jenis Route:

```php
// GET - Untuk menampilkan data (membaca)
Route::get('/produk', [ProductController::class, 'publicIndex']);

// POST - Untuk membuat data baru
Route::post('/products', [ProductController::class, 'store']);

// PUT/PATCH - Untuk update data
Route::patch('/profile', [ProfileController::class, 'update']);

// DELETE - Untuk hapus data
Route::delete('/profile', [ProfileController::class, 'destroy']);

// Resource - Shortcut untuk CRUD lengkap (5 route sekaligus)
Route::resource('/admin/products', ProductController::class);
// Menghasilkan:
// GET    /admin/products          → index   (list)
// POST   /admin/products          → store   (create)
// GET    /admin/products/{id}     → show    (detail)
// PUT    /admin/products/{id}     → update  (edit)
// DELETE /admin/products/{id}     → destroy (delete)
```

### Route Groups dengan Middleware

```php
// PUBLIC (tanpa login)
Route::get('/', function () {
    return view('user.home');
});
Route::get('/produk', [ProductController::class, 'publicIndex']);

// USER (harus login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', ...);
});

// ADMIN ONLY (harus login + role admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', ...);
    Route::resource('/admin/products', ProductController::class);
});
```

**Middleware** adalah filter yang berjalan sebelum request mencapai controller:
- `auth` - Check user sudah login
- `admin` - Check user memiliki role admin

### Route Parameters

```php
// Parameter dinamis menggunakan { }
Route::get('/produk/{id}', [ProductController::class, 'show']);
// /produk/1 → $id = 1
// /produk/5 → $id = 5

// Mengakses parameter di controller:
public function show($id) {
    $product = Product::findOrFail($id);
    return view('user.detail', compact('product'));
}
```

---

## 💾 DATABASE DAN MODELS

### Arsitektur Database

```
Laravel Database
↓
Eloquent ORM (Object-Relational Mapping)
↓
Models (representasi PHP dari tabel)
↓
Database Queries
```

### File Migrasi (database/migrations/)

Migrasi adalah "blueprint" untuk membuat tabel database. Berjalan dengan `php artisan migrate`.

**Contoh dari struktur Anda:**

```php
// Migrasi: *_create_products_table.php
Schema::create('products', function (Blueprint $table) {
    $table->id();                          // PRIMARY KEY auto-increment
    $table->string('nama');                // Kolom nama (string)
    $table->integer('harga');              // Kolom harga (angka)
    $table->text('deskripsi');             // Kolom deskripsi (text panjang)
    $table->string('gambar')->nullable();  // Kolom gambar (opsional)
    $table->integer('stok');               // Kolom stok (angka)
    $table->timestamps();                  // Kolom created_at & updated_at
});
```

**Tabel yang dibuat:** products, users, sales, profiles

### Models (app/Models/)

Model adalah representasi PHP dari tabel database. Menggunakan Eloquent ORM untuk query.

#### Contoh 1: Model Product

```php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Kolom mana yang bisa di-mass assign (bulk insert)
    protected $fillable = [
        'nama', 'harga', 'deskripsi', 'gambar', 'stok'
    ];

    // Relationship: 1 product punya banyak sales
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
```

#### Cara Menggunakan Model Product

```php
// READ - Ambil semua data
$products = Product::all();

// READ - Ambil berdasarkan ID
$product = Product::find(1);
$product = Product::findOrFail(1);  // 404 jika tidak ditemukan

// READ - Filter dengan WHERE
$mahal = Product::where('harga', '>', 100000)->get();

// READ - Urutkan (latest = terbaru dulu)
$products = Product::latest()->get();

// CREATE - Buat data baru
$product = Product::create([
    'nama' => 'Ayam Broiler',
    'harga' => 50000,
    'deskripsi' => 'Ayam berkualitas tinggi',
    'stok' => 10
]);

// UPDATE - Ubah data
$product = Product::find(1);
$product->update([
    'stok' => 5
]);

// DELETE - Hapus data
$product = Product::find(1);
$product->delete();

// RELATIONSHIP - Ambil sales dari product
$product = Product::find(1);
$sales = $product->sales;  // Ambil semua penjualan produk ini
```

#### Model User

```php
class User extends Model
{
    // Kolom
    protected $fillable = [
        'name', 'email', 'password', 'role'  // role: 'user' atau 'admin'
    ];

    // Relationship: 1 user punya 1 profile
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }
}
```

---

## 🎮 CONTROLLERS DAN BUSINESS LOGIC

**File: `app/Http/Controllers/`**

Controller adalah "jantung" aplikasi - menerima request, memproses data, mengirim ke view.

### Struktur Controller

```php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // CRUD Operations:
    
    // 1. INDEX - Tampilkan list semua item (READ)
    public function index() { }
    
    // 2. CREATE - Tampilkan form untuk membuat item baru
    public function create() { }
    
    // 3. STORE - Simpan item baru ke database (CREATE)
    public function store(Request $request) { }
    
    // 4. SHOW - Tampilkan detail 1 item (READ)
    public function show($id) { }
    
    // 5. EDIT - Tampilkan form edit
    public function edit($id) { }
    
    // 6. UPDATE - Simpan perubahan ke database (UPDATE)
    public function update(Request $request, $id) { }
    
    // 7. DESTROY - Hapus dari database (DELETE)
    public function destroy($id) { }
}
```

### Contoh Lengkap: ProductController

```php
<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // PUBLIC: Tampilkan daftar produk untuk visitor
    public function publicIndex()
    {
        $products = Product::all();
        return view('user.produk', compact('products'));
    }

    // PUBLIC: Tampilkan detail 1 produk
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('user.detail', compact('product'));
    }

    // ADMIN: Daftar semua produk (untuk admin panel)
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    // ADMIN: Tampilkan form create produk
    public function create()
    {
        return view('admin.products.create');
    }

    // ADMIN: Simpan produk baru
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama'      => 'required|string',
            'harga'     => 'required|integer',
            'deskripsi' => 'required|string',
            'stok'      => 'required|integer',
            'gambar'    => 'nullable|image'
        ]);

        // Simpan ke database
        Product::create($validated);

        return redirect('/admin/products')->with('success', 'Produk berhasil ditambah!');
    }

    // ADMIN: Edit produk
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect('/admin/products')->with('success', 'Produk berhasil diubah!');
    }

    // ADMIN: Hapus produk
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect('/admin/products')->with('success', 'Produk berhasil dihapus!');
    }
}
```

---

## 🎨 VIEWS DAN TEMPLATE ENGINE BLADE

**File: `resources/views/`**

Views adalah bagian dari aplikasi yang menampilkan HTML ke user. Laravel menggunakan **Blade Template Engine**.

### Layout Utama (Header, Navigation, Footer)

**File: `resources/views/layouts/app.blade.php`**

Ini adalah template "wrapper" yang membungkus halaman lain. Setiap halaman mewarisi struktur ini.

```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asiyah Poultry Shop</title>
    
    <!-- Font dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Load CSS & JS dengan Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- CSS Variables (design tokens) -->
    <style>
        :root {
            --primary: #f97316;        /* Warna utama: orange -->
            --primary-dark: #ea580c;   /* Warna hover -->
            --dark: #0f172a;           /* Text gelap -->
            --text: #64748b;           <!-- Text abu-abu -->
            --bg: #f8fafc;             <!-- Background terang -->
            --white: #ffffff;
            --border: #e2e8f0;
            --radius: 28px;            <!-- Border radius -->
        }
    </style>
</head>
<body>
    <!-- HEADER / NAVIGATION -->
    <header class="navbar">
        <!-- Navigation bar dengan logo, menu, login/profile button -->
    </header>

    <!-- MAIN CONTENT (berubah-ubah sesuai halaman) -->
    <main class="container">
        @yield('content')  <!-- Konten halaman anak di-inject di sini -->
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <!-- Copyright, links, info -->
    </footer>
</body>
</html>
```

### Cara Kerja Blade Template

**Blade Directives** adalah syntax khusus Blade yang di-compile menjadi PHP:

```blade
<!-- 1. VARIABLE ECHO - Tampilkan variabel dari controller -->
{{ $variable }}
{{ $product->nama }}
{{ $product->harga }}

<!-- 2. HTML ESCAPE - Keamanan dari XSS -->
{{ $userInput }}    <!-- XSS-safe -->
{!! $html !!}       <!-- Raw HTML (dangerous, hanya untuk trusted content) -->

<!-- 3. CONTROL STRUCTURES -->

<!-- IF Statement -->
@if($product->stok > 0)
    <p>Stok tersedia</p>
@elseif($product->stok == 0)
    <p>Sedang kosong</p>
@else
    <p>Data tidak ditemukan</p>
@endif

<!-- FOREACH Loop -->
@foreach($products as $product)
    <div class="product-card">
        <h3>{{ $product->nama }}</h3>
        <p>Rp {{ number_format($product->harga) }}</p>
    </div>
@endforeach

<!-- FOR Loop -->
@for($i = 0; $i < 5; $i++)
    <p>Iterasi ke {{ $i }}</p>
@endfor

<!-- 4. LAYOUT INHERITANCE -->

<!-- Di halaman anak (child), extend layout parent -->
@extends('layouts.app')

<!-- Override section konten -->
@section('content')
    <h1>Halaman Produk</h1>
    <p>Ini adalah konten halaman produk</p>
@endsection

<!-- 5. CSRF TOKEN - Keamanan form -->
<form method="POST">
    @csrf  <!-- Automatically generate CSRF token -->
    <input type="text" name="nama">
    <button type="submit">Simpan</button>
</form>

<!-- 6. AUTHENTICATION CHECK -->
@auth
    <!-- Hanya tampilkan untuk user yang login -->
    <p>Halo {{ Auth::user()->name }}</p>
@endauth

@guest
    <!-- Hanya tampilkan untuk user yang belum login -->
    <a href="/login">Login</a>
@endguest

<!-- 7. AUTHORIZATION CHECK -->
@if(Auth::user()->role === 'admin')
    <a href="/admin">Admin Panel</a>
@endif

<!-- 8. BLADE COMPONENTS (Reusable UI) -->
<x-button class="primary">Klik Saya</x-button>
<x-card title="Judul Card">Konten card</x-card>
```

### Struktur Views dalam Proyek

```
resources/views/
├── layouts/
│   └── app.blade.php           # Layout utama (header, nav, footer)
│
├── admin/                      # Views untuk admin
│   ├── products/
│   │   ├── index.blade.php     # Daftar produk (admin)
│   │   ├── create.blade.php    # Form tambah produk
│   │   ├── edit.blade.php      # Form edit produk
│   │   └── show.blade.php      # Detail produk
│   └── users/
│       └── index.blade.php     # Manajemen user
│
├── user/                       # Views untuk user biasa
│   ├── home.blade.php          # Homepage publik
│   ├── produk.blade.php        # Daftar produk publik
│   └── detail.blade.php        # Detail produk
│
├── auth/                       # Views login/register
│   ├── login.blade.php
│   └── register.blade.php
│
├── profile/
│   └── edit.blade.php          # Edit profil user
│
├── components/                 # Reusable components
│   ├── button.blade.php
│   ├── card.blade.php
│   └── navbar.blade.php
│
└── welcome.blade.php           # Landing page default
```

### Contoh View Lengkap: Daftar Produk

```blade
<!-- resources/views/user/produk.blade.php -->

@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-8">
        <h1 class="text-3xl font-bold mb-8">Daftar Produk</h1>
        
        @if($products->count())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($products as $product)
                    <div class="card rounded-lg shadow-lg p-4">
                        <img src="{{ asset('storage/' . $product->gambar) }}" 
                             class="w-full h-48 object-cover rounded-lg mb-4">
                        
                        <h3 class="text-xl font-semibold">{{ $product->nama }}</h3>
                        
                        <p class="text-gray-600">{{ Str::limit($product->deskripsi, 50) }}</p>
                        
                        <p class="text-2xl font-bold text-orange-500 my-3">
                            Rp {{ number_format($product->harga) }}
                        </p>
                        
                        <p class="text-sm text-gray-500 mb-4">
                            Stok: {{ $product->stok }}
                        </p>
                        
                        <a href="/produk/{{ $product->id }}" 
                           class="btn btn-primary w-full">
                            Lihat Detail
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                <p>Belum ada produk.</p>
            </div>
        @endif
    </div>
@endsection
```

---

## ⚙️ ASSET BUILDING (VITE DAN TAILWIND CSS)

### Alur Asset Building

```
SOURCE FILES (development)
├── resources/css/app.css (Tailwind source)
├── resources/js/app.js   (JavaScript source)
│
↓ Vite Build Process
│
COMPILED FILES (production)
├── public/build/app.css     (compiled & minified)
└── public/build/app.js      (compiled & minified)
```

### File Konfigurasi

**File: `tailwind.config.js`**
```javascript
export default {
  content: [
    "./resources/views/**/*.blade.php",
    "./resources/js/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        primary: '#f97316',
        primary-dark: '#ea580c',
      },
    },
  },
  plugins: [],
}
```

**File: `vite.config.js`**
```javascript
export default {
  plugins: [
    laravel(['resources/css/app.css', 'resources/js/app.js']),
  ],
}
```

### Tailwind CSS Utility Classes

Tailwind adalah CSS framework yang menggunakan utility classes:

```html
<!-- Contoh penggunaan di Blade templates -->

<!-- Spacing (margin, padding) -->
<div class="p-4">padding 16px</div>
<div class="m-8">margin 32px</div>

<!-- Typography -->
<h1 class="text-3xl font-bold">Heading besar</h1>
<p class="text-gray-600">Text abu-abu</p>

<!-- Colors -->
<div class="bg-orange-500">Background orange</div>
<button class="bg-blue-600 text-white">Button biru</button>

<!-- Layout (Flexbox/Grid) -->
<div class="flex gap-4">
    <div class="flex-1">Kolom 1</div>
    <div class="flex-1">Kolom 2</div>
</div>

<div class="grid grid-cols-3 gap-6">
    <div>Kolom 1</div>
    <div>Kolom 2</div>
    <div>Kolom 3</div>
</div>

<!-- Responsive Design -->
<div class="text-sm md:text-lg lg:text-2xl">
    Responsive text
</div>
```

### Commands untuk Asset Building

```bash
# Development (watch for changes)
npm run dev

# Production build (minify & optimize)
npm run build
```

---

## 🚀 CARA SETUP DAN MENJALANKAN

### 1. Requirements

- PHP 8.3+
- Composer (package manager PHP)
- Node.js & npm (untuk Vite)
- Database (MySQL/MariaDB)

### 2. Setup Awal

```bash
# 1. Clone/extract project
cd tubes-pweb

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate app key (keamanan)
php artisan key:generate

# 5. Setup database di .env
# Edit .env dan set:
# DB_DATABASE=tubes_pweb
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Run migrations (buat tabel database)
php artisan migrate

# 7. Install Node.js dependencies
npm install

# 8. Build assets (CSS, JS)
npm run build
```

### 3. Menjalankan Aplikasi

**Option 1: Built-in PHP server**
```bash
php artisan serve
# Akses: http://localhost:8000
```

**Option 2: Laragon/XAMPP/Virtual Host**
```bash
# Setup di VirtualHost kemudian akses:
# http://tubes-pweb.local
```

### 4. Development Mode

Jalankan semua proses sekaligus:
```bash
composer run dev
# Menjalankan:
# - PHP server
# - Queue listener
# - Vite (watch CSS/JS)
# - Application logs
```

---

## 🔄 ALUR REQUEST HTTP

Bagaimana request dari user diproses dari awal hingga tampil di browser:

```
┌─────────────────────────────────────────────────────┐
│ 1. USER ACTION di BROWSER                           │
│    Klik link: /produk/1                             │
└──────────────────────┬────────────────────────────┬─┘
                       │                            │
                       ▼                            │
            GET /produk/1 Request                   │
                       │                            │
    ┌──────────────────▼──────────────────┐         │
    │ 2. ROUTING (routes/web.php)         │         │
    │    Cocokkan URL dengan route        │         │
    │    GET /produk/{id}  →              │         │
    │    ProductController@show($id)      │         │
    └──────────────────┬──────────────────┘         │
                       │                            │
    ┌──────────────────▼──────────────────┐         │
    │ 3. CONTROLLER (ProductController)   │         │
    │    public function show($id)        │         │
    │    {                                │         │
    │      $product = Product::find(1)   │         │
    │      return view(...)               │         │
    │    }                                │         │
    └──────────────────┬──────────────────┘         │
                       │                            │
    ┌──────────────────▼──────────────────┐         │
    │ 4. MODEL (Product.php)              │         │
    │    Query Database                   │         │
    │    SELECT * FROM products           │         │
    │    WHERE id = 1                     │         │
    └──────────────────┬──────────────────┘         │
                       │                            │
    ┌──────────────────▼──────────────────┐         │
    │ 5. DATABASE                         │         │
    │    Return product data              │         │
    │    { id: 1, nama: ..., harga: ... } │         │
    └──────────────────┬──────────────────┘         │
                       │                            │
    ┌──────────────────▼──────────────────┐         │
    │ 6. VIEW (user/detail.blade.php)     │         │
    │    Render HTML dengan data          │         │
    │    @foreach untuk loop              │         │
    │    {{ $variable }} untuk echo       │         │
    └──────────────────┬──────────────────┘         │
                       │                            │
                       ▼                            │
    HTML Response (dengan CSS/JS)                  │
                       │                            │
                       ▼                            │
                BROWSER Display                   │
                (User lihat halaman)              │
                       ▲                            │
                       └────────────────────────────┘
                    Klik link → Repeat
```

---

## 📌 KONVENSI DAN BEST PRACTICES

### Naming Conventions

Ikuti konvensi penamaan Laravel:

```
├── Models         → PascalCase, singular
│   └── Product, User, Sale (bukan Products)
│
├── Controllers    → PascalCase, nama model + Controller
│   └── ProductController, UserController
│
├── Methods        → camelCase
│   └── publicIndex(), calculateTotal()
│
├── Variables      → camelCase
│   └── $productList, $userId
│
├── Views          → kebab-case (file), camelCase (variable)
│   └── product-list.blade.php, $productList
│
└── Functions      → snake_case
    └── get_total_price(), format_price()
```

### Folder Organization

```
Models    → Database entities
Views     → UI/Templates
Controllers → Business logic
Routes    → URL mapping
Migrations → Database schema
```

### Best Practices dalam Coding

1. **Validasi Input**
   ```php
   $request->validate([
       'nama' => 'required|string|max:255',
       'harga' => 'required|numeric|min:0',
   ]);
   ```

2. **Error Handling**
   ```php
   $product = Product::findOrFail($id);  // 404 otomatis jika tidak ada
   ```

3. **Soft Delete**
   ```php
   // Hapus logis (tidak benar-benar dihapus)
   $product->delete();
   $product->restore();
   ```

4. **Eager Loading** (hindari N+1 queries)
   ```php
   // ❌ SALAH: query berulang
   $products = Product::all();
   foreach($products as $p) {
       $sales = $p->sales;  // Query per product
   }
   
   // ✅ BENAR: 1 query dengan join
   $products = Product::with('sales')->get();
   ```

5. **Authorization**
   ```php
   // Hanya admin yang bisa akses
   Route::middleware(['auth', 'admin'])->group(function () {
       // routes admin only
   });
   ```

6. **Relationship Definition**
   ```php
   // 1 Product memiliki banyak Sales
   public function sales() {
       return $this->hasMany(Sale::class);
   }
   
   // 1 Sales milik 1 Product
   public function product() {
       return $this->belongsTo(Product::class);
   }
   ```

---

## 🐛 DEBUGGING & TIPS

### Melihat Error Detail

```bash
# Lihat application logs
tail -f storage/logs/laravel.log

# Atau menggunakan Pail
php artisan pail
```

### Inspect Database Query

```php
// Lihat SQL yang di-generate
\DB::listen(function ($query) {
    echo $query->sql;
    echo $query->bindings;
});
```

### Testing

```bash
# Run tests
php artisan test

# Run specific test
php artisan test tests/Feature/ProfileTest.php
```

---

## 📚 RESOURCES BERGUNA

- **Laravel Documentation**: https://laravel.com/docs
- **Blade Template Engine**: https://laravel.com/docs/blade
- **Eloquent ORM**: https://laravel.com/docs/eloquent
- **Tailwind CSS**: https://tailwindcss.com
- **Vite**: https://vitejs.dev

---

## 📝 KESIMPULAN

Struktur proyek ini mengikuti pola MVC standard Laravel dengan:
- **Models** untuk data access
- **Controllers** untuk business logic
- **Views** untuk tampilan UI
- **Routes** untuk URL mapping
- **Migrations** untuk database schema

Semua komponen bekerja bersama untuk menghasilkan aplikasi web yang robust, scalable, dan maintainable.

**Happy Coding! 🎉**

---

**File ini dibuat pada:** 14 Mei 2026  
**Versi Laravel:** 13.0  
**PHP Version:** 8.3+
