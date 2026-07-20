<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedo Food Stall</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
        }

        .material-symbols-outlined {
            font-variation-settings:
            'FILL' 0,
            'wght' 400,
            'GRAD' 0,
            'opsz' 24;
        }

        /* Indikator Garis Hijau Cerah Aktif di Sidebar */
        .sidebar-active-link {
            position: relative;
            background-color: #f0fdf4; /* bg-emerald-50 */
            color: #064E3B !important; /* Menggunakan warna hijau gelap pilihan Anda */
            font-weight: 700;
        }

        .sidebar-active-link::before {
            content: "";
            position: absolute;
            left: -12px; /* Menempel tepat di batas navigasi */
            top: 0;
            bottom: 0;
            width: 4px;
            background-color: #10b981; /* Garis vertikal tetap hijau cerah */
            border-top-right-radius: 4px;
            border-bottom-right-radius: 4px;
        }
    </style>
</head>

<body class="bg-slate-50 antialiased text-slate-600">

<div class="flex">

<aside class="fixed left-0 top-0 h-screen w-64 bg-slate-50 border-r border-slate-200 flex flex-col z-50">

    <div class="p-6 border-b border-slate-200">
        <h1 class="text-xl font-extrabold text-[#064E3B] tracking-tight">
            Admin Panel
        </h1>
        <p class="text-xs uppercase tracking-wider text-slate-400 font-bold mt-0.5">
            Pedo Food Stall
        </p>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1.5">

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-[14px]
           {{ request()->routeIs('dashboard')
                ? 'sidebar-active-link'
                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium' }}">
            <span class="material-symbols-outlined text-[22px]">dashboard</span>
            Dashboard
        </a>

        <a href="{{ route('categories.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-[14px]
           {{ request()->routeIs('categories.*')
                ? 'sidebar-active-link'
                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium' }}">
            <span class="material-symbols-outlined text-[22px]">category</span>
            Category Page
        </a>

        <a href="{{ route('products.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-[14px]
           {{ request()->routeIs('products.*')
                ? 'sidebar-active-link'
                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium' }}">
            <span class="material-symbols-outlined text-[22px]">fastfood</span>
            Product Page
        </a>

        <a href="{{ route('orders.create') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-[14px]
           {{ request()->routeIs('orders.create')
                ? 'sidebar-active-link'
                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium' }}">
            <span class="material-symbols-outlined text-[22px]">add_shopping_cart</span>
            Order Input
        </a>

        <a href="{{ route('orders.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-[14px]
           {{ request()->routeIs('orders.index')
                ? 'sidebar-active-link'
                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium' }}">
            <span class="material-symbols-outlined text-[22px]">receipt_long</span>
            Order List
        </a>

        <a href="{{ route('payments.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-[14px]
           {{ request()->routeIs('payments.*')
                ? 'sidebar-active-link'
                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium' }}">
            <span class="material-symbols-outlined text-[22px]">payments</span>
            Payment
        </a>

        <a href="{{ route('reports.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-[14px]
           {{ request()->routeIs('reports.*')
                ? 'sidebar-active-link'
                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium' }}">
            <span class="material-symbols-outlined text-[22px]">assessment</span>
            Reports
        </a>

    </nav>

    <div class="border-t border-slate-200 p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 font-bold text-[14px] transition">
                <span class="material-symbols-outlined text-[22px]">logout</span>
                Logout
            </button>
        </form>
    </div>

</aside>

<div class="flex-1 ml-64">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="flex justify-between items-center px-6 py-4">
            
            <div class="w-48 flex-shrink-0">
                <h2 class="font-extrabold text-xl text-[#064E3B] tracking-tight whitespace-nowrap">
                    Pedo Food Stall
                </h2>
            </div>

            <div class="flex items-center gap-4">
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-sm">
                        search
                    </span>
                    <input
                        type="text"
                        placeholder="Search..."
                        class="w-72 bg-slate-50 border border-slate-200 pl-9 pr-4 py-2 rounded-xl text-xs font-medium outline-none focus:border-emerald-800 transition">
                </div>

                <div class="flex items-center gap-2.5 ml-2">
                    <div class="w-8 h-8 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[#064E3B] text-lg">
                            account_circle
                        </span>
                    </div>
                    <span class="text-xs font-bold text-slate-600 tracking-wide">
                        {{ Auth::user()->name ?? 'Admin' }}
                    </span>
                </div>
            </div>

        </div>
    </header>

    <main class="p-8 text-slate-700 tracking-normal leading-relaxed">
        @yield('content')
    </main>

</div>
</div>

</body>
</html>