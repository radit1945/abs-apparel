@extends('layouts.admin')

@section('title', 'Tambah Pesanan Baru — ABS Apparel')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
        <div class="mb-6 flex items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold uppercase tracking-tight text-white leading-none">
                    Tambah Pesanan Baru
                </h1>
                <p class="text-xs text-ink-muted mt-1">
                    Catat nomor resi PO baru agar pelanggan langsung dapat memantau status produksi.
                </p>
            </div>
            <a href="{{ route('admin.index') }}" class="text-xs font-semibold text-zinc-300 hover:text-white border border-white/15 bg-panel px-3.5 py-2 rounded-md transition shrink-0">
                &larr; Kembali
            </a>
        </div>

        <div class="bg-panel border border-white/10 rounded-lg p-6 sm:p-8">
            @if(session('success'))
                <div class="mb-5 bg-emerald-950/60 border border-emerald-700 text-emerald-200 px-4 py-3 rounded-md text-xs font-medium flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 bg-red-950/60 border border-red-800 text-red-200 px-4 py-3 rounded-md text-xs space-y-1">
                    <p class="font-bold">Gagal menyimpan pesanan:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="orderForm" action="{{ route('admin.orders.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="order_number" class="block text-xs font-semibold text-zinc-300 mb-1.5">Nomor Resi / Pesanan</label>
                    <input id="order_number" type="text" name="order_number" value="{{ old('order_number') }}" placeholder="Contoh: 1000/ABS/2026" required class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text">
                    @error('order_number')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="customer_name" class="block text-xs font-semibold text-zinc-300 mb-1.5">Nama Pelanggan / Tim</label>
                    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Contoh: FC Garuda Tangerang" required class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text">
                    @error('customer_name')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="customer_phone" class="block text-xs font-semibold text-zinc-300 mb-1.5">No. HP / WhatsApp Pelanggan</label>
                    <input id="customer_phone" type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="Contoh: 081234567890 (Opsional)" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text">
                    @error('customer_phone')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="status" class="block text-xs font-semibold text-zinc-300 mb-1.5">Status Utama</label>
                        @php $selectedStatus = old('status', \App\Models\Order::STATUS_PROCESSING); @endphp
                        <select id="status" name="status" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-brand-text">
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
                        <label for="production_step" class="block text-xs font-semibold text-zinc-300 mb-1.5">Tahapan Produksi Awal</label>
                        @php $selectedStep = old('production_step', \App\Models\Order::firstStepKey()); @endphp
                        <select id="production_step" name="production_step" class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-brand-text">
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

                <div class="pt-2">
                    <button type="submit" class="w-full bg-brand hover:bg-brand-hover text-white font-bold py-3 rounded-md text-xs uppercase tracking-[0.14em] transition cursor-pointer">
                        Simpan Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('orderForm');
            const fields = form.querySelectorAll('input[type="text"], select');

            fields.forEach((field, index) => {
                field.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' && field.tagName === 'INPUT') {
                        e.preventDefault();
                        const nextField = fields[index + 1];
                        if (nextField) {
                            nextField.focus();
                        }
                    }
                });
            });
        });
    </script>
@endpush
