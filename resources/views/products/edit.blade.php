@extends('layouts.app')

@section('content')

<div class="max-w-3xl">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-[#012d1d]">Edit Produk</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui informasi produk dan stok.</p>
    </div>

    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-700">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Kategori</label>
                <select name="category_id" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm bg-white focus:outline-none focus:border-emerald-700">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Harga</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-700">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-700">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-700">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Foto Produk</label>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="w-24 h-24 object-cover rounded-xl border border-slate-200 mb-3">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm bg-white">
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-[#012d1d] text-white px-5 py-3 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-emerald-950">Update Produk</button>
            <a href="{{ route('products.index') }}" class="bg-slate-100 text-slate-700 px-5 py-3 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-slate-200">Kembali</a>
        </div>
    </form>
</div>

@endsection
