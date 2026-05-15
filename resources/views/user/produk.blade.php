<x-app-layout>

    <x-slot name="header">
        <h2 class="page-title">
            Daftar Produk
        </h2>
    </x-slot>

    <style>

        :root{

            --primary:#f97316;
            --primary-dark:#ea580c;

            --secondary:#16a34a;

            --dark:#0f172a;
            --text:#475569;

            --bg:#ffffff;
            --white:#ffffff;

            --border:#e2e8f0;

            --shadow:
                0 10px 30px rgba(15,23,42,.05),
                0 20px 60px rgba(15,23,42,.04);

            --radius:28px;
        }

        .products-section{

            width:100%;
            padding:.5rem 0 3rem;
        }

        /* HEADER */

        .products-header{

            display:flex;
            justify-content:flex-end;
            align-items:center;
            flex-wrap:wrap;
            gap:1rem;

            margin-bottom:2rem;
        }

        .btn-tambah-produk{

            margin-right:auto;

            display:inline-flex;
            align-items:center;
            gap:.45rem;

            padding:.9rem 1.4rem;

            border-radius:18px;

            font-size:.9rem;
            font-weight:800;

            color:white;

            background:linear-gradient(
                135deg,
                var(--primary),
                var(--primary-dark)
            );

            box-shadow:
                0 12px 28px rgba(249,115,22,.22);

            text-decoration:none;

            transition:.25s ease;
        }

        .btn-tambah-produk:hover{

            transform:translateY(-2px);
        }

        .products-count{

            padding:1rem 1.2rem;

            border-radius:20px;

            background:white;

            border:1px solid #f1f5f9;

            box-shadow:var(--shadow);

            font-size:.9rem;
            font-weight:700;

            color:#334155;
        }

        /* GRID */

        .products-grid{

            display:grid;

            grid-template-columns:
                repeat(auto-fill,minmax(280px,1fr));

            gap:1.6rem;
        }

        /* CARD */

        .product-card{

            position:relative;

            background:white;

            border:1px solid #f1f5f9;

            border-radius:30px;

            overflow:hidden;

            transition:.3s ease;

            box-shadow:var(--shadow);
        }

        .product-card:hover{

            transform:translateY(-6px);

            box-shadow:
                0 20px 40px rgba(15,23,42,.08);
        }

        /* IMAGE */

        .product-image{

            position:relative;

            width:100%;
            height:240px;

            background:
                linear-gradient(
                    135deg,
                    rgba(249,115,22,.08),
                    rgba(251,146,60,.16)
                );

            display:flex;
            align-items:center;
            justify-content:center;

            overflow:hidden;
        }

        .product-image-img{

            position:absolute;

            inset:0;

            width:100%;
            height:100%;

            object-fit:cover;
        }

        .product-image span{

            font-size:5rem;
            font-weight:900;

            color:var(--primary);

            opacity:.1;
        }

        /* BADGE */

        .stock-badge{

            position:absolute;

            top:1rem;
            right:1rem;

            padding:.55rem .9rem;

            border-radius:999px;

            font-size:.72rem;
            font-weight:800;

            z-index:2;
        }

        .stock-badge.available{

            background:#dcfce7;

            color:#166534;
        }

        .stock-badge.low{

            background:#fee2e2;

            color:#991b1b;
        }

        /* BODY */

        .product-body{

            padding:1.5rem;
        }

        .product-name{

            font-size:1.08rem;
            font-weight:800;

            color:var(--dark);

            margin-bottom:.8rem;

            line-height:1.5;
        }

        .product-price{

            font-size:1.45rem;
            font-weight:900;

            color:var(--primary);

            margin-bottom:1rem;
        }

        .product-stock{

            color:var(--text);

            font-size:.92rem;

            margin-bottom:1.5rem;
        }

        .product-footer{

            display:flex;
            gap:.8rem;
        }

        /* BUTTON */

        .btn-detail{

            flex:1;

            display:flex;
            align-items:center;
            justify-content:center;

            padding:1rem;

            border-radius:18px;

            background:
                linear-gradient(
                    135deg,
                    var(--primary),
                    var(--primary-dark)
                );

            color:white;

            font-size:.9rem;
            font-weight:800;

            text-decoration:none;

            transition:.25s ease;

            box-shadow:
                0 12px 28px rgba(249,115,22,.18);
        }

        .btn-detail:hover{

            transform:translateY(-2px);
        }

        /* EMPTY */

        .empty-state{

            padding:5rem 2rem;

            text-align:center;

            background:white;

            border:1px solid #f1f5f9;

            border-radius:32px;

            box-shadow:var(--shadow);
        }

        .empty-icon{

            width:90px;
            height:90px;

            margin:auto auto 1.5rem;

            border-radius:28px;

            background:
                linear-gradient(
                    135deg,
                    rgba(249,115,22,.10),
                    rgba(251,146,60,.18)
                );

            display:flex;
            align-items:center;
            justify-content:center;

            font-size:2rem;
            font-weight:900;

            color:var(--primary);
        }

        .empty-state h3{

            font-size:1.7rem;
            font-weight:900;

            color:var(--dark);

            margin-bottom:.7rem;
        }

        .empty-state p{

            color:var(--text);

            line-height:1.7;
        }

        /* MOBILE */

        @media(max-width:768px){

            .products-grid{

                grid-template-columns:1fr;
            }

            .product-image{

                height:220px;
            }
        }

    </style>

    <div class="products-section">

        <div class="products-header">

            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('products.create') }}" class="btn-tambah-produk">
                        + Tambah Produk
                    </a>
                @endif
            @endauth

            <div class="products-count">
                {{ count($products) }} Produk Tersedia
            </div>

        </div>

        @if(count($products) > 0)

            <div class="products-grid">

                @foreach($products as $product)

                    <div class="product-card">

                        <div class="product-image">

                            <div class="stock-badge {{ $product->stok < 10 ? 'low' : 'available' }}">

                                {{ $product->stok < 10 ? 'Stok Menipis' : 'Ready Stock' }}

                            </div>

                            @if($product->gambar_url)

                                <img src="{{ $product->gambar_url }}"
                                     alt="{{ $product->nama }}"
                                     class="product-image-img"
                                     loading="lazy">

                            @else

                                <span>AP</span>

                            @endif

                        </div>

                        <div class="product-body">

                            <h3 class="product-name">
                                {{ $product->nama }}
                            </h3>

                            <div class="product-price">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </div>

                            <div class="product-stock">
                                Stok tersedia: {{ $product->stok }}
                            </div>

                            <div class="product-footer">

                                @auth

                                    <a href="/produk/{{ $product->id }}"
                                       class="btn-detail">

                                        Lihat Detail

                                    </a>

                                @else

                                    <a href="{{ route('login') }}"
                                       class="btn-detail">

                                        Login untuk Melihat

                                    </a>

                                @endauth

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty-state">

                <div class="empty-icon">
                    AP
                </div>

                <h3>
                    Belum Ada Produk
                </h3>

                <p>
                    Produk akan segera tersedia di toko kami.
                </p>

            </div>

        @endif

    </div>

</x-app-layout>