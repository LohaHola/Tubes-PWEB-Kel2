<x-app-layout>

    <x-slot name="header">
        <h2 class="page-title">
            Detail Produk
        </h2>
    </x-slot>

    <style>

        :root{

            --primary:#f97316;
            --primary-dark:#ea580c;

            --success:#22c55e;

            --dark:#0f172a;
            --text:#64748b;

            --bg:#ffffff;
            --white:#ffffff;

            --border:#e2e8f0;

            --shadow:
                0 10px 30px rgba(15,23,42,.05),
                0 20px 60px rgba(15,23,42,.06);

            --radius:32px;
        }

        .detail-section{

            width:100%;

            max-width:1250px;

            margin:2rem auto 4rem;
        }

        /* BREADCRUMB */

        .breadcrumb{

            display:flex;
            align-items:center;
            flex-wrap:wrap;
            gap:.5rem;

            margin-bottom:2rem;

            font-size:.9rem;
            font-weight:600;

            color:#94a3b8;
        }

        .breadcrumb a{

            color:#f97316;

            text-decoration:none;

            transition:.2s ease;
        }

        .breadcrumb a:hover{

            color:#ea580c;
        }

        /* CARD */

        .detail-card{

            background:rgba(255,255,255,.92);

            border:1px solid rgba(226,232,240,.8);

            border-radius:36px;

            overflow:hidden;

            box-shadow:var(--shadow);
        }

        .detail-grid{

            display:grid;

            grid-template-columns:460px 1fr;

            gap:0;
        }

        /* IMAGE */

        .detail-image-wrap{

            position:relative;

            background:
                linear-gradient(
                    135deg,
                    rgba(249,115,22,.08),
                    rgba(251,146,60,.15)
                );

            padding:2rem;

            min-height:560px;

            display:flex;
            align-items:center;
            justify-content:center;
        }

        .detail-image-wrap::before{

            content:'';

            position:absolute;

            width:320px;
            height:320px;

            border-radius:50%;

            background:rgba(255,255,255,.45);

            filter:blur(8px);
        }

        .detail-image{

            position:relative;

            width:100%;
            height:100%;

            max-height:500px;

            object-fit:cover;

            border-radius:28px;

            z-index:2;

            box-shadow:
                0 25px 50px rgba(15,23,42,.12);
        }

        .image-placeholder{

            position:relative;

            z-index:2;

            font-size:7rem;
            font-weight:900;

            color:#f97316;

            opacity:.18;
        }

        /* INFO */

        .detail-info{

            padding:3rem;
        }

        .stock-badge{

            display:inline-flex;
            align-items:center;
            gap:.5rem;

            padding:.7rem 1rem;

            border-radius:999px;

            font-size:.8rem;
            font-weight:800;

            margin-bottom:1.4rem;
        }

        .stock-badge.available{

            background:#dcfce7;

            color:#166534;
        }

        .stock-badge.empty{

            background:#fee2e2;

            color:#991b1b;
        }

        .detail-name{

            font-size:2.6rem;
            font-weight:900;

            line-height:1.15;

            color:#0f172a;

            margin-bottom:1rem;

            letter-spacing:-.04em;
        }

        .detail-price{

            font-size:2.2rem;
            font-weight:900;

            color:#f97316;

            margin-bottom:2rem;
        }

        /* META */

        .detail-meta{

            display:flex;
            flex-wrap:wrap;
            gap:1rem;

            margin-bottom:2rem;
        }

        .meta-box{

            flex:1;

            min-width:170px;

            padding:1.2rem;

            border-radius:24px;

            background:#f8fafc;

            border:1px solid #e2e8f0;
        }

        .meta-label{

            font-size:.75rem;
            font-weight:800;

            text-transform:uppercase;

            letter-spacing:.08em;

            color:#94a3b8;

            margin-bottom:.45rem;
        }

        .meta-value{

            font-size:1rem;
            font-weight:800;

            color:#0f172a;
        }

        /* DESC */

        .detail-desc{

            margin-bottom:2.2rem;

            padding:1.5rem;

            border-radius:24px;

            background:#fff7ed;

            border:1px solid #fed7aa;

            color:#7c2d12;

            line-height:1.9;

            font-size:.95rem;
        }

        /* ACTION */

        .action-group{

            display:flex;
            flex-wrap:wrap;
            gap:1rem;

            margin-top:2rem;
        }

        .wa-btn{

            flex:1;

            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:.8rem;

            padding:1rem 1.5rem;

            border-radius:22px;

            background:
                linear-gradient(
                    135deg,
                    #22c55e,
                    #16a34a
                );

            color:white;

            text-decoration:none;

            font-size:.95rem;
            font-weight:800;

            transition:.25s ease;

            box-shadow:
                0 18px 35px rgba(34,197,94,.20);
        }

        .wa-btn:hover{

            transform:translateY(-3px);
        }

        .back-btn{

            display:inline-flex;
            align-items:center;
            justify-content:center;

            padding:1rem 1.5rem;

            border-radius:22px;

            background:white;

            border:1px solid #e2e8f0;

            color:#475569;

            text-decoration:none;

            font-size:.92rem;
            font-weight:800;

            transition:.25s ease;
        }

        .back-btn:hover{

            background:#f8fafc;

            transform:translateY(-2px);
        }

        /* MOBILE */

        @media(max-width:980px){

            .detail-grid{

                grid-template-columns:1fr;
            }

            .detail-image-wrap{

                min-height:320px;
            }

            .detail-info{

                padding:2rem;
            }

            .detail-name{

                font-size:2rem;
            }

            .detail-price{

                font-size:1.8rem;
            }
        }

        @media(max-width:640px){

            .detail-section{

                margin:1rem auto 3rem;
            }

            .detail-info{

                padding:1.5rem;
            }

            .detail-name{

                font-size:1.7rem;
            }

            .detail-image-wrap{

                padding:1.2rem;
            }

            .action-group{

                flex-direction:column;
            }

            .wa-btn,
            .back-btn{

                width:100%;
            }
        }

    </style>

    <div class="detail-section">

        <div class="breadcrumb">

            <a href="/">
                Beranda
            </a>

            ›

            <a href="/produk">
                Produk
            </a>

            ›

            <span>
                {{ $product->nama }}
            </span>

        </div>

        <div class="detail-card">

            <div class="detail-grid">

                <!-- IMAGE -->

                <div class="detail-image-wrap">

                    @if($product->gambar_url)

                        <img src="{{ $product->gambar_url }}"
                             alt="{{ $product->nama }}"
                             class="detail-image">

                    @else

                        <div class="image-placeholder">
                            AP
                        </div>

                    @endif

                </div>

                <!-- INFO -->

                <div class="detail-info">

                    <div class="stock-badge {{ $product->stok > 0 ? 'available' : 'empty' }}">

                        {{ $product->stok > 0 ? '● Produk Tersedia' : '● Stok Habis' }}

                    </div>

                    <h1 class="detail-name">

                        {{ $product->nama }}

                    </h1>

                    <div class="detail-price">

                        Rp {{ number_format($product->harga, 0, ',', '.') }}

                    </div>

                    <div class="detail-meta">

                        <div class="meta-box">

                            <div class="meta-label">
                                Stok Produk
                            </div>

                            <div class="meta-value">
                                {{ $product->stok }} Unit
                            </div>

                        </div>

                        <div class="meta-box">

                            <div class="meta-label">
                                Status
                            </div>

                            <div class="meta-value">

                                {{ $product->stok > 0 ? 'Ready Stock' : 'Tidak Tersedia' }}

                            </div>

                        </div>

                    </div>

                    <div class="detail-desc">

                        {{ $product->deskripsi ?? 'Produk berkualitas dari Asiyah Poultry Shop dengan kualitas terbaik dan terpercaya.' }}

                    </div>

                    <div class="action-group">

                        <a href="https://wa.me/628XXXXXXXXXX?text=Halo, saya ingin membeli produk: {{ urlencode($product->nama) }}"
                           class="wa-btn"
                           target="_blank">

                            💬 Pesan via WhatsApp

                        </a>

                        <a href="/produk"
                           class="back-btn">

                            ← Kembali

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>