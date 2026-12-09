<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Wood Furniture Shop') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="bg-[#FAF8F5] text-[#2C2523] antialiased selection:bg-amber-800 selection:text-white">
    <!-- Header / Navbar -->
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="h-10 w-auto object-contain">
            <span class="font-bold text-xl tracking-tight text-amber-950">{{ config('app.name', 'Wood Furniture Shop') }}</span>
        </div>

        @if (Route::has('login'))
        <nav class="flex items-center gap-4">
            @auth
            <a
                href="{{ url('/dashboard') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg text-sm font-semibold bg-amber-900 text-white hover:bg-amber-800 transition duration-150 shadow-sm">
                Dashboard
            </a>
            @else
            <a
                href="{{ route('login') }}"
                class="px-4 py-2 text-sm font-semibold text-amber-950 hover:text-amber-700 transition">
                Log in
            </a>

            @if (Route::has('register'))
            <a
                href="{{ route('register') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg text-sm font-semibold bg-amber-900 text-white hover:bg-amber-800 transition duration-150 shadow-sm">
                Register
            </a>
            @endif
            @endauth
        </nav>
        @endif
    </header>

    <!-- Hero Section -->
    <main class="max-w-7xl mx-auto px-6 py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
            <span class="inline-block px-3 py-1 text-xs font-semibold uppercase tracking-wider text-amber-900 bg-amber-100 rounded-full">
                Premium Wood Craftsmanship
            </span>
            <h1 class="text-4xl lg:text-6xl font-extrabold tracking-tight text-amber-950 leading-tight">
                Keindahan Alami untuk Tempat Nyaman Impian Kamu
            </h1>
            <p class="text-lg text-amber-900/80 leading-relaxed">
                Koleksi mebel dan furnitur kayu-kayu pilihan berdesain presisi, ramah lingkungan, dan tahan lama untuk mempercantik setiap sudut ruangan.
            </p>
        </div>

        <!-- Visual Utama -->
        <div class="relative rounded-2xl overflow-hidden shadow-2xl bg-amber-900/10 border border-amber-900/10 aspect-[4/3] flex items-center justify-center select-none pointer-events-none">
            <img
                src="https://plus.unsplash.com/premium_photo-1670076513880-f58e3c377903?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                alt="Wood Furniture Showcase"
                class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-amber-950/60 via-transparent to-transparent"></div>
            <div class="absolute bottom-6 left-6 right-6 text-white">
                <p class="text-xs font-medium text-amber-200 uppercase tracking-widest">Koleksi Jati Klasik</p>
                <h3 class="text-xl font-bold">Desain Minimalis & Elegansi Material Alami</h3>
            </div>
        </div>
    </main>

    <!-- 3 Foto Showcase Hook Pembeli (Non-Clickable) -->
    <section class="max-w-7xl mx-auto px-6 pb-16 pt-4 select-none cursor-default">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-800">Preview Produk Kami</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-amber-950 mt-1">Karya Kayu Pilihan untuk Setiap Sudut Rumah</h2>
            </div>
            <p class="text-sm text-amber-900/70">Dibuat oleh pengrajin lokal Profesional</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pointer-events-none">
            <!-- Foto 1 -->
            <div class="bg-white rounded-2xl overflow-hidden border border-amber-900/10 shadow-md flex flex-col">
                <div class="relative aspect-[4/3] overflow-hidden bg-amber-900/10">
                    <img
                        src="{{ asset('images/barang3.jpg') }}"
                        alt="Kursi Lounge Kayu Solid"
                        class="w-full h-full object-cover" />
                    <span class="absolute top-4 left-4 px-3 py-1 text-xs font-semibold bg-amber-950/85 text-amber-100 rounded-full">
                        Best Seller
                    </span>
                </div>
                <div class="p-6 space-y-2 flex-grow">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Bisa Request Warna</p>
                    <h3 class="text-lg font-bold text-amber-950">Kursi Santai Ergonomis</h3>
                    <p class="text-sm text-amber-900/75 leading-relaxed">
                        Lengkungan sandaran presisi yang menopang tubuh dengan nyaman cocok untuk sudut baca maupun ruang tamu hangat.
                    </p>
                </div>
            </div>

            <!-- Foto 2 -->
            <div class="bg-white rounded-2xl overflow-hidden border border-amber-900/10 shadow-md flex flex-col">
                <div class="relative aspect-[4/3] overflow-hidden bg-amber-900/10">
                    <img
                        src="{{ asset('images/barang2.jpg') }}"
                        alt="Set Meja Makan Kayu Jati"
                        class="w-full h-full object-cover" />
                    <span class="absolute top-4 left-4 px-3 py-1 text-xs font-semibold bg-amber-950/85 text-amber-100 rounded-full">
                        Tahan Air
                    </span>
                </div>
                <div class="p-6 space-y-2 flex-grow">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Ruang Makan Keluarga</p>
                    <h3 class="text-lg font-bold text-amber-950">Set Meja Makan Solid</h3>
                    <p class="text-sm text-amber-900/75 leading-relaxed">
                        Permukaan kayu tebal tahan gores dengan lapisan anti-lembap untuk menemani momen makan bersama keluarga bertahun-tahun.
                    </p>
                </div>
            </div>

            <!-- Foto 3 -->
            <div class="bg-white rounded-2xl overflow-hidden border border-amber-900/10 shadow-md flex flex-col">
                <div class="relative aspect-[4/3] overflow-hidden bg-amber-900/10">
                    <img
                        src="{{ asset('images/barang1.jpg') }}"
                        alt="Kabinet & Rak Kayu Minimalis"
                        class="w-full h-full object-cover" />
                    <span class="absolute top-4 left-4 px-3 py-1 text-xs font-semibold bg-amber-950/85 text-amber-100 rounded-full">
                        Tahan Lama
                    </span>
                </div>
                <div class="p-6 space-y-2 flex-grow">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Penambah Estetika Kamar Tidur</p>
                    <h3 class="text-lg font-bold text-amber-950">Kursi dan Meja Belajar yang Nyaman</h3>
                    <p class="text-sm text-amber-900/75 leading-relaxed">
                        Ruang simpan luas berbalut serat kayu alami yang membuat ruangan terlihat rapi, bersih, dan berkelas.
                    </p>
                </div>
            </div>


        </div>
    </section>
    <h1 class="text-center text-4xl lg:text-6xl font-extrabold tracking-tight text-amber-950 leading-tight">
        Tunggu Apa Lagi? Segera Dapatkan Mebel Kayu Impianmu!
    </h1>

    <footer class="max-w-7xl mx-auto px-6 py-8 text-center text-xs text-amber-900/50 border-t border-amber-900/5">
        &copy; {{ date('Y') }} {{ config('app.name', 'Wood Furniture Shop') }}. All rights reserved.
    </footer>
</body>

</html>