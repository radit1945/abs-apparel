@extends('layouts.admin')

@section('title', 'Edit Produk — ABS Apparel')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
        <div class="mb-6 flex items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold uppercase tracking-tight text-white leading-none">
                    Edit Produk Katalog
                </h1>
                <p class="text-xs text-ink-muted mt-1">
                    Perbarui nama, kategori, spesifikasi bahan, harga, atau foto produk jersey.
                </p>
            </div>
            <a href="{{ route('admin.index') }}" class="text-xs font-semibold text-zinc-300 hover:text-white border border-white/15 bg-panel px-3.5 py-2 rounded-md transition shrink-0">
                &larr; Kembali
            </a>
        </div>

        <div class="bg-panel border border-white/10 rounded-lg p-6 sm:p-8">
            @if($errors->any())
                <div class="mb-5 bg-red-950/60 border border-red-800 text-red-200 px-4 py-3 rounded-md text-xs space-y-1">
                    <p class="font-bold">Gagal memperbarui produk:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="product_name" class="block text-xs font-semibold text-zinc-300 mb-1.5">Nama Artikel</label>
                    <input id="product_name" type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}" required class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-brand-text">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category" class="block text-xs font-semibold text-zinc-300 mb-1.5">Kategori</label>
                        @php $selectedCat = old('category', $product->displayCategory()); @endphp
                        <select id="category" name="category" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-brand-text">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" class="bg-obsidian text-white" {{ $selectedCat === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="base_price" class="block text-xs font-semibold text-zinc-300 mb-1.5">Harga Dasar (Rp)</label>
                        <input id="base_price" type="number" name="base_price" min="1000" value="{{ old('base_price', $product->base_price) }}" required class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-brand-text">
                    </div>
                </div>

                <div>
                    <label for="material" class="block text-xs font-semibold text-zinc-300 mb-1.5">Bahan Utama</label>
                    <input id="material" type="text" name="material" value="{{ old('material', $product->displayMaterial()) }}" placeholder="Contoh: Drifit Airflow Anti-UV / Drifit Embos Jacquard 3D" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text">
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-zinc-300 mb-1.5">Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="3" placeholder="Jelaskan isi paket (atasan / setelan) dan keunggulan bahan..." class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text">{{ old('description', $product->displayDescription()) }}</textarea>
                </div>

                <div>
                    <label for="image" class="block text-xs font-semibold text-zinc-300 mb-1.5">Ganti Foto Jersey (Opsional, maks. 5 MB)</label>
                    @if(!empty($product->image))
                        <div class="mb-3 flex items-center gap-3">
                            <img src="{{ asset('images/products/' . $product->image) }}?v={{ @filemtime(public_path('images/products/' . basename($product->image))) ?: 1 }}" alt="{{ $product->product_name }}" class="w-16 h-20 object-cover object-top rounded-md border border-white/15">
                            <span class="text-xs text-zinc-400">Foto saat ini ({{ $product->image }}). Biarkan kosong jika tidak diganti.</span>
                        </div>
                    @endif
                    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full bg-obsidian border border-white/15 rounded-md p-2 text-xs text-zinc-300 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-white/15 file:text-white cursor-pointer">
                </div>

                <div class="pt-2 flex gap-3">
                    <a href="{{ route('admin.index') }}" class="w-1/3 text-center border border-white/15 hover:border-white/40 text-zinc-300 font-bold py-3 rounded-md text-xs uppercase tracking-[0.14em] transition">
                        Batal
                    </a>
                    <button type="submit" class="w-2/3 bg-brand hover:bg-brand-hover text-white font-bold py-3 rounded-md text-xs uppercase tracking-[0.14em] transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
