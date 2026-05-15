<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Asiyah Poultry Shop') }}</title>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        :root{

            --primary:#f97316;
            --primary-dark:#ea580c;
            --primary-soft:#fff7ed;

            --dark:#0f172a;
            --text:#64748b;

            --bg:#ffffff;
            --white:#ffffff;

            --border:#e2e8f0;

            --shadow:
                0 10px 30px rgba(15,23,42,.05);

            --radius:28px;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        html{
            scroll-behavior:smooth;
        }

        body{

            font-family:'Inter',sans-serif;

            background:#ffffff;

            color:var(--dark);

            min-height:100vh;

            overflow-x:hidden;
        }

        a{
            text-decoration:none;
        }

        /* NAVBAR */

        .app-nav{

            position:sticky;
            top:0;
            z-index:999;

            width:100%;

            background:rgba(255,255,255,.95);

            backdrop-filter:blur(14px);

            border-bottom:1px solid #f1f5f9;

            box-shadow:
                0 4px 15px rgba(15,23,42,.04);
        }

        .nav-container{

            max-width:1350px;

            margin:auto;

            padding:0 2rem;

            height:82px;

            display:flex;
            align-items:center;
            justify-content:space-between;
        }

        /* LOGO */

        .nav-brand{

            display:flex;
            align-items:center;
            gap:1rem;

            color:var(--dark);
        }

        .nav-logo{

            width:52px;
            height:52px;

            border-radius:18px;

            overflow:hidden;

            background:var(--primary-soft);

            border:1px solid #fed7aa;

            display:flex;
            align-items:center;
            justify-content:center;

            box-shadow:
                0 10px 25px rgba(249,115,22,.12);
        }

        .logo-img{

            width:100%;
            height:100%;

            object-fit:cover;
        }

        .nav-brand-text h1{

            font-size:1rem;
            font-weight:800;

            letter-spacing:-.03em;
        }

        .nav-brand-text p{

            font-size:.76rem;
            color:var(--text);
        }

        /* MENU */

        .nav-links{

            display:flex;
            align-items:center;
            gap:2.5rem;

            list-style:none;
        }

        .nav-links a{

            position:relative;

            font-size:.92rem;
            font-weight:700;

            color:#475569;

            transition:.25s ease;
        }

        .nav-links a:hover,
        .nav-links a.active{

            color:var(--primary);
        }

        .nav-links a::after{

            content:'';

            position:absolute;

            left:0;
            bottom:-10px;

            width:0%;
            height:3px;

            border-radius:999px;

            background:var(--primary);

            transition:.3s ease;
        }

        .nav-links a:hover::after,
        .nav-links a.active::after{

            width:100%;
        }

        /* RIGHT */

        .nav-right{

            display:flex;
            align-items:center;
            gap:1rem;
        }

        .btn-login{

            padding:.85rem 1.3rem;

            border-radius:16px;

            border:1px solid #e2e8f0;

            background:white;

            color:#334155;

            font-size:.9rem;
            font-weight:700;

            transition:.25s ease;
        }

        .btn-login:hover{

            background:var(--primary-soft);

            border-color:#fdba74;
        }

        .btn-register{

            padding:.88rem 1.35rem;

            border-radius:16px;

            background:
                linear-gradient(
                    135deg,
                    var(--primary),
                    var(--primary-dark)
                );

            color:white;

            font-size:.9rem;
            font-weight:700;

            box-shadow:
                0 15px 30px rgba(249,115,22,.22);

            transition:.3s ease;
        }

        .btn-register:hover{

            transform:translateY(-3px);
        }

        /* USER */

        .nav-dropdown{
            position:relative;
        }

        .nav-dropdown-trigger{

            display:flex;
            align-items:center;
            gap:.8rem;

            border:none;

            background:white;

            border:1px solid #f1f5f9;

            padding:.55rem .8rem;

            border-radius:20px;

            cursor:pointer;

            transition:.25s ease;

            box-shadow:
                0 8px 20px rgba(15,23,42,.04);
        }

        .nav-dropdown-trigger:hover{

            background:#fff7ed;
        }

        .user-avatar{

            width:42px;
            height:42px;

            border-radius:14px;

            background:
                linear-gradient(
                    135deg,
                    var(--primary),
                    #fb923c
                );

            display:flex;
            align-items:center;
            justify-content:center;

            color:white;

            font-weight:800;
            font-size:.95rem;
        }

        .user-info h4{

            font-size:.88rem;
            font-weight:700;

            color:var(--dark);
        }

        .user-info p{

            font-size:.72rem;
            color:var(--text);
        }

        .nav-dropdown-menu{

            position:absolute;

            top:calc(100% + 14px);
            right:0;

            width:220px;

            background:white;

            border:1px solid #f1f5f9;

            border-radius:22px;

            padding:.7rem;

            display:none;

            box-shadow:
                0 20px 40px rgba(15,23,42,.08);
        }

        .nav-dropdown-menu.open{
            display:block;
        }

        .nav-dropdown-menu a,
        .nav-dropdown-menu button{

            width:100%;

            display:flex;
            align-items:center;

            padding:1rem;

            border:none;

            background:none;

            border-radius:16px;

            font-size:.9rem;
            font-weight:700;

            color:#334155;

            cursor:pointer;

            transition:.2s ease;
        }

        .nav-dropdown-menu a:hover,
        .nav-dropdown-menu button:hover{

            background:#fff7ed;
        }

        /* MOBILE */

        .mobile-btn{

            display:none;

            width:48px;
            height:48px;

            border:none;

            border-radius:18px;

            background:white;

            border:1px solid #f1f5f9;

            font-size:1.1rem;

            cursor:pointer;
        }

        .mobile-menu{

            display:none;

            padding:1rem 1.5rem 1.5rem;

            background:white;

            border-top:1px solid #f1f5f9;
        }

        .mobile-menu.open{
            display:block;
        }

        .mobile-menu a,
        .mobile-menu button{

            width:100%;

            display:block;

            margin-bottom:.8rem;

            padding:1rem 1.2rem;

            border:none;

            border-radius:18px;

            background:#fff7ed;

            color:#334155;

            font-size:.92rem;
            font-weight:700;

            text-align:left;
        }

        /* HEADER */

        .page-header{

            padding:3rem 2rem 2rem;
        }

        .page-header-container{

            max-width:1350px;
            margin:auto;
        }

        .page-header h2{

            font-size:2.2rem;
            font-weight:900;

            letter-spacing:-.04em;

            color:var(--dark);
        }

        /* MAIN */

        main{

            width:100%;
            max-width:1350px;

            margin:auto;

            padding:0 2rem 5rem;
        }

        /* CARD */

        .card{

            background:white;

            border:1px solid #f1f5f9;

            border-radius:30px;

            overflow:hidden;

            box-shadow:
                0 10px 30px rgba(15,23,42,.05);
        }

        .card-body{
            padding:2rem;
        }

        /* RESPONSIVE */

        @media(max-width:950px){

            .nav-links,
            .nav-right{

                display:none;
            }

            .mobile-btn{

                display:block;
            }

            .nav-container{

                padding:0 1.2rem;
            }

            main{

                padding:0 1.2rem 4rem;
            }

            .page-header{

                padding:2rem 1.2rem 1.5rem;
            }

            .page-header h2{

                font-size:1.7rem;
            }
        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <nav class="app-nav">

        <div class="nav-container">

            <!-- LOGO -->

            <a href="/" class="nav-brand">

                <div class="nav-logo">

                    <img src="{{ asset('logoasiyah.png') }}"
                         alt="Logo Asiyah"
                         class="logo-img">

                </div>

                <div class="nav-brand-text">

                    <h1>
                        Asiyah Poultry
                    </h1>

                    <p>
                        Modern Poultry Shop
                    </p>

                </div>

            </a>

            <!-- MENU -->

            <ul class="nav-links">

                <li>
                    <a href="/"
                        class="{{ request()->is('/') ? 'active' : '' }}">
                        Beranda
                    </a>
                </li>

                <li>
                    <a href="/produk"
                        class="{{ request()->is('produk*') ? 'active' : '' }}">
                        Produk
                    </a>
                </li>

                @auth
                    @if(Auth::user()->role === 'user')
                        <li>
                            <a href="{{ route('tentang-umkm') }}"
                                class="{{ request()->routeIs('tentang-umkm') ? 'active' : '' }}">
                                Tentang UMKM
                            </a>
                        </li>
                    @endif
                @endauth

                @auth

                    @if(Auth::user()->role !== 'admin')

                        <li>
                            <a href="{{ route('dashboard') }}"
                                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                Dashboard
                            </a>
                        </li>

                    @endif

                    @if(Auth::user()->role === 'admin')

                        <li>
                            <a href="/admin">
                                Admin
                            </a>
                        </li>

                    @endif

                @endauth

            </ul>

            <!-- RIGHT -->

            <div class="nav-right">

                @auth

                    <div class="nav-dropdown"
                        id="userDropdown">

                        <button class="nav-dropdown-trigger"
                            onclick="toggleDropdown()">

                            <div class="user-avatar">

                                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                            </div>

                            <div class="user-info">

                                <h4>
                                    {{ Auth::user()->name }}
                                </h4>

                                <p>
                                    {{ Auth::user()->role }}
                                </p>

                            </div>

                        </button>

                        <div class="nav-dropdown-menu"
                            id="dropdownMenu">

                            <a href="{{ route('profile.edit') }}">
                                Profil Saya
                            </a>

                            <form method="POST"
                                action="{{ route('logout') }}">

                                @csrf

                                <button type="submit">
                                    Logout
                                </button>

                            </form>

                        </div>

                    </div>

                @endauth

                @guest

                    <a href="/login"
                        class="btn-login">

                        Masuk

                    </a>

                    <a href="/register"
                        class="btn-register">

                        Daftar

                    </a>

                @endguest

            </div>

            <!-- MOBILE -->

            <button class="mobile-btn"
                onclick="toggleMobile()">

                ☰

            </button>

        </div>

    </nav>

    <!-- MOBILE MENU -->

    <div class="mobile-menu"
        id="mobileMenu">

        <a href="/">
            Beranda
        </a>

        <a href="/produk">
            Produk
        </a>

        @auth
            @if(Auth::user()->role === 'user')
                <a href="{{ route('tentang-umkm') }}">
                    Tentang UMKM
                </a>
            @endif
        @endauth

        @auth

            @if(Auth::user()->role !== 'admin')

                <a href="{{ route('dashboard') }}">
                    Dashboard
                </a>

            @endif

            @if(Auth::user()->role === 'admin')

                <a href="/admin">
                    Admin
                </a>

            @endif

            <a href="{{ route('profile.edit') }}">
                Profil
            </a>

            <form method="POST"
                action="{{ route('logout') }}">

                @csrf

                <button type="submit">
                    Logout
                </button>

            </form>

        @endauth

        @guest

            <a href="/login">
                Masuk
            </a>

            <a href="/register">
                Daftar
            </a>

        @endguest

    </div>

    <!-- HEADER -->

    @isset($header)

        <div class="page-header">

            <div class="page-header-container">

                {{ $header }}

            </div>

        </div>

    @endisset

    <!-- CONTENT -->

    <main>

        {{ $slot }}

    </main>

    <script>

        function toggleDropdown(){

            document
                .getElementById('dropdownMenu')
                .classList
                .toggle('open');
        }

        function toggleMobile(){

            document
                .getElementById('mobileMenu')
                .classList
                .toggle('open');
        }

        document.addEventListener('click',function(e){

            const dropdown =
                document.getElementById('userDropdown');

            if(
                dropdown &&
                !dropdown.contains(e.target)
            ){

                document
                    .getElementById('dropdownMenu')
                    ?.classList
                    .remove('open');
            }
        });

    </script>

</body>

</html>