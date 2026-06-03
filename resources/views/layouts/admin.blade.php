<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Furniture</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-black text-white p-6">

        <h1 class="text-2xl font-bold mb-10">
            Furniture Admin
        </h1>

        <nav class="space-y-3">

            {{-- Ubah ke route('admin.dashboard') --}}
            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition">
                Dashboard
            </a>

            {{-- Ubah ke route('admin.categories.index') --}}
            <a href="{{ route('admin.categories.index') }}"
               class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition">
                Kategori
            </a>

            {{-- Ubah ke route('admin.furnitures.index') --}}
            <a href="{{ route('admin.furnitures.index') }}"
               class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition">
                Furniture
            </a>

        </nav>

    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

        <!-- Navbar -->
        <header class="bg-white shadow px-8 py-4 flex justify-between items-center">

            <h2 class="text-2xl font-semibold">
                Dashboard Admin
            </h2>

            <div class="flex items-center gap-4">

                <span class="font-medium">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">

                        Logout

                    </button>
                </form>

            </div>

        </header>

        <!-- Content -->
        <main class="p-8">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>