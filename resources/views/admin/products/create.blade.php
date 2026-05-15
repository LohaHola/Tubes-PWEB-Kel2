<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">
            Tambah Produk
        </h2>
    </x-slot>

    <style>

        .product-page{
            padding:2rem 0 4rem;
        }

        .product-container{
            max-width:900px;
            margin:auto;
        }

        .product-card{

            background:rgba(255,255,255,.72);

            backdrop-filter:blur(20px);

            border:1px solid rgba(255,255,255,.85);

            border-radius:32px;

            overflow:hidden;

            box-shadow:
                0 10px 30px rgba(15,23,42,.05),
                0 25px 60px rgba(15,23,42,.06);
        }

        .product-header{

            padding:2.3rem;

            background:
                linear-gradient(
                    135deg,
                    #f97316,
                    #ea580c
                );

            position:relative;

            overflow:hidden;
        }

        .product-header::before{

            content:'';

            position:absolute;

            inset:0;

            background:
                radial-gradient(circle at top right, rgba(255,255,255,.16), transparent 30%),
                radial-gradient(circle at bottom left, rgba(255,255,255,.08), transparent 20%);
        }

        .product-header-content{
            position:relative;
            z-index:2;
        }

        .product-badge{

            display:inline-flex;
            align-items:center;
            gap:.5rem;

            padding:.55rem 1rem;

            border-radius:999px;

            background:rgba(255,255,255,.15);

            border:1px solid rgba(255,255,255,.18);

            color:white;

            font-size:.8rem;
            font-weight:700;

            margin-bottom:1rem;
        }

        .product-title{

            font-size:2rem;
            font-weight:900;

            letter-spacing:-.04em;

            color:white;

            margin-bottom:.45rem;
        }

        .product-subtitle{

            color:rgba(255,255,255,.82);

            font-size:.95rem;

            line-height:1.7;

            max-width:550px;
        }

        .product-body{
            padding:2rem;
        }

        .form-row{

            display:grid;

            grid-template-columns:1fr 1fr;

            gap:1.4rem;
        }

        .form-group{
            margin-bottom:1.5rem;
        }

        .form-label{

            display:block;

            margin-bottom:.55rem;

            font-size:.8rem;
            font-weight:700;

            color:#64748b;

            text-transform:uppercase;

            letter-spacing:.06em;
        }

        .form-label span{
            color:#ef4444;
        }

        .form-input{

            width:100%;

            padding:1rem;

            border-radius:20px;

            border:1px solid #e2e8f0;

            background:rgba(255,255,255,.85);

            font-family:'Inter',sans-serif;

            font-size:.95rem;

            outline:none;

            transition:.25s ease;
        }

        .form-input:focus{

            border-color:#fdba74;

            box-shadow:
                0 0 0 4px rgba(251,146,60,.12);
        }

        textarea.form-input{

            resize:vertical;

            min-height:140px;
        }

        .upload-box{

            border:2px dashed #e2e8f0;

            border-radius:24px;

            padding:2rem;

            text-align:center;

            background:#f8fafc;

            transition:.25s ease;
        }

        .upload-box:hover{

            border-color:#fb923c;

            background:#fff7ed;
        }

        .upload-box input[type=file]{

            width:100%;

            font-size:.92rem;

            color:#475569;
        }

        .upload-text{

            margin-top:.8rem;

            font-size:.82rem;

            color:#64748b;
        }

        .error-msg{

            margin-top:.4rem;

            font-size:.82rem;
            font-weight:600;

            color:#dc2626;
        }

        .product-footer{

            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:1rem;

            padding:1.5rem 2rem;

            background:#f8fafc;

            border-top:1px solid #eef2f7;
        }

        .footer-text{

            font-size:.84rem;

            color:#64748b;
        }

        .footer-actions{

            display:flex;
            align-items:center;
            gap:1rem;
        }

        .btn-cancel{

            display:inline-flex;
            align-items:center;
            justify-content:center;

            padding:1rem 1.4rem;

            border-radius:18px;

            background:white;

            border:1px solid #e2e8f0;

            color:#334155;

            text-decoration:none;

            font-size:.92rem;
            font-weight:700;

            transition:.25s ease;
        }

        .btn-cancel:hover{

            background:#f8fafc;
        }

        .btn-save{

            display:inline-flex;
            align-items:center;
            justify-content:center;

            gap:.55rem;

            padding:1rem 1.6rem;

            border:none;

            border-radius:18px;

            background:
                linear-gradient(
                    135deg,
                    #f97316,
                    #ea580c
                );

            color:white;

            font-size:.92rem;
            font-weight:700;

            cursor:pointer;

            box-shadow:
                0 18px 35px rgba(249,115,22,.20);

            transition:.25s ease;
        }

        .btn-save:hover{

            transform:translateY(-2px);
        }

        @media(max-width:700px){

            .product-page{
                padding:1rem 0 3rem;
            }

            .product-header,
            .product-body,
            .product-footer{
                padding:1.4rem;
            }

            .form-row{
                grid-template-columns:1fr;
            }

            .product-footer{

                flex-direction:column;
                align-items:stretch;
            }

            .footer-actions{

                flex-direction:column;

                width:100%;
            }

            .btn-cancel,
            .btn-save{
                width:100%;
            }

            .product-title{
                font-size:1.6rem;
            }
        }

    </style>

    <div class="product-page">

        <div class="product-container">

            <div class="product-card">

                <div class="product-header">

                    <div class="product-header-content">


                        <div class="product-title">
                            Tambah Produk Baru
                        </div>

                        <div class="product-subtitle">
                            Tambahkan produk pakan, vitamin, obat, atau perlengkapan ternak dengan tampilan modern dan profesional.
                        </div>

                    </div>

                </div>

                <form action="{{ route('products.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="product-body">

                        <div class="form-group">

                            <label class="form-label" for="nama">
                                Nama Produk <span>*</span>
                            </label>

                            <input
                                id="nama"
                                class="form-input"
                                type="text"
                                name="nama"
                                value="{{ old('nama') }}"
                                required
                                placeholder="Contoh: Pakan Ayam Premium"
                            >

                            @error('nama')
                                <div class="error-msg">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="form-row">

                            <div class="form-group">

                                <label class="form-label" for="harga">
                                    Harga Produk <span>*</span>
                                </label>

                                <input
                                    id="harga"
                                    class="form-input"
                                    type="number"
                                    name="harga"
                                    value="{{ old('harga') }}"
                                    required
                                    min="0"
                                    placeholder="85000"
                                >

                                @error('harga')
                                    <div class="error-msg">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="form-group">

                                <label class="form-label" for="stok">
                                    Stok Produk <span>*</span>
                                </label>

                                <input
                                    id="stok"
                                    class="form-input"
                                    type="number"
                                    name="stok"
                                    value="{{ old('stok') }}"
                                    required
                                    min="0"
                                    placeholder="100"
                                >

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

                            <textarea
                                id="deskripsi"
                                class="form-input"
                                name="deskripsi"
                                required
                                placeholder="Jelaskan detail produk..."
                            >{{ old('deskripsi') }}</textarea>

                            @error('deskripsi')
                                <div class="error-msg">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label" for="gambar">
                                Upload Foto Produk
                            </label>

                            <div class="upload-box">

                                <input
                                    id="gambar"
                                    type="file"
                                    name="gambar"
                                    accept="image/*"
                                >

                                <div class="upload-text">
                                    Format JPG, PNG, WEBP • Maksimal 2MB
                                </div>

                            </div>

                            @error('gambar')
                                <div class="error-msg">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    <div class="product-footer">

                        <div class="footer-text">
                            Pastikan data produk sudah benar sebelum disimpan.
                        </div>

                        <div class="footer-actions">

                            <a href="{{ route('products.index') }}"
                               class="btn-cancel">
                                ← Batal
                            </a>

                            <button type="submit"
                                    class="btn-save">
                                 Simpan Produk
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>