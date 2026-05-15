<section class="profile-section">

    <style>
        .profile-section{
            width:100%;
        }

        .danger-card{

            background:#ffffff;

            border:1px solid #f1d7d4;

            border-radius:24px;

            padding:2.2rem;

            box-shadow:
                0 10px 35px rgba(44,36,22,.05);

            overflow:hidden;
        }

        .danger-header{

            margin-bottom:2rem;

            padding-bottom:1.4rem;

            border-bottom:1px solid #f4dfdc;
        }

        .danger-title{

            font-family:'Playfair Display',serif;

            font-size:2rem;

            font-weight:700;

            color:#7b1f1f;

            margin-bottom:.4rem;
        }

        .danger-sub{

            color:#8C7B6B;

            font-size:.95rem;

            line-height:1.7;

            max-width:720px;
        }

        .danger-btn{

            height:54px;

            padding:0 1.7rem;

            border:none;

            border-radius:16px;

            background:
                linear-gradient(
                    135deg,
                    #c62828,
                    #a61f1f
                );

            color:white;

            font-family:'DM Sans',sans-serif;

            font-size:.92rem;
            font-weight:700;

            cursor:pointer;

            transition:.25s ease;

            box-shadow:
                0 10px 24px rgba(198,40,40,.16);
        }

        .danger-btn:hover{

            transform:translateY(-2px);

            background:
                linear-gradient(
                    135deg,
                    #d63a3a,
                    #b32727
                );
        }

        .delete-modal-title{

            font-family:'Playfair Display',serif;

            font-size:1.7rem;

            font-weight:700;

            color:#2C2416;

            margin-bottom:.7rem;
        }

        .delete-modal-sub{

            color:#8C7B6B;

            font-size:.95rem;

            line-height:1.7;

            margin-bottom:1.8rem;
        }

        .delete-input{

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

        .delete-input:focus{

            border-color:#c62828;

            box-shadow:
                0 0 0 4px rgba(198,40,40,.10);
        }

        .delete-actions{

            margin-top:2rem;

            display:flex;
            justify-content:flex-end;
            gap:1rem;

            flex-wrap:wrap;
        }

        .cancel-btn{

            height:52px;

            padding:0 1.5rem;

            border:none;

            border-radius:15px;

            background:#ede4da;

            color:#5f5146;

            font-family:'DM Sans',sans-serif;

            font-size:.9rem;
            font-weight:600;

            cursor:pointer;

            transition:.2s ease;
        }

        .cancel-btn:hover{

            background:#e0d5c8;
        }

        .confirm-delete-btn{

            height:52px;

            padding:0 1.5rem;

            border:none;

            border-radius:15px;

            background:
                linear-gradient(
                    135deg,
                    #c62828,
                    #a61f1f
                );

            color:white;

            font-family:'DM Sans',sans-serif;

            font-size:.9rem;
            font-weight:700;

            cursor:pointer;

            transition:.25s ease;
        }

        .confirm-delete-btn:hover{

            transform:translateY(-2px);
        }

        .error-text{

            margin-top:.45rem;

            color:#c62828;

            font-size:.82rem;
        }

        @media(max-width:768px){

            .danger-card{

                padding:1.4rem;
                border-radius:20px;
            }

            .danger-title{

                font-size:1.55rem;
            }

            .danger-btn{

                width:100%;
            }

            .delete-actions{

                flex-direction:column;
            }

            .cancel-btn,
            .confirm-delete-btn{

                width:100%;
            }
        }
    </style>

    <div class="danger-card">

        <div class="danger-header">

            <h2 class="danger-title">
                Hapus Akun
            </h2>

            <p class="danger-sub">
                Setelah akun dihapus, semua data dan informasi akan dihapus permanen. Pastikan Anda sudah menyimpan data penting sebelum melanjutkan.
            </p>

        </div>

        <button
            type="button"
            class="danger-btn"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">

            Hapus Akun

        </button>

    </div>

    <x-modal name="confirm-user-deletion"
             :show="$errors->userDeletion->isNotEmpty()"
             focusable>

        <form method="post"
              action="{{ route('profile.destroy') }}"
              class="p-6">

            @csrf
            @method('delete')

            <h2 class="delete-modal-title">
                Yakin ingin menghapus akun?
            </h2>

            <p class="delete-modal-sub">
                Semua data akun akan dihapus secara permanen dan tidak dapat dikembalikan lagi. Masukkan password untuk konfirmasi.
            </p>

            <div>

                <input
                    id="password"
                    name="password"
                    type="password"
                    class="delete-input"
                    placeholder="Masukkan password">

                @if($errors->userDeletion->get('password'))

                    <div class="error-text">
                        {{ $errors->userDeletion->get('password')[0] }}
                    </div>

                @endif

            </div>

            <div class="delete-actions">

                <button type="button"
                        class="cancel-btn"
                        x-on:click="$dispatch('close')">

                    Batal

                </button>

                <button type="submit"
                        class="confirm-delete-btn">

                    Ya, Hapus Akun

                </button>

            </div>

        </form>

    </x-modal>

</section>