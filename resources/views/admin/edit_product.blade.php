@extends('layouts.admin')

@section('title', 'Edit Produk | ABS APPAREL')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 pt-10 pb-8">
        <div class="mb-7 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-crimson block mb-1.5">Kelola Katalog</span>
                <h1 class="font-display text-4xl font-bold uppercase tracking-tight text-white leading-none">
                    Edit <span class="text-crimson italic">Produk Katalog</span>
                </h1>
                <p class="text-xs text-neutral-400 mt-2">
                    Perbarui nama, kategori, spesifikasi bahan, harga dasar, atau foto produk jersey.
                </p>
            </div>
            <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-neutral-300 hover:text-white border border-white/15 bg-white/[0.04] hover:bg-white/10 px-4 py-2.5 rounded-full transition shrink-0 w-fit">
                &larr; Kembali
            </a>
        </div>

        <div class="bg-card border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl">
            @if($errors->any())
                <div class="mb-6 bg-red-950/70 border border-crimson/60 text-red-200 px-4 py-3.5 rounded-2xl text-xs space-y-1">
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
                    <label for="product_name" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Nama Artikel</label>
                    <input id="product_name" type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}" required class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-crimson transition">
                    @error('product_name')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Kategori</label>
                        @php $selectedCat = old('category', $product->displayCategory()); @endphp
                        <select id="category" name="category" class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-crimson transition">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" class="bg-obsidian text-white" {{ $selectedCat === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="base_price" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Harga Dasar (Rp)</label>
                        <input id="base_price" type="number" name="base_price" min="1000" value="{{ old('base_price', $product->base_price) }}" required class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-crimson transition">
                        @error('base_price')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="material" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Bahan Utama</label>
                    <input id="material" type="text" name="material" value="{{ old('material', $product->displayMaterial()) }}" placeholder="Contoh: Drifit Airflow Anti-UV / Drifit Embos Jacquard 3D" class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-crimson transition">
                    @error('material')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="3" placeholder="Jelaskan isi paket (atasan / setelan) dan keunggulan bahan..." class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-crimson transition">{{ old('description', $product->displayDescription()) }}</textarea>
                    @error('description')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-2">Ganti Foto Jersey (Opsional, maks. 5 MB)</label>
                    <div class="mb-3 flex items-center gap-4">
                        <div class="w-20 h-24 rounded-xl bg-neutral-900 border border-white/15 overflow-hidden shrink-0 flex items-center justify-center">
                            @if(!empty($product->image))
                                <img id="editProductPreviewImg" src="{{ asset('images/products/' . $product->image) }}?v={{ @filemtime(public_path('images/products/' . basename($product->image))) ?: 1 }}" alt="{{ $product->product_name }}" class="w-full h-full object-cover object-top">
                            @else
                                <img id="editProductPreviewImg" src="" alt="{{ $product->product_name }}" class="hidden w-full h-full object-cover object-top">
                                <span id="editProductNoImg" class="text-[10px] font-bold text-neutral-500 uppercase">No Img</span>
                            @endif
                        </div>
                        <div class="text-xs text-neutral-400 leading-relaxed">
                            <p id="editProductFileCaption">
                                @if(!empty($product->image))
                                    Foto saat ini: <span class="font-mono text-neutral-300">{{ $product->image }}</span>
                                @else
                                    Belum ada foto terpasang.
                                @endif
                            </p>
                            <p class="text-[11px] text-neutral-500 mt-1">Biarkan kosong jika tidak ingin mengganti foto.</p>
                        </div>
                    </div>
                    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full bg-obsidian border border-neutral-700 rounded-xl p-2 text-xs text-neutral-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-maroon file:text-white cursor-pointer">
                    @error('image')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 flex gap-3">
                    <a href="{{ route('admin.index') }}" class="w-1/3 text-center border border-white/15 hover:border-white/40 text-neutral-300 hover:text-white font-extrabold py-3.5 rounded-full text-xs uppercase tracking-[0.14em] transition">
                        Batal
                    </a>
                    <button type="submit" class="w-2/3 bg-maroon hover:bg-maroon-light border border-white/15 text-white font-extrabold py-3.5 rounded-full text-xs uppercase tracking-[0.16em] transition glow-maroon-soft cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const fileInput = document.getElementById('image');
        const previewImg = document.getElementById('editProductPreviewImg');
        const noImgLabel = document.getElementById('editProductNoImg');
        const caption = document.getElementById('editProductFileCaption');

        if (fileInput && previewImg) {
            fileInput.addEventListener('change', () => {
                const file = fileInput.files && fileInput.files[0];
                if (file) {
                    previewImg.src = URL.createObjectURL(file);
                    previewImg.classList.remove('hidden');
                    if (noImgLabel) noImgLabel.classList.add('hidden');
                    if (caption) caption.textContent = `Preview foto baru: ${file.name}`;
                }
            });
        }
    </script>
@endpush
