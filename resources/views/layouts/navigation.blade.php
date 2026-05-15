<nav x-data="{ open: false }"
    class="sticky top-0 z-50 bg-white border-b border-[#eee3d7] shadow-[0_4px_20px_rgba(44,36,22,0.04)]">

    <style>

        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;700&display=swap');

        nav{
            font-family:'DM Sans',sans-serif;
        }

        .nav-container{
            max-width:1200px;
            margin:auto;
            padding:0 1.5rem;
        }

        .brand-title{
            font-family:'Playfair Display',serif;
            font-size:1rem;
            font-weight:700;
            color:#2C2416;
            line-height:1.1;
        }

        .brand-sub{
            font-size:.78rem;
            color:#8C7B6B;
            margin-top:.15rem;
            font-weight:500;
        }

        .logo-wrap{

            width:54px;
            height:54px;

            border-radius:18px;

            overflow:hidden;

            background:#fff;

            border:1px solid #eee3d7;

            display:flex;
            align-items:center;
            justify-content:center;

            box-shadow:
                0 8px 18px rgba(44,36,22,.05);

            flex-shrink:0;
        }

        .logo-wrap img{
            width:100%;
            height:100%;
            object-fit:contain;
            background:white;
        }

        .nav-link{

            position:relative;

            font-size:.95rem;
            font-weight:700;

            color:#6f6255;

            transition:.25s ease;
        }

        .nav-link:hover{
            color:#2C2416;
        }

        .nav-link::after{

            content:'';

            position:absolute;

            left:0;
            bottom:-10px;

            width:0%;
            height:2px;

            border-radius:999px;

            background:#C4613A;

            transition:.3s ease;
        }

        .nav-link:hover::after{
            width:100%;
        }

        .nav-btn{

            height:50px;

            padding:0 1.5rem;

            border-radius:16px;

            background:
                linear-gradient(
                    135deg,
                    #3A5A40,
                    #2f4734
                );

            color:white;

            font-size:.92rem;
            font-weight:700;

            display:inline-flex;
            align-items:center;
            justify-content:center;

            transition:.25s ease;

            box-shadow:
                0 12px 28px rgba(58,90,64,.16);
        }

        .nav-btn:hover{
            transform:translateY(-2px);
        }

        .user-btn{

            display:flex;
            align-items:center;
            gap:.9rem;

            padding:.55rem .8rem;

            border-radius:20px;

            border:1px solid #eee3d7;

            background:#fff;

            transition:.25s ease;

            box-shadow:
                0 8px 20px rgba(44,36,22,.04);
        }

        .user-btn:hover{
            border-color:#dcccbc;
        }

        .user-name{
            font-size:.92rem;
            font-weight:700;
            color:#2C2416;
        }

        .user-role{
            font-size:.76rem;
            color:#8C7B6B;
            margin-top:.1rem;
            font-weight:500;
        }

        .dropdown-card{

            background:white;

            border:1px solid #eee3d7;

            border-radius:22px;

            overflow:hidden;

            padding:.5rem;

            box-shadow:
                0 18px 40px rgba(44,36,22,.08);
        }

        .mobile-menu{

            background:white;

            border-top:1px solid #eee3d7;
        }

        .mobile-link{

            display:block;

            padding:1rem 1.1rem;

            border-radius:18px;

            background:#fff;

            border:1px solid #f0e7dc;

            color:#5f5246;

            font-size:.92rem;
            font-weight:700;

            transition:.25s ease;
        }

        .mobile-link:hover{

            border-color:#C4613A;

            color:#2C2416;
        }

        .mobile-danger{

            background:#fff4f2;

            color:#c62828;

            border:1px solid #f5d1cc;
        }

        .mobile-user{

            padding:1rem 0;

            border-top:1px solid #eee3d7;
        }

        .mobile-user-name{

            font-weight:700;

            color:#2C2416;
        }

        .mobile-user-email{

            font-size:.82rem;

            color:#8C7B6B;

            margin-top:.2rem;
        }

    </style>

    <div class="nav-container">

        <div class="flex justify-between items-center h-20">

            <!-- LEFT -->
            <div class="flex items-center gap-10">

                <!-- LOGO -->
                <a href="/"
                   class="flex items-center gap-4">

                    <div class="logo-wrap">

                        <img src="{{ asset('images/logoasiyah.png') }}"
                             alt="Logo Asiyah">

                    </div>

                    <div class="hidden sm:block">

                        <div class="brand-title">
                            Asiyah Poultry
                        </div>

                        <div class="brand-sub">
                            Modern Poultry Shop
                        </div>

                    </div>

                </a>

                <!-- MENU -->
                <div class="hidden sm:flex items-center gap-8">

                    <a href="/"
                       class="nav-link">
                        Beranda
                    </a>

                    <a href="/produk"
                       class="nav-link">
                        Produk
                    </a>

                    @auth

                        @if(Auth::user()->role === 'user')

                            <a href="{{ route('tentang-umkm') }}"
                               class="nav-link">
                                Tentang UMKM
                            </a>

                        @endif

                        @if(Auth::user()->role !== 'admin')

                            <a href="{{ route('dashboard') }}"
                               class="nav-link">
                                Dashboard
                            </a>

                        @endif

                        @if(Auth::user()->role === 'admin')

                            <a href="/admin"
                               class="nav-link">
                                Admin
                            </a>

                            <a href="{{ route('products.create') }}"
                               class="nav-link">
                                Tambah Produk
                            </a>

                        @endif

                    @endauth

                </div>

            </div>

            <!-- RIGHT -->
            <div class="hidden sm:flex items-center gap-4">

                @auth

                    <x-dropdown align="right"
                                width="56">

                        <x-slot name="trigger">

                            <button class="user-btn">

                                <div class="logo-wrap"
                                     style="width:42px;height:42px;border-radius:14px;">

                                    <img src="{{ asset('images/logoasiyah.png') }}"
                                         alt="Logo">

                                </div>

                                <div class="text-left">

                                    <div class="user-name">
                                        {{ Auth::user()->name }}
                                    </div>

                                    <div class="user-role">
                                        {{ Auth::user()->role }}
                                    </div>

                                </div>

                                <svg class="w-4 h-4 text-[#8C7B6B]"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M19 9l-7 7-7-7" />

                                </svg>

                            </button>

                        </x-slot>

                        <x-slot name="content">

                            <div class="dropdown-card">

                                <x-dropdown-link :href="route('profile.edit')">
                                    Profile
                                </x-dropdown-link>

                                <form method="POST"
                                      action="{{ route('logout') }}">

                                    @csrf

                                    <x-dropdown-link
                                        :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">

                                        Logout

                                    </x-dropdown-link>

                                </form>

                            </div>

                        </x-slot>

                    </x-dropdown>

                @endauth

                @guest

                    <a href="/login"
                       class="nav-link">
                        Login
                    </a>

                    <a href="/register"
                       class="nav-btn">
                        Register
                    </a>

                @endguest

            </div>

            <!-- MOBILE BUTTON -->
            <div class="sm:hidden">

                <button @click="open = ! open"
                        class="w-11 h-11 rounded-2xl bg-white border border-[#eee3d7] flex items-center justify-center text-[#2C2416] shadow-[0_8px_18px_rgba(44,36,22,.04)]">

                    <svg x-show="!open"
                         class="w-6 h-6"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />

                    </svg>

                    <svg x-show="open"
                         class="w-6 h-6"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>

        </div>

    </div>

    <!-- MOBILE MENU -->
    <div x-show="open"
         x-transition
         class="sm:hidden mobile-menu">

        <div class="px-4 py-5 space-y-3">

            <a href="/"
               class="mobile-link">
                Beranda
            </a>

            <a href="/produk"
               class="mobile-link">
                Produk
            </a>

            @auth

                @if(Auth::user()->role === 'user')

                    <a href="{{ route('tentang-umkm') }}"
                       class="mobile-link">
                        Tentang UMKM
                    </a>

                @endif

                @if(Auth::user()->role !== 'admin')

                    <a href="{{ route('dashboard') }}"
                       class="mobile-link">
                        Dashboard
                    </a>

                @endif

                @if(Auth::user()->role === 'admin')

                    <a href="/admin"
                       class="mobile-link">
                        Admin
                    </a>

                    <a href="{{ route('products.create') }}"
                       class="mobile-link">
                        Tambah Produk
                    </a>

                @endif

                <div class="mobile-user">

                    <div class="mobile-user-name">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="mobile-user-email">
                        {{ Auth::user()->email }}
                    </div>

                </div>

                <a href="{{ route('profile.edit') }}"
                   class="mobile-link">
                    Profile
                </a>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); this.closest('form').submit();"
                       class="mobile-link mobile-danger">

                        Logout

                    </a>

                </form>

            @endauth

            @guest

                <a href="/login"
                   class="mobile-link">
                    Login
                </a>

                <a href="/register"
                   class="nav-btn w-full justify-center">
                    Register
                </a>

            @endguest

        </div>

    </div>

</nav>