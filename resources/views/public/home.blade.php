@extends('public.layout')

@section('title', 'Aesthetic Interior — Furniture Modern Premium')

@push('styles')

{{-- GOOGLE FONT --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

:root{
    --espresso: #1A1A1A;

    --gold: #E8620A;
    --gold-lt: #ff8a3d;

    --cream: #EEE9E2;
    --white: #E4DED7;
    --sand: #CFC6BC;

    --walnut: #6F5B4B;
    --muted: #8A8178;
}

/* =========================
   GLOBAL
========================= */

body{
    background: #EAE4DD;
    font-family: 'Poppins', sans-serif;
    color: var(--espresso);
    -webkit-font-smoothing: antialiased;
}

img{
    display: block;
    width: 100%;
}

a{
    text-decoration: none;
}

/* =========================
   HERO
========================= */

.hero{
    position: relative;
    background: var(--espresso);
    overflow: hidden;
    padding: 120px 40px 100px;
    min-height: 620px;
    display: flex;
    align-items: center;
}

/* Decorative circles */

.hero::before{
    content: '';
    position: absolute;
    top: -120px;
    right: -80px;
    width: 500px;
    height: 500px;
    border-radius: 50%;
    border: 1px solid rgba(232, 98, 10, 0.25);
    pointer-events: none;
}

.hero::after{
    content: '';
    position: absolute;
    bottom: -200px;
    right: 160px;
    width: 420px;
    height: 420px;
    border-radius: 50%;
    border: 1px solid rgba(232, 98, 10, 0.10);
    pointer-events: none;
}

/* Glow */

.hero-glow{
    position: absolute;
    bottom: -100px;
    left: -100px;
    width: 360px;
    height: 360px;
    border-radius: 50%;

    background:
        radial-gradient(
            circle,
            rgba(232,98,10,0.18) 0%,
            transparent 70%
        );

    pointer-events: none;
}

.hero-inner{
    max-width: 760px;
    margin: 0 auto;
    width: 100%;
    position: relative;
    z-index: 2;
    text-align: center;
}

.hero-eyebrow{
    font-size: 11px;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: var(--gold);

    margin-bottom: 24px;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.hero-eyebrow::before,
.hero-eyebrow::after{
    content: '';
    width: 32px;
    height: 1px;
    background: var(--gold);
}

.hero-title{
    font-family: 'Playfair Display', serif;
    font-size: clamp(42px, 5vw, 68px);
    font-weight: 400;
    line-height: 1.12;
    color: #F3EEE8;
    margin-bottom: 24px;
    letter-spacing: -0.03em;
}

.hero-title em{
    font-style: italic;
    color: var(--gold-lt);
}

.hero-subtitle{
    font-size: 15px;
    font-weight: 300;
    color: rgba(255,255,255,0.68);
    line-height: 2;
    margin-bottom: 42px;

    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

.hero-actions{
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 28px;
    flex-wrap: wrap;
}

/* =========================
   BUTTONS
========================= */

.btn-primary{
    display: inline-flex;
    align-items: center;
    gap: 10px;

    background:
        linear-gradient(
            135deg,
            #E8620A 0%,
            #D45508 100%
        );

    color: #FFFFFF;

    font-size: 11px;
    font-weight: 500;

    letter-spacing: 0.16em;
    text-transform: uppercase;

    padding: 15px 34px;

    transition:
        transform .25s,
        box-shadow .25s,
        background .25s;
}

.btn-primary:hover{

    background:
        linear-gradient(
            135deg,
            #ff8a3d 0%,
            #E8620A 100%
        );

    transform: translateY(-2px);

    box-shadow:
        0 12px 28px rgba(232,98,10,0.25);
}

.btn-primary .arrow{
    transition: transform .25s;
}

.btn-primary:hover .arrow{
    transform: translateX(5px);
}

.btn-ghost{
    font-size: 13px;
    color: rgba(255,255,255,0.65);

    border-bottom:
        1px solid rgba(255,255,255,0.18);

    padding-bottom: 3px;

    transition:
        color .25s,
        border-color .25s;
}

.btn-ghost:hover{
    color: #FFFFFF;
    border-color: rgba(255,255,255,0.55);
}

/* =========================
   INTRO
========================= */

.intro-band{
    max-width: 1280px;
    margin: 0 auto;

    padding: 100px 40px;

    display: grid;
    grid-template-columns: 1fr 2px 1fr;
    gap: 60px;
    align-items: center;

    background: #EFE8E1;
    
}

.intro-divider{
    background: var(--sand);
    height: 100%;
    min-height: 90px;
}

.intro-heading{
    font-family: 'Playfair Display', serif;
    font-size: 40px;
    font-weight: 400;
    line-height: 1.25;
    color: var(--espresso);
}

.intro-heading em{
    font-style: italic;
    color: var(--gold);
}

.intro-body{
    font-size: 14px;
    color: var(--muted);
    line-height: 2;
}

.intro-body strong{
    color: var(--espresso);
    font-weight: 500;
}

/* =========================
   SECTION
========================= */

.furniture-section{
    padding: 80px 40px;
    background: linear-gradient(to bottom, transparent, rgba(0,0,0,0.015));
    border-top: 2px solid rgba(0,0,0,0.06);
}

.section-header{
    max-width: 1280px;
    margin: 0 auto 52px;

    display: flex;
    justify-content: space-between;
    align-items: flex-end;

    border-bottom: 1px solid var(--sand);

    padding-bottom: 22px;
}

.section-label{
    font-size: 10px;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--gold);

    margin-bottom: 8px;
}

.section-title{
    font-family: 'Playfair Display', serif;
    font-size: 36px;
    font-weight: 400;
    color: var(--espresso);
}

.section-link{
    font-size: 12px;
    letter-spacing: 0.1em;
    text-transform: uppercase;

    color: var(--muted);

    display: flex;
    align-items: center;
    gap: 8px;

    transition: .25s;
}

.section-link:hover{
    color: var(--espresso);
    gap: 14px;
}

/* =========================
   GRID
========================= */

.furniture-grid{
    max-width: 1280px;
    margin: 0 auto;

    display: grid;
    grid-template-columns: repeat(3, 1fr);

    gap: 24px;
}

/* =========================
   CARD
========================= */

.f-card{

    background: #F1ECE6;
    border-radius: 18px;
    position: relative;
    overflow: hidden;

    display: flex;
    flex-direction: column;

    border: 1px solid rgba(0,0,0,0.04);

    box-shadow:
        0 2px 10px rgba(0,0,0,0.03);

    transition:
        transform .4s,
        box-shadow .4s,
        background .4s;
}

.f-card:hover{

    background: #F7F3EE;

    transform: translateY(-8px);

    box-shadow:
        0 18px 45px rgba(0,0,0,0.08),
        0 5px 14px rgba(0,0,0,0.05);
}

/* IMAGE */

.f-card-img{
    aspect-ratio: 4 / 3;
    overflow: hidden;
    position: relative;

    background: var(--sand);
}

.f-card-img img{
    width: 100%;
    height: 100%;

    object-fit: cover;

    transition:
        transform .8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.f-card:hover .f-card-img img{
    transform: scale(1.08);
}

/* BADGE */

.f-badge{
    position: absolute;

    top: 16px;
    left: 16px;

    font-size: 9px;
    letter-spacing: 0.14em;
    text-transform: uppercase;

    font-weight: 500;

    padding: 6px 12px;

    z-index: 2;

    backdrop-filter: blur(8px);
}

.f-badge--new{
    background: var(--gold);
    color: #FFFFFF;
}

.f-badge--best{
    background: var(--espresso);
    color: #FFFFFF;
}

.f-badge--limited{
    background: #333333;
    color: #FFFFFF;
}

/* OVERLAY */

.f-overlay{
    position: absolute;
    inset: 0;
    border-radius: 18px;
    background: rgba(10,10,10,0.62);

    backdrop-filter: blur(2px);

    display: flex;
    align-items: center;
    justify-content: center;

    opacity: 0;

    transition: opacity .35s;
}

.f-card:hover .f-overlay{
    opacity: 1;
}

.f-overlay-btn{
    font-size: 10px;
    letter-spacing: 0.16em;
    text-transform: uppercase;

    color: #FFFFFF;

    border: 1px solid var(--gold);

    padding: 11px 24px;

    background: var(--gold);

    transition:
        background .2s,
        transform .2s;
}

.f-overlay-btn:hover{
    background: var(--gold-lt);
    transform: translateY(-1px);
}

/* BODY */

.f-card-body{
    padding: 22px 24px 24px;
    border-radius: 18px;
    flex: 1;
    display: flex;
    flex-direction: column;
    border-top: 1px solid rgba(0,0,0,0.04);
}

.f-card-cat{
    font-size: 10px;
    letter-spacing: 0.14em;
    text-transform: uppercase;

    color: var(--gold);

    margin-bottom: 8px;
}

.f-card-title{
    font-family: 'Playfair Display', serif;

    font-size: 20px;
    font-weight: 400;

    color: var(--espresso);

    line-height: 1.35;

    margin-bottom: auto;

    padding-bottom: 18px;
}

.f-card-foot{
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding-top: 18px;

    border-top: 1px solid rgba(0,0,0,0.05);
}

.product-price{
    font-size: 14px;
    color: var(--espresso);
    font-weight: 500;
}

.f-card-detail{
    font-size: 11px;
    letter-spacing: 0.1em;
    text-transform: uppercase;

    color: var(--walnut);

    display: flex;
    align-items: center;
    gap: 6px;

    transition:
        gap .2s,
        color .2s;
}

.f-card-detail:hover{
    color: var(--espresso);
    gap: 12px;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 1100px){

    .furniture-grid{
        grid-template-columns: repeat(2,1fr);
    }

    .intro-band{
        grid-template-columns: 1fr;
    }

    .intro-divider{
        display: none;
    }

}

@media (max-width: 768px){

    .hero{
        padding: 100px 24px 80px;
        min-height: auto;
    }

    .hero-title{
        font-size: 44px;
    }

    .hero-subtitle{
        font-size: 14px;
    }

    .intro-band{
        padding: 70px 24px;
    }

    .intro-heading{
        font-size: 32px;
    }

    .section-header{
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }

    .furniture-section{
        padding: 70px 24px;
    }

    .furniture-grid{
        grid-template-columns: 1fr;
    }

}

</style>
@endpush

@section('content')

{{-- ================= HERO ================= --}}
<section class="hero">

    <div class="hero-glow"></div>

    <div class="hero-inner">

        <div>

            <p class="hero-eyebrow">
                Koleksi 2025
            </p>

            <h1 class="hero-title">
                Furniture <em>Modern</em><br>
                untuk Rumah<br>
                Impian Anda
            </h1>

            <p class="hero-subtitle">
                Material premium, desain kontemporer.
                Setiap piece dirancang untuk menjadi
                pusat perhatian di ruangan Anda.
            </p>

            <div class="hero-actions">

                <a href="/catalog" class="btn-primary">
                    Lihat Katalog
                    <span class="arrow">→</span>
                </a>

                <a href="/about" class="btn-ghost">
                    Tentang Kami
                </a>

            </div>

        </div>

    </div>

</section>

{{-- ================= INTRO ================= --}}
<div class="intro-band">

    <div>
        <h2 class="intro-heading">
            Ruang yang<br>
            <em>Bercerita</em>
        </h2>
    </div>

    <div class="intro-divider"></div>

    <div>
        <p class="intro-body">
            Kami percaya bahwa furnitur bukan sekadar fungsi —
            melainkan ekspresi kepribadian dan gaya hidup.
            Setiap koleksi kami menghadirkan
            <strong>material pilihan</strong>,
            detail yang teliti, dan desain yang melampaui tren musim.
        </p>
    </div>

</div>

{{-- ================= PRODUCTS ================= --}}
<section class="furniture-section">

    <div class="section-header">

        <div>
            <p class="section-label">
                Pilihan Terkurasi
            </p>

            <h2 class="section-title">
                Furniture Terbaru
            </h2>
        </div>

        <a href="/catalog" class="section-link">
            Semua Produk →
        </a>

    </div>

    <div class="furniture-grid">

        @foreach($furnitures as $index => $furniture)

        <article class="f-card">

            {{-- IMAGE --}}
            <div class="f-card-img">

                <img
                    src="{{ asset('storage/' . $furniture->thumbnail) }}"
                    alt="{{ $furniture->title }}"
                    loading="{{ $index < 3 ? 'eager' : 'lazy' }}"
                >

                {{-- BADGE --}}
                {{-- @if($index === 0)
                    <span class="f-badge f-badge--new">
                        Baru
                    </span>

                @elseif($index === 1)
                    <span class="f-badge f-badge--best">
                        Terlaris
                    </span>

                @elseif($index === 4)
                    <span class="f-badge f-badge--limited">
                        Limited
                    </span>
                @endif --}}

                {{-- OVERLAY --}}
                <div class="f-overlay">
                    <span class="f-overlay-btn">
                        Lihat Detail
                    </span>
                </div>

            </div>

            {{-- BODY --}}
            <div class="f-card-body">

                <h3 class="f-card-title">
                    {{ $furniture->title }}
                </h3>

                <div class="f-card-foot">

                    @isset($furniture->price)
                    <span class="product-price">
                        Rp {{ number_format($furniture->price, 0, ',', '.') }}
                    </span>
                    @endisset

                    <a
                        href="{{ route('catalog.show', $furniture->slug) }}"
                        class="f-card-detail"
                    >
                        Detail →
                    </a>

                </div>

            </div>

        </article>

        @endforeach

    </div>

</section>

@endsection