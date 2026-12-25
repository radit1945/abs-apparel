@extends('layouts.admin')

@section('title', 'Dashboard Admin | ABS APPAREL')

@section('content')
    @php
        $categoriesList = $categories ?? \App\Models\Product::CATEGORIES;
        $kpiTotal = $stats['total_orders'] ?? count($orders ?? []);
        $kpiWaiting = $stats['waiting_dp'] ?? 0;
        $kpiProcessing = $stats['processing'] ?? 0;
        $kpiCompleted = $stats['completed'] ?? 0;
        $kpiProducts = $stats['products'] ?? count($products ?? []);
        $activeStatusFilter = $statusFilter ?? '';
        $bannerFile = $currentHeroBanner ?? 'hero_banner_1790086801.jpg';
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-10 pb-8 space-y-8">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-neutral-800/80">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-crimson block mb-1.5">Command Center</span>
                <h1 class="font-display text-4xl sm:text-5xl font-bold uppercase tracking-tight text-white leading-none">
                    Dashboard <span class="text-crimson italic">Produksi &amp; Katalog</span>
                </h1>
                <p class="text-xs sm:text-sm text-neutral-400 mt-2">
                    Kelola 7 tahapan pre-order, spesifikasi &amp; edit katalog jersey, serta banner utama dalam satu panel.
                </p>
            </div>
            <a href="{{ route('admin.orders.create') }}" class="inline-flex items-center justify-center gap-2 bg-maroon hover:bg-maroon-light border border-white/15 text-white px-5 py-3 rounded-full text-xs font-extrabold uppercase tracking-[0.14em] transition glow-maroon-soft shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Pesanan</span>
            </a>
        </div>

        <!-- Flash Notifications -->
        @if(session('success'))
            <div class="bg-emerald-950/70 border border-emerald-600/60 text-emerald-200 px-5 py-3.5 rounded-2xl text-xs sm:text-sm flex items-center gap-3 shadow-lg">
                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('success_banner'))
            <div class="bg-emerald-950/70 border border-emerald-600/60 text-emerald-200 px-5 py-3.5 rounded-2xl text-xs sm:text-sm flex items-center gap-3 shadow-lg">
                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success_banner') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-950/70 border border-crimson/60 text-red-200 px-5 py-3.5 rounded-2xl text-xs sm:text-sm space-y-1 shadow-lg">
                <p class="font-bold">Terjadi kesalahan validasi:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Interactive Global KPI Strip (click to filter orders by status) -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
            <a href="{{ route('admin.index', array_filter(['search' => $search])) }}" class="bg-card hover:bg-card-hover border rounded-2xl p-4 sm:p-5 transition {{ $activeStatusFilter === '' ? 'border-crimson/60' : 'border-neutral-800 hover:border-neutral-600' }}">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-neutral-400">Total Pesanan</p>
                <p class="font-display text-4xl font-bold text-white mt-1.5 tabular-nums leading-none">{{ $kpiTotal }}</p>
                <p class="text-[10px] text-neutral-500 mt-2">Semua PO tercatat</p>
            </a>

            <a href="{{ route('admin.index', array_filter(['search' => $search, 'status' => \App\Models\Order::STATUS_WAITING_DP])) }}" class="bg-card hover:bg-card-hover border rounded-2xl p-4 sm:p-5 transition {{ $activeStatusFilter === \App\Models\Order::STATUS_WAITING_DP ? 'border-white/50' : 'border-neutral-800 hover:border-neutral-600' }}">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-neutral-400">Menunggu DP</p>
                <p class="font-display text-4xl font-bold text-neutral-200 mt-1.5 tabular-nums leading-none">{{ $kpiWaiting }}</p>
                <p class="text-[10px] text-neutral-500 mt-2">Klik untuk filter</p>
            </a>

            <a href="{{ route('admin.index', array_filter(['search' => $search, 'status' => \App\Models\Order::STATUS_PROCESSING])) }}" class="bg-card hover:bg-card-hover border rounded-2xl p-4 sm:p-5 transition {{ $activeStatusFilter === \App\Models\Order::STATUS_PROCESSING ? 'border-amber-500' : 'border-neutral-800 hover:border-amber-500/50' }}">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-amber-400">Sedang Diproses</p>
                <p class="font-display text-4xl font-bold text-amber-400 mt-1.5 tabular-nums leading-none">{{ $kpiProcessing }}</p>
                <p class="text-[10px] text-neutral-500 mt-2">Sedang produksi</p>
            </a>

            <a href="{{ route('admin.index', array_filter(['search' => $search, 'status' => \App\Models\Order::STATUS_COMPLETED])) }}" class="bg-card hover:bg-card-hover border rounded-2xl p-4 sm:p-5 transition {{ $activeStatusFilter === \App\Models\Order::STATUS_COMPLETED ? 'border-emerald-500' : 'border-neutral-800 hover:border-emerald-500/50' }}">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-emerald-400">Selesai</p>
                <p class="font-display text-4xl font-bold text-emerald-400 mt-1.5 tabular-nums leading-none">{{ $kpiCompleted }}</p>
                <p class="text-[10px] text-neutral-500 mt-2">Siap kirim / selesai</p>
            </a>

            <a href="#admin-katalog" class="bg-card hover:bg-card-hover border border-neutral-800 hover:border-maroon-light/60 rounded-2xl p-4 sm:p-5 transition col-span-2 lg:col-span-1">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-crimson">Produk Katalog</p>
                <p class="font-display text-4xl font-bold text-white mt-1.5 tabular-nums leading-none">{{ $kpiProducts }}</p>
                <p class="text-[10px] text-neutral-500 mt-2">Artikel aktif di web</p>
            </a>
        </div>

        <!-- ================= SECTION: KELOLA PESANAN ================= -->
        <section class="bg-card border border-white/10 rounded-3xl overflow-hidden shadow-2xl">
            <div class="p-5 sm:p-6 border-b border-neutral-800 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl font-bold uppercase tracking-wide text-white">Daftar Pesanan Pre-Order</h2>
                    <p class="text-xs text-neutral-400 mt-0.5">Menampilkan <strong class="text-white">{{ count($orders ?? []) }}</strong> pesanan. Perubahan status &amp; tahapan langsung tersinkronisasi ke halaman tracking pelanggan.</p>
                </div>

                <!-- Pencarian + Filter Status -->
                <form action="{{ route('admin.index') }}" method="GET" class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full lg:w-auto">
                    <div class="relative flex-1 sm:w-60">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? request('search') }}"
                            placeholder="Cari resi, nama, atau no. WA..."
                            class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl pl-9 pr-3 py-2.5 text-xs text-white placeholder-neutral-500 focus:outline-none focus:border-crimson transition"
                        >
                        <svg class="w-4 h-4 text-neutral-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <select name="status" onchange="this.form.submit()" class="bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-3 py-2.5 text-xs font-semibold text-white focus:outline-none focus:border-crimson transition cursor-pointer">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $stOpt)
                            <option value="{{ $stOpt }}" {{ $activeStatusFilter === $stOpt ? 'selected' : '' }}>{{ $stOpt }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="bg-maroon hover:bg-maroon-light text-white px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                        Cari
                    </button>

                    @if(!empty($search) || !empty($activeStatusFilter))
                        <a href="{{ route('admin.index') }}" class="border border-white/15 hover:border-white/40 text-neutral-300 hover:text-white px-3.5 py-2.5 rounded-xl text-xs font-semibold transition">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto max-h-[30rem] overflow-y-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface text-neutral-400 uppercase text-[10px] font-extrabold tracking-[0.16em] border-b border-neutral-800 sticky top-0 z-10">
                        <tr>
                            <th class="px-5 py-4">No. Resi &amp; Tracking</th>
                            <th class="px-5 py-4">Pelanggan</th>
                            <th class="px-5 py-4">WhatsApp</th>
                            <th class="px-5 py-4">Status Utama</th>
                            <th class="px-5 py-4">Tahapan Produksi</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-800/80">
                        @forelse($orders as $o)
                            @php
                                $status = $o->status ?? \App\Models\Order::STATUS_WAITING_DP;
                                $currentStepKey = $o->currentStepKey();
                                $waUrl = $o->whatsappUrl();
                                $trackingUrl = route('tracking', ['resi' => $o->order_number]);

                                if ($status === \App\Models\Order::STATUS_COMPLETED) {
                                    $mainStyle = 'bg-emerald-950/80 text-emerald-300 border-emerald-600/70';
                                } elseif ($status === \App\Models\Order::STATUS_PROCESSING) {
                                    $mainStyle = 'bg-amber-950/80 text-amber-300 border-amber-600/70';
                                } else {
                                    $mainStyle = 'bg-neutral-900 text-neutral-300 border-neutral-700';
                                }
                            @endphp
                            <tr class="hover:bg-white/[0.025] transition align-middle">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-mono font-bold text-white text-sm">{{ $o->order_number }}</div>
                                    <div class="text-[11px] text-neutral-500 mt-0.5">{{ $o->created_at ? $o->created_at->format('d M Y, H:i') : '-' }}</div>
                                    <div class="flex items-center gap-2.5 mt-1.5">
                                        <a href="{{ $trackingUrl }}" target="_blank" rel="noopener noreferrer" class="text-[11px] font-bold text-crimson hover:underline">
                                            Buka &nearr;
                                        </a>
                                        <button type="button" data-copy-url="{{ $trackingUrl }}" class="copy-tracking-btn text-[11px] font-semibold text-neutral-400 hover:text-white underline underline-offset-2 transition cursor-pointer">
                                            Salin Link
                                        </button>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-bold text-neutral-100">{{ $o->customer_name ?? 'Pelanggan' }}</p>
                                    @if(($o->total_price ?? 0) > 0)
                                        <p class="text-[11px] text-neutral-400 font-mono mt-0.5">Rp {{ number_format($o->total_price, 0, ',', '.') }}</p>
                                    @endif
                                </td>

                                <td class="px-5 py-4 font-mono text-xs whitespace-nowrap">
                                    @if($waUrl)
                                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-emerald-400 hover:text-emerald-300 font-semibold hover:underline">
                                            <span>{{ $o->customer_phone }}</span>
                                        </a>
                                    @else
                                        <span class="text-neutral-500">-</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <form action="{{ route('admin.orders.update-status', $o->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="cursor-pointer px-3 py-1.5 rounded-xl text-xs font-bold border focus:outline-none focus:border-white/50 {{ $mainStyle }}">
                                            @foreach($statuses as $statusOption)
                                                <option value="{{ $statusOption }}" class="bg-obsidian text-white" {{ $status === $statusOption ? 'selected' : '' }}>
                                                    {{ $statusOption }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>

                                <td class="px-5 py-4">
                                    <form action="{{ route('admin.orders.update-status', $o->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="production_step" onchange="this.form.submit()" class="cursor-pointer px-3 py-1.5 rounded-xl text-xs font-medium border border-neutral-700 bg-obsidian text-neutral-200 focus:outline-none focus:border-crimson">
                                            @foreach($productionSteps as $stepItem)
                                                <option value="{{ $stepItem['key'] }}" class="bg-obsidian text-white" {{ $currentStepKey === $stepItem['key'] ? 'selected' : '' }}>
                                                    {{ $stepItem['key'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.orders.edit', $o->id) }}" class="text-xs font-bold text-neutral-200 hover:text-white bg-white/[0.06] hover:bg-white/15 border border-white/15 px-3 py-1.5 rounded-lg transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.orders.destroy', $o->id) }}" method="POST" onsubmit="return confirm('Hapus permanen data pesanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-red-300 hover:text-white bg-red-950/60 hover:bg-red-700 border border-red-800 hover:border-red-600 px-3 py-1.5 rounded-lg transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-14 text-center text-neutral-500 text-sm">
                                    @if(!empty($search) || !empty($activeStatusFilter))
                                        Tidak ada pesanan yang cocok dengan filter / kata kunci saat ini.
                                    @else
                                        Belum ada pesanan masuk. Klik <strong class="text-neutral-300">Tambah Pesanan</strong> untuk mulai mencatat PO.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ================= SECTION: KELOLA KATALOG & BANNER ================= -->
        <div id="admin-katalog" class="scroll-mt-24 grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Kiri -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Tambah Produk -->
                <section class="bg-card border border-white/10 rounded-3xl p-6 shadow-2xl">
                    <h2 class="font-display text-2xl font-bold uppercase tracking-wide text-white pb-3 mb-5 border-b border-neutral-800">Tambah Produk</h2>
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Nama Artikel</label>
                            <input type="text" name="product_name" value="{{ old('product_name') }}" placeholder="Contoh: Jersey Setelan Pro 2026" required class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-crimson transition">
                            @error('product_name')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Kategori</label>
                            <select name="category" class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-crimson transition">
                                @foreach($categoriesList as $cat)
                                    <option value="{{ $cat }}" class="bg-obsidian text-white" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Bahan Utama (Opsional)</label>
                            <input type="text" name="material" value="{{ old('material') }}" placeholder="Drifit Airflow Anti-UV / Embos 3D" class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-crimson transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Harga Dasar (Rp)</label>
                            <input type="number" name="base_price" value="{{ old('base_price') }}" min="1000" placeholder="135000" required class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-crimson transition">
                            @error('base_price')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Deskripsi Singkat (Opsional)</label>
                            <textarea name="description" rows="2" placeholder="Ringkasan kelengkapan & keunggulan produk..." class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-neutral-500 focus:outline-none focus:border-crimson transition">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Foto Jersey (Maks. 5 MB)</label>
                            <div id="newProductPreviewWrap" class="hidden mb-2.5">
                                <img id="newProductPreviewImg" src="" alt="Preview produk" class="w-20 h-24 object-cover object-top rounded-xl border border-white/15">
                            </div>
                            <input id="newProductImageInput" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full bg-obsidian border border-neutral-700 rounded-xl p-2 text-xs text-neutral-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-maroon file:text-white cursor-pointer">
                            @error('image')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full bg-maroon hover:bg-maroon-light border border-white/15 text-white font-extrabold py-3 rounded-full text-xs uppercase tracking-[0.16em] transition glow-maroon-soft cursor-pointer">
                            Simpan Produk
                        </button>
                    </form>
                </section>

                <!-- Update Hero Banner + Preview Aktif -->
                <section class="bg-card border border-white/10 rounded-3xl p-6 shadow-2xl">
                    <h2 class="font-display text-2xl font-bold uppercase tracking-wide text-white pb-3 mb-4 border-b border-neutral-800">Hero Banner Beranda</h2>

                    <div class="mb-4 rounded-2xl overflow-hidden border border-white/10 bg-obsidian aspect-[16/9] relative">
                        <img id="heroBannerPreview" src="{{ asset('images/' . $bannerFile) }}?v={{ @filemtime(public_path('images/' . basename($bannerFile))) ?: 1 }}" alt="Hero Banner Aktif" class="w-full h-full object-cover object-center">
                        <span class="absolute bottom-2 left-2 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/75 border border-white/15 text-neutral-200 backdrop-blur-sm">
                            Banner Aktif
                        </span>
                    </div>

                    <form action="{{ route('admin.settings.hero-banner') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Ganti Gambar Banner (Landscape, maks. 5 MB)</label>
                            <input id="heroBannerInput" type="file" name="hero_banner" accept="image/jpeg,image/png,image/webp" required class="w-full bg-obsidian border border-neutral-700 rounded-xl p-2 text-xs text-neutral-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-white/15 file:text-white cursor-pointer">
                            @error('hero_banner')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="w-full bg-white/10 hover:bg-maroon border border-white/15 text-white font-extrabold py-3 rounded-full text-xs uppercase tracking-[0.16em] transition cursor-pointer">
                            Update Banner
                        </button>
                    </form>
                </section>
            </div>

            <!-- Daftar Katalog -->
            <section class="lg:col-span-8 bg-card border border-white/10 rounded-3xl p-6 shadow-2xl">
                <div class="flex items-center justify-between pb-4 mb-5 border-b border-neutral-800">
                    <div>
                        <h2 class="font-display text-2xl font-bold uppercase tracking-wide text-white">Daftar Katalog Jersey</h2>
                        <p class="text-xs text-neutral-400 mt-0.5">Klik Edit untuk ubah harga, kategori, bahan, atau ganti foto produk.</p>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-white/[0.04] border border-white/10 text-neutral-300">
                        {{ $kpiProducts }} artikel
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-[48rem] overflow-y-auto pr-1">
                    @forelse($products as $p)
                        <div class="border border-neutral-800 hover:border-maroon-light/60 rounded-2xl p-4 flex items-center justify-between gap-3 transition bg-obsidian/70 group">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-16 h-20 bg-neutral-900 rounded-xl overflow-hidden shrink-0 flex items-center justify-center border border-white/10">
                                    @if(!empty($p->image))
                                        <img src="{{ asset('images/products/' . $p->image) }}?v={{ @filemtime(public_path('images/products/' . basename($p->image))) ?: 1 }}" alt="{{ $p->product_name }}" class="w-full h-full object-cover object-top">
                                    @else
                                        <span class="text-[10px] font-bold text-neutral-500 uppercase">No Img</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <span class="inline-block text-[9px] font-extrabold uppercase tracking-[0.14em] px-2 py-0.5 rounded-full bg-maroon/30 text-red-300 border border-crimson/35 mb-1">
                                        {{ $p->displayCategory() }}
                                    </span>
                                    <h3 class="font-display text-lg font-bold uppercase tracking-wide text-white truncate">{{ $p->product_name }}</h3>
                                    <p class="text-[11px] text-neutral-400 truncate">{{ $p->displayMaterial() }}</p>
                                    <p class="font-display text-xl font-bold text-crimson mt-0.5 leading-none">
                                        Rp {{ number_format($p->base_price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex flex-col gap-1.5 shrink-0">
                                <a href="{{ route('admin.products.edit', $p->id) }}" class="text-center text-[11px] font-bold text-neutral-200 hover:text-white bg-white/[0.07] hover:bg-white/20 border border-white/15 px-3 py-1.5 rounded-lg transition" title="Edit Produk">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-[11px] font-bold text-red-300 hover:text-white bg-red-950/50 hover:bg-red-700 border border-red-800/70 px-3 py-1.5 rounded-lg transition cursor-pointer" title="Hapus Produk">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="sm:col-span-2 text-center text-neutral-500 text-sm py-14 border border-dashed border-neutral-800 rounded-2xl">
                            Katalog masih kosong. Tambahkan produk pertama di kolom sebelah kiri.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            // Salin link tracking 1-klik per pesanan
            document.querySelectorAll('.copy-tracking-btn').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const url = btn.dataset.copyUrl;
                    if (!url) return;
                    try {
                        await navigator.clipboard.writeText(url);
                        const orig = btn.textContent;
                        btn.textContent = 'Tersalin!';
                        btn.classList.add('text-emerald-400');
                        setTimeout(() => {
                            btn.textContent = orig;
                            btn.classList.remove('text-emerald-400');
                        }, 1800);
                    } catch (e) {
                        btn.textContent = 'Gagal salin';
                    }
                });
            });

            // Live preview foto saat pilih gambar produk baru
            const prodInput = document.getElementById('newProductImageInput');
            const prodWrap = document.getElementById('newProductPreviewWrap');
            const prodImg = document.getElementById('newProductPreviewImg');
            if (prodInput && prodWrap && prodImg) {
                prodInput.addEventListener('change', () => {
                    const file = prodInput.files && prodInput.files[0];
                    if (file) {
                        prodImg.src = URL.createObjectURL(file);
                        prodWrap.classList.remove('hidden');
                    } else {
                        prodWrap.classList.add('hidden');
                    }
                });
            }

            // Live preview Hero Banner sebelum klik Update
            const bannerInput = document.getElementById('heroBannerInput');
            const bannerImg = document.getElementById('heroBannerPreview');
            if (bannerInput && bannerImg) {
                bannerInput.addEventListener('change', () => {
                    const file = bannerInput.files && bannerInput.files[0];
                    if (file) {
                        bannerImg.src = URL.createObjectURL(file);
                    }
                });
            }
        })();
    </script>
@endpush
