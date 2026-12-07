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
                            class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg text-sm font-semibold bg-amber-900 text-white hover:bg-amber-800 transition duration-150 shadow-sm"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="px-4 py-2 text-sm font-semibold text-amber-950 hover:text-amber-700 transition"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg text-sm font-semibold bg-amber-900 text-white hover:bg-amber-800 transition duration-150 shadow-sm"
                            >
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
                    Keindahan Alami untuk Hunian Impian Anda
                </h1>
                <p class="text-lg text-amber-900/80 leading-relaxed">
                    Koleksi mebel dan furnitur kayu jati & kayu pilihan berdesain presisi, ramah lingkungan, dan tahan lama untuk mempercantik setiap sudut ruangan.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-3 rounded-lg bg-amber-900 text-white font-semibold hover:bg-amber-800 transition shadow-md">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-6 py-3 rounded-lg bg-amber-900 text-white font-semibold hover:bg-amber-800 transition shadow-md">
                            Daftar Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="px-6 py-3 rounded-lg border border-amber-900/20 text-amber-950 font-semibold hover:bg-amber-100/50 transition">
                            Masuk Akun
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Visual Display -->
            <div class="relative rounded-2xl overflow-hidden shadow-2xl bg-amber-900/10 border border-amber-900/10 aspect-[4/3] flex items-center justify-center">
                <img
                    src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1000&q=80"
                    alt="Wood Furniture Showcase"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-amber-950/60 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6 text-white">
                    <p class="text-xs font-medium text-amber-200 uppercase tracking-widest">Koleksi Jati Klasik</p>
                    <h3 class="text-xl font-bold">Desain Minimalis & Elegansi Material Alami</h3>
                </div>
            </div>
        </main>

        <!-- Feature Highlights -->
        <section class="max-w-7xl mx-auto px-6 py-12 border-t border-amber-900/10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-6 rounded-xl bg-white border border-amber-900/10 shadow-sm space-y-2">
                    <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-900 flex items-center justify-center font-bold">01</div>
                    <h4 class="font-bold text-amber-950 text-lg">Kayu Jati High-Grade</h4>
                    <p class="text-sm text-amber-900/70">Diolah dari material kayu solid berkualitas tinggi untuk ketahanan puluhan tahun.</p>
                </div>
                <div class="p-6 rounded-xl bg-white border border-amber-900/10 shadow-sm space-y-2">
                    <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-900 flex items-center justify-center font-bold">02</div>
                    <h4 class="font-bold text-amber-950 text-lg">Finishing Natural & Halus</h4>
                    <p class="text-sm text-amber-900/70">Pelapisan presisi yang menonjolkan serat kayu asli tanpa bahan berbahaya.</p>
                </div>
                <div class="p-6 rounded-xl bg-white border border-amber-900/10 shadow-sm space-y-2">
                    <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-900 flex items-center justify-center font-bold">03</div>
                    <h4 class="font-bold text-amber-950 text-lg">Desain Ergonomis</h4>
                    <p class="text-sm text-amber-900/70">Perpaduan estetika furnitur tradisional dengan kenyamanan penggunaan modern.</p>
                </div>
            </div>
        </section>

        <footer class="max-w-7xl mx-auto px-6 py-8 text-center text-xs text-amber-900/50 border-t border-amber-900/5">
            &copy; {{ date('Y') }} {{ config('app.name', 'Wood Furniture Shop') }}. All rights reserved.
        </footer>
    </body>
</html>