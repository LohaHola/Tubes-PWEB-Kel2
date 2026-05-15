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

            --dark:#7c2d12;
            --text:#9a3412;

            --bg:#fff7ed;
            --white:#ffffff;

            --border:#fed7aa;

            --glass:rgba(255,255,255,.75);

            --shadow:
                0 10px 30px rgba(249,115,22,.08),
                0 25px 60px rgba(249,115,22,.10);

            --radius:28px;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{

            font-family:'Inter',sans-serif;

            min-height:100vh;

            display:flex;

            background:
                radial-gradient(circle at top left, rgba(249,115,22,.10), transparent 25%),
                radial-gradient(circle at bottom right, rgba(251,146,60,.08), transparent 20%),
                var(--bg);

            overflow:hidden;
        }

        /* LEFT */

        .guest-left{

            flex:1;

            position:relative;

            overflow:hidden;

            background:
                linear-gradient(
                    135deg,
                    #fff7ed 0%,
                    #ffedd5 45%,
                    #fed7aa 100%
                );

            display:flex;
            align-items:center;
            justify-content:center;

            padding:4rem;
        }

        .guest-left::before{

            content:'';

            position:absolute;
            inset:0;

            background:
                radial-gradient(circle at top right, rgba(249,115,22,.12), transparent 30%),
                radial-gradient(circle at bottom left, rgba(251,146,60,.10), transparent 25%);
        }

        .guest-content{

            position:relative;
            z-index:2;

            max-width:520px;
        }

        .logo-wrap{

            display:flex;
            align-items:center;
            gap:1rem;

            margin-bottom:2rem;
        }

        .logo-box{

            width:72px;
            height:72px;

            border-radius:24px;

            overflow:hidden;

            background:white;

            display:flex;
            align-items:center;
            justify-content:center;

            box-shadow:
                0 15px 35px rgba(249,115,22,.15);
        }

        .logo-box img{

            width:100%;
            height:100%;

            object-fit:contain;
        }

        .brand-text h1{

            color:#7c2d12;

            font-size:2rem;
            font-weight:900;

            line-height:1.1;
        }

        .brand-text p{

            color:#9a3412;

            margin-top:.35rem;

            font-size:.95rem;

            font-weight:500;
        }

        .hero-title{

            font-size:3rem;
            font-weight:900;

            line-height:1.1;

            letter-spacing:-.04em;

            color:#7c2d12;

            margin-bottom:1.2rem;
        }

        .hero-desc{

            color:#9a3412;

            font-size:1rem;

            line-height:1.8;

            margin-bottom:2.5rem;

            font-weight:500;
        }

        .feature-list{

            display:flex;
            flex-direction:column;
            gap:1rem;
        }

        .feature-item{

            display:flex;
            align-items:center;
            gap:1rem;

            padding:1rem 1.2rem;

            border-radius:20px;

            background:white;

            border:1px solid #fed7aa;

            color:#7c2d12;

            font-weight:700;

            box-shadow:
                0 10px 25px rgba(249,115,22,.08);
        }

        .feature-icon{

            width:42px;
            height:42px;

            border-radius:14px;

            background:
                linear-gradient(
                    135deg,
                    var(--primary),
                    var(--primary-dark)
                );

            display:flex;
            align-items:center;
            justify-content:center;

            font-size:1rem;

            color:white;

            flex-shrink:0;
        }

        /* RIGHT */

        .guest-right{

            width:520px;

            background:rgba(255,255,255,.70);

            backdrop-filter:blur(20px);

            border-left:1px solid rgba(255,255,255,.7);

            display:flex;
            align-items:center;
            justify-content:center;

            padding:3rem;

            overflow-y:auto;
        }

        .guest-card{

            width:100%;

            background:rgba(255,255,255,.92);

            backdrop-filter:blur(20px);

            border:1px solid rgba(255,255,255,.8);

            border-radius:32px;

            padding:2.2rem;

            box-shadow:var(--shadow);
        }

        /* BACK BUTTON */

        .back-home-wrapper{

            margin-top:1.8rem;

            text-align:center;
        }

        .back-home-btn{

            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:.5rem;

            width:100%;

            padding:1rem 1.2rem;

            border-radius:20px;

            background:white;

            border:1px solid #fed7aa;

            color:#9a3412;

            font-size:.92rem;
            font-weight:700;

            text-decoration:none;

            transition:.25s ease;

            box-shadow:
                0 10px 25px rgba(249,115,22,.08);
        }

        .back-home-btn:hover{

            transform:translateY(-2px);

            background:#fff7ed;
        }

        /* FORM */

        .form-group{
            margin-bottom:1.3rem;
        }

        .form-label{

            display:block;

            margin-bottom:.55rem;

            font-size:.78rem;
            font-weight:800;

            text-transform:uppercase;

            letter-spacing:.08em;

            color:#9a3412;
        }

        .form-input{

            width:100%;

            padding:1rem 1rem;

            border-radius:18px;

            border:1px solid #fed7aa;

            background:white;

            font-family:'Inter',sans-serif;

            font-size:.95rem;

            font-weight:600;

            color:#7c2d12;

            outline:none;

            transition:.25s ease;
        }

        .form-input:focus{

            border-color:#fb923c;

            box-shadow:
                0 0 0 4px rgba(251,146,60,.15);
        }

        .btn-submit{

            width:100%;

            padding:1rem;

            border:none;

            border-radius:20px;

            background:
                linear-gradient(
                    135deg,
                    var(--primary),
                    var(--primary-dark)
                );

            color:white;

            font-size:.95rem;
            font-weight:800;

            cursor:pointer;

            transition:.3s ease;

            box-shadow:
                0 18px 35px rgba(249,115,22,.20);
        }

        .btn-submit:hover{

            transform:translateY(-2px);
        }

        .error-msg{

            margin-top:.45rem;

            color:#dc2626;

            font-size:.82rem;

            font-weight:600;
        }

        .checkbox-row{

            display:flex;
            align-items:center;
            gap:.7rem;

            margin-top:.5rem;
        }

        .checkbox-row label{

            font-size:.88rem;

            color:#9a3412;

            font-weight:600;
        }

        .checkbox-row input{

            accent-color:#f97316;
        }

        .forgot-link{

            color:#ea580c;

            font-size:.88rem;

            text-decoration:none;

            font-weight:700;
        }

        .forgot-link:hover{

            text-decoration:underline;
        }

        @media(max-width:980px){

            .guest-left{
                display:none;
            }

            .guest-right{

                width:100%;

                padding:1.5rem;
            }

            .guest-card{

                max-width:500px;
            }
        }

    </style>

