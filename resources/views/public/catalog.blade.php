@extends('public.layout')

@section('title', 'Catalog Furniture — Aesthetic Home Interior')

@push('styles')
<style>

    body {
        background: #F7F3EE;
    }

    /* ── PAGE HEADER ── */
    .page-header {
        background: var(--espresso);
        position: relative;
        overflow: hidden;
        padding: 64px 40px 56px;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -60px;
        width: 380px;
        height: 380px;
        border-radius: 50%;
        border: 1px solid rgba(232, 98, 10, 0.2);
        pointer-events: none;
    }

    .page-header::after {
        content: '';
        position: absolute;
        bottom: -120px;
        left: 200px;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        border: 1px solid rgba(232, 98, 10, 0.08);
        pointer-events: none;
    }

    .page-header-glow {
        position: absolute;
        bottom: -60px;
        right: 80px;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(232,98,10,0.15) 0%, transparent 70%);
        pointer-events: none;
    }

    .page-header-inner {
        max-width: 1280px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .page-header-eyebrow {
        font-size: 11px;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-header-eyebrow::before,
    .page-header-eyebrow::after {
        content: '';
        display: block;
        width: 28px;
        height: 1px;
        background: var(--gold);
    }

    .page-header-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 4vw, 48px);
        font-weight: 400;
        color: #FFFFFF;
        line-height: 1.15;
        margin-bottom: 12px;
    }

    .page-header-title em {
        font-style: italic;
        color: var(--gold-lt);
    }

    .page-header-sub {
        font-size: 14px;
        color: rgba(255,255,255,0.5);
        font-weight: 300;
    }

    /* ── SEARCH BAR ── */
    .search-bar-wrap {
        background: var(--espresso);
        border-top: 1px solid rgba(255,255,255,0.06);
        padding: 0 40px 32px;
    }

    .search-bar-inner {
        max-width: 1280px;
        margin: 0 auto;
    }

    .search-form {
        display: flex;
        gap: 12px;
        align-items: stretch;
    }

    .search-input-wrap {
        flex: 1;
        position: relative;
    }

    .search-input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 14px;
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.12);
        color: #FFFFFF;
        font-family: 'Jost', sans-serif;
        font-size: 14px;
        font-weight: 300;
        padding: 13px 16px 13px 42px;
        outline: none;
        transition: border-color 0.25s, background 0.25s;
        border-radius: 0;
    }

    .search-input::placeholder { color: rgba(255,255,255,0.35); }

    .search-input:focus {
        border-color: var(--gold);
        background: rgba(255,255,255,0.10);
    }

    .search-select {
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.12);
        color: rgba(255,255,255,0.7);
        font-family: 'Jost', sans-serif;
        font-size: 13px;
        font-weight: 300;
        padding: 13px 40px 13px 16px;
        outline: none;
        cursor: pointer;
        transition: border-color 0.25s;
        border-radius: 0;
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='rgba(255,255,255,0.4)' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        min-width: 200px;
    }

    .search-select:focus { border-color: var(--gold); }

    .search-select option {
        background: var(--espresso);
        color: #FFFFFF;
    }

    .search-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--gold);
        color: #FFFFFF;
        border: none;
        font-family: 'Jost', sans-serif;
        font-size: 12px;
        font-weight: 500;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 13px 28px;
        cursor: pointer;
        transition: background 0.25s, transform 0.2s;
        white-space: nowrap;
        border-radius: 0;
    }

    .search-btn:hover {
        background: var(--gold-lt);
        transform: translateY(-1px);
    }

    /* ── CATALOG BODY ── */
    .catalog-body {
        max-width: 1280px;
        margin: 0 auto;
        background: #F7F3EE;
        padding: 48px 40px 80px;
    }

    /* Result count + sort row */
    .catalog-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #D8CEC2;
        margin-bottom: 32px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--sand);
    }

    .catalog-count {
        font-size: 13px;
        color: var(--muted);
    }

    .catalog-count strong {
        color: var(--espresso);
        font-weight: 500;
    }

    /* Active filter tag */
    .filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(232,98,10,0.1);
        border: 1px solid rgba(232,98,10,0.25);
        color: var(--gold);
        font-size: 11px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 4px 12px;
        margin-left: 12px;
        text-decoration: none;
    }

    .filter-tag:hover { background: rgba(232,98,10,0.18); }

    /* ── FURNITURE GRID (same as home) ── */
    .furniture-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px; 
    }

    .f-card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    text-decoration:none;
    color:inherit;

    border:1px solid rgba(184,134,74,.12);

    box-shadow:
        0 8px 24px rgba(0,0,0,.05);

    transition:
        transform .35s ease,
        box-shadow .35s ease;
}

    .f-card:hover { background: var(--white); }

    .f-card-img {
        aspect-ratio: 4 / 3;
        overflow: hidden;
        position: relative;
        background: var(--sand);
    }

    .f-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        display: block;
    }

    .f-card:hover .f-card-img img { transform: scale(1.08); }

    .f-overlay {
        position: absolute;
        inset: 0;
        background: rgba(26, 26, 26, 0.55);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.35s;
    }

    .f-card:hover .f-overlay { opacity: 1; }

    .f-overlay-btn {
        font-size: 10px;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #FFFFFF;
        border: 1px solid var(--gold);
        padding: 10px 24px;
        background: var(--gold);
        transition: background 0.2s, transform 0.2s;
    }

    .f-overlay-btn:hover {
        background: var(--gold-lt);
        transform: translateY(-1px);
    }

    .f-card-body {
        padding: 20px 24px 24px;
        background: #FFFFFF;
        flex: 1;
        display: flex;
        flex-direction: column;
        border-top: 1px solid var(--sand);
    }

    .f-card-cat {
        font-size: 10px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 6px;
    }

    .f-card-title {
        font-family: 'Playfair Display', serif;
        font-size: 18px;
        font-weight: 400;
        color: var(--espresso);
        line-height: 1.3;
        margin-bottom: auto;
        padding-bottom: 16px;
    }

    .f-card-foot {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        padding-top: 16px;
        border-top: 1px solid var(--sand);
    }

    .f-card-detail {
        font-size: 11px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--walnut);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: gap 0.2s, color 0.2s;
    }

    .f-card-detail:hover {
        color: var(--gold);
        gap: 12px;
    }

    /* ── EMPTY STATE ── */
    .empty-state {
        grid-column: 1 / -1;
        background: var(--cream);
        padding: 80px 40px;
        text-align: center;
    }

    .empty-icon {
        font-size: 40px;
        margin-bottom: 20px;
        opacity: 0.3;
    }

    .empty-title {
        font-family: 'Playfair Display', serif;
        font-size: 22px;
        color: var(--espresso);
        margin-bottom: 8px;
    }

    .empty-sub {
        font-size: 14px;
        color: var(--muted);
    }

    /* ── PAGINATION ── */
    .pagination-wrap {
        margin-top: 48px;
        display: flex;
        justify-content: center;
    }

    /* Override default Laravel pagination */
    .pagination-wrap nav {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .pagination-wrap nav a,
    .pagination-wrap nav span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 38px;
        padding: 0 8px;
        font-family: 'Jost', sans-serif;
        font-size: 13px;
        font-weight: 400;
        color: var(--muted);
        border: 1px solid var(--sand);
        text-decoration: none;
        transition: all 0.2s;
        background: var(--cream);
    }

    .pagination-wrap nav a:hover {
        border-color: var(--gold);
        color: var(--gold);
        background: rgba(232,98,10,0.05);
    }

    .pagination-wrap nav span[aria-current="page"] {
        background: var(--espresso);
        border-color: var(--espresso);
        color: #FFFFFF;
    }

    .pagination-wrap nav span[aria-disabled="true"] {
        opacity: 0.3;
        cursor: default;
    }

