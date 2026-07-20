@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-[#012d1d]">Dashboard Overview</h1>
        <p class="text-sm text-slate-500 mt-1">Selamat datang kembali. Berikut ringkasan aktivitas hari ini.</p>
    </div>

    <a href="{{ route('orders.create') }}" class="bg-[#012d1d] hover:bg-emerald-950 text-white px-4 py-2.5 rounded-xl shadow-sm font-semibold text-sm flex items-center gap-2 transition">
        <span class="material-symbols-outlined text-sm">add</span>
        Pesanan Baru
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between min-h-[140px]">
        <div class="flex justify-between">
            <div>
                <p class="text-xs text-slate-500 font-medium">Total Pesanan</p>
                <h2 class="text-2xl font-bold text-slate-800 mt-2">{{ $totalOrders }}</h2>
            </div>
            <div class="bg-emerald-100 p-2.5 rounded-xl h-fit text-emerald-800 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">shopping_bag</span>
            </div>
        </div>
        <div class="mt-4 border-t border-slate-100 pt-3">
            <p class="text-emerald-700 text-xs font-semibold flex items-center gap-1">
                ↑ 12% <span class="text-slate-500 font-normal">dari minggu lalu</span>
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between min-h-[140px]">
        <div class="flex justify-between">
            <div>
                <p class="text-xs text-slate-500 font-medium">Pendapatan</p>
                <h2 class="text-2xl font-bold text-slate-800 mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
            </div>
            <div class="bg-blue-100 p-2.5 rounded-xl h-fit text-blue-800 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">wallet</span>
            </div>
        </div>
        <div class="mt-4 border-t border-slate-100 pt-3">
            <p class="text-emerald-700 text-xs font-semibold flex items-center gap-1">
                ↑ 8% <span class="text-slate-500 font-normal">dari minggu lalu</span>
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between min-h-[140px]">
        <div class="flex justify-between">
            <div>
                <p class="text-xs text-slate-500 font-medium">Total Produk</p>
                <h2 class="text-2xl font-bold text-slate-800 mt-2">{{ $totalProducts }}</h2>
            </div>
            <div class="bg-orange-100 p-2.5 rounded-xl h-fit text-orange-800 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">package</span>
            </div>
        </div>
        <div class="mt-4 border-t border-slate-100 pt-3">
            <p class="text-emerald-700 text-xs font-semibold">Produk aktif</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between min-h-[140px]">
        <div class="flex justify-between">
            <div>
                <p class="text-xs text-slate-500 font-medium">Total Kategori</p>
                <h2 class="text-2xl font-bold text-slate-800 mt-2">{{ $totalCategories }}</h2>
            </div>
            <div class="bg-purple-100 p-2.5 rounded-xl h-fit text-purple-800 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">folder_open</span>
            </div>
        </div>
        <div class="mt-4 border-t border-slate-100 pt-3">
            <p class="text-emerald-700 text-xs font-semibold">Kategori tersedia</p>
        </div>
    </div>

</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-[#012d1d]">Pesanan Terbaru</h2>
            <a href="{{ route('orders.index') }}" class="text-emerald-800 hover:text-emerald-950 text-xs font-bold transition">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-500 text-xs font-bold">
                        <th class="text-left py-3">ID</th>
                        <th class="text-left py-3">Pelanggan</th>
                        <th class="text-left py-3">Total</th>
                        <th class="text-left py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700">
                    @forelse($recentOrders as $order)
                    <tr class="border-b border-slate-100 last:border-0">
                        <td class="py-4 font-medium">#ORD{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td class="font-medium">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="{{ $order->status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : ($order->status === 'Diproses' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-700') }} text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                {{ $order->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-400 text-sm">Belum ada pesanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-[#012d1d]">Status Stok</h2>
            <p class="text-xs text-slate-500 mt-0.5">Ringkasan ketersediaan bahan baku</p>
        </div>

        <div class="space-y-5">
            @forelse($lowStockProducts as $product)
            @php
                $percentage = min(100, $product->stock * 5);
                $barColor = $product->stock <= 5 ? 'bg-red-500' : ($product->stock <= 20 ? 'bg-yellow-500' : 'bg-emerald-600');
                $textColor = $product->stock <= 5 ? 'text-red-600' : ($product->stock <= 20 ? 'text-yellow-600' : 'text-emerald-700');
            @endphp
            <div>
                <div class="flex justify-between text-xs font-bold text-slate-700 mb-1.5">
                    <span>{{ $product->name }}</span>
                    <span class="{{ $textColor }}">{{ $product->stock }} stok</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2.5">
                    <div class="{{ $barColor }} h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                </div>
            </div>
            @empty
            <p class="text-sm text-slate-400">Belum ada produk untuk ditampilkan.</p>
            @endforelse
        </div>
    </div>

</div>

@endsection