</head>

<body>

    <!-- LEFT -->

    <div class="guest-left">

        <div class="guest-content">

            <div class="logo-wrap">

                <div class="logo-box">

                    <img src="{{ asset('logoasiyah.png') }}"
                         alt="Logo Asiyah">

                </div>

                <div class="brand-text">

                    <h1>
                        Asiyah Poultry
                    </h1>

                    <p>
                        Modern Poultry Shop
                    </p>

                </div>

            </div>

            <div class="hero-title">

                Solusi Modern
                Untuk Kebutuhan
                Peternakan

            </div>

            <div class="hero-desc">

                Temukan berbagai kebutuhan peternakan berkualitas
                mulai dari pakan, vitamin, kandang, hingga perlengkapan
                ternak terbaik dengan pelayanan terpercaya.

            </div>

            <div class="feature-list">

                <div class="feature-item">

                    <div class="feature-icon">
                        🐔
                    </div>

                    Produk peternakan lengkap & berkualitas

                </div>

                <div class="feature-item">

                    <div class="feature-icon">
                        🚚
                    </div>

                    Pemesanan mudah & pengiriman cepat

                </div>

                <div class="feature-item">

                    <div class="feature-icon">
                        ⭐
                    </div>

                    Dipercaya oleh banyak peternak lokal

                </div>

            </div>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="guest-right">

        <div class="guest-card">

            {{ $slot }}

            <div class="back-home-wrapper">

                <a href="/"
                   class="back-home-btn">

                    ← Kembali ke Halaman Utama

                </a>

            </div>

        </div>

    </div>

</body>

</html>