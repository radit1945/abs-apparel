@extends('layouts.admin')

@section('title', 'Edit Pesanan — ABS Apparel')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
        <div class="mb-6 flex items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold uppercase tracking-tight text-white leading-none">
                    Edit Data Pesanan
                </h1>
                <p class="text-xs text-ink-muted mt-1">
                    Perbarui nomor resi, data pelanggan, total nilai, status, atau tahapan produksi.
                </p>
            </div>
            <a href="{{ route('admin.index') }}" class="text-xs font-semibold text-zinc-300 hover:text-white border border-white/15 bg-panel px-3.5 py-2 rounded-md transition shrink-0">
                &larr; Kembali
            </a>
        </div>

        <div class="bg-panel border border-white/10 rounded-lg p-6 sm:p-8">
            @if($errors->any())
                <div class="mb-5 bg-red-950/60 border border-red-800 text-red-200 px-4 py-3 rounded-md text-xs space-y-1">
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
                    <label for="order_number" class="block text-xs font-semibold text-zinc-300 mb-1.5">Nomor Resi / Pesanan</label>
                    <input id="order_number" type="text" name="order_number" value="{{ old('order_number', $order->order_number) }}" required class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm font-mono text-white focus:outline-none focus:border-brand-text">
                </div>

                <div>
                    <label for="customer_name" class="block text-xs font-semibold text-zinc-300 mb-1.5">Nama Pelanggan / Tim</label>
                    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-brand-text">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_phone" class="block text-xs font-semibold text-zinc-300 mb-1.5">No. HP / WhatsApp</label>
                        <input id="customer_phone" type="text" name="customer_phone" value="{{ old('customer_phone', $order->customer_phone === '-' ? '' : $order->customer_phone) }}" placeholder="081234567890" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text">
                    </div>

                    <div>
                        <label for="total_price" class="block text-xs font-semibold text-zinc-300 mb-1.5">Total Harga (Rp, Opsional)</label>
                        <input id="total_price" type="number" name="total_price" min="0" value="{{ old('total_price', $order->total_price ?? 0) }}" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-brand-text">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="status" class="block text-xs font-semibold text-zinc-300 mb-1.5">Status Utama</label>
                        @php $selectedStatus = old('status', $order->status ?? \App\Models\Order::STATUS_WAITING_DP); @endphp
                        <select id="status" name="status" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-brand-text">
                            @foreach($statuses as $statusOption)
                                <option value="{{ $statusOption }}" class="bg-obsidian text-white" {{ $selectedStatus === $statusOption ? 'selected' : '' }}>
                                    {{ $statusOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="production_step" class="block text-xs font-semibold text-zinc-300 mb-1.5">Tahapan Produksi</label>
                        @php $selectedStep = old('production_step', $order->currentStepKey()); @endphp
                        <select id="production_step" name="production_step" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-brand-text">
                            @foreach($productionSteps as $stepItem)
                                <option value="{{ $stepItem['key'] }}" class="bg-obsidian text-white" {{ $selectedStep === $stepItem['key'] ? 'selected' : '' }}>
                                    {{ $stepItem['key'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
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
