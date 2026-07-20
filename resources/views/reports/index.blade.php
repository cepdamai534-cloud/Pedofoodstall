@extends('layouts.app')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-[#064E3B]">Laporan</h1>
    <p class="text-sm text-slate-500 mt-1">Ringkasan transaksi dan performa penjualan.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <p class="text-xs font-semibold text-slate-400 tracking-wider uppercase">Total Pendapatan</p>
        <h2 class="text-2xl font-bold mt-2 text-slate-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
        <p class="text-xs text-emerald-600 mt-3 font-medium">Dari pembayaran lunas</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <p class="text-xs font-semibold text-slate-400 tracking-wider uppercase">Total Pesanan</p>
        <h2 class="text-2xl font-bold mt-2 text-slate-800">{{ $totalOrders }}</h2>
        <p class="text-xs text-slate-400 mt-3">Semua status pesanan</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <p class="text-xs font-semibold text-slate-400 tracking-wider uppercase">Rata-rata Nota</p>
        <h2 class="text-2xl font-bold mt-2 text-slate-800">Rp {{ number_format($averageOrder, 0, ',', '.') }}</h2>
        <p class="text-xs text-slate-400 mt-3">Berdasarkan total order</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <p class="text-xs font-semibold text-slate-400 tracking-wider uppercase">Produk dan Kategori</p>
        <h2 class="text-2xl font-bold mt-2 text-slate-800">{{ $totalProducts }} / {{ $totalCategories }}</h2>
        <p class="text-xs text-slate-400 mt-3">Produk / kategori aktif</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 flex justify-between items-center border-b border-slate-50">
            <h3 class="text-base font-bold text-slate-800">Transaksi Terbaru</h3>
            <a href="{{ route('payments.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900">Lihat Payment</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-bold tracking-wider text-slate-400 uppercase border-b border-slate-100">
                        <th class="py-3 px-5">ID Transaksi</th>
                        <th class="py-3 px-5">Menu Pesanan</th>
                        <th class="py-3 px-5">Waktu</th>
                        <th class="py-3 px-5">Total</th>
                        <th class="py-3 px-5">Status</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 divide-y divide-slate-100">
                    @forelse($recentPayments as $payment)
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-5 font-bold text-slate-800">#TRX-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 px-5 text-slate-500">
                            {{ $payment->order?->details?->map(fn ($detail) => $detail->quantity . 'x ' . ($detail->product->name ?? 'Produk dihapus'))->join(', ') ?: '-' }}
                        </td>
                        <td class="py-4 px-5 text-slate-400">{{ $payment->created_at->format('d M Y H:i') }}</td>
                        <td class="py-4 px-5 font-bold text-slate-800">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="py-4 px-5">
                            <span class="px-2 py-0.5 {{ $payment->status === 'Lunas' ? 'bg-green-50 text-green-600' : 'bg-amber-50 text-amber-600' }} rounded-full font-bold text-[10px]">
                                {{ strtoupper($payment->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-10 px-5 text-center text-slate-400">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 bg-white border-t border-slate-50 text-xs text-slate-400">
            Menampilkan {{ count($recentPayments) }} transaksi terbaru
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <h3 class="text-base font-bold text-slate-800 mb-5">Kategori Teratas</h3>
        <div class="space-y-4">
            @forelse($topCategories as $category)
                @php
                    $topTotal = max(1, $topCategories->sum('total'));
                    $percentage = round(($category->total / $topTotal) * 100);
                    
                    // Otomatis membedakan warna grafik berdasarkan nama kategori
                    $barColor = (strtolower($category->name) === 'makanan') ? 'bg-[#064E3B]' : 'bg-[#10b981]';
                @endphp
                <div>
                    <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1.5">
                        <span>{{ $category->name }}</span>
                        <span>{{ $percentage }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                        <!-- Class warna dinamis disematkan di sini -->
                        <div class="{{ $barColor }} h-full rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada data penjualan kategori.</p>
            @endforelse
        </div>
    </div>
</div>

<button onclick="window.print()" class="fixed bottom-6 right-6 z-50 flex items-center gap-2 bg-[#064E3B] hover:opacity-90 text-white font-bold py-3 px-5 rounded-2xl shadow-xl text-sm transition-all">
    <span class="material-symbols-outlined text-base">print</span>
    Cetak Ringkasan
</button>

@endsection