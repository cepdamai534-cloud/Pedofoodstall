@extends('layouts.app')

@section('content')

<!-- Header Halaman dengan Input Pencarian -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-[#012d1d]">Daftar Pesanan</h1>
        <p class="text-sm text-slate-500 mt-1">Daftar seluruh pesanan pelanggan.</p>
    </div>
    <div class="relative w-full md:w-72">
        <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-xl">search</span>
        <input type="text" id="orderSearch" placeholder="Cari pesanan..." class="w-full bg-slate-100 rounded-full pl-10 pr-4 py-2 text-sm border-none focus:outline-none focus:ring-2 focus:ring-emerald-700/20">
    </div>
</div>

@if(session('success'))
<div class="mb-6 bg-emerald-100 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
    {{ session('success') }}
</div>
@endif

<!-- Grid Statistik Ringkasan Atas -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <!-- Total Pesanan -->
    <div class="bg-white rounded-xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl">description</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pesanan</p>
            <h2 class="text-2xl font-black text-slate-800 mt-0.5">{{ $totalOrders }}</h2>
        </div>
    </div>

    <!-- Diproses -->
    <div class="bg-white rounded-xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl">pending_actions</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Diproses</p>
            <h2 class="text-2xl font-black text-slate-800 mt-0.5">{{ $processingOrders }}</h2>
        </div>
    </div>

    <!-- Selesai -->
    <div class="bg-white rounded-xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl">check_circle</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Selesai</p>
            <h2 class="text-2xl font-black text-slate-800 mt-0.5">{{ $completedOrders }}</h2>
        </div>
    </div>

    <!-- Dibatalkan -->
    <div class="bg-white rounded-xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl">cancel</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Dibatalkan</p>
            <h2 class="text-2xl font-black text-slate-800 mt-0.5">{{ $cancelledOrders }}</h2>
        </div>
    </div>
</div>

<!-- Container Utama Tabel Pesanan Aktif -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
    <!-- Toolbar Tabel -->
    <div class="p-6 flex justify-between items-center">
        <h2 class="font-bold text-base text-slate-800">Pesanan Aktif</h2>
        <button class="bg-[#012d1d] text-white px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2 tracking-wide hover:bg-emerald-950 transition">
            <span class="material-symbols-outlined text-sm">filter_list</span> Filter Pesanan
        </button>
    </div>

    <!-- Tabel Responsif -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                    <th class="px-6 py-4">ID Pesanan</th>
                    <th class="px-6 py-4">Pelanggan</th>
                    <th class="px-6 py-4">Menu yang Dipesan</th>
                    <th class="px-6 py-4">Total Harga</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                @forelse($orders as $order)
                <tr class="order-row hover:bg-slate-50/50 transition">
                    <!-- ID Pesanan & Tanggal -->
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800">#ORD-2024-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $order->created_at->format('d M Y') }}</div>
                    </td>

                    <!-- Detail Pelanggan (Avatar + Nama & Telepon) -->
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center uppercase tracking-wider">
                                {{ substr($order->customer_name ?? 'P', 0, 2) }}
                            </div>
                            <div>
                                <div class="font-bold text-slate-800 text-xs">{{ $order->customer_name }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $order->phone }}</div>
                            </div>
                        </div>
                    </td>

                    <!-- Produk Dipesan (Placeholder Detail Sesuai Gambar) -->
                    <td class="px-6 py-4">
                        <div class="text-xs font-medium text-slate-700">
                            {{ $order->details->map(fn ($detail) => $detail->quantity . 'x ' . ($detail->product->name ?? 'Produk dihapus'))->join(', ') }}
                        </div>
                        <div class="text-[10px] text-slate-400 mt-0.5">
                            Pembayaran: {{ $order->payment->status ?? 'Belum Bayar' }}
                        </div>
                    </td>

                    <!-- Total Harga -->
                    <td class="px-6 py-4 font-bold text-slate-800 text-xs">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>

                    <!-- Status Pembayaran / Order -->
                    <td class="px-6 py-4">
                        @if($order->status == 'Selesai')
                            <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Selesai</span>
                        @elseif($order->status == 'Diproses')
                            <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Diproses</span>
                        @else
                            <span class="bg-red-100 text-red-600 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Dibatalkan</span>
                        @endif
                    </td>

                    <!-- Tombol Aksi Kontrol Cepat -->
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end items-center gap-3 text-slate-400">
                            @if($order->status == 'Diproses')
                                <form action="{{ route('orders.update', $order) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="Selesai">
                                    <button type="submit" class="text-emerald-600 hover:text-emerald-800 transition" title="Tandai selesai">
                                        <span class="material-symbols-outlined text-xl">check_circle</span>
                                    </button>
                                </form>
                                <form action="{{ route('orders.update', $order) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="Dibatalkan">
                                    <button type="submit" onclick="return confirm('Batalkan pesanan ini?')" class="text-red-500 hover:text-red-700 transition" title="Batalkan">
                                        <span class="material-symbols-outlined text-xl">cancel</span>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus pesanan ini?')" class="hover:text-red-600 transition" title="Hapus">
                                        <span class="material-symbols-outlined text-xl">delete</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12 text-slate-400 text-sm font-medium">
                        Belum ada data pesanan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer Mini -->
    <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-between items-center text-[11px] text-slate-400 font-medium">
        <div>Menampilkan {{ count($orders) }} pesanan</div>
        <div class="flex items-center gap-1">
            <button class="w-6 h-6 flex items-center justify-center rounded border border-slate-200 bg-white text-slate-400"><span class="material-symbols-outlined text-sm">chevron_left</span></button>
            <button class="w-6 h-6 flex items-center justify-center rounded border border-slate-200 bg-white text-slate-400"><span class="material-symbols-outlined text-sm">chevron_right</span></button>
        </div>
    </div>
