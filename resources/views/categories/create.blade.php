@extends('layouts.app')

@section('content')

<div class="max-w-2xl">

    <h1 class="text-3xl font-bold mb-6">
        Tambah Kategori
    </h1>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

        <form action="{{ route('categories.store') }}" method="POST">

            @csrf

            <div>

                <label class="block mb-2 font-medium">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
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
                    rows="4">{{ old('description') }}</textarea>

            </div>

            <div class="mt-6 flex gap-3">

                <button
                    class="bg-green-800 text-white px-5 py-3 rounded-xl">

                    Simpan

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
