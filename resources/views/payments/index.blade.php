@extends('layouts.app')

@section('content')

<!-- Header Halaman (Payment Management) -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-[#012d1d]">Manajemen Pembayaran</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola pembayaran pesanan pelanggan.</p>
    </div>
</div>

@if(session('success'))
<div class="mb-6 bg-emerald-100 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
    {{ session('success') }}
</div>
@endif

<!-- Grid Statistik Ringkasan Atas -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Pembayaran Hari Ini -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex justify-between items-start">
        <div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pembayaran Hari Ini</p>
            <h2 class="text-2xl font-black text-slate-800 mt-2">Rp {{ number_format($todayPayments, 0, ',', '.') }}</h2>
            <p class="text-[10px] text-emerald-600 font-medium mt-1 flex items-center gap-1">
                <span class="material-symbols-outlined text-[12px]">trending_up</span> +12% dari kemarin
            </p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">payments</span>
        </div>
    </div>

    <!-- Total Pendapatan Hari Ini -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex justify-between items-start">
        <div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pendapatan Hari Ini</p>
            <h2 class="text-2xl font-black text-slate-800 mt-2">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h2>
            <p class="text-[10px] text-emerald-600 font-medium mt-1 flex items-center gap-1">
                <span class="material-symbols-outlined text-[12px]">check_circle</span> Sesuai target
            </p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">paid</span>
        </div>
    </div>

    <!-- Pesanan Belum Dibayar -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex justify-between items-start">
        <div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pesanan Belum Dibayar</p>
            <h2 class="text-2xl font-black text-red-600 mt-2">{{ $unpaidOrders }} Pesanan</h2>
            <p class="text-[10px] text-red-500 font-medium mt-1 flex items-center gap-1">
                <span class="material-symbols-outlined text-[12px]">warning</span> Perlu ditindaklanjuti
            </p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">assignment_late</span>
        </div>
    </div>
</div>

<!-- Bilah Filter & Pencarian -->
<form method="GET" action="{{ route('payments.index') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-6 flex flex-col lg:flex-row justify-between items-center gap-4">
    <div class="relative w-full lg:w-72">
        <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-lg">search</span>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari ID atau pelanggan..." class="w-full border border-slate-200 rounded-xl pl-9 pr-4 py-2 text-xs focus:outline-none focus:border-emerald-700">
    </div>
    
    <div class="flex flex-wrap items-center gap-4 w-full lg:w-auto justify-end">
        <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
            <span>Status:</span>
            <select name="status" class="border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-700 focus:outline-none">
                <option @selected(request('status') === 'Semua')>Semua</option>
                <option value="Lunas" @selected(request('status') === 'Lunas')>Lunas</option>
                <option value="Belum Bayar" @selected(request('status') === 'Belum Bayar')>Belum Bayar</option>
            </select>
        </div>

        <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
            <span>Metode:</span>
            <select name="method" class="border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-700 focus:outline-none">
                <option @selected(request('method') === 'Semua')>Semua</option>
                <option value="QRIS" @selected(request('method') === 'QRIS')>QRIS</option>
                <option value="Tunai" @selected(request('method') === 'Tunai')>Tunai</option>
            </select>
        </div>

        <button type="submit" class="bg-[#012d1d] text-white px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-950 transition">
            <span class="material-symbols-outlined text-sm">filter_alt</span> Terapkan Filter
        </button>
    </div>
</form>

<!-- Container Tabel Utama -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                    <th class="px-6 py-4">ID Pesanan</th>
                    <th class="px-6 py-4">Nama Pelanggan</th>
                    <th class="px-6 py-4">Total Harga</th>
                    <th class="px-6 py-4">Metode</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-xs text-slate-700 divide-y divide-slate-100">
                @forelse($payments as $payment)
                <tr class="hover:bg-slate-50/50 transition">
                    <!-- ID Pesanan -->
                    <td class="px-6 py-5 font-bold text-slate-800">
                        #ORD-2024-{{ str_pad($payment->order_id, 3, '0', STR_PAD_LEFT) }}
                    </td>

                    <!-- Nama Pelanggan -->
                    <td class="px-6 py-5 font-medium text-slate-600">
                        {{ $payment->order->customer_name ?? 'Pelanggan Umum' }}
                    </td>

                    <!-- Total Harga / Amount Paid -->
                    <td class="px-6 py-5 font-bold text-slate-800">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </td>

                    <!-- Metode Pembayaran dengan Ikon Mini -->
                    <td class="px-6 py-5 font-medium text-slate-600">
                        <div class="flex items-center gap-1.5">
                            @if(strtolower($payment->method) == 'qris')
                                <span class="material-symbols-outlined text-sm text-slate-400">qr_code_2</span>
                                <span>QRIS</span>
                            @else
                                <span class="material-symbols-outlined text-sm text-slate-400">payments</span>
                                <span>Tunai</span>
                            @endif
                        </div>
                    </td>

                    <!-- Status Badge (Lunas / Belum Bayar) -->
                    <td class="px-6 py-5">
                        @if($payment->status == 'Lunas')
                            <span class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2.5 py-0.5 rounded border border-emerald-100 uppercase tracking-wide">
                                Lunas
                            </span>
                        @else
                            <span class="bg-red-50 text-red-500 text-[10px] font-bold px-2.5 py-0.5 rounded border border-red-100 uppercase tracking-wide">
                                Belum Bayar
                            </span>
                        @endif
                    </td>

                    <!-- Tanggal Transaksi -->
                    <td class="px-6 py-5 text-slate-400 font-medium">
                        {{ $payment->created_at ? $payment->created_at->format('d M Y') : '-' }}
                    </td>

                    <!-- Tombol Aksi Update Minimalis -->
                    <td class="px-6 py-5 text-right">
                        <form action="{{ route('payments.update', $payment) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="{{ $payment->status === 'Lunas' ? 'Belum Bayar' : 'Lunas' }}">
                            <button type="submit" class="border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-[11px] px-3 py-1 rounded-lg shadow-sm transition">
                                {{ $payment->status === 'Lunas' ? 'Belum Bayar' : 'Lunas' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-12 text-slate-400 font-medium">
                        Belum ada data pembayaran terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer Pagination Bar Mini -->
    <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-between items-center text-[11px] text-slate-400 font-medium">
        <div>Menampilkan {{ count($payments) }} pembayaran</div>
        <div class="flex items-center gap-1">
            <button class="w-6 h-6 flex items-center justify-center rounded border border-slate-200 bg-white text-slate-400 hover:bg-slate-50"><span class="material-symbols-outlined text-sm">chevron_left</span></button>
            <button class="w-6 h-6 flex items-center justify-center rounded border border-slate-200 bg-white text-slate-400 hover:bg-slate-50"><span class="material-symbols-outlined text-sm">chevron_right</span></button>
        </div>
    </div>
</div>

@endsection
