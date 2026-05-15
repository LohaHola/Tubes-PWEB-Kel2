<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Dashboard Admin</h2>
    </x-slot>

    <style>

        .admin-wrap{
            max-width:1300px;
            margin:auto;
            padding:2rem 0 0;
        }

        /* STATS */

        .stats-row{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
            gap:1.5rem;
            margin-bottom:2rem;
        }

        .stat-card{
            position:relative;

            background:rgba(255,255,255,.72);

            backdrop-filter:blur(18px);

            border:1px solid rgba(255,255,255,.85);

            border-radius:30px;

            padding:1.8rem;

            overflow:hidden;

            box-shadow:
                0 10px 30px rgba(15,23,42,.05),
                0 20px 60px rgba(15,23,42,.04);

            transition:.3s ease;
        }

        .stat-card:hover{
            transform:translateY(-6px);
        }

        .stat-card::before{
            content:'';

            position:absolute;

            width:180px;
            height:180px;

            border-radius:50%;

            top:-90px;
            right:-70px;

            opacity:.08;
        }

        .stat-card.orange::before{
            background:#f97316;
        }

        .stat-card.green::before{
            background:#16a34a;
        }

        .stat-card.dark::before{
            background:#0f172a;
        }

        .stat-top{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            margin-bottom:1.4rem;
        }

        .stat-badge{
            padding:.45rem .8rem;

            border-radius:999px;

            font-size:.72rem;
            font-weight:700;

            letter-spacing:.08em;
            text-transform:uppercase;
        }

        .badge-orange{
            background:rgba(249,115,22,.12);
            color:#ea580c;
        }

        .badge-green{
            background:rgba(22,163,74,.12);
            color:#15803d;
        }

        .badge-dark{
            background:rgba(15,23,42,.08);
            color:#0f172a;
        }

        .stat-icon{
            width:54px;
            height:54px;

            border-radius:18px;

            display:flex;
            align-items:center;
            justify-content:center;

            background:#f8fafc;

            color:#0f172a;

            font-size:1.2rem;
            font-weight:800;
        }

        .stat-value{
            font-size:2.6rem;
            font-weight:900;

            color:#0f172a;

            line-height:1;

            margin-bottom:.6rem;
        }

        .stat-title{
            font-size:.95rem;
            font-weight:700;

            color:#334155;

            margin-bottom:.3rem;
        }

        .stat-sub{
            font-size:.85rem;
            color:#64748b;
        }

        /* GRID */

        .admin-grid{
            display:grid;
            grid-template-columns:1.7fr 1fr;
            gap:1.5rem;
        }

        .section-card{
            background:rgba(255,255,255,.72);

            backdrop-filter:blur(18px);

            border:1px solid rgba(255,255,255,.85);

            border-radius:32px;

            overflow:hidden;

            box-shadow:
                0 10px 30px rgba(15,23,42,.05),
                0 20px 60px rgba(15,23,42,.04);
        }

        .section-header{
            padding:1.5rem 1.7rem;

            border-bottom:1px solid #f1f5f9;

            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .section-title{
            font-size:1.1rem;
            font-weight:800;
            color:#0f172a;
        }

        .section-body{
            padding:1.7rem;
        }

        /* EMPTY */

        .empty-state{
            padding:4rem 1rem;
            text-align:center;
        }

        .empty-icon{
            width:72px;
            height:72px;

            margin:auto auto 1rem;

            border-radius:24px;

            background:#f8fafc;

            display:flex;
            align-items:center;
            justify-content:center;

            font-size:1.5rem;
            font-weight:800;

            color:#64748b;
        }

        .empty-title{
            font-size:1rem;
            font-weight:700;
            color:#0f172a;
            margin-bottom:.5rem;
        }

        .empty-sub{
            font-size:.9rem;
            color:#64748b;
        }

        /* MENU */

        .menu-list{
            list-style:none;

            display:flex;
            flex-direction:column;
            gap:1rem;
        }

        .menu-link{
            display:flex;
            align-items:center;
            gap:1rem;

            padding:1rem 1.1rem;

            border-radius:22px;

            background:#f8fafc;

            border:1px solid #f1f5f9;

            transition:.25s ease;

            color:#0f172a;
        }

        .menu-link:hover{
            transform:translateY(-3px);

            background:white;

            box-shadow:
                0 10px 25px rgba(15,23,42,.05);
        }

        .menu-icon{
            width:50px;
            height:50px;

            border-radius:18px;

            display:flex;
            align-items:center;
            justify-content:center;

            background:white;

            border:1px solid #f1f5f9;

            font-size:1.1rem;
            font-weight:800;
        }

        .menu-info h4{
            font-size:.95rem;
            font-weight:800;
            color:#0f172a;
            margin-bottom:.2rem;
        }

        .menu-info p{
            font-size:.82rem;
            color:#64748b;
            line-height:1.5;
        }

        /* RESPONSIVE */

        @media(max-width:900px){

            .admin-grid{
                grid-template-columns:1fr;
            }

        }

        @media(max-width:640px){

            .stat-value{
                font-size:2rem;
            }

            .section-body,
            .section-header{
                padding:1.3rem;
            }

        }

    </style>

    <div class="admin-wrap">

        <div class="stats-row">

            <div class="stat-card orange">

                <div class="stat-top">

                    <div class="stat-badge badge-orange">
                        Hari Ini
                    </div>

                    <div class="stat-icon">
                        01
                    </div>

                </div>

                <div class="stat-value">
                    {{ $harian }}
                </div>

                <div class="stat-title">
                    Penjualan Harian
                </div>

                <div class="stat-sub">
                    Total transaksi yang masuk hari ini.
                </div>

            </div>

            <div class="stat-card green">

                <div class="stat-top">

                    <div class="stat-badge badge-green">
                        Mingguan
                    </div>

                    <div class="stat-icon">
                        07
                    </div>

                </div>

                <div class="stat-value">
                    {{ $mingguan }}
                </div>

                <div class="stat-title">
                    Penjualan Mingguan
                </div>

                <div class="stat-sub">
                    Data penjualan selama 7 hari terakhir.
                </div>

            </div>

            <div class="stat-card dark">

                <div class="stat-top">

                    <div class="stat-badge badge-dark">
                        Bulanan
                    </div>

                    <div class="stat-icon">
                        30
                    </div>

                </div>

                <div class="stat-value">
                    {{ $bulanan }}
                </div>

                <div class="stat-title">
                    Penjualan Bulanan
                </div>

                <div class="stat-sub">
                    Akumulasi transaksi pada bulan ini.
                </div>

            </div>

        </div>

        <div class="admin-grid">

            <!-- AKTIVITAS -->

            <div class="section-card">

                <div class="section-header">

                    <div class="section-title">
                        Aktivitas Terkini
                    </div>

                </div>

                <div class="section-body">

                    <div class="empty-state">

                        <div class="empty-icon">
                            •••
                        </div>

                        <div class="empty-title">
                            Belum Ada Aktivitas
                        </div>

                        <div class="empty-sub">
                            Aktivitas terbaru akan muncul di sini.
                        </div>

                    </div>

                </div>

            </div>

            <!-- MENU -->

            <div class="section-card">

                <div class="section-header">

                    <div class="section-title">
                        Menu Admin
                    </div>

                </div>

                <div class="section-body">

                    <ul class="menu-list">

                        <li>

                            <a href="{{ route('admin.umkm.edit') }}"
                               class="menu-link">

                                <div class="menu-icon">
                                    U
                                </div>

                                <div class="menu-info">

                                    <h4>
                                        Halaman Tentang UMKM
                                    </h4>

                                    <p>
                                        Ubah teks resume Asiyah Poultry untuk pengunjung.
                                    </p>

                                </div>

                            </a>

                        </li>

                        <li>

                            <a href="{{ route('products.index') }}"
                               class="menu-link">

                                <div class="menu-icon">
                                    P
                                </div>

                                <div class="menu-info">

                                    <h4>
                                        Kelola Produk
                                    </h4>

                                    <p>
                                        Daftar, ubah stok, dan hapus produk toko.
                                    </p>

                                </div>

                            </a>

                        </li>

                        <li>

                            <a href="{{ route('products.create') }}"
                               class="menu-link">

                                <div class="menu-icon">
                                    +
                                </div>

                                <div class="menu-info">

                                    <h4>
                                        Tambah Produk
                                    </h4>

                                    <p>
                                        Tambah produk baru ke katalog penjualan.
                                    </p>

                                </div>

                            </a>

                        </li>

                        <li>

                            <a href="{{ route('profile.edit') }}"
                               class="menu-link">

                                <div class="menu-icon">
                                    S
                                </div>

                                <div class="menu-info">

                                    <h4>
                                        Pengaturan
                                    </h4>

                                    <p>
                                        Kelola akun dan informasi profil.
                                    </p>

                                </div>

                            </a>

                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>