@extends('public.layout')

@section('title', $furniture->title . ' — Aesthetic Interior')

@push('styles')
<style>

    body {
        background: #F7F3EE;
    }

    /* ───────── PAGE ───────── */
    .detail-wrapper{
        max-width: 1280px;
        margin: 0 auto;
        padding: 40px 40px 100px;
    }

    /* ───────── BREADCRUMB ───────── */
    .breadcrumb{
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 40px;
    }

    .breadcrumb a{
        color: #888;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .breadcrumb a:hover{
        color: var(--espresso, #2c2420);
    }

    /* ───────── MAIN DETAIL ───────── */
    .detail-grid{
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 80px;
        align-items: stretch; 
    }

    /* Image */
    .detail-image-wrap{
        position: relative; 
        border-radius: 8px; 
        overflow: hidden;
        aspect-ratio: 4 / 5;
        background: var(--sand, #f4f1eb);
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
    }

    .detail-image{
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .detail-floating{
        position: absolute;
        bottom: 30px;
        left: 30px;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        padding: 20px 24px;
        min-width: 240px;
        border-left: 4px solid var(--gold, #c19b76);
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .floating-label{
        font-size: 11px;
        letter-spacing: .15em;
        text-transform: uppercase;
        color: var(--gold, #c19b76);
        margin-bottom: 8px;
        font-weight: 600;
    }

    .floating-title{
        font-family: 'Playfair Display', serif;
        font-size: 18px;
        color: var(--espresso, #2c2420);
        line-height: 1.5;
    }

    /* ───────── CONTENT ───────── */
    .detail-content{
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        padding-top: 10px;
        overflow: hidden; /* Mencegah overflow horizontal dari konten */
    }

    .detail-category{
        display: inline-flex;
        align-items: center;
        gap: 12px;
        font-size: 12px;
        letter-spacing: .16em;
        text-transform: uppercase;
        color: var(--gold, #c19b76);
        margin-bottom: 20px;
        font-weight: 600;
    }

    .detail-category::before{
        content:'';
        width: 30px;
        height: 1px;
        background: var(--gold, #c19b76);
    }

    .detail-title{
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 4vw, 50px);
        font-weight: 400;
        line-height: 1.1;
        color: var(--espresso, #2c2420);
        margin-bottom: 24px;
    }

    .detail-description{
        font-size: 16px;
        line-height: 1.9;
        color: #666;
        margin-bottom: 32px;
    }

    /* Fitur / Spesifikasi Singkat */
    .detail-features {
        list-style: none;
        padding: 0;
        margin: 0 0 40px 0;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .detail-features li {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        color: #444;
    }

    .detail-features svg {
        width: 20px;
        height: 20px;
        color: var(--gold, #c19b76);
    }

    /* Price */
    .detail-price-box{
        border-top: 1px solid var(--sand, #eae6df);
        padding-top: 32px;
        margin-bottom: 40px;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
    }

    .price-label{
        font-size: 12px;
        letter-spacing: .15em;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 8px;
    }

    .price-value{
        font-size: 36px;
        font-family: 'Playfair Display', serif;
        color: var(--espresso, #2c2420);
        line-height: 1;
    }

    .availability{
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: #2f855a;
        font-weight: 500;
    }

    .availability::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #2f855a;
    }

    /* Buttons */
    .detail-actions{
        display: flex;
        gap: 16px;
    }

    .btn-detail-primary,
    .btn-detail-secondary{
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-size: 13px;
        letter-spacing: .15em;
        text-transform: uppercase;
        padding: 18px 30px;
        transition: all .3s ease;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-detail-primary{
        background: var(--gold, #c19b76);
        color: #FFFFFF;
        flex: 1.5; 
        border-radius: 4px;
    }

    .btn-detail-primary:hover{
        background: #a88360;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(193, 155, 118, 0.2);
    }

    .btn-detail-secondary{
        border: 1px solid #ddd;
        color: var(--espresso, #2c2420);
        flex: 1;
        border-radius: 4px;
    }

    .btn-detail-secondary:hover{
        border-color: var(--espresso, #2c2420);
        background: var(--espresso, #2c2420);
        color: #fff;
    }

    /* ───────── MINI GALLERY ───────── */
    .detail-gallery{
        margin-top: auto; 
        padding-top: 40px;
    }

    .detail-gallery-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .detail-gallery-label{
        font-size: 11px;
        letter-spacing: .18em;
        text-transform: uppercase;
        color: var(--gold, #c19b76);
        font-weight: 600;
        margin: 0;
    }

    /* Tombol Navigasi Scroll */
    .gallery-nav {
        display: flex;
        gap: 8px;
    }

    .gallery-nav-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--sand, #f4f1eb);
        border: none;
        color: var(--espresso, #2c2420);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .gallery-nav-btn:hover {
        background: var(--gold, #c19b76);
        color: #fff;
    }

    .detail-gallery-scroll{
        display: flex;
        gap: 14px;
        overflow-x: auto;
        overflow-y: hidden;
        scroll-behavior: smooth;
        padding-bottom: 12px;
        
        /* Menyembunyikan scrollbar bawaan agar lebih bersih karena sudah ada tombol */
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none; /* IE & Edge */
    }

    .detail-gallery-scroll::-webkit-scrollbar {
        display: none; /* Chrome, Safari, Opera */
    }

    .detail-gallery-item{
        flex: 0 0 140px;
        height: 140px;
        border-radius: 6px;
        overflow: hidden;
        background: #f5f5f5;
        cursor: pointer;
        border: 1px solid #eaeaea;
    }

    .detail-gallery-item img{
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .detail-gallery-item:hover img{
        transform: scale(1.1);
    }

    /* ───────── RESPONSIVE ───────── */
    @media(max-width: 1024px){
        .detail-grid{
            gap: 40px;
        }
        .detail-features {
            grid-template-columns: 1fr; 
        }
    }

    @media(max-width: 768px){
        .detail-grid{
            grid-template-columns: 1fr;
        }
        .detail-image-wrap{
            aspect-ratio: auto;
            height: 500px;
        }
    }

    @media(max-width: 640px){
        .detail-wrapper{
            padding: 80px 24px 60px;
        }
        .detail-actions{
            flex-direction: column;
        }
        .btn-detail-primary,
        .btn-detail-secondary{
            width: 100%;
        }
        .detail-image-wrap{
            height: 400px;
        }
    }

</style>
@endpush

@section('content')

<div class="detail-wrapper">

    {{-- Breadcrumb --}}
    <div class="breadcrumb">
        <a href="/">Home</a>
        <span>/</span>
        <a href="/catalog">Catalog</a>
        <span>/</span>
        <span style="color: var(--espresso, #2c2420);">{{ $furniture->title }}</span>
    </div>

    {{-- Main --}}
    <div class="detail-grid">

        {{-- IMAGE --}}
        <div class="detail-image-wrap">
            <img 
                src="{{ asset('storage/' . $furniture->thumbnail) }}" 
                alt="{{ $furniture->title }}" 
                class="detail-image">
            
            <div class="detail-floating">
                <p class="floating-label">Premium Collection</p>
                <h3 class="floating-title">Crafted for modern living spaces</h3>
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="detail-content">

            <p class="detail-category">
                {{ $furniture->category->name ?? 'Uncategorized' }}
            </p>

            <h1 class="detail-title">
                {{ $furniture->title }}
            </h1>

            <p class="detail-description">
                {{ $furniture->description }}
            </p>

            {{-- FEATURES --}}
            <ul class="detail-features">
                <li>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Premium Solid Material
                </li>
                <li>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    1 Year Warranty
                </li>
                <li>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Free Shipping Delivery
                </li>
                <li>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Easy Maintenance
                </li>
            </ul>

            {{-- PRICE --}}
            @isset($furniture->price)
            <div class="detail-price-box">
                <div>
                    <p class="price-label">Price</p>
                    <h3 class="price-value">
                        Rp {{ number_format($furniture->price, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="availability">
                    In Stock
                </div>
            </div>
            @endisset

            {{-- ACTION BUTTONS --}}
            <div class="detail-actions">
                <a href="https://wa.me/628123456789" class="btn-detail-primary">
                    Order via WhatsApp
                </a>
                <a href="/catalog" class="btn-detail-secondary">
                    Back to Catalog
                </a>
            </div>

            {{-- MINI GALLERY --}}
            @if(isset($furniture->images) && $furniture->images->count())
            <div class="detail-gallery">
                
                {{-- Ditambahkan Header dengan Navigasi Panah Kiri dan Kanan --}}
                <div class="detail-gallery-header">
                    <p class="detail-gallery-label">
                        More Details
                    </p>
                    <div class="gallery-nav">
                        <button id="scroll-left" class="gallery-nav-btn">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button id="scroll-right" class="gallery-nav-btn">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="detail-gallery-scroll" id="gallery-scroll-container">
                    @foreach($furniture->images as $image)
                    <div class="detail-gallery-item">
                        <img
                            src="{{ asset('storage/' . $image->image) }}"
                            alt="Gallery {{ $loop->iteration }}">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

    </div>

</div>

{{-- SCRIPT UNTUK TRIGGER SCROLL --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const scrollContainer = document.getElementById('gallery-scroll-container');
        const btnLeft = document.getElementById('scroll-left');
        const btnRight = document.getElementById('scroll-right');

        if(scrollContainer && btnLeft && btnRight) {
            btnRight.addEventListener('click', () => {
                // Geser sebesar lebar 1 gambar + gap (140px + 14px)
                scrollContainer.scrollBy({ left: 154, behavior: 'smooth' });
            });

            btnLeft.addEventListener('click', () => {
                scrollContainer.scrollBy({ left: -154, behavior: 'smooth' });
            });
        }
    });
</script> 

@endsection