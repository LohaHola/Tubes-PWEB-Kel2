<x-app-layout>

    <x-slot name="header">
        <h2 class="profile-page-title">
            Profil Akun
        </h2>
    </x-slot>

    <style>

        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        *{
            box-sizing:border-box;
        }

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
        }

        .profile-wrapper{

            max-width:1200px;

            margin:2.5rem auto;

            padding:0 1.5rem;
        }

        .profile-page-title{

            font-size:2rem;

            font-weight:800;

            color:#111827;

            letter-spacing:-0.03em;
        }

        .profile-layout{

            display:flex;
            flex-direction:column;

            gap:2rem;
        }

        .profile-box{

            background:#ffffff;

            border:1px solid #f1f5f9;

            border-radius:28px;

            padding:2rem;

            position:relative;

            overflow:hidden;

            box-shadow:
                0 10px 30px rgba(15,23,42,.04);
        }

        .profile-box::before{

            content:'';

            position:absolute;

            top:-80px;
            right:-80px;

            width:220px;
            height:220px;

            border-radius:50%;

            background:
                radial-gradient(
                    circle,
                    rgba(249,115,22,.08),
                    transparent 70%
                );
        }

        .profile-box::after{

            content:'';

            position:absolute;

            bottom:-90px;
            left:-90px;

            width:240px;
            height:240px;

            border-radius:50%;

            background:
                radial-gradient(
                    circle,
                    rgba(251,146,60,.06),
                    transparent 70%
                );
        }

        .profile-content{

            position:relative;

            z-index:2;
        }

        /* FORM STYLE */

        .profile-box label{

            display:block;

            margin-bottom:.55rem;

            font-size:.8rem;

            font-weight:700;

            text-transform:uppercase;

            letter-spacing:.06em;

            color:#6b7280;
        }

        .profile-box input{

            width:100%;

            padding:1rem 1rem;

            border-radius:18px;

            border:1px solid #e5e7eb;

            background:white;

            font-size:.95rem;

            font-family:'Plus Jakarta Sans',sans-serif;

            outline:none;

            transition:.25s ease;
        }

        .profile-box input:focus{

            border-color:#fb923c;

            box-shadow:
                0 0 0 4px rgba(251,146,60,.12);
        }

        .profile-box button{

            border:none;

            cursor:pointer;

            transition:.25s ease;
        }

        .profile-box button:hover{

            transform:translateY(-2px);
        }

        /* SAVE BUTTON */

        .profile-box button[type="submit"]{

            padding:.95rem 1.4rem;

            border-radius:16px;

            background:
                linear-gradient(
                    135deg,
                    #f97316,
                    #ea580c
                );

            color:white;

            font-weight:700;

            font-size:.92rem;

            box-shadow:
                0 10px 25px rgba(249,115,22,.18);
        }

        /* DELETE BUTTON */

        .profile-box .text-red-600,
        .profile-box .bg-red-600{

            background:#ef4444 !important;

            color:white !important;

            border:none !important;

            border-radius:16px;

            padding:.95rem 1.4rem;
        }

        /* SECTION TITLE */

        .profile-box h2{

            font-size:1.25rem;

            font-weight:800;

            color:#111827;

            margin-bottom:.5rem;
        }

        .profile-box p{

            color:#6b7280;

            line-height:1.7;
        }

        /* BACK BUTTON */

        .back-btn{

            display:inline-flex;

            align-items:center;

            gap:.7rem;

            padding:1rem 1.5rem;

            border-radius:18px;

            text-decoration:none;

            background:
                linear-gradient(
                    135deg,
                    #f97316,
                    #ea580c
                );

            color:white;

            font-size:.95rem;

            font-weight:700;

            transition:.25s ease;

            box-shadow:
                0 10px 25px rgba(249,115,22,.18);
        }

        .back-btn:hover{

            transform:translateY(-2px);
        }

        /* RESPONSIVE */

        @media(max-width:768px){

            .profile-wrapper{

                padding:0 1rem;

                margin:2rem auto;
            }

            .profile-box{

                padding:1.4rem;

                border-radius:24px;
            }

            .profile-page-title{

                font-size:1.6rem;
            }
        }

    </style>

    <div class="profile-wrapper">

        <div class="profile-layout">

            <!-- PROFILE INFO -->

            <div class="profile-box">

                <div class="profile-content">

                    @include('profile.partials.update-profile-information-form')

                </div>

            </div>

            <!-- PASSWORD -->

            <div class="profile-box">

                <div class="profile-content">

                    @include('profile.partials.update-password-form')

                </div>

            </div>

            <!-- DELETE ACCOUNT -->

            <div class="profile-box">

                <div class="profile-content">

                    @include('profile.partials.delete-user-form')

                </div>

            </div>

            <!-- BACK BUTTON -->

            <div>

                <a href="{{ route('dashboard') }}"
                   class="back-btn">

                    ← Kembali ke Dashboard

                </a>

            </div>

        </div>

    </div>

</x-app-layout>