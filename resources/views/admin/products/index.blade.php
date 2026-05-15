<x-app-layout>
    <x-slot name="header">
        <h2 class="page-heading">Kelola Produk</h2>
    </x-slot>

    <style>
        .page-heading{
            font-size:2rem;
            font-weight:800;
            color:#2C2416;
            letter-spacing:-0.03em;
        }

        .wrap{
            max-width:1300px;
            margin:2.5rem auto;
            padding:0 1.5rem;
        }

        /* TOPBAR */

        .toolbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:1rem;
            margin-bottom:2rem;
            flex-wrap:wrap;
        }

        .toolbar-left h1{
            font-size:2rem;
            font-weight:800;
            color:#2C2416;
            letter-spacing:-0.03em;
            margin-bottom:.3rem;
        }

        .toolbar-left p{
            color:#8C7B6B;
            font-size:.92rem;
        }

        .btn-add{
            display:inline-flex;
            align-items:center;
            gap:.65rem;
            padding:.95rem 1.4rem;
            border-radius:18px;
            text-decoration:none;
            font-size:.9rem;
            font-weight:700;
            color:#fff;
            background:linear-gradient(135deg,#3A5A40,#2C4030);
            box-shadow:0 10px 25px rgba(58,90,64,.18);
            transition:.25s ease;
        }

        .btn-add:hover{
            transform:translateY(-2px);
            box-shadow:0 16px 35px rgba(58,90,64,.22);
        }

        /* ALERT */

        .alert-success{
            background:#ecfdf3;
            border:1px solid #bbf7d0;
            color:#166534;
            padding:1rem 1.2rem;
            border-radius:18px;
            margin-bottom:1.5rem;
            font-size:.9rem;
            font-weight:600;
        }

        /* TABLE CARD */

        .table-card{
            background:rgba(255,255,255,.78);
            backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,.9);
            border-radius:30px;
            overflow:hidden;
            box-shadow:
                0 15px 35px rgba(15,23,42,.05),
                0 25px 60px rgba(15,23,42,.06);
        }

        .table-header{
            padding:1.5rem 1.8rem;
            border-bottom:1px solid #f1ece5;
            background:linear-gradient(
                to right,
                rgba(250,246,240,.9),
                rgba(255,255,255,.7)
            );
        }

        .table-header h3{
            font-size:1.1rem;
            font-weight:800;
            color:#2C2416;
        }

        .table-header p{
            margin-top:.3rem;
            color:#8C7B6B;
            font-size:.84rem;
        }

        /* TABLE */

        .table-wrap{
            overflow-x:auto;
        }

        .data-table{
            width:100%;
            border-collapse:collapse;
            min-width:850px;
        }

        .data-table th{
            padding:1rem 1.4rem;
            text-align:left;
            font-size:.74rem;
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:.08em;
            color:#8C7B6B;
            background:#FCFAF7;
            border-bottom:1px solid #f1ece5;
        }

        .data-table td{
            padding:1.2rem 1.4rem;
            border-bottom:1px solid #f5f0ea;
            vertical-align:middle;
        }

        .data-table tr:last-child td{
            border-bottom:none;
        }

        .data-table tr:hover td{
            background:#fdfbf8;
        }

        /* IMAGE */

        .gambar-thumb{
            width:60px;
            height:60px;
            object-fit:cover;
            border-radius:18px;
            border:1px solid #f1ece5;
        }

        .no-img{
            width:60px;
            height:60px;
            border-radius:18px;
            background:linear-gradient(
                135deg,
                #f5ede2,
                #ebe1d2
            );
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:1.4rem;
        }

        /* PRODUCT */

        .td-name{
            font-size:.95rem;
            font-weight:700;
            color:#2C2416;
            margin-bottom:.3rem;
        }

        .td-sub{
            font-size:.82rem;
            color:#8C7B6B;
            line-height:1.5;
        }

        .td-price{
            font-size:.95rem;
            font-weight:800;
            color:#3A5A40;
            white-space:nowrap;
        }

        /* BADGES */

        .badge-stock{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:.45rem .9rem;
            border-radius:999px;
            font-size:.75rem;
            font-weight:700;
            white-space:nowrap;
        }

        .badge-ok{
            background:#ecfdf3;
            color:#166534;
        }

        .badge-low{
            background:#fff7ed;
            color:#c2410c;
        }

        .badge-empty{
            background:#fef2f2;
            color:#b91c1c;
        }

        /* ACTION */

        .actions{
            display:flex;
            gap:.6rem;
        }

        .btn-edit,
        .btn-delete{
            border:none;
            text-decoration:none;
            cursor:pointer;
            padding:.7rem 1rem;
            border-radius:14px;
            font-size:.78rem;
            font-weight:700;
            transition:.2s ease;
            font-family:'DM Sans',sans-serif;
        }

        .btn-edit{
            background:#3A5A40;
            color:#fff;
            box-shadow:0 8px 18px rgba(58,90,64,.15);
        }

        .btn-edit:hover{
            transform:translateY(-2px);
            background:#2C4030;
        }

        .btn-delete{
            background:#fff1f2;
            color:#be123c;
            border:1px solid #ffe4e6;
        }

        .btn-delete:hover{
            background:#e11d48;
            color:#fff;
        }

        /* EMPTY */

        .empty-state{
            padding:5rem 2rem;
            text-align:center;
        }

        .empty-icon{
            width:90px;
            height:90px;
            margin:auto auto 1.2rem;
            border-radius:30px;
            background:linear-gradient(
                135deg,
                #f5ede2,
                #ebe1d2
            );
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:2rem;
        }

        .empty-state h3{
            font-size:1.4rem;
            font-weight:800;
            color:#2C2416;
            margin-bottom:.5rem;
        }

        .empty-state p{
            color:#8C7B6B;
            font-size:.92rem;
            margin-bottom:1.5rem;
        }

        /* MODAL */

        .modal-overlay{
            position:fixed;
            inset:0;
            background:rgba(15,23,42,.45);
            backdrop-filter:blur(4px);
            display:none;
            align-items:center;
            justify-content:center;
            z-index:9999;
            padding:1rem;
        }

        .modal-overlay.open{
            display:flex;
        }

        .modal-box{
            width:100%;
            max-width:420px;
            background:#fff;
            border-radius:30px;
            padding:2rem;
            text-align:center;
            box-shadow:
                0 25px 60px rgba(15,23,42,.25);
            animation:popup .25s ease;
        }

        @keyframes popup{
            from{
                transform:translateY(10px) scale(.96);
                opacity:0;
            }
            to{
                transform:translateY(0) scale(1);
                opacity:1;
            }
        }

        .modal-icon{
            width:80px;
            height:80px;
            border-radius:24px;
            background:#fff1f2;
            color:#e11d48;
            margin:auto auto 1rem;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:2rem;
        }

        .modal-title{
            font-size:1.3rem;
            font-weight:800;
            color:#2C2416;
            margin-bottom:.5rem;
        }

        .modal-sub{
            color:#8C7B6B;
            font-size:.9rem;
            line-height:1.7;
            margin-bottom:1.8rem;
        }

        .modal-actions{
            display:flex;
            justify-content:center;
            gap:.8rem;
        }

        .modal-cancel,
        .modal-confirm{
            border:none;
            cursor:pointer;
            padding:.85rem 1.4rem;
            border-radius:16px;
            font-size:.88rem;
            font-weight:700;
            transition:.2s ease;
        }

        .modal-cancel{
            background:#f5f0ea;
            color:#5a4a3a;
        }

        .modal-cancel:hover{
            background:#e9dfd1;
        }

        .modal-confirm{
            background:#e11d48;
            color:#fff;
        }

        .modal-confirm:hover{
            background:#be123c;
        }

        @media(max-width:768px){

            .toolbar-left h1{
                font-size:1.6rem;
            }

            .actions{
                flex-direction:column;
            }

            .btn-edit,
            .btn-delete{
                width:100%;
                justify-content:center;
            }
        }
    </style>

    <div class="wrap">

        <div class="toolbar">

            <div class="toolbar-left">
                <h1>Daftar Produk</h1>
                <p>Total {{ $products->count() }} produk tersedia</p>
            </div>

            <a href="{{ route('products.create') }}" class="btn-add">
                + Tambah Produk
            </a>

        </div>

        @if(session('success'))
            <div class="alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="table-card">

            <div class="table-header">
                <h3>Kelola Semua Produk</h3>
                <p>Tambah, edit, dan hapus produk toko dengan mudah.</p>
            </div>

            @if($products->count() > 0)

                <div class="table-wrap">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Foto</th>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($products as $i => $product)

                            <tr>

                                <td style="color:#8C7B6B;font-size:.82rem;">
                                    {{ $i + 1 }}
                                </td>

                                <td>
                                    @if($product->gambar_url)

                                        <img
                                            src="{{ $product->gambar_url }}"
                                            class="gambar-thumb"
                                            alt="{{ $product->nama }}"
                                        >

                                    @else

                                        <div class="no-img">
                                            🐔
                                        </div>

                                    @endif
                                </td>

                                <td>

                                    <div class="td-name">
                                        {{ $product->nama }}
                                    </div>

                                    <div class="td-sub">
                                        {{ Str::limit($product->deskripsi, 55) }}
                                    </div>

                                </td>

                                <td class="td-price">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </td>

                                <td>

                                    @if($product->stok == 0)

                                        <span class="badge-stock badge-empty">
                                            Habis
                                        </span>

                                    @elseif($product->stok <= 10)

                                        <span class="badge-stock badge-low">
                                            {{ $product->stok }} Menipis
                                        </span>

                                    @else

                                        <span class="badge-stock badge-ok">
                                            {{ $product->stok }} Unit
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="{{ route('products.edit', $product) }}"
                                            class="btn-edit"
                                        >
                                            ✏ Edit
                                        </a>

                                        <button
                                            type="button"
                                            class="btn-delete"
                                            onclick="openDeleteModal({{ $product->id }}, '{{ addslashes($product->nama) }}')"
                                        >
                                            🗑 Hapus
                                        </button>

                                    </div>

                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty-state">

                    <div class="empty-icon">
                        📦
                    </div>

                    <h3>Belum Ada Produk</h3>

                    <p>
                        Tambahkan produk pertama untuk mulai mengelola toko.
                    </p>

                    <a href="{{ route('products.create') }}" class="btn-add">
                        + Tambah Produk
                    </a>

                </div>

            @endif

        </div>

    </div>

    @foreach($products as $product)

        <form
            id="delete-form-{{ $product->id }}"
            action="{{ route('products.destroy', $product) }}"
            method="POST"
            style="display:none;"
        >
            @csrf
            @method('DELETE')
        </form>

    @endforeach

    <div class="modal-overlay" id="deleteModal">

        <div class="modal-box">

            <div class="modal-icon">
                🗑
            </div>

            <div class="modal-title">
                Hapus Produk?
            </div>

            <div class="modal-sub" id="modalMsg">
                Produk akan dihapus permanen.
            </div>

            <div class="modal-actions">

                <button
                    class="modal-cancel"
                    onclick="closeDeleteModal()"
                >
                    Batal
                </button>

                <button
                    class="modal-confirm"
                    id="btnConfirmDelete"
                >
                    Ya, Hapus
                </button>

            </div>

        </div>

    </div>

    <script>

        let pendingDeleteId = null;

        function openDeleteModal(id, name){

            pendingDeleteId = id;

            document
                .getElementById('modalMsg')
                .textContent =
                'Produk "' + name + '" akan dihapus permanen dan tidak dapat dikembalikan.';

            document
                .getElementById('deleteModal')
                .classList
                .add('open');
        }

        function closeDeleteModal(){

            document
                .getElementById('deleteModal')
                .classList
                .remove('open');

            pendingDeleteId = null;
        }

        document
            .getElementById('btnConfirmDelete')
            .addEventListener('click', function(){

                if(pendingDeleteId){

                    document
                        .getElementById('delete-form-' + pendingDeleteId)
                        .submit();
                }
            });

        document
            .getElementById('deleteModal')
            .addEventListener('click', function(e){

                if(e.target === this){

                    closeDeleteModal();
                }
            });

    </script>

</x-app-layout>