</style>
@endpush

@section('content')

{{-- ── PAGE HEADER ── --}}
<div class="page-header">
    <div class="page-header-glow"></div>
    <div class="page-header-inner">
        <p class="page-header-eyebrow">Koleksi Kami</p>
        <h1 class="page-header-title">
            Catalog <em>Furniture</em>
        </h1>
        <p class="page-header-sub">Everything for your home decor</p>
    </div>
</div>

{{-- ── SEARCH + FILTER ── --}}
<div class="search-bar-wrap">
    <div class="search-bar-inner">
        <form method="GET" action="{{ route('catalog') }}" class="search-form">

            {{-- Search input --}}
            <div class="search-input-wrap">
                <span class="search-input-icon">⌕</span>
                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama furniture..."
                    value="{{ request('search') }}"
                    class="search-input">
            </div>

            {{-- Category dropdown --}}
            <select name="category" class="search-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>

            {{-- Submit --}}
            <button type="submit" class="search-btn">
                Cari →
            </button>

        </form>
    </div>
</div>

{{-- ── CATALOG BODY ── --}}
<div class="catalog-body">

    {{-- Meta row --}}
    <div class="catalog-meta">
        <p class="catalog-count">
            Menampilkan <strong>{{ $furnitures->total() }}</strong> produk
            @if(request('search'))
                untuk "<strong>{{ request('search') }}</strong>"
                <a href="{{ route('catalog', array_filter(['category' => request('category')])) }}" class="filter-tag">
                    ✕ Reset pencarian
                </a>
            @endif
            @if(request('category'))
                @php $activeCat = $categories->firstWhere('id', request('category')); @endphp
                @if($activeCat)
                    <a href="{{ route('catalog', array_filter(['search' => request('search')])) }}" class="filter-tag">
                        ✕ {{ $activeCat->name }}
                    </a>
                @endif
            @endif
        </p>
    </div>

    {{-- Grid --}}
    <div class="furniture-grid">

        @forelse($furnitures as $index => $furniture)
        <article class="f-card">

            <div class="f-card-img">
                <img
                    src="{{ asset('storage/' . $furniture->thumbnail) }}"
                    alt="{{ $furniture->title }}"
                    loading="{{ $index < 3 ? 'eager' : 'lazy' }}">

                <div class="f-overlay">
                    <span class="f-overlay-btn">Lihat Detail</span>
                </div>
            </div>

            <div class="f-card-body">
                <p class="f-card-cat">{{ $furniture->category->name }}</p>
                <h2 class="f-card-title">{{ $furniture->title }}</h2>
                <div class="f-card-foot">
                    <a href="{{ route('catalog.show', $furniture->slug) }}" class="f-card-detail">
                        Detail →
                    </a>
                </div>
            </div>

        </article>
        @empty
        <div class="empty-state">
            <div class="empty-icon">◫</div>
            <h3 class="empty-title">Produk tidak ditemukan</h3>
            <p class="empty-sub">Coba kata kunci atau kategori yang berbeda.</p>
        </div>
        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="pagination-wrap">
        {{ $furnitures->appends(request()->query())->links() }}
    </div>

</div>

@endsection