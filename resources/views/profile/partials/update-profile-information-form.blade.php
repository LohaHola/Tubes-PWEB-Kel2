<section class="profile-section">

    <style>

        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap');

        *{
            font-family:'Plus Jakarta Sans',sans-serif;
            box-sizing:border-box;
        }

        .profile-section{
            width:100%;
        }

        .profile-card{

            background:#ffffff;

            border:1px solid #f1f5f9;

            border-radius:30px;

            padding:2.2rem;

            box-shadow:
                0 10px 35px rgba(15,23,42,.05);

            overflow:hidden;

            position:relative;
        }

        .profile-card::before{

            content:'';

            position:absolute;

            top:-90px;
            right:-90px;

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

        .profile-card::after{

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

        .profile-header{

            position:relative;
            z-index:2;

            margin-bottom:2rem;

            padding-bottom:1.5rem;

            border-bottom:1px solid #f3f4f6;
        }

        .profile-title{

            font-size:1.9rem;

            font-weight:800;

            color:#111827;

            margin-bottom:.45rem;

            letter-spacing:-0.03em;
        }

        .profile-sub{

            color:#6b7280;

            font-size:.95rem;

            line-height:1.7;

            font-weight:600;
        }

        .profile-form{

            position:relative;
            z-index:2;

            max-width:760px;
        }

        .form-group{
            margin-bottom:1.6rem;
        }

        .form-label{

            display:block;

            margin-bottom:.7rem;

            font-size:.78rem;

            font-weight:800;

            letter-spacing:.08em;

            text-transform:uppercase;

            color:#6b7280;
        }

        .profile-input{

            width:100%;

            height:58px;

            padding:0 1rem;

            border-radius:18px;

            border:1.5px solid #e5e7eb;

            background:#ffffff;

            font-family:'Plus Jakarta Sans',sans-serif;

            font-size:.95rem;

            font-weight:600;

            color:#111827;

            transition:.25s ease;

            outline:none;
        }

        .profile-input:focus{

            border-color:#fb923c;

            box-shadow:
                0 0 0 4px rgba(251,146,60,.12);
        }

        .verify-alert{

            margin-top:1rem;

            background:#fff7ed;

            border:1px solid #fed7aa;

            padding:1rem 1.2rem;

            border-radius:18px;
        }

        .verify-alert strong{

            display:block;

            color:#9a3412;

            margin-bottom:.35rem;

            font-size:.92rem;

            font-weight:700;
        }

        .verify-alert p{

            font-size:.9rem;

            color:#7c2d12;

            line-height:1.7;

            font-weight:600;
        }

        .verify-alert button{

            background:none;

            border:none;

            color:#ea580c;

            font-weight:700;

            cursor:pointer;

            padding:0;
        }

        .verify-alert button:hover{

            text-decoration:underline;
        }

        .success-alert{

            margin-top:1rem;

            background:#ecfdf5;

            border:1px solid #bbf7d0;

            padding:1rem 1.2rem;

            border-radius:18px;

            color:#166534;

            font-size:.9rem;

            font-weight:600;
        }

        .profile-footer{

            margin-top:2rem;

            padding-top:1.5rem;

            border-top:1px solid #f3f4f6;

            display:flex;
            align-items:center;
            gap:1rem;

            flex-wrap:wrap;
        }

        .save-btn{

            height:54px;

            padding:0 1.7rem;

            border:none;

            border-radius:18px;

            background:
                linear-gradient(
                    135deg,
                    #f97316,
                    #ea580c
                );

            color:white;

            font-family:'Plus Jakarta Sans',sans-serif;

            font-size:.92rem;

            font-weight:800;

            cursor:pointer;

            transition:.25s ease;

            box-shadow:
                0 10px 24px rgba(249,115,22,.18);
        }

        .save-btn:hover{

            transform:translateY(-2px);
        }

        .saved-text{

            color:#16a34a;

            font-size:.9rem;

            font-weight:700;
        }

        .error-text{

            margin-top:.45rem;

            color:#dc2626;

            font-size:.82rem;

            font-weight:600;
        }

        @media(max-width:768px){

            .profile-card{

                padding:1.4rem;

                border-radius:24px;
            }

            .profile-title{

                font-size:1.5rem;
            }

            .profile-input{

                height:54px;
            }

            .save-btn{

                width:100%;
            }
        }

    </style>

    <div class="profile-card">

        <div class="profile-header">

            <h2 class="profile-title">
                Informasi Profil
            </h2>

            <p class="profile-sub">
                Perbarui informasi akun dan alamat email Anda.
            </p>

        </div>

        <form id="send-verification"
              method="post"
              action="{{ route('verification.send') }}">

            @csrf

        </form>

        <form method="post"
              action="{{ route('profile.update') }}"
              class="profile-form">

            @csrf
            @method('patch')

            <div class="form-group">

                <label class="form-label"
                       for="name">

                    Nama Lengkap

                </label>

                <input id="name"
                       name="name"
                       type="text"
                       class="profile-input"
                       value="{{ old('name', $user->name) }}"
                       required
                       autofocus
                       autocomplete="name">

                @if($errors->get('name'))

                    <div class="error-text">
                        {{ $errors->get('name')[0] }}
                    </div>

                @endif

            </div>

            <div class="form-group">

                <label class="form-label"
                       for="email">

                    Email

                </label>

                <input id="email"
                       name="email"
                       type="email"
                       class="profile-input"
                       value="{{ old('email', $user->email) }}"
                       required
                       autocomplete="username">

                @if($errors->get('email'))

                    <div class="error-text">
                        {{ $errors->get('email')[0] }}
                    </div>

                @endif

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

                    <div class="verify-alert">

                        <strong>
                            Email Anda belum diverifikasi.
                        </strong>

                        <p>

                            Klik

                            <button form="send-verification">

                                kirim ulang email verifikasi

                            </button>

                            untuk menerima link verifikasi baru.

                        </p>

                    </div>

                    @if (session('status') === 'verification-link-sent')

                        <div class="success-alert">

                            Link verifikasi baru telah dikirim ke email Anda.

                        </div>

                    @endif

                @endif

            </div>

            <div class="profile-footer">

                <button type="submit"
                        class="save-btn">

                    Simpan Perubahan

                </button>

                @if (session('status') === 'profile-updated')

                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="saved-text">

                        Perubahan berhasil disimpan.

                    </div>

                @endif

            </div>

        </form>

    </div>

</section>