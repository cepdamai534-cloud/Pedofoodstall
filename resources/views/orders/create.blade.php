@extends('layouts.app')

@section('content')

@php
    $productPayload = $products->map(fn ($product) => [
        'id' => $product->id,
        'name' => $product->name,
        'price' => $product->price,
        'stock' => $product->stock,
    ])->values();
@endphp

<div class="mb-6">
    <h1 class="text-sm font-bold text-[#012d1d] uppercase tracking-wider">Pesanan Manual Baru</h1>
    <p class="text-xs text-slate-500 mt-1">Input pesanan yang ringkas untuk WhatsApp dan pesanan langsung.</p>
</div>

@if($errors->any())
    <div class="mb-6 bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl text-sm">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('orders.store') }}" id="orderForm">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center gap-2 mb-4 text-slate-800 font-bold text-sm">
                    <span class="material-symbols-outlined text-lg">person</span>
                    <h2>Detail Pelanggan</h2>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Pelanggan</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-700" placeholder="Contoh: Budi Santoso">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nomor WhatsApp</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-700" placeholder="+62 812 3456 7890">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Metode Pembayaran</label>
                            <select name="method" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-emerald-700">
                                <option value="Tunai">Tunai</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status Bayar</label>
                            <select name="payment_status" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-emerald-700">
                                <option value="Belum Bayar">Belum Bayar</option>
                                <option value="Lunas">Lunas</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center gap-2 text-slate-800 font-bold text-sm">
                        <span class="material-symbols-outlined text-lg">restaurant_menu</span>
                        <h2>Daftar Item</h2>
                    </div>
                    <button type="button" id="addItem" class="text-emerald-700 hover:text-emerald-900 text-xs font-bold flex items-center gap-1 transition">
                        <span class="material-symbols-outlined text-sm font-bold">add</span> Tambah Item Lain
                    </button>
                </div>

                @if($products->isEmpty())
                    <div class="bg-amber-50 border border-amber-100 text-amber-700 rounded-xl px-4 py-3 text-sm">
                        Belum ada produk. Tambahkan produk terlebih dahulu sebelum membuat pesanan.
                    </div>
                @endif

                <div class="space-y-4" id="itemsContainer"></div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-emerald-50 text-[#012d1d] rounded-xl px-4 py-3 border border-emerald-100 flex items-center justify-between text-xs font-semibold">
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">tag</span>
                    Pesanan Baru
                </span>
                <span class="bg-emerald-200/60 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide">Sesi Aktif</span>
            </div>

            <div class="bg-[#012d1d] rounded-2xl shadow-md p-6 text-white flex flex-col justify-between min-h-[360px]">
                <div>
                    <div class="flex items-center gap-2 mb-6 border-b border-emerald-900 pb-4">
                        <span class="material-symbols-outlined text-lg text-emerald-300">shopping_cart</span>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-100">Ringkasan Pesanan</h3>
                    </div>

                    <div class="space-y-4 text-xs font-medium">
                        <div class="flex justify-between text-emerald-200/90">
                            <span>Subtotal Item</span>
                            <span class="font-bold text-white" id="summarySubtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-emerald-200/90">
                            <span>Jumlah Item</span>
                            <span class="font-bold text-white" id="summaryQty">0</span>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-dashed border-emerald-800">
                    <div class="flex justify-between items-baseline mb-6">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300 block">Total Biaya</span>
                            <span class="text-[10px] text-emerald-400 font-normal block mt-0.5">Dihitung dari harga produk</span>
                        </div>
                        <span class="text-xl font-black text-white" id="summaryTotal">Rp 0</span>
                    </div>

                    <div class="space-y-3">
                        <button type="submit" @disabled($products->isEmpty()) class="w-full bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 disabled:opacity-50 text-white font-bold text-xs py-3 rounded-xl flex items-center justify-center gap-2 transition uppercase tracking-wider">
                            Simpan Pesanan <span class="material-symbols-outlined text-sm font-bold">chevron_right</span>
                        </button>
                        <button type="button" onclick="window.print()" class="w-full bg-emerald-950/40 hover:bg-emerald-950/80 text-emerald-300 font-bold text-xs py-3 rounded-xl flex items-center justify-center gap-2 border border-emerald-900/60 transition uppercase tracking-wider">
                            <span class="material-symbols-outlined text-sm">print</span> Cetak Struk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<template id="itemTemplate">
    <div class="order-item bg-slate-50 border border-slate-100 rounded-xl p-4 grid grid-cols-1 md:grid-cols-[1fr_120px_160px_32px] gap-4 items-end">
        <div>
            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Produk</label>
            <select data-field="product_id" class="product-select w-full border border-slate-200 bg-white rounded-xl px-3 py-2 text-xs font-medium text-slate-700"></select>
            <p class="stock-info text-[10px] text-slate-400 mt-1"></p>
        </div>
        <div>
            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Jumlah</label>
            <div class="flex items-center border border-slate-200 rounded-xl bg-white overflow-hidden h-9">
                <button type="button" class="qty-minus px-2 text-slate-500 hover:bg-slate-100 h-full font-bold text-sm">-</button>
                <input type="number" data-field="quantity" min="1" value="1" class="qty-input w-full text-center text-xs font-bold text-slate-800 focus:outline-none">
                <button type="button" class="qty-plus px-2 text-slate-500 hover:bg-slate-100 h-full font-bold text-sm">+</button>
            </div>
        </div>
        <div>
            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Subtotal</label>
            <div class="item-subtotal bg-slate-200/60 rounded-xl px-3 py-2 text-xs font-bold text-slate-700 text-right h-9 flex items-center justify-end">Rp 0</div>
        </div>
        <button type="button" class="remove-item text-red-500 hover:text-red-700 p-1 mb-1">
            <span class="material-symbols-outlined text-lg">delete</span>
        </button>
    </div>
</template>

<script>
    const products = @json($productPayload);
    const container = document.getElementById('itemsContainer');
    const template = document.getElementById('itemTemplate');
    let itemIndex = 0;

    const rupiah = (value) => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(value);

    function addItem() {
        if (products.length === 0) return;

        const node = template.content.firstElementChild.cloneNode(true);
        const select = node.querySelector('.product-select');
        const qty = node.querySelector('.qty-input');

        select.name = `items[${itemIndex}][product_id]`;
        qty.name = `items[${itemIndex}][quantity]`;
        itemIndex++;

        products.forEach((product) => {
            const option = document.createElement('option');
            option.value = product.id;
            option.textContent = `${product.name} - ${rupiah(product.price)} (stok ${product.stock})`;
            option.disabled = product.stock <= 0;
            select.appendChild(option);
        });

        node.querySelector('.qty-minus').addEventListener('click', () => {
            qty.value = Math.max(1, Number(qty.value || 1) - 1);
            updateTotals();
        });
        node.querySelector('.qty-plus').addEventListener('click', () => {
            qty.value = Number(qty.value || 1) + 1;
            updateTotals();
        });
        node.querySelector('.remove-item').addEventListener('click', () => {
            node.remove();
            if (container.children.length === 0) addItem();
            updateTotals();
        });
        select.addEventListener('change', updateTotals);
        qty.addEventListener('input', updateTotals);

        container.appendChild(node);
        updateTotals();
    }

    function selectedProduct(select) {
        return products.find((product) => String(product.id) === select.value);
    }

    function updateTotals() {
        let total = 0;
        let qtyTotal = 0;

        container.querySelectorAll('.order-item').forEach((item) => {
            const product = selectedProduct(item.querySelector('.product-select'));
            const qtyInput = item.querySelector('.qty-input');
            const quantity = Math.max(1, Number(qtyInput.value || 1));

            qtyInput.value = quantity;
            item.querySelector('.stock-info').textContent = product ? `Stok tersedia: ${product.stock}` : '';

            const subtotal = product ? product.price * quantity : 0;
            total += subtotal;
            qtyTotal += quantity;
            item.querySelector('.item-subtotal').textContent = rupiah(subtotal);
        });

        document.getElementById('summarySubtotal').textContent = rupiah(total);
        document.getElementById('summaryTotal').textContent = rupiah(total);
        document.getElementById('summaryQty').textContent = qtyTotal;
    }

    document.getElementById('addItem').addEventListener('click', addItem);
    addItem();
</script>

@endsection
