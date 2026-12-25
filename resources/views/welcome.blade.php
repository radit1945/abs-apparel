@extends('layouts.app')

@section('title', 'ABS APPAREL | Premium Sportswear Vendor')

@section('content')
    @php
        $stepIconMap = [
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 20h9M16.5 3.5a2.12 2.12 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>',
        ];

        $alurProduksi = $productionSteps ?? \App\Models\Order::PRODUCTION_STEPS;

        $sizeChartAdult = [
            ['size' => 'S', 'width' => '48 cm', 'length' => '68 cm', 'posture' => 'BB 45 - 55 kg | TB 155 - 165 cm'],
            ['size' => 'M', 'width' => '50 cm', 'length' => '70 cm', 'posture' => 'BB 55 - 65 kg | TB 160 - 170 cm'],
            ['size' => 'L', 'width' => '52 cm', 'length' => '72 cm', 'posture' => 'BB 65 - 75 kg | TB 165 - 175 cm'],
            ['size' => 'XL', 'width' => '54 cm', 'length' => '74 cm', 'posture' => 'BB 75 - 85 kg | TB 170 - 180 cm'],
            ['size' => 'XXL', 'width' => '56 cm', 'length' => '76 cm', 'posture' => 'BB 85 - 95 kg | TB 175 - 185 cm'],
            ['size' => '3XL', 'width' => '58 cm', 'length' => '78 cm', 'posture' => 'BB > 95 kg | TB > 180 cm'],
        ];

        $sizeChartKids = [
            ['size' => 'XS', 'width' => '34 cm', 'length' => '48 cm', 'posture' => 'Usia 4 - 5 th | BB 15 - 20 kg'],
            ['size' => 'S', 'width' => '37 cm', 'length' => '52 cm', 'posture' => 'Usia 6 - 7 th | BB 20 - 25 kg'],
            ['size' => 'M', 'width' => '40 cm', 'length' => '56 cm', 'posture' => 'Usia 8 - 9 th | BB 25 - 32 kg'],
            ['size' => 'L', 'width' => '43 cm', 'length' => '60 cm', 'posture' => 'Usia 10 - 11 th | BB 32 - 40 kg'],
            ['size' => 'XL', 'width' => '46 cm', 'length' => '64 cm', 'posture' => 'Usia 12 - 13 th | BB 40 - 48 kg'],
        ];

        $testimonials = [
            [
                'team' => 'Garuda Tangerang Futsal',
                'order' => '18 Setelan Dewasa • Drifit Airflow',
                'quote' => 'Jahitan rantai rapi banget, bahan adem dipakai main indoor 2 jam tetap nyaman. Warna sublimasinya tajam persis mockup yang disetujui.',
                'person' => 'Raka Pratama — Kapten Tim',
            ],
            [
                'team' => 'SSB Bintang Muda Banten',
                'order' => '24 Setelan Anak • Campur Size S–XL',
                'quote' => 'Enak banget bisa tracking progres PO langsung lewat HP buat laporan ke orang tua murid. Selesai tepat 7 hari sesuai janji.',
                'person' => 'Coach Hendra — Pelatih SSB',
            ],
            [
                'team' => 'FC Nusantara Corporate',
                'order' => '15 Setelan Embos • Custom Logo & Nameset',
                'quote' => 'Kain embos 3D-nya berasa mewah dipakai turnamen antar kantor. Konsultasi desain di WA responsif dan tidak kena biaya tambahan logo.',
                'person' => 'Dimas Nugroho — Manajer Tim',
            ],
        ];

        $faqs = [
            [
                'q' => 'Belum punya desain jersey, apakah bisa dibantu buatkan mockup?',
                'a' => 'Bisa! Kamu cukup kirim referensi warna, contoh gambar, dan logo tim via WhatsApp. Tim desain ABS Apparel bantu buatkan mockup gratis sampai fix sebelum naik cetak.',
            ],
            [
                'q' => 'Bagaimana sistem pembayaran Pre-Order (PO)?',
                'a' => 'Produksi dimulai setelah DP minimal 50% terkonfirmasi. Pelunasan sisa 50% dilakukan saat pesanan masuk tahap Ready to Ship sebelum paket dikirim atau diambil di workshop.',
            ],
            [
                'q' => 'Apakah dalam 1 pesanan (min. 6 pcs) boleh campur ukuran dewasa dan anak?',
                'a' => 'Boleh banget! Minimal 6 pcs bisa campur ukuran S sampai 3XL, bahkan bisa gabung ukuran anak dalam satu desain tim yang sama.',
            ],
            [
                'q' => 'Apa perbedaan bahan Drifit Airflow biasa dengan Jersey Setelan Embos?',
                'a' => 'Drifit Airflow memiliki pori micro-ventilation halus yang sangat ringan dan cepat kering. Sedangkan varian Embos menggunakan kain Drifit bermotif tekstur 3D timbul (jacquard/embos) untuk tampilan lebih eksklusif.',
            ],
            [
                'q' => 'Bagaimana jika ada salah cetak nama, nomor punggung, atau cacat jahitan?',
                'a' => 'Setiap jersey melewati tahap Quality Control sebelum packing. Apabila tetap ditemukan kesalahan produksi dari pihak kami (tidak sesuai mockup final), kami berikan garansi perbaikan atau cetak ulang.',
            ],
        ];
    @endphp

    <!-- Floating Pill Glassmorphism Navbar -->
    <div class="sticky top-4 z-50 px-3 sm:px-6 pointer-events-none">
        <header id="floatingNavPill" class="pointer-events-auto mx-auto max-w-6xl rounded-full bg-neutral-950/80 backdrop-blur-xl border border-white/10 shadow-2xl transition-all duration-300">
            <div class="px-4 sm:px-6 h-15 sm:h-16 flex items-center justify-between gap-4">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 group shrink-0">
                    <img src="{{ asset('images/logo-abs.png') }}" alt="Logo ABS Apparel" class="h-8 sm:h-9 w-auto object-contain transition duration-300 group-hover:scale-105">
                    <span class="font-display text-xl sm:text-2xl font-bold italic tracking-[0.12em] text-white uppercase leading-none">
                        APPAREL
                    </span>
                </a>

                <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-7 text-[11px] font-bold uppercase tracking-[0.16em] text-neutral-300">
                    <a href="#katalog" class="hover:text-white transition relative py-1 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-0 after:h-[2px] after:bg-crimson hover:after:w-full after:transition-all">Katalog</a>
                    <a href="#size-chart" class="hover:text-white transition relative py-1 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-0 after:h-[2px] after:bg-crimson hover:after:w-full after:transition-all">Size Chart</a>
                    <a href="#keunggulan" class="hover:text-white transition relative py-1 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-0 after:h-[2px] after:bg-crimson hover:after:w-full after:transition-all">Keunggulan</a>
                    <a href="#alur" class="hover:text-white transition relative py-1 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-0 after:h-[2px] after:bg-crimson hover:after:w-full after:transition-all">Alur PO</a>
                    <a href="#faq" class="hover:text-white transition relative py-1 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-0 after:h-[2px] after:bg-crimson hover:after:w-full after:transition-all">FAQ</a>
                    <a href="#kalkulator" class="hover:text-white transition relative py-1 after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-0 after:h-[2px] after:bg-crimson hover:after:w-full after:transition-all">Harga</a>
                </nav>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ url('/cek-pesanan') }}" class="group inline-flex items-center gap-1.5 sm:gap-2 bg-maroon hover:bg-maroon-light border border-white/15 text-white px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-full text-[10px] sm:text-[11px] font-extrabold uppercase tracking-[0.1em] sm:tracking-[0.14em] whitespace-nowrap transition duration-300 shadow-lg">
                        <span class="sm:hidden">Tracking PO</span>
                        <span class="hidden sm:inline">Cek Tracking PO</span>
                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <button type="button" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" class="lg:hidden inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/5 hover:bg-white/10 border border-white/15 text-white transition cursor-pointer">
                        <svg id="menuIconOpen" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg>
                        <svg id="menuIconClose" class="w-4 h-4 sm:w-5 sm:h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </header>

        <!-- Mobile Glass Drawer -->
        <div id="mobileMenu" class="pointer-events-auto hidden lg:hidden mx-auto max-w-6xl mt-2.5 rounded-3xl bg-neutral-950/95 backdrop-blur-xl border border-white/10 shadow-2xl overflow-hidden">
            <div class="p-4 flex flex-col gap-1 text-xs font-bold uppercase tracking-[0.15em] text-neutral-300">
                <a href="#katalog" class="mobile-nav-link px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white transition flex items-center justify-between">
                    <span>Katalog</span>
                    <span class="text-crimson">&rarr;</span>
                </a>
                <a href="#size-chart" class="mobile-nav-link px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white transition flex items-center justify-between">
                    <span>Size Chart</span>
                    <span class="text-crimson">&rarr;</span>
                </a>
                <a href="#keunggulan" class="mobile-nav-link px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white transition flex items-center justify-between">
                    <span>Keunggulan</span>
                    <span class="text-crimson">&rarr;</span>
                </a>
                <a href="#alur" class="mobile-nav-link px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white transition flex items-center justify-between">
                    <span>Alur PO</span>
                    <span class="text-crimson">&rarr;</span>
                </a>
                <a href="#faq" class="mobile-nav-link px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white transition flex items-center justify-between">
                    <span>Testimoni &amp; FAQ</span>
                    <span class="text-crimson">&rarr;</span>
                </a>
                <a href="#kalkulator" class="mobile-nav-link px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white transition flex items-center justify-between">
                    <span>Harga</span>
                    <span class="text-crimson">&rarr;</span>
                </a>
                <div class="pt-2 mt-1 border-t border-white/10">
                    <a href="{{ url('/cek-pesanan') }}" class="block w-full text-center bg-maroon hover:bg-maroon-light text-white py-3.5 rounded-full font-extrabold tracking-[0.16em] transition">
                        Cek Tracking PO
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="relative -mt-20 pt-36 pb-20 sm:pt-44 sm:pb-28 lg:pt-48 lg:pb-32 overflow-hidden bg-obsidian">
        <div class="absolute inset-0 z-0">
            @if(isset($heroBanner) && $heroBanner != '')
                <img src="{{ asset('images/' . $heroBanner) }}?v={{ @filemtime(public_path('images/' . basename($heroBanner))) ?: 1 }}" alt="ABS Apparel Hero Banner" class="w-full h-full object-cover object-center opacity-70 scale-[1.01]">
            @else
                <img src="{{ asset('images/hero_banner_1790086801.jpg') }}" alt="ABS Apparel Hero Banner" class="w-full h-full object-cover object-center opacity-70 scale-[1.01]">
            @endif
            <div class="absolute inset-0 bg-gradient-to-b from-obsidian/80 via-obsidian/55 to-obsidian"></div>
            <div class="absolute inset-0 bg-tech-grid opacity-70"></div>
        </div>

        <!-- Ambient Maroon Radial Depth -->
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[38rem] h-[28rem] rounded-full bg-maroon/30 blur-[120px] z-0"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-0 right-1/4 w-80 h-80 rounded-full bg-maroon/25 blur-[120px] z-0"></div>

        <!-- Technical Sportswear Blueprint Corner Crosshairs (SVG) -->
        <svg aria-hidden="true" class="pointer-events-none hidden md:block absolute top-28 left-8 w-24 h-24 text-white/15 z-10" viewBox="0 0 96 96" fill="none">
            <path d="M0 24V0H24" stroke="currentColor" stroke-width="1"/>
            <line x1="12" y1="6" x2="12" y2="18" stroke="#dc2626" stroke-width="1.2"/>
            <line x1="6" y1="12" x2="18" y2="12" stroke="#dc2626" stroke-width="1.2"/>
            <text x="26" y="15" fill="currentColor" font-size="8" font-family="monospace" letter-spacing="2">ABS-01</text>
        </svg>
        <svg aria-hidden="true" class="pointer-events-none hidden md:block absolute top-28 right-8 w-24 h-24 text-white/15 z-10" viewBox="0 0 96 96" fill="none">
            <path d="M96 24V0H72" stroke="currentColor" stroke-width="1"/>
            <circle cx="84" cy="12" r="3" stroke="#dc2626" stroke-width="1.2"/>
            <text x="22" y="15" fill="currentColor" font-size="8" font-family="monospace" letter-spacing="2">PRO-SPEC</text>
        </svg>

        <div class="relative z-10 max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full bg-white/[0.04] backdrop-blur-md border border-white/15 mb-7 shadow-lg">
                    <span class="w-1.5 h-1.5 rounded-full bg-crimson shrink-0"></span>
                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.16em] sm:tracking-[0.22em] text-neutral-200 whitespace-nowrap">
                        Custom Sportswear Manufacturer
                    </span>
                </div>

                <h1 class="font-display hero-display-title font-bold uppercase text-white mb-6 drop-shadow-2xl">
                    JERSEY CUSTOM
                    <span class="block mt-1">
                        <span class="text-crimson italic">LEVEL</span>
                        <span class="text-white"> PROFESSIONAL</span>
                    </span>
                </h1>

                <p class="text-neutral-300 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed mb-10 font-normal">
                    Vendor konveksi jersey buatan lokal kualitas standar liga. Menggunakan bahan Drifit Airflow anti-bakteri, teknik Fullprint Sublimasi HD, serta jahitan rantai presisi.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="#kalkulator" class="group w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-maroon hover:bg-maroon-light border border-white/15 text-white font-extrabold text-xs uppercase tracking-[0.18em] px-8 py-4 rounded-full transition duration-300 glow-maroon-soft">
                        <span>Hitung Simulasi Harga</span>
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="#katalog" class="group w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-white/[0.04] hover:bg-white/[0.1] backdrop-blur-md border border-white/15 hover:border-white/30 text-white font-extrabold text-xs uppercase tracking-[0.18em] px-8 py-4 rounded-full transition duration-300">
                        <span>Eksplor Katalog</span>
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                </div>
            </div>

            <!-- Floating Frosted Glass Technical Info Cards -->
            <div class="mt-14 lg:mt-16 grid grid-cols-1 sm:grid-cols-2 lg:flex lg:items-center lg:justify-between gap-4">
                <div class="bg-white/[0.03] backdrop-blur-md border border-white/10 rounded-2xl px-5 py-4 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-maroon/25 border border-maroon-light/40 flex items-center justify-center text-crimson shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l8 4v6c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V7l8-4z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4"/></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-crimson">Fabric Spec</p>
                        <p class="text-xs sm:text-sm font-bold text-white">Drifit Airflow &amp; Embos Jacquard 3D</p>
                    </div>
                </div>

                <div class="bg-white/[0.03] backdrop-blur-md border border-white/10 rounded-2xl px-5 py-4 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-maroon/25 border border-maroon-light/40 flex items-center justify-center text-crimson shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-crimson">Fast PO Track</p>
                        <p class="text-xs sm:text-sm font-bold text-white">Min. 6 Pcs &bull; Estimasi 7 Hari Kerja</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Infinite Marquee 1 -->
    <div class="bg-maroon border-y border-white/15 py-3.5 overflow-hidden relative z-20">
        <div class="marquee-wrapper">
            <div class="marquee-track marquee-left">
                @for($m = 0; $m < 4; $m++)
                    <div class="flex items-center shrink-0 font-display text-sm sm:text-base font-bold uppercase tracking-[0.2em] text-white">
                        <span class="px-5">JERSEY CUSTOM LEVEL PROFESSIONAL</span>
                        <span class="text-white/50">&bull;</span>
                        <span class="px-5">DRIFIT AIRFLOW ANTI-UV</span>
                        <span class="text-white/50">&bull;</span>
                        <span class="px-5">FULLPRINT SUBLIMASI HD</span>
                        <span class="text-white/50">&bull;</span>
                        <span class="px-5">MIN ORDER 6 PCS</span>
                        <span class="text-white/50">&bull;</span>
                        <span class="px-5">ESTIMASI 7 HARI</span>
                        <span class="text-white/50">&bull;</span>
                        <span class="px-5">GRATIS CUSTOM LOGO &amp; NAMESET</span>
                        <span class="text-white/50">&bull;</span>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Keunggulan Kami (#keunggulan) -->
    <section id="keunggulan" class="scroll-mt-28 bg-surface border-b border-neutral-800/80 py-20 sm:py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10">
            <div class="reveal flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-crimson block mb-2">Standar Manufaktur</span>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase tracking-tight text-white leading-none">
                        Keunggulan <span class="text-crimson italic">Kami</span>
                    </h2>
                </div>
                <p class="text-neutral-400 text-xs sm:text-sm max-w-md leading-relaxed">
                    Dikerjakan langsung di workshop ABS Apparel dengan kontrol kualitas ketat di setiap helai jahitan dan warna sublimasi.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="reveal reveal-delay-1 bg-card hover:bg-card-hover border border-neutral-800 hover:border-maroon-light/60 rounded-2xl p-6 transition duration-300 card-hover-maroon group relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-11 h-11 rounded-xl bg-maroon/20 border border-maroon/40 flex items-center justify-center text-crimson">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3l4 2 3-2 3 2 4-2 2 5-3 2v11H6V10L3 8l2-5z"/></svg>
                        </div>
                        <span class="font-display text-xs tracking-[0.2em] text-neutral-500">01</span>
                    </div>
                    <p class="font-display text-5xl font-bold text-white tracking-tight leading-none" data-counter-target="1000" data-counter-suffix="+">1.000+</p>
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-crimson mt-3">Jersey Diproduksi</p>
                    <p class="text-xs text-neutral-400 mt-1.5 leading-relaxed">Dipercaya tim futsal, sepak bola, basket, dan komunitas olahraga lokal.</p>
                </div>

                <div class="reveal reveal-delay-2 bg-card hover:bg-card-hover border border-neutral-800 hover:border-maroon-light/60 rounded-2xl p-6 transition duration-300 card-hover-maroon group relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-11 h-11 rounded-xl bg-maroon/20 border border-maroon/40 flex items-center justify-center text-crimson">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05L5.636 5.636m12.728 0l-1.414 1.414M7.05 16.95l-1.414 1.414M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                        </div>
                        <span class="font-display text-xs tracking-[0.2em] text-neutral-500">02</span>
                    </div>
                    <p class="font-display text-5xl font-bold text-white tracking-tight leading-none" data-counter-target="100" data-counter-suffix="%">100%</p>
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-crimson mt-3">Drifit Anti-UV</p>
                    <p class="text-xs text-neutral-400 mt-1.5 leading-relaxed">Sirkulasi udara optimal, cepat menyerap keringat, dan warna anti luntur.</p>
                </div>

                <div class="reveal reveal-delay-3 bg-card hover:bg-card-hover border border-neutral-800 hover:border-maroon-light/60 rounded-2xl p-6 transition duration-300 card-hover-maroon group relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-11 h-11 rounded-xl bg-maroon/20 border border-maroon/40 flex items-center justify-center text-crimson">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="font-display text-xs tracking-[0.2em] text-neutral-500">03</span>
                    </div>
                    <p class="font-display text-5xl font-bold text-white tracking-tight leading-none">6 PCS</p>
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-crimson mt-3">Minimal Order</p>
                    <p class="text-xs text-neutral-400 mt-1.5 leading-relaxed">Fleksibel untuk skuad kecil maupun klub besar, bebas campur ukuran dewasa &amp; anak.</p>
                </div>

                <div class="reveal reveal-delay-4 bg-card hover:bg-card-hover border border-neutral-800 hover:border-maroon-light/60 rounded-2xl p-6 transition duration-300 card-hover-maroon group relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-11 h-11 rounded-xl bg-maroon/20 border border-maroon/40 flex items-center justify-center text-crimson">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span class="font-display text-xs tracking-[0.2em] text-neutral-500">04</span>
                    </div>
                    <p class="font-display text-5xl font-bold text-white tracking-tight leading-none">7 HARI</p>
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-crimson mt-3">Estimasi Selesai</p>
                    <p class="text-xs text-neutral-400 mt-1.5 leading-relaxed">Tepat waktu dengan status pengerjaan yang bisa dilacak secara real-time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Produk (#katalog) — Editorial Poster Interactive Carousel + Slide/Grid Toggle -->
    <section id="katalog" class="scroll-mt-28 bg-obsidian py-20 sm:py-28 relative overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute top-1/2 -left-24 w-96 h-96 rounded-full bg-maroon/20 blur-[130px]"></div>

        <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10">
            <div class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10 pb-8 border-b border-neutral-800">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-crimson block mb-2">Lookbook Collection</span>
                    <h2 class="font-display text-4xl sm:text-6xl font-bold uppercase tracking-tight text-white leading-none">
                        Katalog <span class="text-stroke-white">Jersey</span>
                    </h2>
                    <p class="text-neutral-400 text-xs sm:text-sm max-w-lg mt-3 leading-relaxed">
                        Geser kartu secara horizontal atau ubah ke tampilan grid. Klik kartu untuk melihat detail bahan &amp; kelengkapan paket, atau langsung order via WhatsApp.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="inline-flex items-center p-1 rounded-full bg-white/[0.04] border border-white/10" role="group" aria-label="Mode tampilan katalog">
                        <button type="button" id="catalogModeSlide" class="px-4 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-maroon text-white transition cursor-pointer">
                            Slide
                        </button>
                        <button type="button" id="catalogModeGrid" class="px-4 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider text-neutral-400 hover:text-white transition cursor-pointer">
                            Grid
                        </button>
                    </div>

                    <div id="catalogNavButtons" class="flex items-center gap-2">
                        <button type="button" id="catalogPrev" aria-label="Produk sebelumnya" class="w-11 h-11 rounded-full bg-white/[0.05] hover:bg-maroon border border-white/15 hover:border-maroon-light text-white flex items-center justify-center transition duration-300 backdrop-blur-md cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" id="catalogNext" aria-label="Produk berikutnya" class="w-11 h-11 rounded-full bg-white/[0.05] hover:bg-maroon border border-white/15 hover:border-maroon-light text-white flex items-center justify-center transition duration-300 backdrop-blur-md cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            @if(isset($products) && count($products) > 0)
                <div id="catalogTrack" class="carousel-track no-scrollbar flex gap-6 overflow-x-auto pb-4 -mx-1 px-1">
                    @foreach($products as $idx => $p)
                        @php
                            $cardNo = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            $formattedPrice = number_format($p->base_price, 0, ',', '.');
                            $productImgUrl = !empty($p->image)
                                ? asset('images/products/' . $p->image) . '?v=' . (@filemtime(public_path('images/products/' . basename($p->image))) ?: 1)
                                : '';
                            $catLabel = $p->displayCategory();
                            $matLabel = $p->displayMaterial();
                            $descLabel = $p->displayDescription();
                            $scopeLabel = $p->packageScopeLabel();
                        @endphp
                        <article
                            class="product-card carousel-slide shrink-0 w-[85vw] sm:w-[340px] lg:w-[375px] bg-card border border-neutral-800 hover:border-maroon-light/80 hover:bg-card-hover rounded-2xl overflow-hidden transition duration-500 group cursor-pointer flex flex-col justify-between card-hover-maroon"
                            data-product-id="{{ $p->id }}"
                            data-product-name="{{ $p->product_name }}"
                            data-product-category="{{ $catLabel }}"
                            data-product-material="{{ $matLabel }}"
                            data-product-scope="{{ $scopeLabel }}"
                            data-product-description="{{ $descLabel }}"
                            data-product-price="{{ $formattedPrice }}"
                            data-product-raw-price="{{ $p->base_price }}"
                            data-product-image="{{ $productImgUrl }}"
                        >
                            <!-- Poster Editorial Top Header -->
                            <div class="px-5 pt-5 pb-3.5 border-b border-neutral-800/90">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-[9.5px] font-extrabold uppercase tracking-[0.18em] px-2.5 py-0.5 rounded-full bg-maroon/25 text-red-300 border border-crimson/35">
                                        {{ $catLabel }}
                                    </span>
                                    <span class="font-display text-lg font-bold text-stroke-white shrink-0 leading-none">
                                        {{ $cardNo }}
                                    </span>
                                </div>
                                <h3 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight text-white group-hover:text-crimson transition leading-[1.04] line-clamp-2">
                                    {{ $p->product_name }}
                                </h3>
                                <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.1em] text-neutral-400 whitespace-nowrap">
                                    <span class="truncate">{{ $scopeLabel }}</span>
                                    <span class="text-crimson shrink-0">&#9830;</span>
                                    <span>FULL SUBLIM</span>
                                    <span class="text-crimson shrink-0">&#9830;</span>
                                    <span>MIN 6 PCS</span>
                                </div>
                            </div>

                            <!-- Center Full Lookbook Photo -->
                            <div class="aspect-[4/5] bg-neutral-900 relative overflow-hidden flex items-center justify-center">
                                @if(!empty($p->image))
                                    <img
                                        src="{{ $productImgUrl }}"
                                        alt="{{ $p->product_name }}"
                                        loading="lazy"
                                        draggable="false"
                                        class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700 ease-out"
                                    >
                                @else
                                    <div class="w-full h-full bg-tech-grid flex flex-col items-center justify-center p-8 text-center relative">
                                        <svg class="w-28 h-28 text-neutral-700 mb-3" viewBox="0 0 120 120" fill="none">
                                            <path d="M36 22L48 16H72L84 22L104 38L94 56L84 50V104H36V50L26 56L16 38L36 22Z" stroke="currentColor" stroke-width="2" fill="rgba(128,0,0,0.08)"/>
                                            <path d="M48 16C52 24 68 24 72 16" stroke="#dc2626" stroke-width="2"/>
                                        </svg>
                                        <span class="font-display text-2xl font-bold italic tracking-[0.18em] text-neutral-500 uppercase">ABS APPAREL</span>
                                        <span class="text-[10px] uppercase tracking-[0.2em] text-neutral-600 mt-1">Custom Sportswear</span>
                                    </div>
                                @endif

                                <div class="absolute inset-0 bg-gradient-to-t from-obsidian/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-5 pointer-events-none">
                                    <span class="w-full text-center py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-extrabold uppercase tracking-[0.16em] text-white">
                                        Lihat Detail Spesifikasi
                                    </span>
                                </div>
                            </div>

                            <!-- Bottom Price & Dual Actions -->
                            <div class="p-5 bg-card space-y-4">
                                <p class="text-[11px] text-neutral-400 leading-relaxed line-clamp-2">
                                    {{ $descLabel }}
                                </p>

                                <div class="flex items-end justify-between gap-3 pt-1">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-neutral-500 block">Harga Dasar</span>
                                        <div class="flex items-baseline gap-1 mt-0.5">
                                            <span class="font-display text-3xl font-bold text-white">Rp {{ $formattedPrice }}</span>
                                            <span class="text-[11px] text-neutral-400">/pcs</span>
                                        </div>
                                    </div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-crimson group-hover:translate-x-0.5 transition inline-flex items-center gap-1">
                                        Detail &rarr;
                                    </span>
                                </div>

                                <button
                                    type="button"
                                    onclick="orderProdukWa(event, '{{ addslashes($p->product_name) }}', '{{ $formattedPrice }}')"
                                    class="w-full py-3 px-4 rounded-xl bg-emerald-600/15 hover:bg-emerald-600 border border-emerald-500/40 hover:border-emerald-500 text-emerald-300 hover:text-white text-[11px] font-extrabold uppercase tracking-[0.15em] transition duration-300 flex items-center justify-center gap-2 cursor-pointer"
                                >
                                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                    <span>Order via WhatsApp</span>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div id="catalogDots" class="mt-6 flex items-center justify-center gap-2">
                    @foreach($products as $idx => $p)
                        <button type="button" data-slide-index="{{ $idx }}" aria-label="Geser ke produk {{ $idx + 1 }}" class="catalog-dot h-2 rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-8 bg-crimson' : 'w-2 bg-neutral-700 hover:bg-neutral-500' }}"></button>
                    @endforeach
                </div>
            @else
                <div class="bg-card border border-neutral-800 rounded-2xl py-20 px-6 text-center">
                    <p class="text-neutral-500 text-sm italic">Belum ada produk jersey di dalam katalog.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Panduan Ukuran / Size Chart (#size-chart) — Tab Dewasa & Anak + Interactive Vector Jersey SVG -->
    <section id="size-chart" class="scroll-mt-28 bg-surface border-y border-neutral-800/80 py-20 sm:py-28 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10">
            <div class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-crimson block mb-2">Technical Fit Blueprint</span>
                    <h2 class="font-display text-4xl sm:text-6xl font-bold uppercase tracking-tight text-white leading-none">
                        Panduan <span class="text-crimson italic">Ukuran</span>
                    </h2>
                    <p class="text-neutral-400 text-xs sm:text-sm max-w-lg mt-3 leading-relaxed">
                        Tersedia standar ukuran <strong class="text-white">Dewasa (S–3XL)</strong> dan <strong class="text-white">Anak (XS–XL)</strong>. Hover atau klik baris ukuran untuk melihat simulasi dimensi pada diagram jersey.
                    </p>
                </div>

                <!-- Tab Switcher Dewasa | Anak -->
                <div class="inline-flex items-center p-1 rounded-full bg-white/[0.04] border border-white/10 w-fit" role="tablist" aria-label="Kategori ukuran jersey">
                    <button type="button" id="sizeTabAdult" role="tab" aria-selected="true" class="px-5 py-2 rounded-full text-xs font-extrabold uppercase tracking-[0.14em] bg-maroon text-white transition cursor-pointer">
                        Dewasa (S–3XL)
                    </button>
                    <button type="button" id="sizeTabKids" role="tab" aria-selected="false" class="px-5 py-2 rounded-full text-xs font-extrabold uppercase tracking-[0.14em] text-neutral-400 hover:text-white transition cursor-pointer">
                        Anak (XS–XL)
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Interactive Vector Jersey Blueprint (Left) -->
                <div class="reveal lg:col-span-5 bg-card border border-neutral-800 rounded-3xl p-6 sm:p-7 flex flex-col justify-between relative overflow-hidden bg-tech-dots">
                    <div class="space-y-3 mb-4">
                        <div class="flex items-baseline justify-between gap-3">
                            <div>
                                <p id="svgCategoryTag" class="text-[10px] font-bold uppercase tracking-[0.22em] text-neutral-500">Standar Dewasa</p>
                                <p class="font-display text-3xl font-bold uppercase text-white leading-none mt-1">
                                    SIZE <span id="svgSizeLabel" class="text-crimson">M</span>
                                </p>
                            </div>
                            <span class="text-[10px] font-mono uppercase tracking-[0.16em] text-neutral-500">Klik Ukuran</span>
                        </div>
                        <div id="sizePillsContainer" class="grid grid-cols-6 gap-1.5" role="group" aria-label="Pilih ukuran cepat">
                            @foreach($sizeChartAdult as $row)
                                <button
                                    type="button"
                                    data-size-pick="{{ $row['size'] }}"
                                    class="size-pill py-1.5 rounded-lg text-[11px] font-bold font-mono border text-center transition cursor-pointer {{ $row['size'] === 'M' ? 'bg-maroon text-white border-crimson' : 'bg-obsidian text-neutral-400 border-neutral-800 hover:border-neutral-600 hover:text-white' }}"
                                >
                                    {{ $row['size'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Custom Technical Jersey SVG Diagram -->
                    <div class="my-2 flex items-center justify-center">
                        <svg id="jerseyBlueprintSvg" viewBox="0 0 340 330" class="w-full max-w-[300px] h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Diagram panduan ukuran jersey ABS Apparel">
                            <defs>
                                <linearGradient id="jerseyBodyFill" x1="170" y1="32" x2="170" y2="292" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#1f1f1f"/>
                                    <stop offset="100%" stop-color="#111111"/>
                                </linearGradient>
                                <marker id="arrowRed" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                                    <path d="M 0 1.5 L 9 5 L 0 8.5 z" fill="#dc2626"/>
                                </marker>
                            </defs>

                            <path d="M108 42 L136 30 C148 44 192 44 204 30 L232 42 L292 86 L264 134 L232 114 L232 288 L108 288 L108 114 L76 134 L48 86 Z"
                                  fill="url(#jerseyBodyFill)" stroke="#404040" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M136 30 L170 64 L204 30" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M144 34 L170 57 L196 34" stroke="#525252" stroke-width="1" stroke-dasharray="3 3"/>
                            <path d="M126 36 L108 114" stroke="#2e2e2e" stroke-width="1.2" stroke-dasharray="4 4"/>
                            <path d="M214 36 L232 114" stroke="#2e2e2e" stroke-width="1.2" stroke-dasharray="4 4"/>
                            <line x1="108" y1="274" x2="232" y2="274" stroke="#2e2e2e" stroke-width="1.2" stroke-dasharray="4 3"/>
                            <text x="196" y="102" fill="#dc2626" font-family="Oswald, sans-serif" font-weight="700" font-size="11" letter-spacing="1.5" opacity="0.85">ABS</text>

                            <g id="svgWidthGroup">
                                <line x1="112" y1="138" x2="228" y2="138" stroke="#dc2626" stroke-width="2" marker-start="url(#arrowRed)" marker-end="url(#arrowRed)" class="svg-measure-line"/>
                                <line x1="108" y1="126" x2="108" y2="150" stroke="#dc2626" stroke-width="1.2" opacity="0.6"/>
                                <line x1="232" y1="126" x2="232" y2="150" stroke="#dc2626" stroke-width="1.2" opacity="0.6"/>
                                <rect x="128" y="148" width="84" height="24" rx="12" fill="#800000" stroke="#dc2626" stroke-width="1"/>
                                <text id="svgWidthValue" x="170" y="164" text-anchor="middle" fill="#ffffff" font-family="Montserrat, sans-serif" font-weight="800" font-size="11">50 cm</text>
                                <text x="170" y="130" text-anchor="middle" fill="#a3a3a3" font-family="Montserrat, sans-serif" font-weight="700" font-size="9" letter-spacing="1.2">LEBAR DADA</text>
                            </g>

                            <g id="svgLengthGroup">
                                <line x1="258" y1="36" x2="258" y2="284" stroke="#dc2626" stroke-width="2" marker-start="url(#arrowRed)" marker-end="url(#arrowRed)" class="svg-measure-line"/>
                                <line x1="220" y1="34" x2="268" y2="34" stroke="#dc2626" stroke-width="1.2" opacity="0.55" stroke-dasharray="3 3"/>
                                <line x1="236" y1="288" x2="268" y2="288" stroke="#dc2626" stroke-width="1.2" opacity="0.55" stroke-dasharray="3 3"/>
                                <rect x="266" y="146" width="66" height="26" rx="13" fill="#0a0a0a" stroke="#dc2626" stroke-width="1.2"/>
                                <text id="svgLengthValue" x="299" y="163" text-anchor="middle" fill="#ffffff" font-family="Montserrat, sans-serif" font-weight="800" font-size="11">70 cm</text>
                                <text x="299" y="138" text-anchor="middle" fill="#a3a3a3" font-family="Montserrat, sans-serif" font-weight="700" font-size="8.5" letter-spacing="1">PANJANG</text>
                            </g>
                        </svg>
                    </div>

                    <div class="mt-2 pt-4 border-t border-neutral-800 flex items-center justify-between gap-3 text-xs">
                        <span class="text-neutral-400 uppercase font-bold tracking-wider text-[10px]">Rekomendasi Postur</span>
                        <span id="svgPostureValue" class="font-semibold text-white text-right">BB 55 - 65 kg | TB 160 - 170 cm</span>
                    </div>
                </div>

                <!-- Size Chart Tables (Right: Dewasa & Anak) -->
                <div class="reveal reveal-delay-1 lg:col-span-7 bg-card border border-neutral-800 rounded-3xl p-6 sm:p-8 flex flex-col justify-between shadow-2xl">
                    <div class="overflow-x-auto">
                        <!-- Table Dewasa -->
                        <table id="sizeTableAdult" class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-maroon bg-maroon/20 text-white text-[11px] font-extrabold uppercase tracking-[0.14em]">
                                    <th class="p-4 rounded-tl-xl">Size</th>
                                    <th class="p-4">Lebar Dada (cm)</th>
                                    <th class="p-4">Panjang Badan (cm)</th>
                                    <th class="p-4 rounded-tr-xl">Rekomendasi Postur</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-800/80 text-sm font-medium">
                                @foreach($sizeChartAdult as $row)
                                    <tr
                                        class="size-row cursor-pointer transition duration-200 {{ $row['size'] === 'M' ? 'bg-maroon/15' : 'hover:bg-white/[0.03]' }}"
                                        data-group="adult"
                                        data-size="{{ $row['size'] }}"
                                        data-width="{{ $row['width'] }}"
                                        data-length="{{ $row['length'] }}"
                                        data-posture="{{ $row['posture'] }}"
                                    >
                                        <td class="p-4 font-display font-bold text-xl text-crimson">{{ $row['size'] }}</td>
                                        <td class="p-4 text-white font-semibold">{{ $row['width'] }}</td>
                                        <td class="p-4 text-white font-semibold">{{ $row['length'] }}</td>
                                        <td class="p-4 text-neutral-400 text-xs">{{ $row['posture'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Table Anak -->
                        <table id="sizeTableKids" class="hidden w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-maroon bg-maroon/20 text-white text-[11px] font-extrabold uppercase tracking-[0.14em]">
                                    <th class="p-4 rounded-tl-xl">Size Anak</th>
                                    <th class="p-4">Lebar Dada (cm)</th>
                                    <th class="p-4">Panjang Badan (cm)</th>
                                    <th class="p-4 rounded-tr-xl">Estimasi Usia &amp; BB</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-800/80 text-sm font-medium">
                                @foreach($sizeChartKids as $row)
                                    <tr
                                        class="size-row cursor-pointer transition duration-200 {{ $row['size'] === 'M' ? 'bg-maroon/15' : 'hover:bg-white/[0.03]' }}"
                                        data-group="kids"
                                        data-size="{{ $row['size'] }}"
                                        data-width="{{ $row['width'] }}"
                                        data-length="{{ $row['length'] }}"
                                        data-posture="{{ $row['posture'] }}"
                                    >
                                        <td class="p-4 font-display font-bold text-xl text-crimson">{{ $row['size'] }}</td>
                                        <td class="p-4 text-white font-semibold">{{ $row['width'] }}</td>
                                        <td class="p-4 text-white font-semibold">{{ $row['length'] }}</td>
                                        <td class="p-4 text-neutral-400 text-xs">{{ $row['posture'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 pt-4 border-t border-neutral-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-neutral-400">
                        <p class="italic">*Lebar dada diukur dari ketiak kiri ke ketiak kanan. Panjang diukur dari bahu ke bawah.</p>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-crimson shrink-0">Toleransi &plusmn; 1 cm</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7 Tahapan Produksi PO (#alur) — Tersinkronisasi Penuh dengan Admin & Tracking -->
    <section id="alur" class="scroll-mt-28 bg-obsidian py-20 sm:py-28 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-crimson block mb-2">Production Workflow</span>
                    <h2 class="font-display text-4xl sm:text-6xl font-bold uppercase tracking-tight text-white leading-none">
                        7 Tahapan <span class="text-crimson italic">Produksi PO</span>
                    </h2>
                    <p class="text-neutral-400 text-xs sm:text-sm mt-3 max-w-xl leading-relaxed">
                        Transparansi penuh yang tersinkronisasi langsung dengan sistem pelacakan PO real-time kami dari validasi desain hingga pengiriman paket.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ url('/cek-pesanan') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/[0.04] hover:bg-maroon border border-white/15 hover:border-maroon-light text-[11px] font-extrabold uppercase tracking-[0.14em] text-white transition">
                        <span>Lacak PO</span>
                        <span>&rarr;</span>
                    </a>
                    <button type="button" id="alurPrev" aria-label="Tahap sebelumnya" class="w-11 h-11 rounded-full bg-white/[0.05] hover:bg-maroon border border-white/15 text-white flex items-center justify-center transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" id="alurNext" aria-label="Tahap berikutnya" class="w-11 h-11 rounded-full bg-white/[0.05] hover:bg-maroon border border-white/15 text-white flex items-center justify-center transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <div id="alurTrack" class="carousel-track no-scrollbar flex gap-5 overflow-x-auto pb-4 -mx-1 px-1">
                @foreach($alurProduksi as $idx => $step)
                    @php
                        $stepNo = $step['no'] ?? str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                        $isFinalStep = $idx === count($alurProduksi) - 1;
                    @endphp
                    <div class="carousel-slide shrink-0 w-[82vw] sm:w-[300px] lg:w-[315px] rounded-2xl p-6 sm:p-7 relative overflow-hidden flex flex-col justify-between transition duration-300 group {{ $isFinalStep ? 'bg-maroon/20 border border-crimson/50 hover:border-crimson' : 'bg-card border border-neutral-800 hover:border-maroon-light/70 hover:bg-card-hover' }}">
                        <span aria-hidden="true" class="font-display text-8xl font-bold absolute -right-2 -bottom-4 select-none pointer-events-none {{ $isFinalStep ? 'text-stroke-maroon' : 'text-stroke-subtle group-hover:text-stroke-maroon' }} transition">
                            {{ $stepNo }}
                        </span>

                        <div>
                            <div class="flex items-center justify-between gap-3 mb-6">
                                <div class="w-11 h-11 rounded-xl {{ $isFinalStep ? 'bg-maroon text-white border border-crimson/60' : 'bg-white/[0.04] text-crimson border border-white/10 group-hover:bg-maroon group-hover:text-white' }} flex items-center justify-center transition duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $stepIconMap[$idx] ?? $stepIconMap[0] !!}</svg>
                                </div>
                                <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] px-2.5 py-1 rounded-full {{ $isFinalStep ? 'bg-crimson text-white' : 'bg-white/[0.04] text-neutral-400 border border-white/10' }}">
                                    {{ $step['tag'] ?? 'Tahap ' . $stepNo }}
                                </span>
                            </div>

                            <span class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-crimson block">
                                {{ $isFinalStep ? 'Tahap Final' : 'Tahap ' . $stepNo }}
                            </span>
                            <h3 class="font-display text-2xl font-bold uppercase tracking-wide text-white mt-1">
                                {{ $step['title'] }}
                            </h3>
                            @if(!empty($step['subtitle']))
                                <p class="text-[11px] font-semibold text-neutral-300 mt-0.5">{{ $step['subtitle'] }}</p>
                            @endif
                            <p class="text-xs text-neutral-400 mt-2.5 leading-relaxed relative z-10">
                                {{ $step['description'] }}
                            </p>
                        </div>

                        <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between text-[10px] font-bold uppercase tracking-[0.18em] text-neutral-500 relative z-10">
                            <span>Step {{ $stepNo }} / 07</span>
                            <span class="text-crimson font-mono">ABS-QC</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimoni Tim & FAQ Pre-Order (#faq) -->
    <section id="faq" class="scroll-mt-28 bg-surface border-t border-neutral-800/80 py-20 sm:py-28 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-20">
            <!-- Testimoni Tim -->
            <div>
                <div class="reveal flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-crimson block mb-2">Dipercaya Komunitas &amp; Klub</span>
                        <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase tracking-tight text-white leading-none">
                            Kata <span class="text-crimson italic">Tim Mereka</span>
                        </h2>
                    </div>
                    <p class="text-neutral-400 text-xs sm:text-sm max-w-md leading-relaxed">
                        Pengalaman nyata dari kapten tim futsal, pelatih SSB junior, dan komunitas yang sudah mempercayakan jersey custom ke ABS Apparel.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($testimonials as $idx => $t)
                        <div class="reveal reveal-delay-{{ $idx + 1 }} bg-card border border-neutral-800 hover:border-maroon-light/50 rounded-2xl p-6 flex flex-col justify-between gap-5 transition duration-300">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <div class="flex items-center gap-1 text-crimson" aria-label="Rating 5 dari 5">
                                        @for($s = 0; $s < 5; $s++)
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <span class="text-[10px] font-mono uppercase tracking-wider text-neutral-500">Verified PO</span>
                                </div>
                                <p class="text-xs sm:text-sm text-neutral-300 leading-relaxed">
                                    &ldquo;{{ $t['quote'] }}&rdquo;
                                </p>
                            </div>
                            <div class="pt-4 border-t border-neutral-800">
                                <p class="font-display text-lg font-bold uppercase text-white leading-tight">{{ $t['team'] }}</p>
                                <p class="text-[11px] text-crimson font-semibold mt-0.5">{{ $t['order'] }}</p>
                                <p class="text-[11px] text-neutral-500 mt-1">{{ $t['person'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- FAQ Accordion -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start pt-4 border-t border-neutral-800/80">
                <div class="reveal lg:col-span-4 space-y-4">
                    <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-crimson block">Tanya Jawab</span>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase tracking-tight text-white leading-none">
                        FAQ <span class="text-crimson italic">Pre-Order</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed">
                        Masih ragu soal bahan, desain, atau sistem DP? Jawaban singkat dari pertanyaan yang paling sering ditanyakan pelanggan kami.
                    </p>
                </div>

                <div class="reveal reveal-delay-1 lg:col-span-8 space-y-3">
                    @foreach($faqs as $fIdx => $faq)
                        <div class="faq-item bg-card border border-neutral-800 rounded-2xl overflow-hidden transition duration-200 {{ $fIdx === 0 ? 'border-maroon-light/50' : '' }}">
                            <button type="button" class="faq-toggle w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer" aria-expanded="{{ $fIdx === 0 ? 'true' : 'false' }}">
                                <span class="text-xs sm:text-sm font-bold text-white">{{ $faq['q'] }}</span>
                                <svg class="faq-chevron w-4 h-4 text-crimson shrink-0 transition-transform duration-300 {{ $fIdx === 0 ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="faq-panel px-6 pb-5 text-xs text-neutral-400 leading-relaxed {{ $fIdx === 0 ? '' : 'hidden' }}">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Kalkulator Harga & Order (#kalkulator) -->
    <section id="kalkulator" class="scroll-mt-28 bg-obsidian border-t border-neutral-800/80 py-20 sm:py-28 relative overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[36rem] h-[22rem] rounded-full bg-maroon/25 blur-[120px]"></div>

        <div class="max-w-6xl mx-auto px-5 sm:px-8 relative z-10">
            <div class="reveal text-center max-w-2xl mx-auto mb-12">
                <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-crimson block mb-2">Instant Order Estimator</span>
                <h2 class="font-display text-4xl sm:text-6xl font-bold uppercase tracking-tight text-white leading-none">
                    Kalkulator <span class="text-crimson italic">Harga &amp; Order</span>
                </h2>
                <p class="text-neutral-400 text-xs sm:text-sm mt-3">
                    Pilih model jersey dan jumlah pesanan tim Anda untuk melihat estimasi biaya seketika, lalu langsung konsultasi via WhatsApp.
                </p>
            </div>

            <div class="reveal bg-card/90 backdrop-blur-md border border-white/10 rounded-3xl p-6 sm:p-10 shadow-2xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <div class="lg:col-span-7 flex flex-col justify-between gap-6">
                    <div class="space-y-6">
                        <div>
                            <label for="produk" class="block text-[11px] font-extrabold uppercase tracking-[0.18em] text-neutral-400 mb-2.5">
                                Pilih Model Jersey
                            </label>
                            <select id="produk" class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 text-white rounded-xl px-4 py-4 focus:outline-none focus:border-crimson transition text-xs sm:text-sm font-semibold">
                                @if(isset($products) && count($products) > 0)
                                    @foreach($products as $p)
                                        <option value="{{ $p->base_price }}" data-product-id="{{ $p->id }}" data-product-name="{{ $p->product_name }}" class="bg-obsidian text-white">
                                            {{ $p->product_name }} - Rp {{ number_format($p->base_price, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="0" data-product-id="" class="bg-obsidian text-white">Tidak ada produk tersedia</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label for="jumlah" class="block text-[11px] font-extrabold uppercase tracking-[0.18em] text-neutral-400 mb-2.5">
                                Jumlah Order (Min. 6 Pcs)
                            </label>
                            <input
                                type="number"
                                id="jumlah"
                                min="6"
                                value="12"
                                inputmode="numeric"
                                class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 text-white rounded-xl px-4 py-4 focus:outline-none focus:border-crimson transition text-sm font-extrabold"
                            >
                            <p id="jumlah_warning" class="text-[11px] text-amber-400 font-semibold mt-2 hidden">
                                Minimal pemesanan adalah 6 pcs. Estimasi dihitung menggunakan minimum 6 pcs.
                            </p>

                            <div class="flex flex-wrap items-center gap-2 mt-3.5">
                                <span class="text-[11px] text-neutral-500 font-semibold mr-1">Cepat:</span>
                                @foreach([6, 12, 18, 24, 30] as $presetQty)
                                    <button type="button" data-qty-preset="{{ $presetQty }}" class="qty-preset px-3.5 py-1.5 rounded-full bg-white/[0.04] hover:bg-maroon border border-white/10 hover:border-maroon-light text-[11px] font-bold text-neutral-200 hover:text-white transition cursor-pointer">
                                        {{ $presetQty }} pcs
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="pt-5 border-t border-neutral-800 grid grid-cols-1 sm:grid-cols-3 gap-3 text-[11px] text-neutral-400">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-crimson shrink-0"></span>
                            <span>Free Custom Logo &amp; Nameset</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-crimson shrink-0"></span>
                            <span>Bebas Campur Size Dewasa/Anak</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-crimson shrink-0"></span>
                            <span>DP 50% Mulai Produksi</span>
                        </div>
                    </div>
                </div>

                <!-- Frosted Glass Result Card -->
                <div class="lg:col-span-5 bg-white/[0.03] backdrop-blur-md border border-white/10 rounded-2xl p-6 sm:p-7 flex flex-col justify-between gap-6">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-crimson pb-3 border-b border-white/10">
                            Ringkasan Estimasi
                        </p>

                        <dl class="mt-4 space-y-3 text-xs">
                            <div class="flex justify-between gap-3">
                                <dt class="text-neutral-400">Varian Dipilih</dt>
                                <dd id="summary_product" class="font-bold text-white text-right">-</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-neutral-400">Harga Satuan</dt>
                                <dd id="summary_unit_price" class="font-bold text-white tabular-nums">Rp 0</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-neutral-400">Jumlah Dihitung</dt>
                                <dd id="summary_qty" class="font-bold text-white tabular-nums">12 pcs</dd>
                            </div>
                        </dl>

                        <div class="mt-6 pt-5 border-t border-white/10">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-neutral-400">Estimasi Total Biaya</p>
                            <p id="total_harga" class="font-display text-4xl sm:text-5xl font-bold text-white tracking-tight mt-1 tabular-nums">
                                Rp 0
                            </p>
                        </div>
                    </div>

                    <button type="button" onclick="pesanWa()" class="group w-full bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-4 rounded-xl font-extrabold text-xs uppercase tracking-[0.16em] transition duration-300 flex items-center justify-center gap-2.5 shadow-xl cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        <span>Konsultasi &amp; Order via WhatsApp</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Infinite Marquee 2 -->
    <div class="bg-surface border-y border-neutral-800 py-5 overflow-hidden">
        <div class="marquee-wrapper">
            <div class="marquee-track marquee-right">
                @for($m = 0; $m < 4; $m++)
                    <div class="flex items-center shrink-0 font-display text-lg sm:text-2xl font-bold uppercase tracking-[0.16em]">
                        <span class="px-6 text-white">ABS APPAREL</span>
                        <span class="text-crimson">&bull;</span>
                        <span class="px-6 text-stroke-white">CUSTOM SPORTSWEAR MANUFACTURER</span>
                        <span class="text-crimson">&bull;</span>
                        <span class="px-6 text-white">CEK TRACKING PO REAL-TIME</span>
                        <span class="text-crimson">&bull;</span>
                        <span class="px-6 text-stroke-white">KUALITAS STANDAR LIGA</span>
                        <span class="text-crimson">&bull;</span>
                        <span class="px-6 text-white">ORDER VIA WHATSAPP</span>
                        <span class="text-crimson">&bull;</span>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Modal Detail Produk (#productModal) -->
    <div id="productModal" class="fixed inset-0 bg-black/85 backdrop-blur-md z-50 hidden flex items-center justify-center p-4">
        <div class="bg-card border border-white/15 rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl relative grid grid-cols-1 md:grid-cols-2">
            <button type="button" onclick="tutupModal()" aria-label="Tutup modal produk" class="absolute top-4 right-4 z-10 w-9 h-9 rounded-full bg-obsidian/90 hover:bg-maroon border border-white/15 text-white font-bold text-xl flex items-center justify-center transition cursor-pointer">
                &times;
            </button>

            <div id="modalImageContainer" class="aspect-[4/5] md:aspect-auto bg-neutral-900 flex items-center justify-center overflow-hidden border-b md:border-b-0 md:border-r border-neutral-800">
                <!-- Foto dimuat dinamis via DOM API -->
            </div>

            <div class="p-6 sm:p-7 flex flex-col justify-between gap-6">
                <div>
                    <span id="modalCategory" class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-crimson block mb-1">Spesifikasi Varian</span>
                    <h3 id="modalTitle" class="font-display text-3xl font-bold uppercase tracking-wide text-white leading-tight">Nama Produk</h3>
                    <p id="modalPrice" class="font-display text-2xl font-bold text-crimson mt-1.5">Rp 0 /pcs</p>
                    <p id="modalDescription" class="text-xs text-neutral-400 mt-3 leading-relaxed"></p>

                    <div class="border-t border-neutral-800 mt-4 pt-4 space-y-2.5 text-xs text-neutral-300">
                        <p class="flex justify-between gap-3"><strong class="text-neutral-500 uppercase">Bahan Utama:</strong> <span id="modalMaterial" class="text-right font-semibold text-white">Drifit Airflow Premium</span></p>
                        <p class="flex justify-between gap-3"><strong class="text-neutral-500 uppercase">Kelengkapan:</strong> <span id="modalScope" class="text-right font-semibold text-white">Baju + Celana</span></p>
                        <p class="flex justify-between gap-3"><strong class="text-neutral-500 uppercase">Metode Cetak:</strong> <span class="text-right font-semibold text-white">Fullprint Sublimasi HD</span></p>
                        <p class="flex justify-between gap-3"><strong class="text-neutral-500 uppercase">Min. Order:</strong> <span class="text-right font-semibold text-white">6 Pcs (Bisa Campur Size)</span></p>
                        <p class="flex justify-between gap-3"><strong class="text-neutral-500 uppercase">Bonus:</strong> <span class="text-right font-semibold text-white">Free Custom Logo &amp; Nameset</span></p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="tutupModal()" class="w-2/5 bg-neutral-800 hover:bg-neutral-700 py-3.5 rounded-xl font-extrabold text-xs uppercase tracking-wider text-white transition cursor-pointer">
                        Tutup
                    </button>
                    <a id="modalOrderBtn" href="#kalkulator" class="w-3/5 bg-maroon hover:bg-maroon-light text-white text-center py-3.5 rounded-xl font-extrabold text-xs uppercase tracking-wider transition">
                        Order Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer (3 Kolom + Direct Maps Link + Copyright + Developed By + Editorial Wordmark) -->
    <footer class="bg-black text-neutral-400 pt-16 overflow-hidden relative">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 grid grid-cols-1 md:grid-cols-3 gap-10 pb-12">
            <div>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 mb-4">
                    <img src="{{ asset('images/logo-abs.png') }}" alt="Logo ABS Apparel" class="h-8 w-auto object-contain">
                    <h3 class="font-display text-2xl font-bold italic tracking-widest text-white uppercase">
                        <span class="text-crimson">ABS</span> APPAREL
                    </h3>
                </a>
                <p class="text-xs text-neutral-400 leading-relaxed max-w-sm">
                    Pusat pembuatan jersey custom pre-order berkualitas tinggi dengan desain eksklusif dan material pilihan terbaik.
                </p>
            </div>

            <div>
                <h4 class="text-xs font-extrabold text-white uppercase tracking-[0.18em] mb-4 border-b border-neutral-800 pb-2.5">
                    Hubungi Kami
                </h4>
                <ul class="space-y-3 text-xs">
                    <li>
                        <a href="https://wa.me/628131850077?text=Halo%20ABS%20Apparel,%20saya%20ingin%20tanya%20pemesanan%20jersey"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex items-center gap-3 hover:text-white transition group">
                            <span class="p-2 bg-neutral-900 border border-neutral-800 rounded-lg text-emerald-400 group-hover:border-emerald-500 transition">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            </span>
                            <span class="font-semibold">+62 813-1850-077</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://instagram.com/abs.apparels"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex items-center gap-3 hover:text-white transition group">
                            <span class="p-2 bg-neutral-900 border border-neutral-800 rounded-lg text-pink-400 group-hover:border-pink-500 transition">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </span>
                            <span class="font-semibold">@abs.apparels</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-xs font-extrabold text-white uppercase tracking-[0.18em] mb-4 border-b border-neutral-800 pb-2.5">
                    Lokasi Workshop / Store
                </h4>
                <a href="https://maps.app.goo.gl/iNtNxGLKTgUUwARQ9"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="flex items-start gap-3 text-xs hover:text-white transition group">
                    <span class="p-2 bg-neutral-900 border border-neutral-800 rounded-lg text-crimson group-hover:border-crimson transition shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <span class="leading-relaxed">
                        <strong class="text-white block mb-1">ABS Apparel Store</strong>
                        Jalan permata raya Block G1 No.25 TM royal 1, RT.004/RW.016, Tanah Tinggi, Kec. Tangerang, Kota Tangerang, Banten 15141
                        <span class="text-[11px] text-crimson font-bold underline underline-offset-4 mt-1.5 block">Buka di Google Maps &rarr;</span>
                    </span>
                </a>
            </div>
        </div>

        <div class="border-t border-neutral-900">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 py-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-neutral-500">
                <p>&copy; {{ date('Y') }} ABS Apparel. All rights reserved.</p>
                <p>
                    Developed by
                    <a href="https://instagram.com/radtyds"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="font-semibold text-neutral-300 hover:text-white underline underline-offset-4 transition">
                        @radtyds
                    </a>
                </p>
            </div>
        </div>

        <div aria-hidden="true" class="w-full overflow-hidden select-none pointer-events-none pt-2 pb-4 text-center">
            <p class="font-display footer-signature-wordmark font-bold uppercase text-white/[0.06] whitespace-nowrap">
                ABS APPAREL
            </p>
        </div>
    </footer>
@endsection

@push('scripts')
    <script>
        (() => {
            const WA_NUMBER = '628131850077';
            const MIN_ORDER_QTY = 6;

            // 1. Floating Pill Navbar Scroll Enhancement
            const navPill = document.getElementById('floatingNavPill');
            if (navPill) {
                const syncNavScroll = () => {
                    navPill.classList.toggle('nav-pill-scrolled', window.scrollY > 24);
                };
                window.addEventListener('scroll', syncNavScroll, { passive: true });
                syncNavScroll();
            }

            // 2. Mobile Hamburger Drawer
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            const menuIconOpen = document.getElementById('menuIconOpen');
            const menuIconClose = document.getElementById('menuIconClose');

            if (mobileMenuBtn && mobileMenu) {
                const setMobileMenu = (open) => {
                    mobileMenu.classList.toggle('hidden', !open);
                    mobileMenuBtn.setAttribute('aria-expanded', String(open));
                    menuIconOpen.classList.toggle('hidden', open);
                    menuIconClose.classList.toggle('hidden', !open);
                };

                mobileMenuBtn.addEventListener('click', () => {
                    setMobileMenu(mobileMenu.classList.contains('hidden'));
                });

                document.querySelectorAll('.mobile-nav-link').forEach((link) => {
                    link.addEventListener('click', () => setMobileMenu(false));
                });
            }

            // 3. Staggered Scroll Reveal + Smooth Counter Animation
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const revealEls = document.querySelectorAll('.reveal');

            if (prefersReducedMotion || !('IntersectionObserver' in window)) {
                revealEls.forEach((el) => el.classList.add('is-visible'));
            } else {
                const revealObserver = new IntersectionObserver(
                    (entries, observer) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    },
                    { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
                );
                revealEls.forEach((el) => revealObserver.observe(el));

                const counterEls = document.querySelectorAll('[data-counter-target]');
                const counterObserver = new IntersectionObserver(
                    (entries, observer) => {
                        entries.forEach((entry) => {
                            if (!entry.isIntersecting) return;
                            const el = entry.target;
                            const target = parseInt(el.dataset.counterTarget, 10) || 0;
                            const suffix = el.dataset.counterSuffix || '';
                            const duration = 900;
                            const startTime = performance.now();

                            const tick = (now) => {
                                const progress = Math.min((now - startTime) / duration, 1);
                                const eased = 1 - Math.pow(1 - progress, 3);
                                const current = Math.round(target * eased);
                                el.textContent = current.toLocaleString('id-ID') + suffix;
                                if (progress < 1) {
                                    requestAnimationFrame(tick);
                                }
                            };
                            requestAnimationFrame(tick);
                            observer.unobserve(el);
                        });
                    },
                    { threshold: 0.4 }
                );
                counterEls.forEach((el) => counterObserver.observe(el));
            }

            // 4. Horizontal Carousel Drag & Arrow Controller
            function setupCarousel(trackEl, prevBtn, nextBtn, onScrollSync) {
                if (!trackEl) return { wasDragged: () => false };

                let isDown = false;
                let startX = 0;
                let scrollStart = 0;
                let draggedDistance = 0;

                const getStepWidth = () => {
                    const firstSlide = trackEl.querySelector('.carousel-slide');
                    return firstSlide ? firstSlide.getBoundingClientRect().width + 24 : 340;
                };

                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        trackEl.scrollBy({ left: -getStepWidth(), behavior: 'smooth' });
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        trackEl.scrollBy({ left: getStepWidth(), behavior: 'smooth' });
                    });
                }

                trackEl.addEventListener('mousedown', (e) => {
                    if (e.button !== 0 || e.target.closest('button, a')) return;
                    isDown = true;
                    draggedDistance = 0;
                    startX = e.pageX - trackEl.offsetLeft;
                    scrollStart = trackEl.scrollLeft;
                    trackEl.classList.add('is-dragging');
                });

                window.addEventListener('mouseup', () => {
                    if (!isDown) return;
                    isDown = false;
                    trackEl.classList.remove('is-dragging');
                });

                trackEl.addEventListener('mousemove', (e) => {
                    if (!isDown) return;
                    e.preventDefault();
                    const x = e.pageX - trackEl.offsetLeft;
                    const walk = (x - startX) * 1.25;
                    draggedDistance = Math.abs(walk);
                    trackEl.scrollLeft = scrollStart - walk;
                });

                if (typeof onScrollSync === 'function') {
                    trackEl.addEventListener('scroll', onScrollSync, { passive: true });
                }

                return {
                    wasDragged: () => draggedDistance > 8,
                };
            }

            // Catalog Carousel + Slide/Grid Toggle + Dots
            const catalogTrack = document.getElementById('catalogTrack');
            const catalogPrev = document.getElementById('catalogPrev');
            const catalogNext = document.getElementById('catalogNext');
            const catalogNavButtons = document.getElementById('catalogNavButtons');
            const catalogDotsWrap = document.getElementById('catalogDots');
            const catalogDots = document.querySelectorAll('.catalog-dot');
            const catalogModeSlide = document.getElementById('catalogModeSlide');
            const catalogModeGrid = document.getElementById('catalogModeGrid');
            const productCards = document.querySelectorAll('.product-card');

            const syncCatalogDots = () => {
                if (!catalogTrack || catalogDots.length === 0) return;
                const firstCard = catalogTrack.querySelector('.product-card');
                if (!firstCard) return;
                const step = firstCard.getBoundingClientRect().width + 24;
                const activeIdx = Math.max(0, Math.min(catalogDots.length - 1, Math.round(catalogTrack.scrollLeft / step)));
                catalogDots.forEach((dot, i) => {
                    const active = i === activeIdx;
                    dot.classList.toggle('w-8', active);
                    dot.classList.toggle('bg-crimson', active);
                    dot.classList.toggle('w-2', !active);
                    dot.classList.toggle('bg-neutral-700', !active);
                });
            };

            const catalogCarousel = setupCarousel(catalogTrack, catalogPrev, catalogNext, syncCatalogDots);

            catalogDots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    if (!catalogTrack) return;
                    const idx = parseInt(dot.dataset.slideIndex, 10) || 0;
                    const targetCard = productCards[idx];
                    if (targetCard) {
                        catalogTrack.scrollTo({ left: targetCard.offsetLeft - 4, behavior: 'smooth' });
                    }
                });
            });

            if (catalogModeSlide && catalogModeGrid && catalogTrack) {
                const setCatalogMode = (mode) => {
                    const isGrid = mode === 'grid';
                    catalogModeSlide.classList.toggle('bg-maroon', !isGrid);
                    catalogModeSlide.classList.toggle('text-white', !isGrid);
                    catalogModeSlide.classList.toggle('text-neutral-400', isGrid);

                    catalogModeGrid.classList.toggle('bg-maroon', isGrid);
                    catalogModeGrid.classList.toggle('text-white', isGrid);
                    catalogModeGrid.classList.toggle('text-neutral-400', !isGrid);

                    if (isGrid) {
                        catalogTrack.classList.remove('carousel-track', 'flex', 'overflow-x-auto', 'pb-4', '-mx-1', 'px-1');
                        catalogTrack.classList.add('grid', 'grid-cols-1', 'sm:grid-cols-2', 'lg:grid-cols-3');
                        productCards.forEach((c) => c.classList.remove('shrink-0', 'w-[85vw]', 'sm:w-[340px]', 'lg:w-[375px]'));
                        catalogNavButtons?.classList.add('hidden');
                        catalogDotsWrap?.classList.add('hidden');
                    } else {
                        catalogTrack.classList.add('carousel-track', 'flex', 'overflow-x-auto', 'pb-4', '-mx-1', 'px-1');
                        catalogTrack.classList.remove('grid', 'grid-cols-1', 'sm:grid-cols-2', 'lg:grid-cols-3');
                        productCards.forEach((c) => c.classList.add('shrink-0', 'w-[85vw]', 'sm:w-[340px]', 'lg:w-[375px]'));
                        catalogNavButtons?.classList.remove('hidden');
                        catalogDotsWrap?.classList.remove('hidden');
                        syncCatalogDots();
                    }
                };

                catalogModeSlide.addEventListener('click', () => setCatalogMode('slide'));
                catalogModeGrid.addEventListener('click', () => setCatalogMode('grid'));
            }

            // 7 Tahapan PO Carousel
            setupCarousel(
                document.getElementById('alurTrack'),
                document.getElementById('alurPrev'),
                document.getElementById('alurNext')
            );

            // 5. Interactive Size Chart (Dewasa & Anak Tabs + Live SVG Sync)
            const sizeTabAdult = document.getElementById('sizeTabAdult');
            const sizeTabKids = document.getElementById('sizeTabKids');
            const sizeTableAdult = document.getElementById('sizeTableAdult');
            const sizeTableKids = document.getElementById('sizeTableKids');
            const sizePillsContainer = document.getElementById('sizePillsContainer');
            const svgCategoryTag = document.getElementById('svgCategoryTag');
            const svgSizeLabel = document.getElementById('svgSizeLabel');
            const svgWidthValue = document.getElementById('svgWidthValue');
            const svgLengthValue = document.getElementById('svgLengthValue');
            const svgPostureValue = document.getElementById('svgPostureValue');
            const svgWidthGroup = document.getElementById('svgWidthGroup');
            const svgLengthGroup = document.getElementById('svgLengthGroup');
            let currentSizeGroup = 'adult';

            const getRowsByGroup = (group) => document.querySelectorAll(`.size-row[data-group="${group}"]`);

            const activateSize = (sizeName, group = currentSizeGroup) => {
                const rows = getRowsByGroup(group);
                let matchedRow = null;
                rows.forEach((row) => {
                    const isMatch = row.dataset.size === sizeName;
                    row.classList.toggle('bg-maroon/15', isMatch);
                    row.classList.toggle('hover:bg-white/[0.03]', !isMatch);
                    if (isMatch) matchedRow = row;
                });

                document.querySelectorAll('.size-pill').forEach((pill) => {
                    const isMatch = pill.dataset.sizePick === sizeName;
                    pill.classList.toggle('bg-maroon', isMatch);
                    pill.classList.toggle('text-white', isMatch);
                    pill.classList.toggle('border-crimson', isMatch);
                    pill.classList.toggle('bg-obsidian', !isMatch);
                    pill.classList.toggle('text-neutral-400', !isMatch);
                    pill.classList.toggle('border-neutral-800', !isMatch);
                });

                if (matchedRow) {
                    if (svgCategoryTag) svgCategoryTag.textContent = group === 'kids' ? 'Standar Anak' : 'Standar Dewasa';
                    if (svgSizeLabel) svgSizeLabel.textContent = group === 'kids' ? `${matchedRow.dataset.size} ANAK` : matchedRow.dataset.size;
                    if (svgWidthValue) svgWidthValue.textContent = matchedRow.dataset.width;
                    if (svgLengthValue) svgLengthValue.textContent = matchedRow.dataset.length;
                    if (svgPostureValue) svgPostureValue.textContent = matchedRow.dataset.posture;

                    [svgWidthGroup, svgLengthGroup].forEach((g) => {
                        if (!g) return;
                        g.classList.remove('svg-measure-pulse');
                        void g.offsetWidth;
                        g.classList.add('svg-measure-pulse');
                    });
                }
            };

            const renderSizePills = (group) => {
                if (!sizePillsContainer) return;
                const rows = Array.from(getRowsByGroup(group));
                sizePillsContainer.className = group === 'kids' ? 'grid grid-cols-5 gap-1.5' : 'grid grid-cols-6 gap-1.5';
                sizePillsContainer.replaceChildren();
                rows.forEach((row) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.dataset.sizePick = row.dataset.size;
                    btn.textContent = row.dataset.size;
                    btn.className = 'size-pill py-1.5 rounded-lg text-[11px] font-bold font-mono border text-center transition cursor-pointer bg-obsidian text-neutral-400 border-neutral-800 hover:border-neutral-600 hover:text-white';
                    btn.addEventListener('click', () => activateSize(row.dataset.size, group));
                    sizePillsContainer.appendChild(btn);
                });
            };

            const switchSizeGroup = (group) => {
                currentSizeGroup = group;
                const isKids = group === 'kids';

                sizeTabAdult?.classList.toggle('bg-maroon', !isKids);
                sizeTabAdult?.classList.toggle('text-white', !isKids);
                sizeTabAdult?.classList.toggle('text-neutral-400', isKids);
                sizeTabAdult?.setAttribute('aria-selected', String(!isKids));

                sizeTabKids?.classList.toggle('bg-maroon', isKids);
                sizeTabKids?.classList.toggle('text-white', isKids);
                sizeTabKids?.classList.toggle('text-neutral-400', !isKids);
                sizeTabKids?.setAttribute('aria-selected', String(isKids));

                sizeTableAdult?.classList.toggle('hidden', isKids);
                sizeTableKids?.classList.toggle('hidden', !isKids);

                renderSizePills(group);
                activateSize('M', group);
            };

            document.querySelectorAll('.size-row').forEach((row) => {
                row.addEventListener('mouseenter', () => activateSize(row.dataset.size, row.dataset.group));
                row.addEventListener('click', () => activateSize(row.dataset.size, row.dataset.group));
            });

            document.querySelectorAll('.size-pill').forEach((pill) => {
                pill.addEventListener('click', () => activateSize(pill.dataset.sizePick, currentSizeGroup));
            });

            sizeTabAdult?.addEventListener('click', () => switchSizeGroup('adult'));
            sizeTabKids?.addEventListener('click', () => switchSizeGroup('kids'));

            // 6. FAQ Accordion
            document.querySelectorAll('.faq-item').forEach((item) => {
                const btn = item.querySelector('.faq-toggle');
                const panel = item.querySelector('.faq-panel');
                const chevron = item.querySelector('.faq-chevron');
                if (!btn || !panel) return;

                btn.addEventListener('click', () => {
                    const isOpen = !panel.classList.contains('hidden');
                    document.querySelectorAll('.faq-item').forEach((other) => {
                        other.querySelector('.faq-panel')?.classList.add('hidden');
                        other.querySelector('.faq-chevron')?.classList.remove('rotate-180');
                        other.querySelector('.faq-toggle')?.setAttribute('aria-expanded', 'false');
                        other.classList.remove('border-maroon-light/50');
                    });

                    if (!isOpen) {
                        panel.classList.remove('hidden');
                        chevron?.classList.add('rotate-180');
                        btn.setAttribute('aria-expanded', 'true');
                        item.classList.add('border-maroon-light/50');
                    }
                });
            });

            // 7. Pricing Calculator (Input-friendly)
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

            function hitungTotal(normalizeInput = false) {
                const harga = parseInt(produkSelect.value, 10) || 0;
                const selectedOption = produkSelect.options[produkSelect.selectedIndex];
                const namaProduk = selectedOption?.dataset?.productName || selectedOption?.text.split(' - ')[0] || 'Custom Jersey';
                const parsedQty = parseInt(jumlahInput.value, 10);
                const isBelowMin = isNaN(parsedQty) || parsedQty < MIN_ORDER_QTY;
                const effectiveQty = Math.max(MIN_ORDER_QTY, isNaN(parsedQty) ? MIN_ORDER_QTY : parsedQty);

                if (normalizeInput && isBelowMin) {
                    jumlahInput.value = MIN_ORDER_QTY;
                    jumlahWarning.classList.add('hidden');
                } else {
                    jumlahWarning.classList.toggle('hidden', !isBelowMin);
                }

                summaryProduct.textContent = namaProduk;
                summaryUnitPrice.textContent = formatRupiah(harga);
                summaryQty.textContent = `${effectiveQty} pcs`;
                totalHargaText.textContent = formatRupiah(harga * effectiveQty);
            }

            window.pesanWa = function () {
                const harga = parseInt(produkSelect.value, 10) || 0;
                if (harga <= 0) {
                    alert('Belum ada produk yang tersedia di katalog.');
                    return;
                }

                hitungTotal(true);
                const jumlah = Math.max(MIN_ORDER_QTY, parseInt(jumlahInput.value, 10) || MIN_ORDER_QTY);
                const selectedOption = produkSelect.options[produkSelect.selectedIndex];
                const namaProduk = selectedOption?.dataset?.productName || selectedOption?.text.split(' - ')[0] || 'Custom Jersey';
                const total = formatRupiah(harga * jumlah);

                const pesan = `Halo ABS Apparel!\n\nSaya ingin konsultasi PO Custom Jersey:\n\nProduk: *${namaProduk}*\nJumlah: *${jumlah} pcs*\nEstimasi Total: *${total}*\n\nMohon info selengkapnya mengenai proses desain dan pembayaran DP. Terima kasih!`;
                const linkWa = `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(pesan)}`;
                window.open(linkWa, '_blank', 'noopener,noreferrer');
            };

            window.orderProdukWa = function (event, namaProduk, hargaFormatted) {
                if (event) event.stopPropagation();
                const pesan = `Halo ABS Apparel!\n\nSaya tertarik untuk order custom jersey varian berikut:\n\nVarian: *${namaProduk}*\nHarga Dasar: *Rp ${hargaFormatted}/pcs*\n\nMohon informasi detail desain dan prosedur pemesanan (min. 6 pcs). Terima kasih!`;
                const linkWa = `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(pesan)}`;
                window.open(linkWa, '_blank', 'noopener,noreferrer');
            };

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

            // 8. Product Detail Modal (Dynamic Specs per Product)
            const modal = document.getElementById('productModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalCategory = document.getElementById('modalCategory');
            const modalMaterial = document.getElementById('modalMaterial');
            const modalScope = document.getElementById('modalScope');
            const modalDescription = document.getElementById('modalDescription');
            const modalPrice = document.getElementById('modalPrice');
            const modalImageContainer = document.getElementById('modalImageContainer');
            const modalOrderBtn = document.getElementById('modalOrderBtn');
            let activeModalProductId = null;

            window.bukaModal = function (nama, harga, foto, productId = null, meta = {}) {
                activeModalProductId = productId;
                modalTitle.textContent = nama;
                modalPrice.textContent = `Rp ${harga} /pcs`;
                if (modalCategory) modalCategory.textContent = meta.category || 'Spesifikasi Varian';
                if (modalMaterial) modalMaterial.textContent = meta.material || 'Drifit Airflow Premium';
                if (modalScope) modalScope.textContent = meta.scope || 'Baju + Celana';
                if (modalDescription) modalDescription.textContent = meta.description || '';

                modalImageContainer.replaceChildren();
                if (foto) {
                    const img = document.createElement('img');
                    img.src = foto;
                    img.alt = nama;
                    img.className = 'w-full h-full object-cover object-top';
                    modalImageContainer.appendChild(img);
                } else {
                    const fallback = document.createElement('span');
                    fallback.className = 'font-display font-bold text-neutral-600 italic tracking-[0.2em] text-2xl uppercase';
                    fallback.textContent = 'ABS APPAREL';
                    modalImageContainer.appendChild(fallback);
                }

                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            };

            window.tutupModal = function () {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            };

            productCards.forEach((card) => {
                card.addEventListener('click', () => {
                    if (catalogCarousel.wasDragged()) return;
                    window.bukaModal(
                        card.dataset.productName,
                        card.dataset.productPrice,
                        card.dataset.productImage,
                        card.dataset.productId,
                        {
                            category: card.dataset.productCategory,
                            material: card.dataset.productMaterial,
                            scope: card.dataset.productScope,
                            description: card.dataset.productDescription,
                        }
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
                window.tutupModal();
            });

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    window.tutupModal();
                }
            });

            window.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    window.tutupModal();
                }
            });
        })();
    </script>
@endpush