</div>

<!-- Grid Bawah: Recent Activity & Daily Insight -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <!-- Aktivitas Terbaru -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Aktivitas Terbaru</h3>
            <a href="#" class="text-emerald-700 hover:text-emerald-900 text-xs font-bold">Lihat Log</a>
        </div>
        
        <div class="space-y-4 relative before:absolute before:inset-0 before:right-auto before:left-1 before:w-px before:bg-slate-100 pb-2">
            <!-- Log item 1 -->
            <div class="flex gap-4 relative items-start">
                <div class="w-2 h-2 rounded-full bg-emerald-500 mt-1.5 z-10 shadow-sm"></div>
                <div class="text-xs">
                    <p class="text-slate-600 font-medium">Pesanan <span class="font-bold text-slate-800">#ORD-2024-002</span> ditandai sebagai <span class="text-emerald-700 font-semibold">Selesai</span></p>
                    <p class="text-[10px] text-slate-400 mt-0.5">2 menit yang lalu • oleh Admin</p>
                </div>
            </div>
            <!-- Log item 2 -->
            <div class="flex gap-4 relative items-start">
                <div class="w-2 h-2 rounded-full bg-slate-400 mt-1.5 z-10 shadow-sm"></div>
                <div class="text-xs">
                    <p class="text-slate-600 font-medium">Pesanan Baru diterima dari <span class="font-bold text-slate-800">Linda Marlina</span></p>
                    <p class="text-[10px] text-slate-400 mt-0.5">15 menit yang lalu • via Aplikasi Mobile</p>
                </div>
            </div>
            <!-- Log item 3 -->
            <div class="flex gap-4 relative items-start">
                <div class="w-2 h-2 rounded-full bg-red-500 mt-1.5 z-10 shadow-sm"></div>
                <div class="text-xs">
                    <p class="text-slate-600 font-medium">Pesanan <span class="font-bold text-slate-800">#ORD-2024-003</span> telah <span class="text-red-600 font-semibold">Dibatalkan</span></p>
                    <p class="text-[10px] text-slate-400 mt-0.5">45 menit yang lalu • Permintaan Pelanggan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Wawasan Harian (Daily Insight) -->
    <div class="bg-[#012d1d] rounded-2xl p-6 shadow-sm text-white flex flex-col justify-between min-h-[200px]">
        <div>
            <h3 class="text-xs font-bold text-emerald-300 uppercase tracking-wider">Wawasan Harian</h3>
            <p class="text-xs text-emerald-100/80 mt-2 font-normal leading-relaxed">Volume pesanan Anda 15% lebih tinggi hari ini dibandingkan dengan hari Selasa lalu. Pertimbangkan untuk menyiapkan nasi ekstra!</p>
        </div>
        <div class="mt-4 pt-4 border-t border-emerald-900/60 flex items-end justify-between">
            <div>
                <span class="text-xl font-black text-white">Rp 2.4M</span>
                <span class="text-[9px] text-emerald-400 font-medium block mt-0.5">Proyeksi pendapatan akhir hari</span>
            </div>
            <span class="bg-emerald-900 text-emerald-300 text-[10px] font-bold px-2 py-0.5 rounded-md border border-emerald-800">+12.5%</span>
        </div>
    </div>
</div>

<!-- Tombol Tambah Mengambang (Floating Action Button) -->
<div class="fixed bottom-6 right-6 z-50">
    <a href="{{ route('orders.create') }}" class="w-12 h-12 bg-[#012d1d] hover:bg-emerald-950 text-white rounded-full flex items-center justify-center shadow-lg transition transform hover:scale-105">
        <span class="material-symbols-outlined text-2xl font-bold">add</span>
    </a>
</div>

<script>
    document.getElementById('orderSearch')?.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        document.querySelectorAll('.order-row').forEach((row) => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
</script>

@endsection
