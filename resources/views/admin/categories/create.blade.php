@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Tambah Category
</h1>

<div class="bg-white p-8 rounded-2xl shadow">

    <form action="{{ route('categories.store') }}"
          method="POST">

        @csrf

        <div class="mb-5">

            <label class="block mb-2 font-medium">
                Nama Category
            </label>

            <input type="text"
                   name="name"
                   class="w-full border rounded-xl px-4 py-3">

            @error('name')

            <p class="text-red-500 text-sm mt-2">
                {{ $message }}
            </p>

            @enderror

        </div>

        <button
            class="bg-black text-white px-6 py-3 rounded-xl">

            Simpan

        </button>

    </form>

</div>

@endsection