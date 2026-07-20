@extends('layouts.app')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-bold text-emerald-900">
        Dashboard
    </h1>

    <p class="text-slate-500 mt-2">
        Selamat datang di Pedo Food Stall Management System
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h3 class="text-slate-500 text-sm">
            Total Category
        </h3>

        <p class="text-3xl font-bold text-emerald-900 mt-2">
            {{ \App\Models\Category::count() }}
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h3 class="text-slate-500 text-sm">
            Total Product
        </h3>

        <p class="text-3xl font-bold text-emerald-900 mt-2">
            {{ \App\Models\Product::count() }}
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h3 class="text-slate-500 text-sm">
            Total Order
        </h3>

        <p class="text-3xl font-bold text-emerald-900 mt-2">
            {{ \App\Models\Order::count() }}
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h3 class="text-slate-500 text-sm">
            Total Payment
        </h3>

        <p class="text-3xl font-bold text-emerald-900 mt-2">
            {{ \App\Models\Payment::count() }}
        </p>
    </div>

</div>

@endsection