@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Category Management
            </h1>

            <p class="text-gray-500 mt-1">
                Kelola semua kategori produk dengan mudah
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center gap-2 bg-gradient-to-r from-black to-gray-700 hover:opacity-90 transition text-white px-5 py-3 rounded-2xl shadow-lg">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 4v16m8-8H4" />

            </svg>

            Tambah Kategori

        </a>

    </div>

    {{-- Alert --}}
    @if(session('success'))

    <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl shadow-sm">

        <div class="flex items-center gap-3">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-6 h-6"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

            </svg>

            <span>{{ session('success') }}</span>

        </div>

    </div>

    @endif

    {{-- Table Card --}}
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

        {{-- Top Bar --}}
        <div class="px-6 py-5 border-b bg-gradient-to-r from-gray-50 to-white">

            <div class="flex items-center justify-between">

                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        Data Categories
                    </h2>

                    <p class="text-sm text-gray-500">
                        Total kategori: {{ $categories->total() }}
                    </p>
                </div>

            </div>

        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50">

                    <tr class="text-gray-600 text-sm uppercase">

                        <th class="px-6 py-4 text-left font-semibold">
                            No
                        </th>

                        <th class="px-6 py-4 text-left font-semibold">
                            Nama
                        </th>

                        <th class="px-6 py-4 text-left font-semibold">
                            Slug
                        </th>

                        <th class="px-6 py-4 text-center font-semibold">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($categories as $category)

                    <tr class="hover:bg-gray-50 transition duration-200">

                        <td class="px-6 py-5 text-gray-700 font-medium">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-5">

                            <div class="flex items-center gap-3">

                                <div class="w-11 h-11 rounded-2xl bg-black text-white flex items-center justify-center font-bold shadow">

                                    {{ strtoupper(substr($category->name, 0, 1)) }}

                                </div>

                                <div>

                                    <h3 class="font-semibold text-gray-800">
                                        {{ $category->name }}
                                    </h3>

                                    <p class="text-sm text-gray-400">
                                        Category Item
                                    </p>

                                </div>

                            </div>

                        </td>

                        <td class="px-6 py-5">

                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">

                                {{ $category->slug }}

                            </span>

                        </td>

                        <td class="px-6 py-5">

                            <div class="flex justify-center gap-3">

                                {{-- Edit --}}
                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="inline-flex items-center gap-2 bg-yellow-400 hover:bg-yellow-500 transition text-white px-4 py-2 rounded-xl shadow">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-4 h-4"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M11 5h2m-1-1v2m-7 7l9-9 4 4-9 9H5v-4z" />

                                    </svg>

                                    Edit

                                </a>

                                {{-- Delete --}}
                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Yakin hapus data?')"
                                        class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 transition text-white px-4 py-2 rounded-xl shadow">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="w-4 h-4"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-1-3H10a1 1 0 00-1 1v2h6V5a1 1 0 00-1-1z" />

                                        </svg>

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4" class="py-16 text-center">

                            <div class="flex flex-col items-center">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-16 h-16 text-gray-300 mb-4"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="1.5"
                                          d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4m16 0H4" />

                                </svg>

                                <h3 class="text-lg font-semibold text-gray-600">
                                    Data kategori kosong
                                </h3>

                                <p class="text-gray-400 text-sm mt-1">
                                    Silakan tambahkan kategori baru
                                </p>

                            </div>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Pagination --}}
    <div class="flex justify-end">

        {{ $categories->links() }}

    </div>

</div>

@endsection