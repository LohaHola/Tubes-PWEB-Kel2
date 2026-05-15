<x-app-layout>


    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root{
            --primary:#f97316;
            --primary-dark:#ea580c;
            --secondary:#16a34a;
            --dark:#0f172a;
            --text:#475569;
            --border:#e2e8f0;
            --bg:#f8fafc;
            --white:#ffffff;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Inter',sans-serif;
            background:
                radial-gradient(circle at top left, rgba(249,115,22,.08), transparent 20%),
                radial-gradient(circle at bottom right, rgba(34,197,94,.08), transparent 20%),
                #f8fafc;
            color:var(--dark);
        }

        a{
            text-decoration:none;
        }

        /* HEADER */
        .top-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:1rem;
            flex-wrap:wrap;
        }

        .header-label{
            font-size:.8rem;
            font-weight:700;
            color:var(--primary);
            text-transform:uppercase;
            letter-spacing:.12em;
            margin-bottom:.2rem;
        }

        .page-title{
            font-size:1.5rem;
            font-weight:800;
            color:var(--dark);
        }

        .header-btn{
            background:var(--dark);
            color:white;
            padding:.8rem 1.2rem;
            border-radius:14px;
            font-weight:600;
            transition:.25s ease;
        }

        .header-btn:hover{
            transform:translateY(-2px);
            background:#020617;
        }

        /* HERO */
        .hero{
            padding:4rem 1.5rem 6rem;
            position:relative;
            overflow:hidden;
        }

        .hero::before{
            content:'';
            position:absolute;
            width:600px;
            height:600px;
            background:rgba(249,115,22,.12);
            border-radius:50%;
            top:-250px;
            right:-200px;
            filter:blur(80px);
        }

        .hero::after{
            content:'';
            position:absolute;
            width:500px;
            height:500px;
            background:rgba(34,197,94,.10);
            border-radius:50%;
            bottom:-250px;
            left:-200px;
            filter:blur(80px);
        }

        .hero-container{
            max-width:1250px;
            margin:auto;
            display:grid;
            grid-template-columns:1.1fr .9fr;
            gap:4rem;
            align-items:center;
            position:relative;
            z-index:2;
        }

        .hero-badge{
            display:inline-flex;
            align-items:center;
            gap:.6rem;
            padding:.7rem 1.1rem;
            border-radius:999px;
            background:rgba(255,255,255,.7);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,.8);
            box-shadow:0 10px 30px rgba(15,23,42,.05);
            font-size:.85rem;
            font-weight:700;
            color:var(--secondary);
            margin-bottom:1.7rem;
        }

        .hero h1{
            font-size:clamp(3rem,5vw,5rem);
            line-height:1;
            font-weight:900;
            margin-bottom:1.5rem;
            color:var(--dark);
        }

        .hero h1 span{
            background:linear-gradient(135deg,var(--primary),#fb923c);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .hero p{
            color:var(--text);
            line-height:1.9;
            font-size:1.05rem;
            max-width:620px;
            margin-bottom:2.2rem;
        }

        .hero-actions{
            display:flex;
            flex-wrap:wrap;
            gap:1rem;
            margin-bottom:2.5rem;
        }

        .btn-primary{
            background:linear-gradient(135deg,var(--primary),var(--primary-dark));
            color:white;
            padding:1rem 1.6rem;
            border-radius:16px;
            font-weight:700;
            transition:.25s ease;
            box-shadow:0 20px 40px rgba(249,115,22,.25);
        }

        .btn-primary:hover{
            transform:translateY(-4px);
        }

        .btn-secondary{
            background:rgba(255,255,255,.7);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,.8);
            color:var(--dark);
            padding:1rem 1.6rem;
            border-radius:16px;
            font-weight:700;
            transition:.25s ease;
        }

        .btn-secondary:hover{
            transform:translateY(-4px);
            background:white;
        }

        .hero-info{
            display:flex;
            gap:2rem;
            flex-wrap:wrap;
        }

        .hero-info-item h3{
            font-size:1.6rem;
            font-weight:800;
            color:var(--dark);
        }

        .hero-info-item p{
            margin:0;
            font-size:.9rem;
            color:var(--text);
        }

        /* HERO CARD */
        .hero-card{
            background:rgba(255,255,255,.75);
            backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,.9);
            border-radius:32px;
            padding:2rem;
            box-shadow:
                0 30px 60px rgba(15,23,42,.08),
                inset 0 1px 0 rgba(255,255,255,.6);
        }

        .hero-card-top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:2rem;
        }

        .hero-card-title{
            font-size:1.1rem;
            font-weight:800;
        }

        .hero-status{
            background:#dcfce7;
            color:#15803d;
            padding:.55rem .9rem;
            border-radius:999px;
            font-size:.75rem;
            font-weight:700;
        }

        .hero-stats{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:1rem;
        }

        .mini-card{
            background:white;
            border:1px solid #f1f5f9;
            border-radius:24px;
            padding:1.5rem;
            transition:.3s ease;
            position:relative;
            overflow:hidden;
        }

        .mini-card::before{
            content:'';
            position:absolute;
            width:120px;
            height:120px;
            background:rgba(249,115,22,.08);
            border-radius:50%;
            top:-50px;
            right:-50px;
        }

        .mini-card:hover{
            transform:translateY(-6px);
            box-shadow:0 20px 40px rgba(15,23,42,.08);
        }

        .mini-icon{
            width:60px;
            height:60px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#fff7ed;
            border-radius:18px;
            font-size:1.7rem;
            margin-bottom:1rem;
            position:relative;
            z-index:2;
        }

        .mini-title{
            font-weight:800;
            margin-bottom:.5rem;
            color:var(--dark);
            position:relative;
            z-index:2;
        }

        .mini-desc{
            color:var(--text);
            line-height:1.7;
            font-size:.9rem;
            position:relative;
            z-index:2;
        }

        /* SECTION */
        .section{
            max-width:1250px;
            margin:auto;
            padding:5rem 1.5rem;
        }

        .section-header{
            text-align:center;
            margin-bottom:3.5rem;
        }

        .section-badge{
            display:inline-block;
            padding:.55rem 1rem;
            background:#fff7ed;
            color:var(--primary-dark);
            border-radius:999px;
            font-size:.78rem;
            font-weight:800;
            margin-bottom:1rem;
            text-transform:uppercase;
            letter-spacing:.08em;
        }

        .section-title{
            font-size:2.7rem;
            font-weight:900;
            margin-bottom:1rem;
            color:var(--dark);
        }

        .section-sub{
            max-width:700px;
            margin:auto;
            color:var(--text);
            line-height:1.9;
        }

        /* CATEGORY */
        .cat-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:1.5rem;
        }

        .cat-card{
            background:rgba(255,255,255,.75);
            backdrop-filter:blur(12px);
            border:1px solid rgba(255,255,255,.9);
            border-radius:30px;
            padding:2rem;
            transition:.3s ease;
            position:relative;
            overflow:hidden;
        }

        .cat-card::before{
            content:'';
            position:absolute;
            inset:0;
            background:linear-gradient(135deg,transparent,rgba(249,115,22,.05));
            opacity:0;
            transition:.3s ease;
        }

        .cat-card:hover{
            transform:translateY(-8px);
            box-shadow:0 30px 50px rgba(15,23,42,.08);
        }

        .cat-card:hover::before{
            opacity:1;
        }

        .cat-icon{
            width:72px;
            height:72px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#fff7ed;
            border-radius:22px;
            font-size:2rem;
            margin-bottom:1.3rem;
            position:relative;
            z-index:2;
        }

        .cat-name{
            font-size:1.15rem;
            font-weight:800;
            margin-bottom:.7rem;
            color:var(--dark);
            position:relative;
            z-index:2;
        }

        .cat-desc{
            color:var(--text);
            line-height:1.8;
            font-size:.92rem;
            position:relative;
            z-index:2;
        }

        /* WHY */
        .why-section{
            padding:6rem 1.5rem;
        }

        .why-box{
            max-width:1250px;
            margin:auto;
            background:linear-gradient(135deg,#0f172a,#111827);
            border-radius:40px;
            padding:4rem;
            position:relative;
            overflow:hidden;
        }

        .why-box::before{
            content:'';
            position:absolute;
            width:500px;
            height:500px;
            background:rgba(249,115,22,.12);
            border-radius:50%;
            top:-250px;
            right:-100px;
        }

        .why-container{
            position:relative;
            z-index:2;
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:4rem;
            align-items:center;
        }

        .why-title{
            font-size:2.7rem;
            font-weight:900;
            color:white;
            margin-bottom:1rem;
        }

        .why-sub{
            color:rgba(255,255,255,.7);
            line-height:1.9;
            margin-bottom:2rem;
        }

        .why-list{
            display:flex;
            flex-direction:column;
            gap:1rem;
        }

        .why-item{
            display:flex;
            gap:1rem;
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.08);
            border-radius:24px;
            padding:1.2rem;
            backdrop-filter:blur(10px);
        }

        .why-number{
            min-width:48px;
            height:48px;
            border-radius:16px;
            background:linear-gradient(135deg,var(--primary),var(--primary-dark));
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:800;
        }

        .why-item-title{
            color:white;
            font-weight:700;
            margin-bottom:.35rem;
        }

        .why-item-desc{
            color:rgba(255,255,255,.7);
            font-size:.92rem;
            line-height:1.7;
        }

        /* STATS */
        .stats-grid{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:1.5rem;
        }

        .stat-card{
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.08);
            border-radius:28px;
            padding:2rem;
            text-align:center;
            backdrop-filter:blur(12px);
        }

        .stat-num{
            font-size:2.7rem;
            font-weight:900;
            color:#fb923c;
            margin-bottom:.5rem;
        }

        .stat-label{
            color:rgba(255,255,255,.65);
            text-transform:uppercase;
            letter-spacing:.1em;
            font-size:.82rem;
            font-weight:600;
        }

        /* CTA */
        .cta-section{
            padding:5rem 1.5rem 7rem;
        }

        .cta-box{
            max-width:1200px;
            margin:auto;
            background:
                radial-gradient(circle at top right, rgba(255,255,255,.15), transparent 30%),
                linear-gradient(135deg,var(--primary),var(--primary-dark));
            border-radius:40px;
            padding:5rem 2rem;
            text-align:center;
            position:relative;
            overflow:hidden;
            box-shadow:0 40px 80px rgba(249,115,22,.25);
        }

        .cta-box h2{
            font-size:3rem;
            font-weight:900;
            color:white;
            margin-bottom:1rem;
        }

        .cta-box p{
            color:rgba(255,255,255,.88);
            max-width:700px;
            margin:auto auto 2rem;
            line-height:1.9;
        }

        .cta-box a{
            display:inline-flex;
            align-items:center;
            gap:.7rem;
            background:white;
            color:var(--primary-dark);
            padding:1rem 1.8rem;
            border-radius:18px;
            font-weight:800;
            transition:.25s ease;
        }

        .cta-box a:hover{
            transform:translateY(-4px) scale(1.02);
        }

        /* RESPONSIVE */
        @media(max-width:950px){

            .hero-container,
            .why-container{
                grid-template-columns:1fr;
            }

            .hero{
                padding-top:2rem;
            }

            .hero h1{
                font-size:3rem;
            }

            .why-box{
                padding:2rem;
            }
        }

        @media(max-width:640px){

            .hero-stats,
            .stats-grid{
                grid-template-columns:1fr;
            }

            .section-title,
            .why-title,
            .cta-box h2{
                font-size:2rem;
            }

            .hero h1{
                font-size:2.5rem;
            }

            .hero-actions{
                flex-direction:column;
            }

            .btn-primary,
            .btn-secondary{
                width:100%;
                text-align:center;
            }
        }
    </style>

    <!-- HERO -->
    <section class="hero">

        <div class="hero-container">

            <div>

                <div class="hero-badge">
                    Selamat Datang di Asiyah Poultry Shop
                </div>

                <h1>
                    Solusi Modern
                    <span>Kebutuhan Ternak</span>
                </h1>

                <p>
                    Menyediakan pakan, vitamin, kandang,
                    dan perlengkapan ternak berkualitas
                    untuk membantu peternak berkembang
                    lebih modern dan produktif.
                </p>

                <div class="hero-actions">

                    <a href="/produk" class="btn-primary">
                        Lihat Produk →
                    </a>

                    <a href="https://wa.me/628XXXXXXXXXX"
                       target="_blank"
                       class="btn-secondary">
                        Hubungi Kami
                    </a>

                </div>

                <div class="hero-info">

                    <div class="hero-info-item">
                        <h3>500+</h3>
                        <p>Pelanggan Aktif</p>
                    </div>

                    <div class="hero-info-item">
                        <h3>50+</h3>
                        <p>Produk Berkualitas</p>
                    </div>

                    <div class="hero-info-item">
                        <h3>5⭐</h3>
                        <p>Rating Pelayanan</p>
                    </div>

                </div>

            </div>

            <div class="hero-card">

                <div class="hero-card-top">

                    <div class="hero-card-title">
                        Produk Unggulan
                    </div>

                    <div class="hero-status">
                        Ready Stock
                    </div>

                </div>

                <div class="hero-stats">

                    <div class="mini-card">
                        <div class="mini-icon">🌾</div>

                        <div class="mini-title">
                            Pakan Premium
                        </div>

                        <div class="mini-desc">
                            Nutrisi lengkap untuk pertumbuhan ternak.
                        </div>
                    </div>

                    <div class="mini-card">
                        <div class="mini-icon">💊</div>

                        <div class="mini-title">
                            Vitamin
                        </div>

                        <div class="mini-desc">
                            Menjaga kesehatan ternak tetap optimal.
                        </div>
                    </div>

                    <div class="mini-card">
                        <div class="mini-icon">🏠</div>

                        <div class="mini-title">
                            Kandang
                        </div>

                        <div class="mini-desc">
                            Nyaman, kokoh, dan tahan lama.
                        </div>
                    </div>

                    <div class="mini-card">
                        <div class="mini-icon">🔧</div>

                        <div class="mini-title">
                            Perlengkapan
                        </div>

                        <div class="mini-desc">
                            Peralatan lengkap peternakan modern.
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- CATEGORY -->
    <section class="section">

        <div class="section-header">

            <div class="section-badge">
                Kategori Produk
            </div>

            <h2 class="section-title">
                Semua Kebutuhan Peternakan
            </h2>

            <p class="section-sub">
                Temukan berbagai produk pilihan
                dengan kualitas terbaik dan harga
                yang bersahabat untuk peternak modern.
            </p>

        </div>

        <div class="cat-grid">

            <a href="/produk" class="cat-card">

                <div class="cat-icon">🌾</div>

                <div class="cat-name">
                    Pakan Ternak
                </div>

                <div class="cat-desc">
                    Pakan berkualitas untuk ayam,
                    bebek, dan unggas lainnya.
                </div>

            </a>

            <a href="/produk" class="cat-card">

                <div class="cat-icon">💊</div>

                <div class="cat-name">
                    Obat & Vitamin
                </div>

                <div class="cat-desc">
                    Menjaga kesehatan dan produktivitas ternak.
                </div>

            </a>

            <a href="/produk" class="cat-card">

                <div class="cat-icon">🏠</div>

                <div class="cat-name">
                    Kandang
                </div>

                <div class="cat-desc">
                    Kandang nyaman dengan desain modern.
                </div>

            </a>

            <a href="/produk" class="cat-card">

                <div class="cat-icon">🔧</div>

                <div class="cat-name">
                    Perlengkapan
                </div>

                <div class="cat-desc">
                    Peralatan lengkap kebutuhan peternakan.
                </div>

            </a>

        </div>

    </section>

    <!-- WHY -->
    <section class="why-section">

        <div class="why-box">

            <div class="why-container">

                <div>

                    <h2 class="why-title">
                        Kenapa Memilih Kami?
                    </h2>

                    <p class="why-sub">
                        Kami hadir memberikan produk terbaik,
                        harga bersaing, dan pelayanan cepat
                        untuk membantu kebutuhan peternakan Anda.
                    </p>

                    <div class="why-list">

                        <div class="why-item">

                            <div class="why-number">01</div>

                            <div>
                                <div class="why-item-title">
                                    Produk Berkualitas
                                </div>

                                <div class="why-item-desc">
                                    Produk pilihan dengan kualitas terbaik.
                                </div>
                            </div>

                        </div>

                        <div class="why-item">

                            <div class="why-number">02</div>

                            <div>
                                <div class="why-item-title">
                                    Harga Terjangkau
                                </div>

                                <div class="why-item-desc">
                                    Harga kompetitif langsung dari distributor.
                                </div>
                            </div>

                        </div>

                        <div class="why-item">

                            <div class="why-number">03</div>

                            <div>
                                <div class="why-item-title">
                                    Pelayanan Cepat
                                </div>

                                <div class="why-item-desc">
                                    Tim siap membantu kebutuhan Anda.
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="stats-grid">

                    <div class="stat-card">
                        <div class="stat-num">500+</div>
                        <div class="stat-label">
                            Pelanggan
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-num">50+</div>
                        <div class="stat-label">
                            Produk
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-num">5⭐</div>
                        <div class="stat-label">
                            Rating
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-num">3 Tahun</div>
                        <div class="stat-label">
                            Pengalaman
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="cta-section">

        <div class="cta-box">

            <h2>
                Mulai Belanja Sekarang
            </h2>

            <p>
                Lengkapi kebutuhan ternak Anda
                dengan produk berkualitas dan
                pelayanan terpercaya dari
                Asiyah Poultry Shop.
            </p>

            <a href="/produk">
                Jelajahi Produk →
            </a>

        </div>

    </section>

</x-app-layout>