@extends('layouts.app')

@section('content')

<div class="max-w-2xl">

    <h1 class="text-3xl font-bold mb-6">
        Edit Kategori
    </h1>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

        <form
            action="{{ route('categories.update', $category->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div>

                <label class="block mb-2 font-medium">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    class="w-full border rounded-xl px-4 py-3"
                    required>

            </div>

            <div class="mt-4">

                <label class="block mb-2 font-medium">
                    Deskripsi
                </label>

                <textarea
                    name="description"
                    class="w-full border rounded-xl px-4 py-3"
                    rows="4">{{ old('description', $category->description) }}</textarea>

            </div>

            <div class="mt-6 flex gap-3">

                <button
                    class="bg-green-800 text-white px-5 py-3 rounded-xl">

                    Update

                </button>

                <a
                    href="{{ route('categories.index') }}"
                    class="bg-gray-200 px-5 py-3 rounded-xl">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection
