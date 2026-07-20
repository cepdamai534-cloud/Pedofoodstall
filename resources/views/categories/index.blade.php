@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-[#064E3B]">Kategori Makanan</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola dan atur hierarki menu warung Anda</p>
    </div>
    <a href="{{ route('categories.create') }}" class="bg-[#064E3B] hover:opacity-90 text-white px-4 py-2.5 rounded-xl shadow-sm font-semibold text-sm flex items-center gap-2 transition">
        <span class="material-symbols-outlined text-sm">add</span>
        Tambah Kategori
    </a>
</div>

@if(session('success'))
<div class="mb-6 bg-emerald-100 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @forelse($categories as $category)
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between min-h-[180px]">
        <div>
            <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-800 mb-4">
                <span class="material-symbols-outlined">restaurant_menu</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800">{{ $category->name }}</h3>
            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $category->description ?: 'Belum ada deskripsi kategori.' }}</p>
        </div>
        <div class="flex justify-between items-center gap-3 mt-6 border-t border-slate-100 pt-4">
            <span class="text-xs font-semibold text-slate-600">{{ $category->products_count }} Item</span>
            <div class="flex items-center gap-2">
                <a href="{{ route('categories.edit', $category) }}" class="text-slate-500 hover:text-slate-800">
                    <span class="material-symbols-outlined text-lg">edit</span>
                </a>
                <form action="{{ route('categories.destroy', $category) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus kategori ini? Produk di kategori ini juga akan terhapus.')" class="text-red-500 hover:text-red-700">
                        <span class="material-symbols-outlined text-lg">delete</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm min-h-[180px] flex items-center justify-center text-sm text-slate-400">
        Belum ada kategori.
    </div>
    @endforelse

    <a href="{{ route('categories.create') }}" class="bg-transparent rounded-2xl p-6 border-2 border-dashed border-slate-300 hover:border-[#064E3B] flex flex-col items-center justify-center min-h-[180px] cursor-pointer group transition">
        <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-800 group-hover:scale-110 transition mb-3">
            <span class="material-symbols-outlined">add</span>
        </div>
        <h3 class="text-base font-bold text-[#064E3B]">Kategori Baru</h3>
        <p class="text-xs text-slate-500 mt-1 text-center">Perluas katalog menu Anda</p>
    </a>

</div>

<div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
    <div class="mb-6">
        <h2 class="text-lg font-bold text-[#064E3B]">Performa Kategori</h2>
        <p class="text-xs text-slate-500">Distribusi penjualan berdasarkan kategori bulan ini</p>
    </div>

    <div class="space-y-5">
        @forelse($categories as $category)
        @php
            $percentage = $categories->sum('products_count') > 0
                ? round(($category->products_count / $categories->sum('products_count')) * 100)
                : 0;

            // Membedakan warna progress bar secara dinamis sesuai rumpun warna hijau
            $barColor = (strtolower($category->name) === 'makanan') ? 'bg-[#064E3B]' : 'bg-[#10b981]';
        @endphp
        <div>
            <div class="flex justify-between text-xs font-bold text-slate-700 mb-1.5">
                <span>{{ $category->name }}</span>
                <span>{{ $percentage }}%</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                <div class="{{ $barColor }} h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
            </div>
        </div>
        @empty
        <p class="text-sm text-slate-400">Belum ada data performa kategori.</p>
        @endforelse
    </div>
</div>

@endsection