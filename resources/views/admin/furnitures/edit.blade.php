@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Edit Furniture
</h1>

<div class="bg-white p-8 rounded-2xl shadow">

    <form action="{{ route('admin.furnitures.update', $furniture->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- Category -->
        <div class="mb-5">

            <label class="block mb-2 font-medium">
                Category
            </label>

            <select
                name="category_id"
                class="w-full border rounded-xl px-4 py-3">

                @foreach($categories as $category)

                <option
                    value="{{ $category->id }}"
                    {{ $category->id == $furniture->category_id ? 'selected' : '' }}>

                    {{ $category->name }}

                </option>

                @endforeach

            </select>

        </div>

        <!-- Title -->
        <div class="mb-5">

            <label class="block mb-2 font-medium">
                Title
            </label>

            <input
                type="text"
                name="title"
                value="{{ $furniture->title }}"
                class="w-full border rounded-xl px-4 py-3">

        </div>

        <!-- Description -->
        <div class="mb-5">

            <label class="block mb-2 font-medium">
                Description
            </label>

            <textarea
                name="description"
                rows="5"
                class="w-full border rounded-xl px-4 py-3">{{ $furniture->description }}</textarea>

        </div>

        <!-- Thumbnail -->
        <div class="mb-5">

            <label class="block mb-2 font-medium">
                Thumbnail
            </label>

            <img
                src="{{ asset('storage/' . $furniture->thumbnail) }}"
                class="w-full aspect-square object-cover rounded-xl">

            <input
                type="file"
                name="thumbnail"
                class="w-full border rounded-xl px-4 py-3">

        </div>

        <button
            class="bg-black text-white px-6 py-3 rounded-xl">

            Update

        </button>

    </form>

</div>

@endsection