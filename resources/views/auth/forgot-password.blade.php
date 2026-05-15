<x-guest-layout>

    <style>

        .forgot-back-top{

            display:inline-flex;
            align-items:center;
            gap:.35rem;

            margin-bottom:1.25rem;

            font-size:.9rem;
            font-weight:700;
            color:#ea580c;

            text-decoration:none;

            transition:color .2s ease;
        }

        .forgot-back-top:hover{

            color:#c2410c;
        }

        .forgot-wrapper{
            width:100%;
        }

        .forgot-title{

            font-size:2rem;
            font-weight:800;

            color:#111827;

            margin-bottom:.5rem;

            letter-spacing:-0.03em;
        }

        .forgot-sub{

            color:#6b7280;

            font-size:.95rem;

            line-height:1.7;

            margin-bottom:2rem;
        }

        .forgot-form{
            width:100%;
        }

        .form-group{
            margin-bottom:1.5rem;
        }

        .form-label{

            display:block;

            margin-bottom:.6rem;

            font-size:.8rem;
            font-weight:700;

            text-transform:uppercase;

            letter-spacing:.08em;

            color:#9ca3af;
        }

        .form-input{

            width:100%;

            height:56px;

            padding:0 1rem;

            border-radius:18px;

            border:1px solid #e5e7eb;

            background:white;

            font-size:.95rem;
            font-weight:600;

            color:#111827;

            outline:none;

            transition:.25s ease;
        }

        .form-input:focus{

            border-color:#f97316;

            box-shadow:
                0 0 0 4px rgba(249,115,22,.12);
        }

        .btn-reset{

            width:100%;

            height:56px;

            border:none;

            border-radius:18px;

            background:
                linear-gradient(
                    135deg,
                    #f97316,
                    #ea580c
                );

            color:white;

            font-size:.95rem;
            font-weight:700;

            cursor:pointer;

            transition:.25s ease;

            box-shadow:
                0 15px 30px rgba(249,115,22,.18);
        }

        .btn-reset:hover{

            transform:translateY(-2px);
        }

        .btn-back{

            width:100%;

            height:54px;

            margin-top:1rem;

            border-radius:18px;

            border:1px solid #e5e7eb;

            background:white;

            color:#374151;

            font-size:.92rem;
            font-weight:700;

            display:flex;
            align-items:center;
            justify-content:center;

            transition:.25s ease;
        }

        .btn-back:hover{

            background:#fff7ed;

            border-color:#fdba74;
        }

        .status-box{

            margin-bottom:1.5rem;

            padding:1rem 1.2rem;

            border-radius:16px;

            background:#ecfdf5;

            border:1px solid #bbf7d0;

            color:#166534;

            font-size:.9rem;
            font-weight:600;
        }

        .error-text{

            margin-top:.45rem;

            color:#dc2626;

            font-size:.82rem;
        }

    </style>

    <div class="forgot-wrapper">

        <a href="{{ route('login') }}" class="forgot-back-top">
            ← Kembali ke login
        </a>

        <h1 class="forgot-title">
            Lupa Password
        </h1>

        <p class="forgot-sub">

            Masukkan email akun Anda dan kami akan mengirimkan
            link untuk reset password.

        </p>

        <!-- Session Status -->

        @if (session('status'))

            <div class="status-box">

                {{ session('status') }}

            </div>

        @endif

        <form method="POST"
              action="{{ route('password.email') }}"
              class="forgot-form">

            @csrf

            <!-- Email -->

            <div class="form-group">

                <label for="email"
                       class="form-label">

                    Email

                </label>

                <input id="email"
                       class="form-input"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus>

                @if($errors->get('email'))

                    <div class="error-text">

                        {{ $errors->get('email')[0] }}

                    </div>

                @endif

            </div>

            <!-- BUTTON -->

            <button type="submit"
                    class="btn-reset">

                Kirim Link Reset Password

            </button>

        </form>

        <a href="{{ route('login') }}"
           class="btn-back">

            ← Kembali ke Halaman Login

        </a>

    </div>

</x-guest-layout>