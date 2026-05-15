<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Tentang UMKM</h2>
    </x-slot>

    <style>
        .resume {
            max-width: 900px;
            margin: 0 auto 4rem;
            padding: 0 1.25rem 3rem;
            color: #0f172a;
        }
        .resume-hero {
            position: relative;
            padding: 2.5rem 2rem 2rem;
            border-radius: 28px;
            background: linear-gradient(135deg, rgba(249,115,22,.12), rgba(251,146,60,.08));
            border: 1px solid rgba(249,115,22,.2);
            margin-bottom: 2.5rem;
            overflow: hidden;
        }
        .resume-hero::before {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,.5);
            top: -120px;
            right: -80px;
            filter: blur(2px);
        }
        .resume-hero-inner { position: relative; z-index: 1; }
        .resume-kicker {
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #ea580c;
            margin-bottom: .6rem;
        }
        .resume-title {
            font-size: clamp(1.75rem, 4vw, 2.35rem);
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: .75rem;
        }
        .resume-tagline {
            font-size: 1.05rem;
            color: #475569;
            line-height: 1.65;
            max-width: 38rem;
        }
        .resume-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1.75rem;
        }
        .resume-chip {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .55rem 1rem;
            border-radius: 999px;
            background: rgba(255,255,255,.85);
            border: 1px solid rgba(255,255,255,.9);
            font-size: .82rem;
            font-weight: 600;
            color: #334155;
        }
        .resume-section {
            margin-bottom: 2.25rem;
        }
        .resume-section h3 {
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: .85rem;
            padding-bottom: .5rem;
            border-bottom: 2px solid #f1f5f9;
        }
        .resume-prose {
            font-size: .98rem;
            line-height: 1.85;
            color: #334155;
        }
        .resume-prose p { margin-bottom: 1rem; }
        .resume-prose p:last-child { margin-bottom: 0; }
        .resume-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.25rem;
        }
        .resume-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 1.35rem 1.5rem;
            box-shadow: 0 4px 20px rgba(15,23,42,.04);
        }
        .resume-card h4 {
            font-size: .95rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: .65rem;
        }
        .resume-kontak {
            border-radius: 24px;
            padding: 1.75rem 1.75rem 1.5rem;
            background: linear-gradient(145deg, #0f172a, #1e293b);
            color: #e2e8f0;
        }
        .resume-kontak h3 {
            color: #fb923c;
            border-bottom-color: rgba(251,146,60,.25);
        }
        .resume-kontak .resume-prose { color: #cbd5e1; }
        .resume-wa {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            margin-top: 1rem;
            padding: .75rem 1.25rem;
            border-radius: 14px;
            background: #25d366;
            color: #fff;
            font-weight: 700;
            font-size: .9rem;
            text-decoration: none;
            transition: filter .2s;
        }
        .resume-wa:hover { filter: brightness(1.05); }
    </style>

    @php
        $wa = preg_replace('/\D+/', '', $umkm->no_hp ?? '');
    @endphp

    <article class="resume">
        <header class="resume-hero">
            <div class="resume-hero-inner">
                <p class="resume-kicker">Profil UMKM</p>
                <h1 class="resume-title">{{ $umkm->nama }}</h1>
                @if($umkm->tagline)
                    <p class="resume-tagline">{{ $umkm->tagline }}</p>
                @endif
                <div class="resume-meta">
                    <span class="resume-chip">📍 {{ $umkm->alamat }}</span>
                    <span class="resume-chip">📱 {{ $umkm->no_hp }}</span>
                </div>
            </div>
        </header>

        <section class="resume-section">
            <h3>Ringkasan</h3>
            <div class="resume-prose">{!! nl2br(e($umkm->deskripsi)) !!}</div>
        </section>

        @if($umkm->visi || $umkm->misi)
            <div class="resume-grid">
                @if($umkm->visi)
                    <section class="resume-card">
                        <h4>Visi</h4>
                        <div class="resume-prose">{!! nl2br(e($umkm->visi)) !!}</div>
                    </section>
                @endif
                @if($umkm->misi)
                    <section class="resume-card">
                        <h4>Misi</h4>
                        <div class="resume-prose">{!! nl2br(e($umkm->misi)) !!}</div>
                    </section>
                @endif
            </div>
        @endif

        @if($umkm->layanan)
            <section class="resume-section">
                <h3>Layanan &amp; produk utama</h3>
                <div class="resume-prose">{!! nl2br(e($umkm->layanan)) !!}</div>
            </section>
        @endif

        @if($umkm->pencapaian)
            <section class="resume-section">
                <h3>Pencapaian &amp; diferensiasi</h3>
                <div class="resume-prose">{!! nl2br(e($umkm->pencapaian)) !!}</div>
            </section>
        @endif

        <section class="resume-section resume-kontak">
            <h3>Kontak &amp; lokasi</h3>
            <div class="resume-prose">
                <p><strong>Alamat</strong><br>{{ $umkm->alamat }}</p>
                <p><strong>WhatsApp / telepon</strong><br>{{ $umkm->no_hp }}</p>
            </div>
            @if(strlen($wa) >= 10)
                <a href="https://wa.me/{{ $wa }}" class="resume-wa" target="_blank" rel="noopener">Hubungi via WhatsApp</a>
            @endif
        </section>
    </article>
</x-app-layout>
