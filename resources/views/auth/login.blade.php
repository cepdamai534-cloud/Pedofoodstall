<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Pedo Admin Control Panel</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Premium Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4 antialiased text-slate-800">

    <!-- CONTAINER UTAMA (Gaya Kartu Mengambang Minimalis Modern) -->
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl shadow-slate-200/80 overflow-hidden flex flex-col md:flex-row min-h-[640px]">
        
        <!-- SISI KIRI: VISUAL BRANDING DENGAN LOGO UTAMA -->
        <div class="w-full md:w-[45%] bg-[#064E3B] p-10 sm:p-12 flex flex-col justify-between relative overflow-hidden text-white">
            <!-- Pola Garis Abstrak Tipis -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:24px_24px]"></div>
            
            <!-- Ornamen Lingkaran Glow Elegan -->
            <div class="absolute -top-20 -left-20 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-20 -right-20 w-96 h-96 bg-emerald-400/10 rounded-full blur-3xl"></div>

            <div></div>

            <!-- Konten Utama Visual Tengah (Teks Kembali ke Versi Sebelumnya) -->
            <div class="z-10 my-auto space-y-6">
                <div class="inline-flex bg-white/10 backdrop-blur-md p-3 rounded-2xl border border-white/10 shadow-2xl">
                    <img src="/images/pedologo.png" alt="Pedo Logo Big" class="w-20 h-20 object-contain drop-shadow-md">
                </div>
                <div class="space-y-2">
                    <span class="text-xs font-bold text-emerald-300 uppercase tracking-widest block">Sistem Terintegrasi Kasir & Dapur</span>
                    <h2 class="text-3xl font-extrabold text-white leading-tight">Pantau Performa Gerai Anda Lebih Mudah & Cepat.</h2>
                </div>
                <p class="text-sm text-emerald-100/70 leading-relaxed">
                    Kelola pesanan masuk, pantau performa menu kategori terlaris, dan buat laporan keuangan otomatis langsung dalam satu satu dashboard pintar.
                </p>
            </div>

            <!-- Indikator Keamanan Bawah -->
            <div class="z-10 flex items-center gap-6 text-emerald-200/50 text-xs border-t border-white/10 pt-4 w-full justify-between sm:justify-start">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm text-emerald-400">verified_user</span>
                    <span>Enkripsi SSL 256-bit</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm text-emerald-400">cloud_done</span>
                    <span>Penyimpanan Cloud</span>
                </div>
            </div>
        </div>

        <!-- SISI KANAN: FORM LOGIN DENGAN TEKS SEBELUMNYA -->
        <div class="w-full md:w-[55%] p-10 sm:p-14 flex flex-col justify-between bg-white">
            
            <!-- Top Header Info -->
            <div class="flex justify-end items-center">
                <span class="text-xs bg-emerald-50 text-[#064E3B] px-2.5 py-1 rounded-full font-semibold">v2.4 Live</span>
            </div>

            <!-- AREA FORM UTAMA -->
            <div class="w-full max-w-md mx-auto py-4">
                <div class="mb-8">
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Selamat Datang</h1>
                    <p class="text-sm text-slate-500">Silakan masuk menggunakan akun admin gerai Anda untuk mengelola transaksi harian.</p>
                </div>

                <!-- ALERT ERROR -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-100 p-4 rounded-xl flex items-start gap-3 text-red-700 text-xs font-medium animate-pulse">
                        <span class="material-symbols-outlined text-base mt-0.5 text-red-500">error</span>
                        <div>
                            <span class="font-bold block text-sm mb-0.5">Kredensial Salah</span>
                            <ul class="list-disc list-inside space-y-0.5 opacity-90">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- ALERT NOTIFIKASI BERHASIL -->
                @if (session('status'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-100 p-4 rounded-xl flex items-center gap-3 text-[#064E3B] text-xs font-semibold">
                        <span class="material-symbols-outlined text-base text-emerald-600">check_circle</span>
                        <div>
                            <span class="font-bold block text-sm mb-0.5">Berhasil</span>
                            {{ session('status') }}
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-2">Alamat Email / Username</label>
                        <div class="relative group">
                            <span class="material-symbols-outlined absolute left-4 top-3 text-slate-400 text-lg group-focus-within:text-[#064E3B] transition-colors">person</span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                   placeholder="nama@pedofoodstall.com"
                                   class="w-full bg-slate-50 border border-slate-200 pl-12 pr-4 py-3 rounded-xl text-sm font-medium text-slate-800 outline-none focus:border-[#064E3B] focus:bg-white focus:ring-4 focus:ring-emerald-50 transition-all">
                        </div>
                    </div>

                    <!-- Input Password -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-xs font-semibold text-slate-700">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-medium text-emerald-700 hover:text-[#064E3B] hover:underline">
                                    Lupa sandi?
                                </a>
                            @endif
                        </div>
                        <div class="relative group">
                            <span class="material-symbols-outlined absolute left-4 top-3 text-slate-400 text-lg group-focus-within:text-[#064E3B] transition-colors">lock</span>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="w-full bg-slate-50 border border-slate-200 pl-12 pr-12 py-3 rounded-xl text-sm font-medium text-slate-800 outline-none focus:border-[#064E3B] focus:bg-white focus:ring-4 focus:ring-emerald-50 transition-all">
                            <!-- Tombol Mata -->
                            <span class="material-symbols-outlined absolute right-4 top-3 text-slate-400 text-lg cursor-pointer select-none hover:text-slate-700 transition-colors" onclick="togglePasswordVisibility(event)">visibility</span>
                        </div>
                    </div>

                    <!-- Opsi Simpan Sesi -->
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 border-slate-300 text-[#064E3B] focus:ring-[#064E3B] rounded focus:ring-offset-0">
                        <label for="remember_me" class="ms-2.5 text-xs text-slate-500 font-medium select-none cursor-pointer hover:text-slate-700">Ingat akun saya di perangkat ini</label>
                    </div>

                    <!-- Tombol Submit Premium -->
                    <button type="submit" class="w-full bg-[#064E3B] hover:bg-[#043427] text-white font-bold py-3.5 px-4 rounded-xl text-sm shadow-lg shadow-emerald-900/10 flex items-center justify-center gap-2 transition-all active:scale-[0.98]">
                        Masuk ke Dashboard Admin
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </button>
                </form>
            </div>

            <!-- FOOTER HAK CIPTA -->
            <div class="flex flex-col sm:flex-row justify-between items-center text-xs text-slate-400 font-medium border-t border-slate-100 pt-6 mt-4 gap-2">
                <p>&copy; 2026 Pedo Food Stall Corp.</p>
                <div class="flex gap-4">
                    <a href="#" class="hover:text-slate-600 hover:underline">Bantuan</a>
                    <a href="#" class="hover:text-slate-600 hover:underline">Privasi</a>
                </div>
            </div>

        </div>

    </div>

    <!-- Script Tombol Mata -->
    <script>
        function togglePasswordVisibility(e) {
            const passwordInput = document.getElementById('password');
            const icon = e.target;
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                icon.textContent = 'visibility';
            }
        }
    </script>
</body>
</html>