<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Edit halaman Tentang UMKM</h2>
    </x-slot>

    <style>
        .edit-wrap { max-width: 760px; margin: 0 auto 3rem; padding: 0 1.25rem; }
        .edit-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 30px rgba(15,23,42,.06);
            overflow: hidden;
        }
        .edit-top {
            padding: 1.25rem 1.5rem;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .edit-top p { font-size: .85rem; opacity: .85; margin: .25rem 0 0; }
        .edit-top h2 { font-size: 1.1rem; font-weight: 800; margin: 0; }
        .btn-preview {
            display: inline-flex;
            align-items: center;
            padding: .55rem 1rem;
            border-radius: 12px;
            background: rgba(255,255,255,.12);
            color: #fff;
            font-size: .82rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,.2);
        }
        .btn-preview:hover { background: rgba(255,255,255,.2); }
        .alert-success {
            margin: 1rem 1.5rem 0;
            padding: .75rem 1rem;
            border-radius: 10px;
            background: #ecfdf5;
            color: #065f46;
            font-size: .88rem;
            border: 1px solid #a7f3d0;
        }
        .form-body { padding: 1.5rem 1.5rem 1rem; }
        .form-row { margin-bottom: 1.25rem; }
        .form-label {
            display: block;
            font-size: .72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #64748b;
            margin-bottom: .4rem;
        }
        .form-input, .form-textarea {
            width: 100%;
            padding: .65rem .85rem;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: .9rem;
            color: #0f172a;
        }
        .form-textarea { min-height: 100px; resize: vertical; }
        .form-hint { font-size: .75rem; color: #94a3b8; margin-top: .35rem; }
        .form-actions {
            padding: 1rem 1.5rem 1.5rem;
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
        }
        .btn-save {
            padding: .7rem 1.4rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: #fff;
            font-weight: 800;
            font-size: .88rem;
            cursor: pointer;
        }
        .btn-save:hover { filter: brightness(1.03); }
    </style>

    <div class="edit-wrap">
        <div class="edit-card">
            <div class="edit-top">
                <div>
                    <h2>Konten publik: {{ $umkm->nama }}</h2>
                    <p>Pengunjung dan pembeli melihat resume ini di tab Tentang UMKM. Hanya admin yang dapat mengubah isi.</p>
                </div>
                <a href="{{ route('tentang-umkm') }}" class="btn-preview" target="_blank" rel="noopener">Lihat halaman</a>
            </div>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.umkm.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-body">
                    <div class="form-row">
                        <label class="form-label" for="nama">Nama usaha</label>
                        <input id="nama" class="form-input" type="text" name="nama" value="{{ old('nama', $umkm->nama) }}" required>
                        @error('nama')<div class="form-hint" style="color:#b91c1c;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="tagline">Tagline (satu kalimat)</label>
                        <input id="tagline" class="form-input" type="text" name="tagline" value="{{ old('tagline', $umkm->tagline) }}" maxlength="500" placeholder="Contoh: Mitra unggas segar untuk keluarga dan bisnis">
                        @error('tagline')<div class="form-hint" style="color:#b91c1c;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="deskripsi">Ringkasan / profil singkat</label>
                        <textarea id="deskripsi" class="form-textarea" name="deskripsi" required rows="6">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
                        <div class="form-hint">Tampil di bagian resume utama. Gunakan paragraf pendek.</div>
                        @error('deskripsi')<div class="form-hint" style="color:#b91c1c;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="visi">Visi</label>
                        <textarea id="visi" class="form-textarea" name="visi" rows="4">{{ old('visi', $umkm->visi) }}</textarea>
                        @error('visi')<div class="form-hint" style="color:#b91c1c;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="misi">Misi</label>
                        <textarea id="misi" class="form-textarea" name="misi" rows="4">{{ old('misi', $umkm->misi) }}</textarea>
                        @error('misi')<div class="form-hint" style="color:#b91c1c;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="layanan">Layanan &amp; produk utama</label>
                        <textarea id="layanan" class="form-textarea" name="layanan" rows="5">{{ old('layanan', $umkm->layanan) }}</textarea>
                        <div class="form-hint">Satu poin per baris atau paragraf bebas.</div>
                        @error('layanan')<div class="form-hint" style="color:#b91c1c;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="pencapaian">Pencapaian &amp; diferensiasi</label>
                        <textarea id="pencapaian" class="form-textarea" name="pencapaian" rows="5">{{ old('pencapaian', $umkm->pencapaian) }}</textarea>
                        @error('pencapaian')<div class="form-hint" style="color:#b91c1c;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="alamat">Alamat</label>
                        <input id="alamat" class="form-input" type="text" name="alamat" value="{{ old('alamat', $umkm->alamat) }}" required>
                        @error('alamat')<div class="form-hint" style="color:#b91c1c;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="no_hp">Nomor HP / WhatsApp</label>
                        <input id="no_hp" class="form-input" type="text" name="no_hp" value="{{ old('no_hp', $umkm->no_hp) }}" required placeholder="6281234567890">
                        <div class="form-hint">Format disarankan: 62… tanpa spasi.</div>
                        @error('no_hp')<div class="form-hint" style="color:#b91c1c;">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
