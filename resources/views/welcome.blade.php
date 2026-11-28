@extends('layouts.app')

@section('title', 'ABS Apparel — Custom Sportswear & Jersey Tangerang')

@section('content')
    @php
        $steps = $productionSteps ?? \App\Models\Order::PRODUCTION_STEPS;
        $bannerFile = !empty($heroBanner) ? $heroBanner : 'hero_banner_1790087340.jpg';
        if (!file_exists(public_path('images/' . $bannerFile))) {
            $bannerFile = 'hero_banner_1790086801.jpg';
        }
    @endphp

    <!-- Navbar -->
    <header class="bg-obsidian/95 backdrop-blur-sm text-white border-b border-white/10 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-18 flex items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/logo-abs.png') }}" alt="ABS Apparel" class="h-8 sm:h-9 w-auto object-contain">
                <span class="font-display text-2xl font-bold tracking-[0.12em] uppercase text-white leading-none">
                    ABS Apparel
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-xs font-semibold uppercase tracking-[0.14em] text-zinc-400">
                <a href="#katalog" class="hover:text-white transition">Katalog</a>
                <a href="#size-chart" class="hover:text-white transition">Size Chart</a>
                <a href="#alur" class="hover:text-white transition">Alur Produksi</a>
                <a href="#kalkulator" class="hover:text-white transition">Simulasi Harga</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('tracking') }}" class="hidden sm:inline-flex items-center gap-2 bg-brand hover:bg-brand-hover text-white px-4 py-2.5 rounded-md text-xs font-bold uppercase tracking-[0.12em] transition">
                    <span>Cek Pesanan</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <!-- Mobile Menu Toggle -->
                <button type="button" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-md border border-white/15 text-zinc-200 hover:bg-white/10 transition cursor-pointer">
                    <svg id="menuIconOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="menuIconClose" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-white/10 bg-surface">
            <div class="px-5 py-4 flex flex-col gap-1 text-sm font-medium text-zinc-200">
                <a href="#katalog" class="mobile-nav-link py-2.5 border-b border-white/5 hover:text-white">Katalog Jersey</a>
                <a href="#size-chart" class="mobile-nav-link py-2.5 border-b border-white/5 hover:text-white">Panduan Ukuran</a>
                <a href="#alur" class="mobile-nav-link py-2.5 border-b border-white/5 hover:text-white">Alur Produksi (7 Tahap)</a>
                <a href="#kalkulator" class="mobile-nav-link py-2.5 border-b border-white/5 hover:text-white">Simulasi Harga</a>
                <a href="{{ route('tracking') }}" class="mt-3 bg-brand hover:bg-brand-hover text-white text-center py-3 rounded-md text-xs font-bold uppercase tracking-[0.14em] transition">
                    Lacak Status Pesanan
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative bg-obsidian text-white overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('images/' . $bannerFile) }}" alt="Koleksi Jersey ABS Apparel" class="w-full h-full object-cover object-center opacity-75">
            <div class="absolute inset-0 bg-gradient-to-b from-obsidian/70 via-obsidian/45 to-surface"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-5 sm:px-8 py-24 sm:py-32 lg:py-40 text-center">
            <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-[0.26em] text-zinc-300 mb-5">
                Tangerang &middot; Custom Teamwear &amp; Fullprint Sublimation
            </p>

            <h1 class="font-display text-5xl sm:text-7xl lg:text-8xl font-extrabold uppercase tracking-tight leading-[0.94] text-white mb-6">
                Jersey Custom<br>
                Standar Pertandingan.
            </h1>

            <p class="text-sm sm:text-base text-zinc-300 max-w-xl mx-auto leading-relaxed mb-10">
                Produksi jersey futsal, sepak bola, basket, hingga komunitas dengan bahan Drifit Airflow, tinta sublimasi tahan cuci, dan jahitan rapi langsung dari workshop kami.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5">
                <a href="#kalkulator" class="w-full sm:w-auto bg-brand hover:bg-brand-hover text-white font-bold text-xs uppercase tracking-[0.15em] px-8 py-4 rounded-md transition">
                    Hitung Simulasi Harga
                </a>
                <a href="#katalog" class="w-full sm:w-auto bg-obsidian/70 hover:bg-panel border border-white/20 text-white font-bold text-xs uppercase tracking-[0.15em] px-8 py-4 rounded-md transition">
                    Lihat Katalog
                </a>
            </div>
        </div>
    </section>

    <!-- Specs Strip -->
    <section id="keunggulan" class="bg-surface text-white border-y border-white/10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/10">
                <div class="py-7 sm:py-8 lg:px-6 first:lg:pl-0">
                    <p class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">1.000+</p>
                    <p class="text-xs text-zinc-400 mt-1">Jersey diproduksi untuk tim &amp; komunitas</p>
                </div>
                <div class="py-7 sm:py-8 px-4 lg:px-6">
                    <p class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">Min. 6 Pcs</p>
                    <p class="text-xs text-zinc-400 mt-1">Bisa campur ukuran dalam satu pesanan</p>
                </div>
                <div class="py-7 sm:py-8 lg:px-6">
                    <p class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">7 Hari Kerja</p>
                    <p class="text-xs text-zinc-400 mt-1">Estimasi pengerjaan terpantau online</p>
                </div>
                <div class="py-7 sm:py-8 px-4 lg:px-6">
                    <p class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">Drifit Anti-UV</p>
                    <p class="text-xs text-zinc-400 mt-1">Adem, ringan, dan bebas luntur</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Lookbook -->
    <section id="katalog" class="scroll-mt-20 bg-obsidian py-20 sm:py-24">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 mb-10 border-b border-white/10">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-text mb-2">Koleksi Kustom</p>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase tracking-tight text-white leading-none">
                        Katalog Jersey
                    </h2>
                </div>
                <p class="text-sm text-ink-muted max-w-md">
                    Pilih model dasar di bawah untuk melihat detail bahan dan langsung menghitung estimasi biaya tim Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @forelse($products as $p)
                    <article
                        class="product-card group bg-panel border border-white/10 hover:border-white/25 hover:bg-panel-hover rounded-lg overflow-hidden transition duration-300 cursor-pointer flex flex-col"
                        data-product-id="{{ $p->id }}"
                        data-product-name="{{ $p->product_name }}"
                        data-product-price="{{ number_format($p->base_price, 0, ',', '.') }}"
                        data-product-image="{{ !empty($p->image) ? asset('images/products/' . $p->image) : '' }}"
                    >
                        <div class="aspect-[4/5] bg-zinc-900 relative overflow-hidden flex items-center justify-center border-b border-white/10">
                            @if(!empty($p->image))
                                <img
                                    src="{{ asset('images/products/' . $p->image) }}"
                                    alt="{{ $p->product_name }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover object-top group-hover:scale-[1.03] transition duration-500 ease-out"
                                >
                            @else
                                <div class="text-center p-6">
                                    <span class="font-display text-2xl font-bold tracking-widest uppercase text-zinc-600 block">ABS Apparel</span>
                                    <span class="text-xs text-zinc-500 mt-1 block">Foto belum tersedia</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                            <div>
                                <h3 class="font-display text-2xl font-bold uppercase tracking-tight text-white group-hover:text-brand-text transition">
                                    {{ $p->product_name }}
                                </h3>
                                <p class="text-xs text-ink-muted mt-1">
                                    Drifit Airflow &middot; Fullprint Sublimasi &middot; Gratis Nameset
                                </p>
                            </div>

                            <div class="pt-4 border-t border-white/10 flex items-baseline justify-between gap-3">
                                <div>
                                    <span class="text-[11px] text-zinc-500 block">Mulai dari</span>
                                    <span class="font-display text-2xl font-bold text-white">
                                        Rp {{ number_format($p->base_price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs text-zinc-400">/pcs</span>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider text-brand-text group-hover:translate-x-0.5 transition inline-flex items-center gap-1">
                                    Detail
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="sm:col-span-2 lg:col-span-3 bg-panel border border-white/10 rounded-lg py-16 px-6 text-center">
                        <p class="text-sm font-medium text-ink-muted">Belum ada produk yang ditampilkan di katalog saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Panduan Ukuran / Size Chart -->
    <section id="size-chart" class="scroll-mt-20 bg-surface border-y border-white/10 py-20 sm:py-24">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <div class="lg:col-span-4 space-y-4">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-text">Panduan Ukuran</p>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase tracking-tight text-white leading-none">
                        Size Chart Standar Lokal
                    </h2>
                    <p class="text-sm text-ink-muted leading-relaxed">
                        Potongan regular-athletic yang nyaman dipakai bertanding. Dalam satu PO Anda bebas mencampur ukuran dari S hingga 3XL.
                    </p>

                    <div class="pt-4 border-t border-white/10 space-y-2 text-xs text-ink-muted">
                        <p><strong class="text-zinc-200">Lebar Dada:</strong> Diukur lurus dari ketiak kiri ke ketiak kanan.</p>
                        <p><strong class="text-zinc-200">Panjang Badan:</strong> Diukur dari titik bahu tertinggi ke bawah.</p>
                        <p><strong class="text-zinc-200">Toleransi Jahit:</strong> &plusmn; 1 cm dari tabel ukuran.</p>
                    </div>
                </div>

                <div class="lg:col-span-8">
                    <div class="bg-panel border border-white/10 rounded-lg overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-obsidian/80 border-b border-white/10 text-[11px] font-bold uppercase tracking-[0.14em] text-zinc-400">
                                        <th class="px-5 py-4">Size</th>
                                        <th class="px-5 py-4">Lebar Dada</th>
                                        <th class="px-5 py-4">Panjang Badan</th>
                                        <th class="px-5 py-4">Rekomendasi Postur</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/10 text-sm">
                                    <tr class="hover:bg-white/[0.03] transition">
                                        <td class="px-5 py-4 font-display text-lg font-bold text-brand-text">S</td>
                                        <td class="px-5 py-4 font-medium text-white">48 cm</td>
                                        <td class="px-5 py-4 font-medium text-white">68 cm</td>
                                        <td class="px-5 py-4 text-xs text-ink-muted">BB 45 – 55 kg &middot; TB 155 – 165 cm</td>
                                    </tr>
                                    <tr class="hover:bg-white/[0.03] transition">
                                        <td class="px-5 py-4 font-display text-lg font-bold text-brand-text">M</td>
                                        <td class="px-5 py-4 font-medium text-white">50 cm</td>
                                        <td class="px-5 py-4 font-medium text-white">70 cm</td>
                                        <td class="px-5 py-4 text-xs text-ink-muted">BB 55 – 65 kg &middot; TB 160 – 170 cm</td>
                                    </tr>
                                    <tr class="hover:bg-white/[0.03] transition">
                                        <td class="px-5 py-4 font-display text-lg font-bold text-brand-text">L</td>
                                        <td class="px-5 py-4 font-medium text-white">52 cm</td>
                                        <td class="px-5 py-4 font-medium text-white">72 cm</td>
                                        <td class="px-5 py-4 text-xs text-ink-muted">BB 65 – 75 kg &middot; TB 165 – 175 cm</td>
                                    </tr>
                                    <tr class="hover:bg-white/[0.03] transition">
                                        <td class="px-5 py-4 font-display text-lg font-bold text-brand-text">XL</td>
                                        <td class="px-5 py-4 font-medium text-white">54 cm</td>
                                        <td class="px-5 py-4 font-medium text-white">74 cm</td>
                                        <td class="px-5 py-4 text-xs text-ink-muted">BB 75 – 85 kg &middot; TB 170 – 180 cm</td>
                                    </tr>
                                    <tr class="hover:bg-white/[0.03] transition">
                                        <td class="px-5 py-4 font-display text-lg font-bold text-brand-text">XXL</td>
                                        <td class="px-5 py-4 font-medium text-white">56 cm</td>
                                        <td class="px-5 py-4 font-medium text-white">76 cm</td>
                                        <td class="px-5 py-4 text-xs text-ink-muted">BB 85 – 95 kg &middot; TB 175 – 185 cm</td>
                                    </tr>
                                    <tr class="hover:bg-white/[0.03] transition">
                                        <td class="px-5 py-4 font-display text-lg font-bold text-brand-text">3XL</td>
                                        <td class="px-5 py-4 font-medium text-white">58 cm</td>
                                        <td class="px-5 py-4 font-medium text-white">78 cm</td>
                                        <td class="px-5 py-4 text-xs text-ink-muted">BB &gt; 95 kg &middot; TB &gt; 180 cm</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7 Tahapan Produksi -->
    <section id="alur" class="scroll-mt-20 bg-obsidian text-white py-20 sm:py-24">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-5">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-text">Alur Pre-Order</p>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase tracking-tight leading-[0.98]">
                        7 Tahapan Produksi Terpantau
                    </h2>
                    <p class="text-sm text-ink-muted leading-relaxed">
                        Setiap pesanan mendapat nomor resi produksi yang bisa Anda cek kapan saja mulai dari konfirmasi DP hingga paket siap dikirim.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('tracking') }}" class="inline-flex items-center gap-2 border border-white/20 hover:border-white text-white px-5 py-3 rounded-md text-xs font-bold uppercase tracking-[0.14em] transition">
                            <span>Cek Progres Pesanan</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-8">
                    <ol class="divide-y divide-white/10 border-y border-white/10">
                        @foreach($steps as $index => $stepItem)
                            @php
                                $stepNumber = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                            @endphp
                            <li class="py-5 sm:py-6 flex items-start gap-5 sm:gap-8">
                                <span class="font-display text-2xl sm:text-3xl font-bold text-brand-text tabular-nums leading-none pt-0.5 shrink-0">
                                    {{ $stepNumber }}
                                </span>
                                <div class="flex-1">
                                    <h3 class="text-base sm:text-lg font-bold text-white tracking-tight">
                                        {{ $stepItem['title'] }}
                                    </h3>
                                    <p class="text-sm text-ink-muted mt-1 leading-relaxed">
                                        {{ $stepItem['description'] }}
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Kalkulator Simulasi Harga & Order -->
    <section id="kalkulator" class="scroll-mt-20 bg-surface border-t border-white/10 py-20 sm:py-24">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="mb-10">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-text mb-2">Estimasi Biaya</p>
                <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase tracking-tight text-white leading-none">
                    Kalkulator Harga &amp; Order
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Form Input -->
                <div class="lg:col-span-7 bg-panel border border-white/10 rounded-lg p-6 sm:p-8 flex flex-col justify-between gap-6">
                    <div class="space-y-6">
                        <div>
                            <label for="produk" class="block text-xs font-bold uppercase tracking-[0.14em] text-zinc-400 mb-2">
                                Pilih Model Jersey
                            </label>
                            <select id="produk" class="w-full bg-obsidian border border-white/15 text-white rounded-md px-4 py-3.5 text-sm font-semibold focus:outline-none focus:border-brand-text transition">
                                @if(isset($products) && count($products) > 0)
                                    @foreach($products as $p)
                                        <option value="{{ $p->base_price }}" data-product-id="{{ $p->id }}" data-product-name="{{ $p->product_name }}" class="bg-obsidian text-white">
                                            {{ $p->product_name }} — Rp {{ number_format($p->base_price, 0, ',', '.') }}/pcs
                                        </option>
                                    @endforeach
                                @else
                                    <option value="0" data-product-id="" class="bg-obsidian text-white">Tidak ada produk tersedia</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label for="jumlah" class="block text-xs font-bold uppercase tracking-[0.14em] text-zinc-400 mb-2">
                                Jumlah Order (Minimal 6 Pcs)
                            </label>
                            <input
                                type="number"
                                id="jumlah"
                                min="6"
                                value="12"
                                class="w-full bg-obsidian border border-white/15 text-white rounded-md px-4 py-3.5 text-sm font-bold focus:outline-none focus:border-brand-text transition"
                            >
                            <p id="jumlah_warning" class="text-xs text-amber-400 font-medium mt-1.5 hidden">
                                Minimal pemesanan pre-order adalah 6 pcs.
                            </p>

                            <div class="flex flex-wrap items-center gap-2 mt-3">
                                <span class="text-xs text-zinc-500 mr-1">Pilihan cepat:</span>
                                @foreach([6, 12, 18, 24, 30] as $presetQty)
                                    <button type="button" data-qty-preset="{{ $presetQty }}" class="qty-preset px-3 py-1.5 rounded border border-white/15 hover:border-white/40 text-xs font-semibold text-zinc-200 bg-obsidian transition cursor-pointer">
                                        {{ $presetQty }} pcs
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="pt-5 border-t border-white/10 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs text-ink-muted">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-text shrink-0"></span>
                            <span>Gratis custom logo &amp; nameset</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-text shrink-0"></span>
                            <span>Bebas campur ukuran</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-text shrink-0"></span>
                            <span>DP 50% untuk mulai produksi</span>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Estimasi -->
                <div class="lg:col-span-5 bg-obsidian border border-white/10 border-t-2 border-t-brand rounded-lg p-6 sm:p-8 flex flex-col justify-between gap-8">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-zinc-400 pb-4 border-b border-white/10">
                            Ringkasan Pesanan
                        </p>

                        <dl class="mt-5 space-y-3.5 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-zinc-400">Model</dt>
                                <dd id="summary_product" class="font-semibold text-white text-right">-</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-zinc-400">Harga Satuan</dt>
                                <dd id="summary_unit_price" class="font-semibold text-white tabular-nums">Rp 0</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-zinc-400">Jumlah</dt>
                                <dd id="summary_qty" class="font-semibold text-white tabular-nums">12 pcs</dd>
                            </div>
                        </dl>

                        <div class="mt-6 pt-6 border-t border-white/10">
                            <p class="text-[11px] uppercase tracking-[0.18em] text-zinc-400">Estimasi Total</p>
                            <p id="total_harga" class="font-display text-4xl sm:text-5xl font-bold text-white tracking-tight mt-1 tabular-nums">
                                Rp 0
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <button type="button" onclick="pesanWa()" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-4 px-6 rounded-md font-bold text-xs uppercase tracking-[0.15em] transition flex items-center justify-center gap-2.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            <span>Konsultasi &amp; Order via WhatsApp</span>
                        </button>
                        <p class="text-[11px] text-zinc-500 text-center">
                            Harga final dapat menyesuaikan tambahan lengan panjang atau celana.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Detail Produk -->
    <div id="productModal" class="fixed inset-0 bg-black/80 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
        <div class="bg-panel text-white border border-white/15 rounded-lg max-w-2xl w-full overflow-hidden shadow-2xl relative grid grid-cols-1 md:grid-cols-2">
            <button type="button" onclick="tutupModal()" aria-label="Tutup detail produk" class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-obsidian/90 hover:bg-obsidian border border-white/15 text-white flex items-center justify-center font-bold cursor-pointer">
                &times;
            </button>

            <div id="modalImageContainer" class="aspect-[4/5] md:aspect-auto bg-zinc-900 flex items-center justify-center overflow-hidden">
                <!-- Diisi dinamis via DOM API -->
            </div>

            <div class="p-6 sm:p-7 flex flex-col justify-between gap-6">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-text mb-1">Spesifikasi Jersey</p>
                    <h3 id="modalTitle" class="font-display text-3xl font-bold uppercase tracking-tight text-white leading-tight">Nama Produk</h3>
                    <p id="modalPrice" class="font-display text-2xl font-bold text-white mt-2">Rp 0</p>

                    <dl class="mt-5 pt-5 border-t border-white/10 space-y-2.5 text-xs">
                        <div class="flex justify-between gap-4">
                            <dt class="text-zinc-400">Bahan</dt>
                            <dd class="font-semibold text-white text-right">Drifit Airflow Anti-UV</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-zinc-400">Cetak</dt>
                            <dd class="font-semibold text-white text-right">Fullprint Sublimasi HD</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-zinc-400">Minimal Order</dt>
                            <dd class="font-semibold text-white text-right">6 Pcs (Bebas Campur Size)</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-zinc-400">Termasuk</dt>
                            <dd class="font-semibold text-white text-right">Custom Logo, Nama &amp; Nomor</dd>
                        </div>
                    </dl>
                </div>

                <div class="flex gap-2.5">
                    <button type="button" onclick="tutupModal()" class="w-1/3 border border-white/20 hover:border-white py-3 rounded-md font-bold text-xs uppercase tracking-wider text-zinc-200 transition cursor-pointer">
                        Tutup
                    </button>
                    <a id="modalOrderBtn" href="#kalkulator" class="w-2/3 bg-brand hover:bg-brand-hover text-white text-center py-3 rounded-md font-bold text-xs uppercase tracking-wider transition">
                        Hitung di Kalkulator
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-obsidian text-zinc-400 border-t border-white/10 mt-auto">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-14 grid grid-cols-1 md:grid-cols-12 gap-10">
            <div class="md:col-span-4 space-y-3">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-abs.png') }}" alt="ABS Apparel" class="h-8 w-auto object-contain">
                    <span class="font-display text-2xl font-bold tracking-[0.12em] uppercase text-white">ABS Apparel</span>
                </div>
                <p class="text-xs leading-relaxed text-zinc-400 max-w-xs">
                    Workshop pembuatan jersey custom pre-order untuk tim futsal, sepak bola, basket, dan komunitas olahraga.
                </p>
            </div>

            <div class="md:col-span-2">
                <h4 class="text-xs font-bold uppercase tracking-[0.16em] text-white mb-4">Navigasi</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="#katalog" class="hover:text-white transition">Katalog Jersey</a></li>
                    <li><a href="#size-chart" class="hover:text-white transition">Size Chart</a></li>
                    <li><a href="#alur" class="hover:text-white transition">Alur Produksi</a></li>
                    <li><a href="#kalkulator" class="hover:text-white transition">Kalkulator Harga</a></li>
                    <li><a href="{{ route('tracking') }}" class="hover:text-white transition">Lacak Pesanan</a></li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <h4 class="text-xs font-bold uppercase tracking-[0.16em] text-white mb-4">Kontak</h4>
                <ul class="space-y-3 text-xs">
                    <li>
                        <a href="https://wa.me/628131850077?text=Halo%20ABS%20Apparel,%20saya%20ingin%20tanya%20pemesanan%20jersey"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2.5 hover:text-white transition">
                            <span class="text-zinc-400">WhatsApp:</span>
                            <span class="font-semibold text-white">+62 813-1850-077</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://instagram.com/abs.apparels"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2.5 hover:text-white transition">
                            <span class="text-zinc-400">Instagram:</span>
                            <span class="font-semibold text-white">@abs.apparels</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <h4 class="text-xs font-bold uppercase tracking-[0.16em] text-white mb-4">Workshop &amp; Store</h4>
                <p class="text-xs leading-relaxed text-zinc-400">
                    Jalan Permata Raya Blok G1 No.25 TM Royal 1, RT.004/RW.016, Tanah Tinggi, Kec. Tangerang, Kota Tangerang, Banten 15141
                </p>
                <a href="https://maps.app.goo.gl/iNtNxGLKTgUUwARQ9"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-white hover:text-brand-text underline underline-offset-4 mt-3 transition">
                    <span>Buka di Google Maps</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 py-5 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-zinc-500">
                <p>&copy; {{ date('Y') }} ABS Apparel. All rights reserved.</p>
                <p>
                    Developed by
                    <a href="https://instagram.com/radtyds"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="font-semibold text-zinc-300 hover:text-white underline underline-offset-4 transition">
                        @radtyds
                    </a>
                </p>
            </div>
        </div>
    </footer>
@endsection

@push('scripts')
    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuIconOpen = document.getElementById('menuIconOpen');
        const menuIconClose = document.getElementById('menuIconClose');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
                menuIconOpen.classList.toggle('hidden', !isHidden);
                menuIconClose.classList.toggle('hidden', isHidden);
            });

            document.querySelectorAll('.mobile-nav-link').forEach((link) => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    mobileMenuBtn.setAttribute('aria-expanded', 'false');
                    menuIconOpen.classList.remove('hidden');
                    menuIconClose.classList.add('hidden');
                });
            });
        }

        // Pricing Calculator
        const MIN_ORDER_QTY = 6;
        const formatRupiah = (angka) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(angka);
        };

        const produkSelect = document.getElementById('produk');
        const jumlahInput = document.getElementById('jumlah');
        const jumlahWarning = document.getElementById('jumlah_warning');
        const totalHargaText = document.getElementById('total_harga');
        const summaryProduct = document.getElementById('summary_product');
        const summaryUnitPrice = document.getElementById('summary_unit_price');
        const summaryQty = document.getElementById('summary_qty');

        function hitungTotal(enforceMin = false) {
            const harga = parseInt(produkSelect.value, 10) || 0;
            const selectedOption = produkSelect.options[produkSelect.selectedIndex];
            const namaProduk = selectedOption?.dataset?.productName || selectedOption?.text || '-';
            const rawJumlah = parseInt(jumlahInput.value, 10);

            summaryProduct.textContent = namaProduk;
            summaryUnitPrice.textContent = formatRupiah(harga);

            if (isNaN(rawJumlah) || rawJumlah < MIN_ORDER_QTY) {
                if (enforceMin) {
                    jumlahInput.value = MIN_ORDER_QTY;
                    jumlahWarning.classList.add('hidden');
                    summaryQty.textContent = `${MIN_ORDER_QTY} pcs`;
                    totalHargaText.textContent = formatRupiah(harga * MIN_ORDER_QTY);
                } else {
                    jumlahWarning.classList.remove('hidden');
                    const displayQty = rawJumlah > 0 ? rawJumlah : 0;
                    summaryQty.textContent = `${displayQty} pcs`;
                    totalHargaText.textContent = formatRupiah(harga * displayQty);
                }
                return;
            }

            jumlahWarning.classList.add('hidden');
            summaryQty.textContent = `${rawJumlah} pcs`;
            totalHargaText.textContent = formatRupiah(harga * rawJumlah);
        }

        function pesanWa() {
            const harga = parseInt(produkSelect.value, 10) || 0;
            if (harga <= 0) {
                alert('Belum ada produk yang tersedia di katalog.');
                return;
            }

            let jumlah = parseInt(jumlahInput.value, 10);
            if (isNaN(jumlah) || jumlah < MIN_ORDER_QTY) {
                jumlah = MIN_ORDER_QTY;
                jumlahInput.value = MIN_ORDER_QTY;
                hitungTotal(true);
            }

            const selectedOption = produkSelect.options[produkSelect.selectedIndex];
            const namaProduk = selectedOption?.dataset?.productName || 'Custom Jersey';
            const total = formatRupiah(harga * jumlah);

            const noWa = '628131850077';
            const pesan = `Halo ABS Apparel!\n\nSaya ingin konsultasi PO Custom Jersey:\n\nProduk: *${namaProduk}*\nJumlah: *${jumlah} pcs*\nEstimasi Total: *${total}*\n\nMohon info selengkapnya mengenai proses desain dan pembayaran DP. Terima kasih!`;

            const linkWa = `https://wa.me/${noWa}?text=${encodeURIComponent(pesan)}`;
            window.open(linkWa, '_blank', 'noopener,noreferrer');
        }

        produkSelect.addEventListener('change', () => hitungTotal(false));
        jumlahInput.addEventListener('input', () => hitungTotal(false));
        jumlahInput.addEventListener('blur', () => hitungTotal(true));
        jumlahInput.addEventListener('change', () => hitungTotal(true));

        document.querySelectorAll('.qty-preset').forEach((btn) => {
            btn.addEventListener('click', () => {
                jumlahInput.value = btn.dataset.qtyPreset;
                hitungTotal(true);
            });
        });

        hitungTotal(true);

        // Product Detail Modal
        const modal = document.getElementById('productModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalPrice = document.getElementById('modalPrice');
        const modalImageContainer = document.getElementById('modalImageContainer');
        const modalOrderBtn = document.getElementById('modalOrderBtn');
        let activeModalProductId = null;

        function bukaModal(productId, nama, harga, foto) {
            activeModalProductId = productId || null;
            modalTitle.textContent = nama;
            modalPrice.textContent = `Rp ${harga} /pcs`;

            modalImageContainer.replaceChildren();
            if (foto) {
                const img = document.createElement('img');
                img.src = foto;
                img.alt = nama;
                img.className = 'w-full h-full object-cover object-top';
                modalImageContainer.appendChild(img);
            } else {
                const fallback = document.createElement('span');
                fallback.className = 'font-display font-bold text-zinc-500 uppercase tracking-widest text-xl';
                fallback.textContent = 'ABS Apparel';
                modalImageContainer.appendChild(fallback);
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function tutupModal() {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        document.querySelectorAll('.product-card').forEach((card) => {
            card.addEventListener('click', () => {
                bukaModal(
                    card.dataset.productId,
                    card.dataset.productName,
                    card.dataset.productPrice,
                    card.dataset.productImage
                );
            });
        });

        modalOrderBtn.addEventListener('click', () => {
            if (activeModalProductId) {
                const matchOption = Array.from(produkSelect.options).find(
                    (opt) => opt.dataset.productId === String(activeModalProductId)
                );
                if (matchOption) {
                    produkSelect.selectedIndex = matchOption.index;
                    hitungTotal(true);
                }
            }
            tutupModal();
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                tutupModal();
            }
        });

        window.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                tutupModal();
            }
        });
    </script>
@endpush
