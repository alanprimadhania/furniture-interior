<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aesthetic Interior')</title>

    <!-- Elegant font pairing: Playfair Display + Jost -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    

    <style>
        :root {
            --cream:     #F8F8F8;
            --sand:      #EBEBEB;
            --walnut:    #333333;
            --espresso:  #1A1A1A;
            --gold:      #E8620A;
            --gold-lt:   #FF7C2A;
            --text:      #1A1A1A;
            --muted:     #777777;
            --white:     #FFFFFF;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--cream);
            color: var(--text);
            font-family: 'Jost', sans-serif;
            font-weight: 300;
            line-height: 1.7;
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(248, 248, 248, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--sand);
        }

        .navbar-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 40px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-logo {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .navbar-logo img {
            height: 48px;
            width: auto;
            display: block;
        }

        .navbar-links {
            display: flex;
            align-items: center;
            gap: 40px;
            list-style: none;
        }

        .navbar-links a {
            text-decoration: none;
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            position: relative;
            transition: color 0.25s;
        }

        .navbar-links a::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .navbar-links a:hover { color: var(--espresso); }
        .navbar-links a:hover::after { width: 100%; }
        .navbar-links a.active { color: var(--espresso); }
        .navbar-links a.active::after { width: 100%; }

        .navbar-cta {
            font-size: 12px;
            font-weight: 400;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--espresso) !important;
            border: 1px solid var(--gold);
            padding: 8px 20px;
        }

        .navbar-cta:hover {
            background: var(--gold);
            color: #FFFFFF !important;
        }

        .navbar-cta::after { display: none !important; }

        /* =========================
   HAMBURGER
========================= */

.menu-toggle{
    display: none;
    flex-direction: column;
    gap: 5px;
    background: transparent;
    border: none;
    cursor: pointer;
}

.menu-toggle span{
    width: 24px;
    height: 2px;
    background: var(--espresso);
    transition: .3s;
}

/* ACTIVE */

.menu-toggle.active span:nth-child(1){
    transform: translateY(7px) rotate(45deg);
}

.menu-toggle.active span:nth-child(2){
    opacity: 0;
}

