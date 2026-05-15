<x-app-layout>

    <x-slot name="header">
        <h2 class="page-title">
            Edit Produk
        </h2>
    </x-slot>

    <style>

        :root{

            --primary:#f97316;
            --primary-dark:#ea580c;

            --dark:#0f172a;
            --text:#64748b;

            --bg:#f8fafc;
            --white:#ffffff;

            --border:#e2e8f0;

            --glass:rgba(255,255,255,.72);

            --shadow:
                0 10px 30px rgba(15,23,42,.05),
                0 20px 60px rgba(15,23,42,.04);

            --radius:28px;
        }

        .edit-section{

            max-width:900px;

            margin:2rem auto 4rem;

            padding:0 1.5rem;
        }

        .edit-card{

            background:rgba(255,255,255,.75);

            border:1px solid rgba(255,255,255,.9);

            backdrop-filter:blur(18px);

            border-radius:32px;

            overflow:hidden;

            box-shadow:var(--shadow);
        }

        /* HEADER */

        .edit-header{

            padding:2rem 2rem 1.5rem;

            border-bottom:1px solid #f1f5f9;
        }

        .edit-title{

            font-size:1.7rem;
            font-weight:900;

            color:var(--dark);

            margin-bottom:.4rem;

            letter-spacing:-.03em;
        }

        .edit-subtitle{

            color:var(--text);

            font-size:.95rem;

            line-height:1.7;
        }

        /* BODY */

        .edit-body{

            padding:2rem;
        }

        .form-row{

            display:grid;

            grid-template-columns:1fr 1fr;

            gap:1.3rem;
        }

        .form-group{
            margin-bottom:1.5rem;
        }

        .form-label{

            display:block;

            margin-bottom:.65rem;

            font-size:.78rem;
            font-weight:800;

            text-transform:uppercase;

            letter-spacing:.08em;

            color:#64748b;
        }

        .form-label span{
            color:#dc2626;
        }

        .form-input{

            width:100%;

            padding:1rem 1rem;

            border-radius:20px;

            border:1px solid #e2e8f0;

            background:white;

            font-family:'Inter',sans-serif;

            font-size:.95rem;
            font-weight:600;

            color:var(--dark);

            outline:none;

            transition:.25s ease;
        }

        .form-input:focus{

            border-color:#fdba74;

            box-shadow:
                0 0 0 4px rgba(251,146,60,.12);
        }

        textarea.form-input{

            min-height:130px;

            resize:vertical;
        }

        .form-hint{

            margin-top:.5rem;

            font-size:.82rem;

            color:var(--text);

            line-height:1.6;
        }

        .error-msg{

            margin-top:.45rem;

            color:#dc2626;

            font-size:.82rem;

            font-weight:600;
        }

        /* CURRENT IMAGE */

        .current-img-box{

            display:flex;
            align-items:center;
            gap:1rem;

            padding:1rem;

            border-radius:24px;

            background:#fff7ed;

            border:1px solid #fed7aa;

            margin-bottom:1rem;
        }

        .current-img-box img{

            width:78px;
            height:78px;

            object-fit:cover;

            border-radius:18px;

            border:3px solid white;

            box-shadow:
                0 10px 20px rgba(249,115,22,.12);
        }

        .current-img-label{

            font-size:.8rem;

            color:#9a3412;

            margin-bottom:.2rem;
        }

        .current-img-name{

            font-size:.9rem;
            font-weight:700;

            color:#7c2d12;
        }

        /* FILE */

        .file-input-wrap{

            position:relative;
        }

        .file-input-wrap input[type=file]{

            width:100%;

            padding:1rem;

            border-radius:20px;

            border:2px dashed #fdba74;

            background:#fff7ed;

            font-size:.9rem;

            color:#9a3412;

            cursor:pointer;

            transition:.25s ease;
        }

        .file-input-wrap input[type=file]:hover{

            background:#ffedd5;
        }

        /* ACTIONS */

        .form-actions{

            display:flex;
            align-items:center;
            gap:1rem;

            flex-wrap:wrap;

            padding:1.8rem 2rem;

            border-top:1px solid #f1f5f9;

            background:rgba(248,250,252,.65);
        }

        .btn-save{

            display:inline-flex;
            align-items:center;
            justify-content:center;

            gap:.6rem;

            padding:1rem 1.6rem;

            border:none;

            border-radius:20px;

            background:
                linear-gradient(
                    135deg,
                    var(--primary),
                    var(--primary-dark)
                );

            color:white;

            font-size:.92rem;
            font-weight:800;

            cursor:pointer;

            transition:.25s ease;

            box-shadow:
                0 18px 35px rgba(249,115,22,.18);
        }

        .btn-save:hover{

            transform:translateY(-2px);
        }

        .btn-cancel{

            display:inline-flex;
            align-items:center;
            justify-content:center;

            padding:1rem 1.4rem;

            border-radius:20px;

            background:white;

            border:1px solid #e2e8f0;

            color:#334155;

            font-size:.92rem;
            font-weight:700;

            text-decoration:none;

            transition:.25s ease;
        }

        .btn-cancel:hover{

            background:#f8fafc;
        }

        /* MOBILE */

        @media(max-width:768px){

            .edit-section{

                padding:0 1rem;
            }

            .edit-body,
            .edit-header,
            .form-actions{

                padding:1.4rem;
            }

            .form-row{

                grid-template-columns:1fr;
            }

            .edit-title{

                font-size:1.4rem;
            }

            .btn-save,
            .btn-cancel{

                width:100%;
            }

            .current-img-box{

                align-items:flex-start;

                flex-direction:column;
            }
        }

    </style>

    <div class="edit-section">

        <div class="edit-card">

            <div class="edit-header">

                <h1 class="edit-title">
                    Edit Produk
                </h1>

                <p class="edit-subtitle">
                    Perbarui informasi produk sesuai kebutuhan toko Anda.
                </p>

            </div>

            <form action="{{ route('products.update', $product) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="edit-body">

                    <div class="form-group">

                        <label class="form-label" for="nama">
                            Nama Produk <span>*</span>
                        </label>

                        <input id="nama"
                               class="form-input"
                               type="text"
                               name="nama"
                               value="{{ old('nama', $product->nama) }}"
                               required>

                        @error('nama')
                            <div class="error-msg">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="form-row">

                        <div class="form-group">

                            <label class="form-label" for="harga">
                                Harga (Rp) <span>*</span>
                            </label>

                            <input id="harga"
                                   class="form-input"
                                   type="number"
                                   name="harga"
                                   value="{{ old('harga', $product->harga) }}"
                                   required
                                   min="0">

                            @error('harga')
                                <div class="error-msg">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label" for="stok">
                                Stok <span>*</span>
                            </label>

                            <input id="stok"
                                   class="form-input"
                                   type="number"
                                   name="stok"
                                   value="{{ old('stok', $product->stok) }}"
                                   required
                                   min="0">

                            @error('stok')
                                <div class="error-msg">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    <div class="form-group">

                        <label class="form-label" for="deskripsi">
                            Deskripsi Produk <span>*</span>
                        </label>

                        <textarea id="deskripsi"
                                  class="form-input"
                                  name="deskripsi"
                                  required>{{ old('deskripsi', $product->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <div class="error-msg">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="form-group">

                        <label class="form-label" for="gambar">
                            Foto Produk
                        </label>

                        @if($product->gambar_url)

                            <div class="current-img-box">

                                <img src="{{ $product->gambar_url }}"
                                     alt="Foto Produk">

                                <div>

                                    <div class="current-img-label">
                                        Foto saat ini
                                    </div>

                                    <div class="current-img-name">
                                        {{ basename($product->gambar) }}
                                    </div>

                                </div>

                            </div>

                        @endif

                        <div class="file-input-wrap">

                            <input id="gambar"
                                   type="file"
                                   name="gambar"
                                   accept="image/*">

                        </div>

                        <div class="form-hint">

                            {{ $product->gambar_url 
                                ? 'Upload gambar baru untuk mengganti foto lama. Kosongkan jika tidak ingin mengubah.'
                                : 'Format JPG, PNG, WEBP. Maksimal ukuran 2MB.' }}

                        </div>

                        @error('gambar')
                            <div class="error-msg">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                <div class="form-actions">

                    <button type="submit"
                            class="btn-save">

                         Simpan Perubahan

                    </button>

                    <a href="{{ route('products.index') }}"
                       class="btn-cancel">

                        ← Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>