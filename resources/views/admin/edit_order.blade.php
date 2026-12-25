@extends('layouts.admin')

@section('title', 'Edit Pesanan | ABS APPAREL')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 pt-10 pb-8">
        <div class="mb-7 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-crimson block mb-1.5">Revisi Data PO</span>
                <h1 class="font-display text-4xl font-bold uppercase tracking-tight text-white leading-none">
                    Edit <span class="text-crimson italic">Data Pesanan</span>
                </h1>
                <p class="text-xs text-neutral-400 mt-2">
                    Perbarui nomor resi, data pelanggan, total nilai, status utama, atau tahapan produksi.
                </p>
            </div>
            <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-neutral-300 hover:text-white border border-white/15 bg-white/[0.04] hover:bg-white/10 px-4 py-2.5 rounded-full transition shrink-0 w-fit">
                &larr; Kembali
            </a>
        </div>

        <div class="bg-card border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl">
            @if($errors->any())
                <div class="mb-6 bg-red-950/70 border border-crimson/60 text-red-200 px-4 py-3.5 rounded-2xl text-xs space-y-1">
                    <p class="font-bold">Gagal memperbarui pesanan:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="order_number" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Nomor Resi / Pesanan</label>
                    <input id="order_number" type="text" name="order_number" value="{{ old('order_number', $order->order_number) }}" required class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm font-mono text-white focus:outline-none focus:border-crimson transition">
                    @error('order_number')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="customer_name" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Nama Pelanggan / Tim</label>
                    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-crimson transition">
                    @error('customer_name')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_phone" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">No. HP / WhatsApp</label>
                        <input id="customer_phone" type="text" name="customer_phone" value="{{ old('customer_phone', $order->customer_phone === '-' ? '' : $order->customer_phone) }}" placeholder="081234567890" class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-crimson transition">
                        @error('customer_phone')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="total_price" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Total Harga (Rp, Opsional)</label>
                        <input id="total_price" type="number" name="total_price" min="0" value="{{ old('total_price', $order->total_price ?? 0) }}" class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-crimson transition">
                        @error('total_price')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="status" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Status Utama</label>
                        @php $selectedStatus = old('status', $order->status ?? \App\Models\Order::STATUS_WAITING_DP); @endphp
                        <select id="status" name="status" class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-crimson transition">
                            @foreach($statuses as $statusOption)
                                <option value="{{ $statusOption }}" class="bg-obsidian text-white" {{ $selectedStatus === $statusOption ? 'selected' : '' }}>
                                    {{ $statusOption }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="production_step" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Tahapan Produksi</label>
                        @php $selectedStep = old('production_step', $order->currentStepKey()); @endphp
                        <select id="production_step" name="production_step" class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-crimson transition">
                            @foreach($productionSteps as $stepItem)
                                <option value="{{ $stepItem['key'] }}" class="bg-obsidian text-white" {{ $selectedStep === $stepItem['key'] ? 'selected' : '' }}>
                                    {{ $stepItem['key'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('production_step')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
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