.menu-toggle.active span:nth-child(3){
    transform: translateY(-7px) rotate(-45deg);
}



        .footer {
            background: var(--espresso);
            color: rgba(255, 255, 255, 0.55);
            padding: 60px 40px 32px;
            margin-top: 80px;
        }

        .footer-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr 1.4fr;
            gap: 48px;
            padding-bottom: 48px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        /* ── MAP ── */
        .footer-map-title {
            font-size: 11px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--gold-lt);
            margin-bottom: 16px;
            font-weight: 500;
        }

        .footer-map-frame {
            position: relative;
            width: 100%;
            aspect-ratio: 16/10;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.08);
        }

        .footer-map-frame iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
            filter: grayscale(1) invert(0.9) contrast(0.85) brightness(0.75);
            transition: filter 0.3s;
        }

        .footer-map-frame:hover iframe {
            filter: grayscale(0.3) invert(0) contrast(1) brightness(0.9);
        }

        .footer-map-caption {
            margin-top: 10px;
            font-size: 12px;
            color: rgba(255,255,255,0.35);
            display: flex;
            align-items: flex-start;
            gap: 6px;
            line-height: 1.5;
        }

        .footer-map-caption::before {
            content: '📍';
            font-size: 11px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .footer-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: #FFFFFF;
            margin-bottom: 12px;
        }

        .footer-brand-name span { color: var(--gold-lt); }

        .footer-desc {
            font-size: 13px;
            line-height: 1.8;
            max-width: 280px;
        }

        .footer-col-title {
            font-size: 11px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--gold-lt);
            margin-bottom: 20px;
            font-weight: 500;
        }

        .footer-col a {
            display: block;
            color: rgba(255, 255, 255, 0.55);
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 10px;
            transition: color 0.2s;
        }

        .footer-col a:hover { color: #FFFFFF; }

        .footer-bottom {
            max-width: 1280px;
            margin: 24px auto 0;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: rgba(255,255,255,0.3);
        }

        /* =========================
   MOBILE RESPONSIVE
========================= */

@media (max-width: 992px){

    .navbar-inner{
        padding: 0 24px;
    }

    .navbar-links{
        gap: 20px;
    }

    .footer-inner{
        grid-template-columns: 1fr 1fr;
        gap: 32px;
    }

}

@media (max-width: 768px){

    /* NAVBAR */

    .navbar{
        position: relative;
    }

    .navbar-inner{
        height: auto;
        padding: 18px 20px;
        flex-direction: column;
        gap: 18px;
    }

    .navbar-logo img{
        height: 42px;
    }

    .navbar-links{
        width: 100%;
        justify-content: center;
        flex-wrap: wrap;
        gap: 18px;
    }

    .navbar-links a{
        font-size: 12px;
        letter-spacing: .08em;
    }

    .navbar-cta{
        padding: 8px 14px;
    }

    /* FOOTER */

    .footer{
        padding: 50px 24px 24px;
        margin-top: 60px;
    }

    .footer-inner{
        grid-template-columns: 1fr;
        gap: 40px;
        padding-bottom: 32px;
    }

    .footer-brand-name{
        font-size: 24px;
    }

    .footer-desc{
        max-width: 100%;
    }

    .footer-map-frame{
        aspect-ratio: 16/9;
    }

    .footer-bottom{
        flex-direction: column;
        gap: 8px;
        text-align: center;
    }

}

@media (max-width: 480px){

    .navbar-inner{
        padding: 16px;
    }

    .navbar-links{
        gap: 14px;
    }

    .navbar-links a{
        font-size: 11px;
    }

    .navbar-logo img{
        height: 38px;
    }

    .footer{
        padding: 40px 16px 20px;
    }

    .footer-brand-name{
        font-size: 22px;
    }

    .footer-col a{
        font-size: 12px;
    }

    .footer-map-caption{
        font-size: 11px;
    }

}

@media (max-width: 768px){

    .navbar-inner{
        height: 72px;
        padding: 0 20px;
    }

    .menu-toggle{
        display: flex;
    }

    .navbar-links{
        position: absolute;
        top: 72px;
        left: 0;
        width: 100%;

        background: rgba(248,248,248,.98);
        backdrop-filter: blur(12px);

        flex-direction: column;
        align-items: center;

        padding: 24px;

        gap: 20px;

        border-bottom: 1px solid var(--sand);

        opacity: 0;
        visibility: hidden;

        transform: translateY(-15px);

        transition: .35s ease;
    }

    .navbar-links.active{
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .navbar-cta{
        width: 100%;
        text-align: center;
    }
}
    </style>

    @stack('styles')
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
    <div class="navbar-inner">

        <a href="/" class="navbar-logo">
            <img src="{{ asset('images/lo.png') }}" alt="Aesthetic Home Interior">
        </a>

        <button class="menu-toggle" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <ul class="navbar-links" id="mobileMenu">
            <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
            <li><a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">About</a></li>
            <li><a href="/catalog" class="{{ request()->is('catalog*') ? 'active' : '' }}">Catalog</a></li>
            <li><a href="/contact" class="navbar-cta">Konsultasi</a></li>
        </ul>

    </div>
</nav>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-inner">
            <div>
                <p class="footer-brand-name">Aesthetic <span>Home Interior</span></p>
                <p class="footer-desc">
                    Menghadirkan koleksi furniture modern dengan material premium,
                    dirancang untuk menciptakan ruang yang timeless dan penuh karakter.
                </p>
            </div>
            <div class="footer-col">
                <p class="footer-col-title">Navigasi</p>
                <a href="/">Home</a>
                <a href="/">About</a>
                <a href="/catalog">Catalog</a>
                <a href="https://wa.me/6281585457341" target="_blank">
                    Kontak
                </a>
            </div>
            <div class="footer-col">
                <p class="footer-col-title">Kontak</p>

                <a href="mailto:hello@aestheticinterior.id" class="footer-link">
                    <i class="fas fa-envelope"></i>
                    hello@aestheticinterior.id
                </a>
            
                <a href="https://wa.me/6281234567890" target="_blank" class="footer-link">
                    <i class="fab fa-whatsapp"></i>
                   +62 815 8545 7341
                </a>
            
                <a href="https://instagram.com/aestheticinterior.id" target="_blank" class="footer-link">
                    <i class="fab fa-instagram"></i>
                    @aestheticinterior.id
                </a>
            
                <a href="#">
                    <i class="fas fa-map-marker-alt"></i>
                    Purwokerto, Jawa Tengah
                </a>
            </div>

            {{-- Kolom 4: Peta --}}
            <div>
                <p class="footer-map-title">Lokasi Kami</p>
                <div class="footer-map-frame">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d409.474367172251!2d109.30960868827465!3d-7.424957558426694!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1780062456261!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <p class="footer-map-caption">
                    Jl. Karang Tengah, Bendasari, Kec.Kembaran Kab.Banyumas
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Aesthetic Interior. All rights reserved.</span>
            <span>Crafted with care.</span>
        </div>
    </footer>

    <script>

const menuToggle = document.getElementById('menuToggle');
const mobileMenu = document.getElementById('mobileMenu');

menuToggle.addEventListener('click', () => {

    menuToggle.classList.toggle('active');
    mobileMenu.classList.toggle('active');

});

</script>

</body>
</html>