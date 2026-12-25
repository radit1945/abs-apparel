@extends('layouts.admin')

@section('title', 'Dashboard Admin — ABS Apparel')

@section('content')
    @php
        $ordersCollection = collect($orders ?? []);
        $productsCollection = collect($products ?? []);
        $countTotalOrders = $ordersCollection->count();
        $countWaiting = $ordersCollection->filter(fn ($o) => ($o->status ?? \App\Models\Order::STATUS_WAITING_DP) === \App\Models\Order::STATUS_WAITING_DP)->count();
        $countProcessing = $ordersCollection->filter(fn ($o) => $o->status === \App\Models\Order::STATUS_PROCESSING)->count();
        $countCompleted = $ordersCollection->filter(fn ($o) => $o->status === \App\Models\Order::STATUS_COMPLETED)->count();
        $countProducts = $productsCollection->count();
        $categoriesList = $categories ?? \App\Models\Product::CATEGORIES;
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold uppercase tracking-tight text-white leading-none">
                    Dashboard Produksi &amp; Katalog
                </h1>
                <p class="text-xs sm:text-sm text-ink-muted mt-1">
                    Kelola progres 7 tahapan pre-order, spesifikasi &amp; edit katalog jersey, serta banner utama.
                </p>
            </div>
            <a href="{{ route('admin.orders.create') }}" class="inline-flex items-center justify-center gap-2 bg-brand hover:bg-brand-hover text-white px-4 py-2.5 rounded-md text-xs font-bold uppercase tracking-[0.12em] transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Pesanan</span>
            </a>
        </div>

        <!-- Flash Notifications -->
        @if(session('success'))
            <div class="bg-emerald-950/60 border border-emerald-700 text-emerald-200 px-4 py-3.5 rounded-lg text-sm flex items-center gap-2.5">
                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('success_banner'))
            <div class="bg-emerald-950/60 border border-emerald-700 text-emerald-200 px-4 py-3.5 rounded-lg text-sm flex items-center gap-2.5">
                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success_banner') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-950/60 border border-red-800 text-red-200 px-4 py-3.5 rounded-lg text-sm space-y-1">
                <p class="font-bold">Terjadi kesalahan validasi:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- KPI Summary Strip -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
            <div class="bg-panel border border-white/10 rounded-lg p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Total Pesanan</p>
                <p class="font-display text-3xl font-bold text-white mt-1 tabular-nums">{{ $countTotalOrders }}</p>
            </div>
            <div class="bg-panel border border-white/10 rounded-lg p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Menunggu DP</p>
                <p class="font-display text-3xl font-bold text-zinc-300 mt-1 tabular-nums">{{ $countWaiting }}</p>
            </div>
            <div class="bg-panel border border-white/10 rounded-lg p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-400">Sedang Diproses</p>
                <p class="font-display text-3xl font-bold text-amber-400 mt-1 tabular-nums">{{ $countProcessing }}</p>
            </div>
            <div class="bg-panel border border-white/10 rounded-lg p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-400">Selesai</p>
                <p class="font-display text-3xl font-bold text-emerald-400 mt-1 tabular-nums">{{ $countCompleted }}</p>
            </div>
            <div class="bg-panel border border-white/10 rounded-lg p-4 col-span-2 lg:col-span-1">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Produk Katalog</p>
                <p class="font-display text-3xl font-bold text-white mt-1 tabular-nums">{{ $countProducts }}</p>
            </div>
        </div>

        <!-- ================= SECTION: KELOLA PESANAN ================= -->
        <section class="bg-panel border border-white/10 rounded-lg overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-white/10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-white">Daftar Pesanan Pre-Order</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Status utama &amp; 7 tahapan produksi tersinkronisasi penuh antara Beranda, Admin, dan halaman Tracking.</p>
                </div>

                <!-- Form Pencarian -->
                <form action="{{ route('admin.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
                    <div class="relative flex-1 md:w-72">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? request('search') }}"
                            placeholder="Cari resi, nama, atau no. WA..."
                            class="w-full bg-obsidian border border-white/15 rounded-md pl-9 pr-3 py-2 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text transition"
                        >
                        <svg class="w-4 h-4 text-zinc-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <button type="submit" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-md text-xs font-semibold transition cursor-pointer">
                        Cari
                    </button>
                    @if(!empty($search) || request('search'))
                        <a href="{{ route('admin.index') }}" class="border border-white/15 hover:border-white/40 text-zinc-300 px-3 py-2 rounded-md text-xs font-semibold transition">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto max-h-[28rem] overflow-y-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface text-zinc-400 uppercase text-[11px] font-bold tracking-wider border-b border-white/10 sticky top-0 z-10">
                        <tr>
                            <th class="px-5 py-3.5">No. Resi</th>
                            <th class="px-5 py-3.5">Pelanggan</th>
                            <th class="px-5 py-3.5">WhatsApp</th>
                            <th class="px-5 py-3.5">Status Utama</th>
                            <th class="px-5 py-3.5">Tahapan Produksi</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse($orders as $o)
                            @php
                                $status = $o->status ?? \App\Models\Order::STATUS_WAITING_DP;
                                $currentStepKey = $o->currentStepKey();
                                $waUrl = $o->whatsappUrl();

                                if ($status === \App\Models\Order::STATUS_COMPLETED) {
                                    $mainStyle = 'bg-emerald-950/80 text-emerald-300 border-emerald-700';
                                } elseif ($status === \App\Models\Order::STATUS_PROCESSING) {
                                    $mainStyle = 'bg-amber-950/80 text-amber-300 border-amber-700';
                                } else {
                                    $mainStyle = 'bg-zinc-900 text-zinc-300 border-zinc-700';
                                }
                            @endphp
                            <tr class="hover:bg-white/[0.03] transition align-middle">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-mono font-bold text-white text-sm">{{ $o->order_number }}</div>
                                    <div class="text-[11px] text-zinc-500 mt-0.5">{{ $o->created_at ? $o->created_at->format('d M Y, H:i') : '-' }}</div>
                                    <a href="{{ route('tracking', ['resi' => $o->order_number]) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 mt-1 text-[11px] font-semibold text-brand-text hover:underline">
                                        <span>Link Tracking</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </td>

                                <td class="px-5 py-4 font-semibold text-zinc-100">
                                    {{ $o->customer_name ?? 'Pelanggan' }}
                                </td>

                                <td class="px-5 py-4 font-mono text-xs whitespace-nowrap">
                                    @if($waUrl)
                                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-emerald-400 hover:text-emerald-300 font-semibold hover:underline">
                                            <span>{{ $o->customer_phone }}</span>
                                        </a>
                                    @else
                                        <span class="text-zinc-500">-</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <form action="{{ route('admin.orders.update-status', $o->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="cursor-pointer px-3 py-1.5 rounded-md text-xs font-bold border focus:outline-none focus:border-white/50 {{ $mainStyle }}">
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
                                        <select name="production_step" onchange="this.form.submit()" class="cursor-pointer px-3 py-1.5 rounded-md text-xs font-medium border border-white/15 bg-obsidian text-zinc-200 focus:outline-none focus:border-brand-text">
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
                                        <a href="{{ route('admin.orders.edit', $o->id) }}" class="text-xs font-semibold text-zinc-200 hover:text-white bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-1.5 rounded-md transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.orders.destroy', $o->id) }}" method="POST" onsubmit="return confirm('Hapus permanen data pesanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-300 hover:text-white bg-red-950/60 hover:bg-red-700 border border-red-800 hover:border-red-600 px-3 py-1.5 rounded-md transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-zinc-500 text-sm">
                                    @if(!empty($search) || request('search'))
                                        Pesanan dengan kata kunci "<strong class="text-white">{{ $search ?? request('search') }}</strong>" tidak ditemukan.
                                    @else
                                        Belum ada pesanan masuk. Klik <strong class="text-zinc-300">Tambah Pesanan</strong> untuk mulai mencatat PO.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ================= SECTION: KELOLA KATALOG & BANNER ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Kiri -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Tambah Produk -->
                <section class="bg-panel border border-white/10 rounded-lg p-5 sm:p-6">
                    <h2 class="text-base font-bold text-white pb-3 mb-4 border-b border-white/10">Tambah Produk Katalog</h2>
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Nama Artikel</label>
                            <input type="text" name="product_name" value="{{ old('product_name') }}" placeholder="Contoh: Jersey Setelan Pro 2026" required class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text">
                            @error('product_name')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Kategori</label>
                            <select name="category" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-brand-text">
                                @foreach($categoriesList as $cat)
                                    <option value="{{ $cat }}" class="bg-obsidian text-white" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Bahan Utama (Opsional)</label>
                            <input type="text" name="material" value="{{ old('material') }}" placeholder="Drifit Airflow Anti-UV / Embos 3D" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Harga Dasar (Rp)</label>
                            <input type="number" name="base_price" value="{{ old('base_price') }}" min="1000" placeholder="135000" required class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text">
                            @error('base_price')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Deskripsi Singkat (Opsional)</label>
                            <textarea name="description" rows="2" placeholder="Ringkasan kelengkapan & keunggulan produk..." class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text">{{ old('description') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Foto Jersey (JPG/PNG/WEBP, maks. 5 MB)</label>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full bg-obsidian border border-white/15 rounded-md p-2 text-xs text-zinc-300 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-white/15 file:text-white cursor-pointer">
                            @error('image')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="w-full bg-brand hover:bg-brand-hover text-white font-bold py-2.5 rounded-md text-xs uppercase tracking-[0.14em] transition cursor-pointer">
                            Simpan Produk
                        </button>
                    </form>
                </section>

                <!-- Update Hero Banner -->
                <section class="bg-panel border border-white/10 rounded-lg p-5 sm:p-6">
                    <h2 class="text-base font-bold text-white pb-3 mb-4 border-b border-white/10">Ubah Hero Banner Beranda</h2>
                    <form action="{{ route('admin.settings.hero-banner') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Gambar Banner (Landscape, maks. 5 MB)</label>
                            <input type="file" name="hero_banner" accept="image/jpeg,image/png,image/webp" required class="w-full bg-obsidian border border-white/15 rounded-md p-2 text-xs text-zinc-300 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-white/15 file:text-white cursor-pointer">
                            @error('hero_banner')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="w-full bg-white/10 hover:bg-white/20 text-white font-bold py-2.5 rounded-md text-xs uppercase tracking-[0.14em] transition cursor-pointer">
                            Update Banner
                        </button>
                    </form>
                </section>
            </div>

            <!-- Daftar Katalog -->
            <section class="lg:col-span-8 bg-panel border border-white/10 rounded-lg p-5 sm:p-6">
                <div class="flex items-center justify-between pb-3 mb-5 border-b border-white/10">
                    <h2 class="text-base font-bold text-white">Daftar Katalog Jersey</h2>
                    <span class="text-xs font-semibold text-zinc-400">{{ $countProducts }} artikel</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-[42rem] overflow-y-auto pr-1">
                    @forelse($products as $p)
                        <div class="border border-white/10 rounded-lg p-3.5 flex items-center justify-between gap-3 hover:border-white/25 transition bg-obsidian/70">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-16 h-20 bg-zinc-900 rounded-md overflow-hidden shrink-0 flex items-center justify-center border border-white/10">
                                    @if(!empty($p->image))
                                        <img src="{{ asset('images/products/' . $p->image) }}?v={{ @filemtime(public_path('images/products/' . basename($p->image))) ?: 1 }}" alt="{{ $p->product_name }}" class="w-full h-full object-cover object-top">
                                    @else
                                        <span class="text-[10px] font-bold text-zinc-500 uppercase">No Img</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <span class="inline-block text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-brand/25 text-red-300 border border-brand-text/30 mb-1">
                                        {{ $p->displayCategory() }}
                                    </span>
                                    <h3 class="font-bold text-sm text-white truncate">{{ $p->product_name }}</h3>
                                    <p class="text-[11px] text-zinc-400 truncate">{{ $p->displayMaterial() }}</p>
                                    <p class="font-display text-lg font-bold text-brand-text mt-0.5">
                                        Rp {{ number_format($p->base_price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex flex-col gap-1.5 shrink-0">
                                <a href="{{ route('admin.products.edit', $p->id) }}" class="text-center text-[11px] font-semibold text-zinc-200 hover:text-white bg-white/10 hover:bg-white/20 px-2.5 py-1.5 rounded-md transition" title="Edit Produk">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-[11px] font-semibold text-red-400 hover:text-white bg-red-950/40 hover:bg-red-700 px-2.5 py-1.5 rounded-md transition cursor-pointer" title="Hapus Produk">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="sm:col-span-2 text-center text-zinc-500 text-sm py-12 border border-dashed border-white/15 rounded-lg">
                            Katalog masih kosong. Tambahkan produk pertama di kolom sebelah kiri.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
