@extends('layouts.admin')

@section('content')

<div class="mb-8">
    <h1 class="text-4xl font-extrabold text-gray-800">
        Dashboard Admin
    </h1>

    <p class="text-gray-500 mt-2">
        Selamat datang di panel admin furniture.
    </p>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Total Kategori -->
    <div class="relative overflow-hidden bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-3xl shadow-lg text-white hover:scale-105 transition duration-300">

        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-sm opacity-80 uppercase tracking-wide">
                    Total Kategori
                </h2>

                <p class="text-4xl font-bold mt-3">
                    {{ $totalCategories }}
                </p>
            </div>

            <div class="bg-white/20 p-4 rounded-2xl">
                <svg xmlns="http://www.w3.org/2000/svg" 
                     class="w-8 h-8" 
                     fill="none" 
                     viewBox="0 0 24 24" 
                     stroke="currentColor">
                    <path stroke-linecap="round" 
                          stroke-linejoin="round" 
                          stroke-width="2" 
                          d="M3 7h18M3 12h18M3 17h18"/>
                </svg>
            </div>
        </div>

    </div>

    <!-- Total Furniture -->
    <div class="relative overflow-hidden bg-gradient-to-r from-emerald-500 to-green-600 p-6 rounded-3xl shadow-lg text-white hover:scale-105 transition duration-300">

        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-sm opacity-80 uppercase tracking-wide">
                    Total Furniture
                </h2>

                <p class="text-4xl font-bold mt-3">
                    {{ $totalFurnitures }}
                </p>
            </div>

            <div class="bg-white/20 p-4 rounded-2xl">
                <svg xmlns="http://www.w3.org/2000/svg" 
                     class="w-8 h-8" 
                     fill="none" 
                     viewBox="0 0 24 24" 
                     stroke="currentColor">
                    <path stroke-linecap="round" 
                          stroke-linejoin="round" 
                          stroke-width="2" 
                          d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v6m0-6H4m16 0H4m0 0v6"/>
                </svg>
            </div>
        </div>

    </div>

    <!-- Total Gallery -->
    <div class="relative overflow-hidden bg-gradient-to-r from-pink-500 to-rose-600 p-6 rounded-3xl shadow-lg text-white hover:scale-105 transition duration-300">

        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-sm opacity-80 uppercase tracking-wide">
                    Total Gallery
                </h2>

                <p class="text-4xl font-bold mt-3">
                    {{ $totalImages }}
                </p>
            </div>

            <div class="bg-white/20 p-4 rounded-2xl">
                <svg xmlns="http://www.w3.org/2000/svg" 
                     class="w-8 h-8" 
                     fill="none" 
                     viewBox="0 0 24 24" 
                     stroke="currentColor">
                    <path stroke-linecap="round" 
                          stroke-linejoin="round" 
                          stroke-width="2" 
                          d="M4 16l4-4a3 3 0 014 0l4 4m-6-6l1-1a3 3 0 014 0l3 3m-14 4h16a2 2 0 002-2V6a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>

    </div>

</div>

<!-- Tambahan Section -->
<div class="mt-10 bg-white rounded-3xl shadow-lg p-8">

    <h2 class="text-2xl font-bold text-gray-800 mb-4">
        Overview
    </h2>

    <p class="text-gray-600 leading-relaxed">
        Dashboard ini digunakan untuk mengelola data kategori, furniture,
        dan gallery pada website furniture. Anda dapat menambahkan,
        mengedit, maupun menghapus data melalui menu navigasi admin.
    </p>

</div>

@endsection