<x-app-layout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <div class="bg-white border border-amber-900/10 rounded-2xl p-4 sm:p-5 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-medium text-amber-800 uppercase tracking-wider">Selamat datang kembali,</p>
                    <h1 class="text-lg font-bold text-amber-950">{{ Auth::user()->name }}</h1>
                </div>

                <div class="flex-1 max-w-2xl">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-amber-900/50">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                            </svg>
                        </span>
                        <input
                            x-model="search"
                            type="text"
                            placeholder="Cari kursi jati, meja makan, rak kayu..."
                            class="w-full pl-10 pr-4 py-2.5 bg-[#FAF8F5] border border-amber-900/20 rounded-xl text-sm text-amber-950 placeholder:text-amber-900/40 focus:border-amber-800 focus:ring-amber-800">
                    </div>
                </div>

                <div class="flex items-center gap-3 self-end md:self-auto">
                    <a href="#katalog" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-amber-900/15 text-sm font-semibold text-amber-950 hover:bg-amber-900/5 transition">
                        <svg class="h-5 w-5 text-amber-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h13M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                        </svg>
                        <span>Keranjang</span>
                        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-amber-900 text-amber-50">0</span>
                    </a>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-amber-950 via-amber-900 to-amber-800 text-amber-50 p-6 sm:p-10 shadow-sm">
                <div class="max-w-xl space-y-3 relative z-10">
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-50/15 text-amber-100 text-xs font-semibold tracking-wide">
                        KOLEKSI KAYU SOLID PILIHAN
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-bold leading-tight">
                        Hangatkan Setiap Sudut Rumah dengan Furnitur Kayu Alami
                    </h2>
                    <p class="text-sm text-amber-100/85 leading-relaxed">
                        Dikerjakan langsung oleh pengrajin berpengalaman dengan finishing halus, tahan lama, dan gratis ongkir untuk pengiriman area tertentu.
                    </p>
                    <div class="pt-2">
                        <a href="#katalog" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#FAF8F5] text-amber-950 font-semibold text-xs uppercase tracking-wider hover:bg-white transition">
                            Jelajahi Katalog
                        </a>
                    </div>
                </div>
                <div class="hidden sm:block absolute -right-12 -bottom-16 w-72 h-72 rounded-full bg-amber-50/10"></div>
                <div class="hidden sm:block absolute right-24 -top-12 w-40 h-40 rounded-full bg-amber-50/5"></div>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-amber-950">Kategori Pilihan</h3>
                    <span class="text-xs text-amber-900/60" x-text="filteredProducts.length + ' produk ditampilkan'"></span>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    <template x-for="cat in categories" :key="cat">
                        <button
                            @click="selectedCategory = cat"
                            :class="selectedCategory === cat
                                ? 'bg-amber-900 text-amber-50 border-amber-900 shadow-sm'
                                : 'bg-white text-amber-950 border-amber-900/15 hover:bg-amber-900/5'"
                            class="px-4 py-2 rounded-xl border text-sm font-medium transition"
                            x-text="cat">
                        </button>
                    </template>
                </div>
            </div>

            
            <div id="katalog" class="space-y-4">
                <h3 class="text-lg font-bold text-amber-950">Rekomendasi Furnitur Untukmu</h3>
                
                <div>
                <!-- nanti kita isi produk nya di siniii -->
                </div>
                
            </div>
        </div>
</x-app-layout>