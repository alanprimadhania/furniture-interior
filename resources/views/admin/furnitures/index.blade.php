@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold">
        Furniture
    </h1>

    <a href="{{ route('admin.furnitures.create') }}"
       class="bg-black text-white px-5 py-3 rounded-xl">

        Tambah Furniture

    </a>

</div>

@if(session('success'))

<div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
    {{ session('success') }}
</div>

@endif

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="p-5">No</th>
                <th class="p-5">Thumbnail</th>
                <th class="p-5">Title</th>
                <th class="p-5">Category</th>
                <th class="p-5">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($furnitures as $furniture)

            <tr class="border-t">

                <td class="p-5">
                    {{ $loop->iteration }}
                </td>

                <td class="p-5">

                    <img
                        src="{{ asset('storage/' . $furniture->thumbnail) }}"
                        class="w-24 aspect-square object-cover rounded-xl">

                </td>

                <td class="p-5">
                    {{ $furniture->title }}
                </td>

                <td class="p-5">
                    {{ $furniture->category->name }}
                </td>

                <td class="p-5">

                    <div class="flex gap-3">

                        <a href="{{ route('admin.furnitures.edit', $furniture->id) }}"
                           class="bg-yellow-400 text-white px-4 py-2 rounded-lg">

                            Edit

                        </a>

                        <form
                            action="{{ route('admin.furnitures.destroy', $furniture->id) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Yakin hapus data?')"
                                class="bg-red-500 text-white px-4 py-2 rounded-lg">

                                Hapus

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="5" class="p-5 text-center">
                    Data kosong
                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-6">

    {{ $furnitures->links() }}

</div>

@endsection