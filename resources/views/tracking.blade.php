@extends('layouts.app')

@section('title', 'Cek Pesanan | ABS APPAREL')

@section('content')
    @php
        $stepIcons = [
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 20h9M16.5 3.5a2.12 2.12 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 6h16M4 12h16M4 18h16"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>',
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

                <a href="{{ url('/') }}" class="group inline-flex items-center gap-1.5 sm:gap-2 px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-full text-[10px] sm:text-[11px] font-extrabold uppercase tracking-[0.1em] sm:tracking-[0.14em] whitespace-nowrap text-neutral-200 bg-white/[0.05] hover:bg-maroon hover:text-white border border-white/15 hover:border-maroon-light transition duration-300 shrink-0">
                    <span class="transition-transform duration-300 group-hover:-translate-x-1">&larr;</span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </header>
    </div>

    <!-- Main Tracking Area -->
    <main class="flex-1 relative overflow-hidden pt-10 pb-20 sm:pt-14 sm:pb-28 bg-obsidian bg-tech-grid">
        <!-- Ambient Maroon Radial Depth -->
        <div aria-hidden="true" class="pointer-events-none absolute -top-10 left-1/2 -translate-x-1/2 w-[36rem] h-[24rem] rounded-full bg-maroon/30 blur-[120px]"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-10 right-1/4 w-80 h-80 rounded-full bg-maroon/20 blur-[120px]"></div>

        <div class="relative z-10 max-w-4xl mx-auto px-5 sm:px-8">
            <!-- Header Editorial -->
            <div class="text-center max-w-2xl mx-auto mb-10">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/[0.04] backdrop-blur-md border border-white/10 mb-5">
                    <span class="w-1.5 h-1.5 rounded-full bg-crimson"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-neutral-300">Real-Time PO Tracker</span>
                </div>

                <h1 class="font-display text-4xl sm:text-6xl font-bold uppercase tracking-tight text-white leading-none">
                    Lacak <span class="text-crimson italic">Pesanan Anda</span>
                </h1>
                <p class="text-neutral-400 text-xs sm:text-sm mt-3 leading-relaxed">
                    Masukkan nomor resi atau nomor pesanan PO untuk memantau progres produksi jersey tim Anda dari konfirmasi DP hingga siap kirim.
                </p>
            </div>

            <!-- Frosted Glass Search Card (POST -> PRG GET) -->
            <div class="bg-white/[0.03] backdrop-blur-md border border-white/10 rounded-3xl p-5 sm:p-7 shadow-2xl mb-8">
                <form action="{{ url('/cek-pesanan') }}" method="POST" class="flex flex-col sm:flex-row gap-3.5">
                    @csrf
                    <div class="relative flex-1">
                        <label for="order_number" class="sr-only">Nomor Pesanan / Resi</label>
                        <input
                            id="order_number"
                            type="text"
                            name="order_number"
                            value="{{ old('order_number', $searchKey ?? ($order->order_number ?? '')) }}"
                            placeholder="Contoh: 001/ABS/2026"
                            required
                            class="w-full bg-obsidian/90 border border-neutral-700 hover:border-neutral-500 text-white placeholder-neutral-500 rounded-2xl pl-12 pr-4 py-4 text-sm font-semibold font-mono focus:outline-none focus:border-crimson transition"
                        >
                        <svg class="w-5 h-5 text-neutral-500 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <button
                        type="submit"
                        class="group bg-maroon hover:bg-maroon-light border border-white/15 text-white px-8 py-4 rounded-2xl font-extrabold text-xs uppercase tracking-[0.18em] transition duration-300 shadow-lg glow-maroon-soft inline-flex items-center justify-center gap-2 cursor-pointer shrink-0"
                    >
                        <span>Cek Status</span>
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>
                </form>
            </div>

            <!-- Error Alert -->
            @if(session('error') || !empty($notFoundError))
                <div class="bg-red-950/60 backdrop-blur-md border border-crimson/60 text-red-200 px-5 py-4 rounded-2xl mb-8 text-sm flex items-center gap-3 shadow-xl">
                    <svg class="w-5 h-5 text-crimson shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $notFoundError ?? session('error') }}</span>
                </div>
            @endif

            <!-- Tracking Result Card -->
            @if(isset($order) && $order)
                @php
                    $steps = $productionSteps ?? \App\Models\Order::PRODUCTION_STEPS;
                    $activeIndex = $order->currentStepIndex();
                    $currentStepTitle = $order->currentStepTitle();
                    $status = $order->status ?? \App\Models\Order::STATUS_WAITING_DP;
                    $isCompletedOrder = $status === \App\Models\Order::STATUS_COMPLETED;

                    if ($isCompletedOrder) {
                        $badgeStyle = 'bg-emerald-950/90 text-emerald-300 border-emerald-500/60';
                        $barColor = 'bg-emerald-500';
                    } elseif ($status === \App\Models\Order::STATUS_PROCESSING) {
                        $badgeStyle = 'bg-amber-950/90 text-amber-300 border-amber-500/60';
                        $barColor = 'bg-crimson';
                    } else {
                        $badgeStyle = 'bg-neutral-900 text-neutral-300 border-neutral-600';
                        $barColor = 'bg-neutral-500';
                    }

                    $totalSteps = count($steps);
                    $progressPercent = (int) round((($activeIndex + 1) / $totalSteps) * 100);
                @endphp

                <section class="bg-card/90 backdrop-blur-md border border-white/10 rounded-3xl overflow-hidden shadow-2xl">
                    <!-- Order Header -->
                    <div class="p-6 sm:p-8 border-b border-neutral-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-neutral-500">Nomor Pesanan</p>
                            <p class="font-mono text-2xl sm:text-3xl font-bold text-crimson mt-1">{{ $order->order_number }}</p>
                            <p class="text-sm text-neutral-400 mt-1">
                                Pemesan: <strong class="text-white">{{ $order->customer_name ?? 'Pelanggan' }}</strong>
                            </p>
                        </div>

                        <div class="flex flex-col sm:items-end gap-2">
                            <span class="px-4 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-[0.14em] border w-fit {{ $badgeStyle }}">
                                {{ $status }}
                            </span>
                            <span class="text-xs font-mono text-neutral-400">
                                Step {{ $activeIndex + 1 }}/{{ $totalSteps }} &bull; Progres {{ $progressPercent }}%
                            </span>
                        </div>
                    </div>

                    <!-- Highlight Active Stage + Progress Bar -->
                    <div class="p-6 sm:p-8 bg-surface/80 border-b border-neutral-800 space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-maroon/30 border border-crimson/50 flex items-center justify-center text-white shrink-0">
                                    <svg class="w-6 h-6 text-crimson" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        {!! $stepIcons[$activeIndex] ?? $stepIcons[0] !!}
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-neutral-400">Tahap Saat Ini</p>
                                    <p class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-wide text-white leading-tight mt-0.5">
                                        {{ $activeIndex + 1 }}. {{ $currentStepTitle }}
                                    </p>
                                </div>
                            </div>

                            <div class="sm:text-right">
                                <span class="font-display text-4xl font-bold text-white tabular-nums leading-none">{{ $progressPercent }}%</span>
                                <span class="text-[11px] text-neutral-500 block mt-1">
                                    Update: {{ $order->updated_at ? $order->updated_at->format('d M Y, H:i') : '-' }}
                                </span>
                            </div>
                        </div>

                        <div class="w-full h-2.5 bg-neutral-900 rounded-full overflow-hidden border border-white/5">
                            <div class="h-full rounded-full transition-all duration-700 {{ $barColor }}" style="width: {{ $progressPercent }}%"></div>
                        </div>
                    </div>

                    <!-- Interactive Visual 7-Stage Production Stepper -->
                    <div class="p-6 sm:p-8">
                        <h2 class="text-xs font-extrabold uppercase tracking-[0.2em] text-neutral-400 mb-6">
                            Rincian 7 Tahapan Produksi
                        </h2>

                        <ol class="space-y-3">
                            @foreach($steps as $i => $stepItem)
                                @php
                                    $isDone = $i < $activeIndex || ($isCompletedOrder && $i === $activeIndex);
                                    $isCurrent = !$isCompletedOrder && $i === $activeIndex;
                                    $stepNum = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
                                @endphp
                                <li class="p-4 rounded-2xl border transition duration-300 flex items-start sm:items-center gap-4 {{ $isCurrent ? 'bg-maroon/20 border-crimson text-white shadow-lg' : ($isDone ? 'bg-white/[0.03] border-neutral-800 text-neutral-200' : 'bg-obsidian/50 border-neutral-900 text-neutral-500') }}">
                                    <span class="w-10 h-10 rounded-xl flex items-center justify-center text-xs font-extrabold shrink-0 {{ $isCurrent ? 'bg-maroon text-white border border-crimson' : ($isDone ? 'bg-emerald-950 text-emerald-300 border border-emerald-700/70' : 'bg-neutral-900 text-neutral-600 border border-neutral-800') }}">
                                        @if($isDone)
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        @else
                                            {{ $stepNum }}
                                        @endif
                                    </span>

                                    <div class="flex-1 min-w-0">
                                        <p class="font-display text-lg font-bold uppercase tracking-wide {{ $isCurrent ? 'text-white' : ($isDone ? 'text-neutral-100' : 'text-neutral-500') }}">
                                            {{ $stepItem['title'] }}
                                            @if(!empty($stepItem['subtitle']))
                                                <span class="font-sans text-[11px] font-semibold normal-case tracking-normal ml-1.5 {{ $isCurrent ? 'text-red-300' : 'text-neutral-500' }}">&mdash; {{ $stepItem['subtitle'] }}</span>
                                            @endif
                                        </p>
                                        <p class="text-xs {{ $isCurrent || $isDone ? 'text-neutral-400' : 'text-neutral-600' }} mt-0.5 leading-relaxed">
                                            {{ $stepItem['description'] }}
                                        </p>
                                    </div>

                                    <div class="shrink-0">
                                        @if($isCurrent)
                                            <span class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1.5 rounded-full bg-crimson text-white">
                                                Aktif
                                            </span>
                                        @elseif($isDone)
                                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-400">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-600">
                                                Antre
                                            </span>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <!-- Footer Actions -->
                    <div class="px-6 sm:px-8 py-5 bg-surface/90 border-t border-neutral-800 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <p class="text-xs text-neutral-400 text-center sm:text-left">
                            Ada pertanyaan terkait pesanan ini?
                            <a href="https://wa.me/628131850077?text={{ urlencode('Halo ABS Apparel, saya ingin menanyakan progres pesanan nomor ' . $order->order_number) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="font-bold text-white hover:text-crimson underline underline-offset-4 transition">
                                Hubungi Admin via WhatsApp
                            </a>
                        </p>

                        <button type="button" id="copyTrackingLink" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-neutral-200 hover:text-white bg-white/[0.05] hover:bg-maroon border border-white/15 hover:border-maroon-light px-4 py-2.5 rounded-full transition cursor-pointer shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span id="copyBtnText">Salin Link Tracking</span>
                        </button>
                    </div>
                </section>
            @else
                <!-- Empty State Info Cards when no order searched yet -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                    <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-5">
                        <span class="font-display text-2xl font-bold text-crimson">01</span>
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-white mt-2">Siapkan Nomor Resi</h2>
                        <p class="text-xs text-neutral-400 mt-1.5 leading-relaxed">Gunakan nomor pesanan yang dikirim admin melalui WhatsApp setelah DP terkonfirmasi.</p>
                    </div>
                    <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-5">
                        <span class="font-display text-2xl font-bold text-crimson">02</span>
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-white mt-2">Pantau 7 Tahap PO</h2>
                        <p class="text-xs text-neutral-400 mt-1.5 leading-relaxed">Lihat posisi detail mulai dari validasi desain, print sublimasi, jahit, QC, hingga packing.</p>
                    </div>
                    <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-5">
                        <span class="font-display text-2xl font-bold text-crimson">03</span>
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-white mt-2">Bagikan ke Tim</h2>
                        <p class="text-xs text-neutral-400 mt-1.5 leading-relaxed">Salin tautan hasil pelacakan dan kirimkan ke grup tim agar semua anggota ikut memantau.</p>
                    </div>
                </div>
            @endif
        </div>
    </main>

    <!-- Editorial Footer -->
    <footer class="border-t border-neutral-900 bg-black pt-6 overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 pb-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-neutral-500">
            <p>&copy; 2026 ABS Apparel. All rights reserved.</p>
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
        <div aria-hidden="true" class="w-full overflow-hidden select-none pointer-events-none pb-3 text-center">
            <p class="font-display footer-signature-wordmark font-bold uppercase text-white/[0.05] whitespace-nowrap">
                ABS APPAREL
            </p>
        </div>
    </footer>
@endsection

@push('scripts')
    <script>
        (() => {
            const navPill = document.getElementById('floatingNavPill');
            if (navPill) {
                const syncNavScroll = () => {
                    navPill.classList.toggle('nav-pill-scrolled', window.scrollY > 20);
                };
                window.addEventListener('scroll', syncNavScroll, { passive: true });
                syncNavScroll();
            }

            const copyBtn = document.getElementById('copyTrackingLink');
            const copyBtnText = document.getElementById('copyBtnText');
            if (copyBtn && copyBtnText) {
                copyBtn.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(window.location.href);
                        copyBtnText.textContent = 'Link Tersalin!';
                        setTimeout(() => { copyBtnText.textContent = 'Salin Link Tracking'; }, 2000);
                    } catch (e) {
                        copyBtnText.textContent = 'Gagal menyalin';
                    }
                });
            }
        })();
    </script>
@endpush
