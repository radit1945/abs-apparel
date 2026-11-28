@extends('layouts.app')

@section('title', 'Lacak Pesanan — ABS Apparel')

@section('content')
    <!-- Navbar -->
    <header class="bg-obsidian/95 backdrop-blur-sm text-white border-b border-white/10 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-18 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-abs.png') }}" alt="ABS Apparel" class="h-8 sm:h-9 w-auto object-contain">
                <span class="font-display text-2xl font-bold tracking-[0.12em] uppercase text-white leading-none">
                    ABS Apparel
                </span>
            </a>

            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md border border-white/15 hover:border-white/40 text-xs font-semibold uppercase tracking-[0.12em] text-zinc-200 hover:text-white transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-3xl w-full mx-auto px-5 sm:px-8 py-12 sm:py-16">
        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-text mb-2">Tracking Produksi</p>
            <h1 class="font-display text-4xl sm:text-5xl font-bold uppercase tracking-tight text-white leading-none">
                Lacak Status Pesanan
            </h1>
            <p class="text-sm text-ink-muted mt-2">
                Masukkan nomor pesanan atau resi produksi yang diberikan admin untuk melihat posisi pengerjaan jersey Anda.
            </p>
        </div>

        <!-- Form Pencarian -->
        <div class="bg-panel border border-white/10 rounded-lg p-5 sm:p-6 mb-6">
            <form action="{{ route('tracking') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <label for="resi" class="sr-only">Nomor Pesanan / Resi</label>
                    <input
                        id="resi"
                        type="text"
                        name="resi"
                        value="{{ $searchKey ?? ($order->order_number ?? '') }}"
                        placeholder="Masukkan nomor resi, contoh: 001/ABS/2026"
                        required
                        class="w-full bg-obsidian border border-white/15 text-white placeholder-zinc-500 rounded-md px-4 py-3 text-sm font-medium focus:outline-none focus:border-brand-text transition"
                    >
                </div>
                <button
                    type="submit"
                    class="bg-brand hover:bg-brand-hover text-white px-6 py-3 rounded-md text-xs font-bold uppercase tracking-[0.14em] transition cursor-pointer shrink-0"
                >
                    Cek Status
                </button>
            </form>
        </div>

        <!-- Pesan Error -->
        @if(session('error') || !empty($notFoundError))
            <div class="bg-red-950/60 border border-red-800 text-red-200 px-5 py-4 rounded-lg mb-6 text-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-red-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ $notFoundError ?? session('error') }}</span>
            </div>
        @endif

        <!-- Hasil Pencarian -->
        @if(isset($order) && $order)
            @php
                $steps = $productionSteps ?? \App\Models\Order::PRODUCTION_STEPS;
                $activeIndex = $order->currentStepIndex();
                $currentStepTitle = $order->currentStepTitle();
                $status = $order->status ?? \App\Models\Order::STATUS_WAITING_DP;
                $isCompletedOrder = $status === \App\Models\Order::STATUS_COMPLETED;

                if ($isCompletedOrder) {
                    $badgeStyle = 'bg-emerald-950/80 text-emerald-300 border-emerald-700';
                    $barColor = 'bg-emerald-500';
                } elseif ($status === \App\Models\Order::STATUS_PROCESSING) {
                    $badgeStyle = 'bg-amber-950/80 text-amber-300 border-amber-700';
                    $barColor = 'bg-brand-hover';
                } else {
                    $badgeStyle = 'bg-zinc-900 text-zinc-300 border-zinc-700';
                    $barColor = 'bg-zinc-500';
                }

                $totalSteps = count($steps);
                $progressPercent = (int) round((($activeIndex + 1) / $totalSteps) * 100);
            @endphp

            <section class="bg-panel border border-white/10 rounded-lg overflow-hidden">
                <!-- Header Order -->
                <div class="p-6 border-b border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-zinc-400">Nomor Pesanan</p>
                        <p class="font-mono text-xl sm:text-2xl font-bold text-white mt-0.5">{{ $order->order_number }}</p>
                        <p class="text-sm text-ink-muted mt-1">Pemesan: <strong class="text-white">{{ $order->customer_name ?? 'Pelanggan' }}</strong></p>
                    </div>
                    <div class="flex flex-col sm:items-end gap-2">
                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-md text-xs font-bold uppercase tracking-wider border {{ $badgeStyle }}">
                            {{ $status }}
                        </span>
                        <span class="text-xs font-mono text-zinc-400">Step {{ $activeIndex + 1 }}/{{ $totalSteps }} &middot; {{ $progressPercent }}%</span>
                    </div>
                </div>

                <!-- Progress Bar & Tahap Saat Ini -->
                <div class="p-6 bg-surface border-b border-white/10 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-zinc-400">Tahap Saat Ini</p>
                            <p class="text-lg font-bold text-white mt-0.5">{{ $activeIndex + 1 }}. {{ $currentStepTitle }}</p>
                        </div>
                        <p class="text-xs text-zinc-400">
                            Diperbarui: {{ $order->updated_at ? $order->updated_at->format('d M Y, H:i') : '-' }}
                        </p>
                    </div>

                    <div class="w-full h-2 bg-zinc-800 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 {{ $barColor }}" style="width: {{ $progressPercent }}%"></div>
                    </div>
                </div>

                <!-- Stepper 7 Tahapan -->
                <div class="p-6">
                    <h2 class="text-xs font-bold uppercase tracking-[0.16em] text-zinc-400 mb-5">
                        Rincian 7 Tahapan Produksi
                    </h2>

                    <ol class="relative border-l border-white/15 ml-3 space-y-6">
                        @foreach($steps as $i => $stepItem)
                            @php
                                $isDone = $i < $activeIndex || ($isCompletedOrder && $i === $activeIndex);
                                $isCurrent = !$isCompletedOrder && $i === $activeIndex;
                            @endphp
                            <li class="pl-7 relative">
                                <span class="absolute -left-3.5 top-0.5 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold border {{ $isCurrent ? 'bg-brand text-white border-brand-text ring-4 ring-brand/25' : ($isDone ? 'bg-emerald-600 text-white border-emerald-500' : 'bg-obsidian text-zinc-500 border-white/15') }}">
                                    @if($isDone)
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    @else
                                        {{ $i + 1 }}
                                    @endif
                                </span>

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                    <div>
                                        <p class="text-sm font-bold {{ $isCurrent ? 'text-white' : ($isDone ? 'text-zinc-200' : 'text-zinc-500') }}">
                                            {{ $stepItem['title'] }}
                                        </p>
                                        <p class="text-xs {{ $isCurrent || $isDone ? 'text-zinc-400' : 'text-zinc-600' }} mt-0.5">
                                            {{ $stepItem['description'] }}
                                        </p>
                                    </div>
                                    @if($isCurrent)
                                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded bg-brand/25 text-red-300 border border-brand-text/40 w-fit shrink-0">
                                            Sedang Dikerjakan
                                        </span>
                                    @elseif($isDone)
                                        <span class="text-[11px] font-semibold text-emerald-400 w-fit shrink-0">
                                            Selesai
                                        </span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <!-- Footer Card -->
                <div class="px-6 py-4 bg-surface border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs text-zinc-400">
                        Butuh bantuan terkait pesanan ini? <a href="https://wa.me/628131850077" target="_blank" rel="noopener noreferrer" class="font-semibold text-white underline underline-offset-2 hover:text-brand-text">Hubungi Admin via WhatsApp</a>.
                    </p>
                    <button type="button" id="copyTrackingLink" class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-200 border border-white/15 hover:border-white/40 bg-obsidian px-3.5 py-2 rounded-md transition cursor-pointer shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span id="copyBtnText">Salin Link Tracking</span>
                    </button>
                </div>
            </section>
        @endif
    </main>

    <footer class="border-t border-white/10 bg-obsidian py-5 px-5 sm:px-8 text-xs text-zinc-500">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <p>&copy; {{ date('Y') }} ABS Apparel &middot; Custom Sportswear Workshop Tangerang</p>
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
    </footer>
@endsection

@push('scripts')
    <script>
        const copyBtn = document.getElementById('copyTrackingLink');
        const copyBtnText = document.getElementById('copyBtnText');

        if (copyBtn && copyBtnText) {
            copyBtn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    copyBtnText.textContent = 'Link Tersalin';
                    setTimeout(() => { copyBtnText.textContent = 'Salin Link Tracking'; }, 2000);
                } catch (e) {
                    copyBtnText.textContent = 'Gagal menyalin';
                }
            });
        }
    </script>
@endpush
