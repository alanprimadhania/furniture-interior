@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">

    <h1 class="text-3xl font-bold mb-6">
        Tambah Furniture
    </h1>

    <form
        action="{{ route('furnitures.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-white p-6 rounded-2xl shadow space-y-5">

        @csrf

        <div>
            <label class="block mb-2 font-medium">
                Title
            </label>

            <input
                type="text"
                name="title"
                class="w-full border rounded-xl p-3"
                required>
        </div>

        <div>
            <label class="block mb-2 font-medium">
                Category
            </label>

            <select
                name="category_id"
                class="w-full border rounded-xl p-3"
                required>

                <option value="">
                    Pilih Category
                </option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>
        </div>

        <div>
            <label class="block mb-2 font-medium">
                Description
            </label>

            <textarea
                name="description"
                rows="5"
                class="w-full border rounded-xl p-3"
                required></textarea>
        </div>

        <div>
            <label class="block mb-2 font-medium">
                Thumbnail
            </label>

            <input
                type="file"
                name="thumbnail"
                class="w-full border rounded-xl p-3"
                required>
        </div>

        <!-- Gallery Images -->

       <div>

    <label class="block mb-2 font-medium">
        Gallery Images
    </label>

    <input
        type="file"
        name="images[]"
        multiple
        accept="image/*"
        class="w-full border rounded-xl p-3">

</div>

        <button
            type="submit"
            class="bg-black text-white px-6 py-3 rounded-xl">

            Simpan Furniture

        </button>

    </form>

</div>

@endsection