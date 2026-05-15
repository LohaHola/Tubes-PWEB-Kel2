<x-app-layout>

    <x-slot name="header">
        <h2 class="dashboard-title">
            Dashboard
        </h2>
    </x-slot>

    <style>

        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

        .dashboard-wrapper{

            max-width:1200px;

            margin:3rem auto;

            padding:0 1.5rem;

            font-family:'Inter',sans-serif;
        }

        .dashboard-title{

            font-size:2rem;

            font-weight:800;

            color:#0f172a;

            letter-spacing:-.03em;
        }

        /* HERO */

        .hero-card{

            position:relative;

            overflow:hidden;

            border-radius:36px;

            padding:3rem;

            margin-bottom:2rem;

            background:
                linear-gradient(
                    135deg,
                    #f97316,
                    #ea580c
                );

            color:white;

            box-shadow:
                0 25px 60px rgba(249,115,22,.25);
        }

        .hero-card::before{

            content:'';

            position:absolute;

            top:-120px;
            right:-120px;

            width:320px;
            height:320px;

            border-radius:50%;

            background:rgba(255,255,255,.08);
        }

        .hero-card::after{

            content:'';

            position:absolute;

            bottom:-140px;
            left:-140px;

            width:340px;
            height:340px;

            border-radius:50%;

            background:rgba(255,255,255,.05);
        }

        .hero-content{
            position:relative;
            z-index:2;
        }

        .hero-text h3{

            font-size:2.5rem;

            font-weight:900;

            line-height:1.1;

            margin-bottom:.7rem;

            letter-spacing:-.04em;
        }

        .hero-text p{

            font-size:1rem;

            line-height:1.8;

            opacity:.92;
        }

        /* QUICK MENU */

        .quick-grid{

            display:grid;

            grid-template-columns:
                repeat(auto-fit,minmax(260px,1fr));

            gap:1.5rem;

            margin-bottom:2rem;
        }

        .quick-card{

            background:white;

            border-radius:28px;

            padding:1.7rem;

            border:1px solid #f1f5f9;

            text-decoration:none;

            display:flex;
            align-items:center;
            gap:1.2rem;

            transition:.3s ease;

            box-shadow:
                0 15px 35px rgba(15,23,42,.05);
        }

        .quick-card:hover{

            transform:translateY(-6px);

            border-color:#fdba74;

            box-shadow:
                0 25px 50px rgba(249,115,22,.12);
        }

        .quick-icon{

            width:64px;
            height:64px;

            border-radius:22px;

            display:flex;
            align-items:center;
            justify-content:center;

            font-size:1.6rem;

            flex-shrink:0;
        }

        .icon-orange{

            background:#fff7ed;

            color:#f97316;
        }

        .icon-soft{

            background:#fef3c7;

            color:#d97706;
        }

        .icon-light{

            background:#ffedd5;

            color:#ea580c;
        }

        .quick-label{

            font-size:.72rem;

            text-transform:uppercase;

            letter-spacing:.12em;

            color:#94a3b8;

            font-weight:700;

            margin-bottom:.3rem;
        }

        .quick-title{

            font-size:1.08rem;

            font-weight:800;

            color:#0f172a;
        }

        /* ACCOUNT CARD */

        .account-card{

            background:white;

            border-radius:32px;

            padding:2rem;

            border:1px solid #f1f5f9;

            box-shadow:
                0 15px 35px rgba(15,23,42,.05);
        }

        .account-title{

            font-size:1.3rem;

            font-weight:800;

            color:#0f172a;

            margin-bottom:1.5rem;
        }

        .account-row{

            display:flex;
            justify-content:space-between;
            align-items:center;

            padding:1rem 0;

            border-bottom:1px solid #f8fafc;
        }

        .account-row:last-child{
            border-bottom:none;
        }

        .account-label{

            color:#64748b;

            font-size:.95rem;

            font-weight:600;
        }

        .account-value{

            color:#0f172a;

            font-size:.95rem;

            font-weight:700;
        }

        .role-badge{

            padding:.45rem .9rem;

            border-radius:999px;

            background:#fff7ed;

            color:#ea580c;

            font-size:.82rem;

            font-weight:800;
        }

        @media(max-width:768px){

            .dashboard-wrapper{
                padding:0 1rem;
            }

            .hero-card{
                padding:2rem;
                border-radius:28px;
            }

            .hero-text h3{
                font-size:2rem;
            }

            .dashboard-title{
                font-size:1.6rem;
            }

            .account-row{
                flex-direction:column;
                align-items:flex-start;
                gap:.5rem;
            }
        }

    </style>

    <div class="dashboard-wrapper">

        <!-- HERO -->

        <div class="hero-card">

            <div class="hero-content">

                <div class="hero-text">

                    <h3>
                        Halo, {{ Auth::user()->name }} 👋
                    </h3>

                    <p>
                        Selamat datang kembali di
                        Asiyah Poultry Shop.
                        Kelola kebutuhan peternakanmu
                        dengan lebih mudah dan modern.
                    </p>

                </div>

            </div>

        </div>

        <!-- QUICK MENU -->

        <div class="quick-grid">

            <a href="/produk"
               class="quick-card">

                <div class="quick-icon icon-orange">
                    🛒
                </div>

                <div>

                    <div class="quick-label">
                        Belanja
                    </div>

                    <div class="quick-title">
                        Katalog Produk
                    </div>

                </div>

            </a>

            <a href="{{ route('profile.edit') }}"
               class="quick-card">

                <div class="quick-icon icon-soft">
                    ⚙️
                </div>

                <div>

                    <div class="quick-label">
                        Pengaturan
                    </div>

                    <div class="quick-title">
                        Edit Profil
                    </div>

                </div>

            </a>

            <a href="https://wa.me/628XXXXXXXXXX"
               target="_blank"
               class="quick-card">

                <div class="quick-icon icon-light">
                    🎧
                </div>

                <div>

                    <div class="quick-label">
                        Bantuan
                    </div>

                    <div class="quick-title">
                        Hubungi Kami
                    </div>

                </div>

            </a>

        </div>

        <!-- ACCOUNT -->

        <div class="account-card">

            <div class="account-title">
                Informasi Akun
            </div>

            <div class="account-row">

                <div class="account-label">
                    Nama Lengkap
                </div>

                <div class="account-value">
                    {{ Auth::user()->name }}
                </div>

            </div>

            <div class="account-row">

                <div class="account-label">
                    Email
                </div>

                <div class="account-value">
                    {{ Auth::user()->email }}
                </div>

            </div>

            <div class="account-row">

                <div class="account-label">
                    Status Akses
                </div>

                <div class="role-badge">
                    {{ ucfirst(Auth::user()->role ?? 'user') }}
                </div>

            </div>

        </div>

    </div>

</x-app-layout>