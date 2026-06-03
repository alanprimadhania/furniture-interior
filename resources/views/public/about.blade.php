@extends('public.layout')

@section('title', 'About — Aesthetic Interior')

@push('styles')
<style>

    body{
        background: #EFE8E1;
    }

/* =========================
   ABOUT HERO
========================= */

.about-hero{
    background: var(--espresso);
    padding: 140px 40px 100px;
    text-align: center;
    color: #F3EEE8;
    position: relative;
    overflow: hidden;
}

.about-hero::before{
    content: '';
    position: absolute;
    top: -120px;
    left: -120px;
    width: 420px;
    height: 420px;
    border-radius: 50%;
    border: 1px solid rgba(232,98,10,0.2);
}

.about-hero-title{
    font-family: 'Playfair Display', serif;
    font-size: clamp(40px, 5vw, 64px);
    font-weight: 400;
    line-height: 1.15;
    margin-bottom: 20px;
}

.about-hero-title em{
    color: var(--gold-lt);
    font-style: italic;
}

.about-hero-subtitle{
    max-width: 620px;
    margin: 0 auto;
    font-size: 15px;
    line-height: 2;
    color: rgba(255,255,255,0.7);
}

/* =========================
   ABOUT INTRO
========================= */

.about-section{
    padding: 100px 40px;
    background: #EFE8E1;
}

.about-grid{
    max-width: 1280px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

.about-heading{
    font-family: 'Playfair Display', serif;
    font-size: 38px;
    font-weight: 400;
    line-height: 1.25;
    color: var(--espresso);
}

.about-heading em{
    color: var(--gold);
    font-style: italic;
}

.about-text{
    font-size: 14px;
    line-height: 2;
    color: var(--muted);
}

.about-text strong{
    color: var(--espresso);
}

/* =========================
   VALUES
========================= */

.values{
    padding: 80px 40px;
    background: #EAE4DD;
}

.values-grid{
    max-width: 1280px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 24px;
}

.value-card{
    background: #F1ECE6;
    padding: 28px;
    border: 1px solid rgba(0,0,0,0.04);
    transition: .3s;
}

.value-card:hover{
    transform: translateY(-6px);
    box-shadow: 0 14px 40px rgba(0,0,0,0.08);
}

.value-title{
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    margin-bottom: 10px;
    color: var(--espresso);
}

.value-desc{
    font-size: 13px;
    line-height: 1.9;
    color: var(--muted);
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width: 900px){
    .about-grid{
        grid-template-columns: 1fr;
    }

    .values-grid{
        grid-template-columns: 1fr;
    }
}

</style>
@endpush

@section('content')

{{-- ================= HERO ================= --}}
<section class="about-hero">

    <h1 class="about-hero-title">
        Tentang <em>Kami</em>
    </h1>

    <p class="about-hero-subtitle">
        Kami adalah studio desain furniture modern yang berfokus pada estetika,
        kenyamanan, dan kualitas jangka panjang. Setiap produk dibuat dengan
        perhatian terhadap detail dan material terbaik.
    </p>

</section>

{{-- ================= ABOUT ================= --}}
<section class="about-section">

    <div class="about-grid">

        <div>
            <h2 class="about-heading">
                Desain yang<br>
                <em>Bermakna</em>
            </h2>
        </div>

        <div>
            <p class="about-text">
                Kami percaya bahwa furniture bukan hanya objek, tetapi bagian dari
                cerita hidup. Setiap garis, tekstur, dan material dipilih dengan
                <strong>presisi tinggi</strong> untuk menciptakan ruang yang hangat,
                modern, dan timeless.
                <br><br>
                Dari ruang tamu hingga ruang kerja, kami menghadirkan karya yang
                menyatu dengan gaya hidup Anda.
            </p>
        </div>

    </div>

</section>

{{-- ================= VALUES ================= --}}
<section class="values">

    <div class="values-grid">

        <div class="value-card">
            <h3 class="value-title">Material Premium</h3>
            <p class="value-desc">
                Kami hanya menggunakan material pilihan yang tahan lama dan ramah lingkungan.
            </p>
        </div>

        <div class="value-card">
            <h3 class="value-title">Desain Timeless</h3>
            <p class="value-desc">
                Tidak mengikuti tren sesaat, tetapi menciptakan desain yang relevan sepanjang waktu.
            </p>
        </div>

        <div class="value-card">
            <h3 class="value-title">Craftsmanship</h3>
            <p class="value-desc">
                Setiap produk dibuat dengan ketelitian tinggi oleh pengrajin berpengalaman.
            </p>
        </div>

    </div>

</section>

@endsection