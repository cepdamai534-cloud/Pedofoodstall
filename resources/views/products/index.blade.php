@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-[#012d1d]">Manajemen Produk</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola inventaris stok dan item menu warung Anda.</p>
    </div>

    <a href="{{ route('products.create') }}"
       class="bg-[#012d1d] hover:bg-emerald-950 text-white px-4 py-2.5 rounded-xl shadow-sm font-bold text-xs flex items-center gap-2 uppercase tracking-wider transition">
        <span class="material-symbols-outlined text-sm font-bold">add</span>
        Tambah Produk Baru
    </a>
</div>

@if(session('success'))
<div class="mb-6 bg-emerald-100 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm min-h-[120px] flex flex-col justify-between">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Produk</p>
        <h2 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalProducts }}</h2>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm min-h-[120px] flex flex-col justify-between">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Stok Menipis</p>
        <h2 class="text-3xl font-bold text-red-600 mt-2">{{ $lowStockProducts }}</h2>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm min-h-[120px] flex flex-col justify-between">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori</p>
        <h2 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalCategories }}</h2>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm min-h-[120px] flex flex-col justify-between">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Status Menu</p>
        <div class="mt-2">
            <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                • Aktif
            </span>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
    
    <div class="p-6 border-b border-slate-100 flex justify-between items-center">
        <h2 class="font-bold text-base text-slate-800">Semua Produk</h2>
        <div class="flex items-center gap-4 text-slate-500">
            <span class="material-symbols-outlined cursor-pointer hover:text-slate-800 transition">filter_list</span>
            <span class="material-symbols-outlined cursor-pointer hover:text-slate-800 transition">sort</span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50 text-left text-xs font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100">
                    <th class="px-6 py-4">Produk</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                @forelse($products as $product)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-12 h-12 object-cover rounded-xl shadow-inner border border-slate-100">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400">
                                    <span class="material-symbols-outlined">image</span>
                                </div>
                            @endif
                            <div>
                                <div class="font-bold text-slate-800 text-sm">{{ $product->name }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">ID: PRD-{{ str_pad($product->id, 3, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-4 font-bold text-slate-800">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>

                    <td class="px-6 py-4">
                        <span class="bg-emerald-50 text-emerald-700 text-xs font-medium px-3 py-1 rounded-full border border-emerald-100">
                            {{ $product->category->name ?? 'Tanpa Kategori' }}
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        @if($product->stock > 20)
                            <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Tersedia</span>
                        @elseif($product->stock > 0)
                            <span class="bg-red-50 text-red-600 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Stok Menipis</span>
                        @else
                            <span class="bg-slate-200 text-slate-600 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Habis</span>
                        @endif
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex justify-end items-center gap-4">
                            <a href="{{ route('products.edit', $product->id) }}" class="text-slate-500 hover:text-slate-800 transition">
                                <span class="material-symbols-outlined text-xl">edit</span>
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus produk ini?')" class="text-red-500 hover:text-red-700 transition flex items-center">
                                    <span class="material-symbols-outlined text-xl">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-slate-400 text-sm">
                        Belum ada produk terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-between items-center text-xs text-slate-500 font-medium">
        <div>Menampilkan {{ count($products) }} produk</div>
        <div class="flex items-center gap-1">
            <button class="w-7 h-7 flex items-center justify-center rounded border border-slate-200 bg-white hover:bg-slate-50 text-slate-400 disabled:opacity-50"><span class="material-symbols-outlined text-sm">chevron_left</span></button>
            <button class="w-7 h-7 flex items-center justify-center rounded bg-[#012d1d] text-white font-bold">1</button>
            <button class="w-7 h-7 flex items-center justify-center rounded border border-slate-200 bg-white hover:bg-slate-50 text-slate-600">2</button>
            <button class="w-7 h-7 flex items-center justify-center rounded border border-slate-200 bg-white hover:bg-slate-50 text-slate-600">3</button>
            <button class="w-7 h-7 flex items-center justify-center rounded border border-slate-200 bg-white hover:bg-slate-50 text-slate-400"><span class="material-symbols-outlined text-sm">chevron_right</span></button>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
        <h3 class="text-base font-bold text-slate-800 mb-6">Tindakan Cepat</h3>
        <div class="grid grid-cols-4 gap-4 text-center">
            <div class="flex flex-col items-center cursor-pointer group">
                <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center group-hover:bg-emerald-100 transition mb-2">
                    <span class="material-symbols-outlined text-xl">print</span>
                </div>
                <span class="text-xs font-semibold text-slate-600">Cetak Label</span>
            </div>
            <div class="flex flex-col items-center cursor-pointer group">
                <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center group-hover:bg-emerald-100 transition mb-2">
                    <span class="material-symbols-outlined text-xl">file_upload</span>
                </div>
                <span class="text-xs font-semibold text-slate-600">Impor CSV</span>
            </div>
            <div class="flex flex-col items-center cursor-pointer group">
                <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center group-hover:bg-emerald-100 transition mb-2">
                    <span class="material-symbols-outlined text-xl">download</span>
                </div>
                <span class="text-xs font-semibold text-slate-600">Ekspor PDF</span>
            </div>
            <div class="flex flex-col items-center cursor-pointer group">
                <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center group-hover:bg-emerald-100 transition mb-2">
                    <span class="material-symbols-outlined text-xl">history</span>
                </div>
                <span class="text-xs font-semibold text-slate-600">Log Riwayat</span>
            </div>
        </div>
    </div>

    <div class="bg-[#012d1d] rounded-2xl p-6 shadow-sm flex flex-col justify-between text-white">
        <div>
            <h3 class="text-base font-bold">Performa Warung</h3>
            <p class="text-xs text-emerald-200/80 mt-2 font-normal leading-relaxed">Kategori penjualan terlaris Anda minggu ini adalah Makanan Siap Saji.</p>
        </div>
        <div class="mt-6">
            <div class="flex justify-between text-xs font-medium text-emerald-200 mb-2">
                <span>Target Bulanan</span>
                <span class="font-bold text-white">82%</span>
            </div>
            <div class="w-full bg-emerald-950 rounded-full h-2">
                <div class="bg-white h-2 rounded-full" style="width: 82%"></div>
            </div>
        </div>
    </div>
</div>

@endsection
