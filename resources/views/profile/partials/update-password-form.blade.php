<section class="profile-section">

    <style>
        .profile-section{
            width:100%;
        }

        .profile-card{

            background:#ffffff;

            border:1px solid #ebe4db;

            border-radius:24px;

            padding:2.2rem;

            box-shadow:
                0 10px 35px rgba(44,36,22,.05);

            overflow:hidden;
        }

        .profile-header{

            margin-bottom:2rem;

            padding-bottom:1.4rem;

            border-bottom:1px solid #f1e8de;
        }

        .profile-title{

            font-family:'Playfair Display',serif;

            font-size:2rem;

            font-weight:700;

            color:#2C2416;

            margin-bottom:.4rem;
        }

        .profile-sub{

            color:#8C7B6B;

            font-size:.95rem;

            line-height:1.7;
        }

        .profile-form{

            max-width:760px;
        }

        .form-group{
            margin-bottom:1.6rem;
        }

        .form-label{

            display:block;

            margin-bottom:.65rem;

            font-size:.78rem;
            font-weight:700;

            letter-spacing:.08em;

            text-transform:uppercase;

            color:#9b846d;
        }

        .profile-input{

            width:100%;

            height:58px;

            padding:0 1rem;

            border-radius:16px;

            border:1.5px solid #e6ddd2;

            background:#fff;

            font-family:'DM Sans',sans-serif;

            font-size:1rem;

            color:#2C2416;

            transition:.25s ease;

            outline:none;
        }

        .profile-input:focus{

            border-color:#3A5A40;

            box-shadow:
                0 0 0 4px rgba(58,90,64,.10);
        }

        .profile-footer{

            margin-top:2rem;

            padding-top:1.5rem;

            border-top:1px solid #f1e8de;

            display:flex;
            align-items:center;
            gap:1rem;

            flex-wrap:wrap;
        }

        .save-btn{

            height:54px;

            padding:0 1.7rem;

            border:none;

            border-radius:16px;

            background:
                linear-gradient(
                    135deg,
                    #3A5A40,
                    #2f4734
                );

            color:white;

            font-family:'DM Sans',sans-serif;

            font-size:.92rem;
            font-weight:700;

            cursor:pointer;

            transition:.25s ease;

            box-shadow:
                0 10px 24px rgba(58,90,64,.16);
        }

        .save-btn:hover{

            transform:translateY(-2px);

            background:
                linear-gradient(
                    135deg,
                    #45684c,
                    #35523c
                );
        }

        .saved-text{

            color:#6f8f74;

            font-size:.9rem;
        }

        .error-text{

            margin-top:.45rem;

            color:#c62828;

            font-size:.82rem;
        }

        @media(max-width:768px){

            .profile-card{

                padding:1.4rem;
                border-radius:20px;
            }

            .profile-title{

                font-size:1.55rem;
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
                Update Password
            </h2>

            <p class="profile-sub">
                Gunakan password yang kuat dan aman untuk melindungi akun Anda.
            </p>

        </div>

        <form method="post"
              action="{{ route('password.update') }}"
              class="profile-form">

            @csrf
            @method('put')

            <div class="form-group">

                <label class="form-label"
                       for="update_password_current_password">

                    Password Saat Ini

                </label>

                <input id="update_password_current_password"
                       name="current_password"
                       type="password"
                       class="profile-input"
                       autocomplete="current-password">

                @if($errors->updatePassword->get('current_password'))

                    <div class="error-text">
                        {{ $errors->updatePassword->get('current_password')[0] }}
                    </div>

                @endif

            </div>

            <div class="form-group">

                <label class="form-label"
                       for="update_password_password">

                    Password Baru

                </label>

                <input id="update_password_password"
                       name="password"
                       type="password"
                       class="profile-input"
                       autocomplete="new-password">

                @if($errors->updatePassword->get('password'))

                    <div class="error-text">
                        {{ $errors->updatePassword->get('password')[0] }}
                    </div>

                @endif

            </div>

            <div class="form-group">

                <label class="form-label"
                       for="update_password_password_confirmation">

                    Konfirmasi Password

                </label>

                <input id="update_password_password_confirmation"
                       name="password_confirmation"
                       type="password"
                       class="profile-input"
                       autocomplete="new-password">

                @if($errors->updatePassword->get('password_confirmation'))

                    <div class="error-text">
                        {{ $errors->updatePassword->get('password_confirmation')[0] }}
                    </div>

                @endif

            </div>

            <div class="profile-footer">

                <button type="submit"
                        class="save-btn">

                    Simpan Password

                </button>

                @if (session('status') === 'password-updated')

                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="saved-text">

                        Password berhasil diperbarui.

                    </div>

                @endif

            </div>

        </form>

    </div>

</section>