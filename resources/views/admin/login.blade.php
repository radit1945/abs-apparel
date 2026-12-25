@extends('layouts.admin')

@section('title', 'Login Admin | ABS APPAREL')
@section('hide_navbar', '1')

@section('content')
    <div class="min-h-screen relative flex items-center justify-center px-4 py-12 bg-obsidian bg-tech-grid overflow-hidden">
        <!-- Ambient Maroon Depth -->
        <div aria-hidden="true" class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[32rem] h-[22rem] rounded-full bg-maroon/30 blur-[120px]"></div>

        <div class="relative z-10 w-full max-w-md bg-card/90 backdrop-blur-xl border border-white/15 rounded-3xl overflow-hidden shadow-2xl">
            <!-- Header Brand -->
            <div class="px-7 py-6 bg-surface/90 border-b border-neutral-800 flex items-center justify-between gap-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    <img src="{{ asset('images/logo-abs.png') }}" alt="Logo ABS Apparel" class="h-9 w-auto object-contain transition duration-300 group-hover:scale-105">
                    <div class="leading-none">
                        <span class="font-display text-2xl font-bold italic tracking-[0.12em] uppercase text-white block">APPAREL</span>
                        <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-crimson block mt-0.5">Admin Sign In</span>
                    </div>
                </a>

                <a href="{{ route('home') }}" class="text-[11px] font-bold uppercase tracking-wider text-neutral-400 hover:text-white transition">
                    &larr; Web
                </a>
            </div>

            <div class="p-7">
                <p class="text-xs text-neutral-400 leading-relaxed mb-6">
                    Masuk dengan akun admin untuk mengelola progres produksi PO, katalog produk, dan tampilan hero banner.
                </p>

                @if(session('status'))
                    <div class="mb-5 bg-emerald-950/70 border border-emerald-600/60 text-emerald-200 px-4 py-3 rounded-xl text-xs font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 bg-red-950/70 border border-crimson/60 text-red-200 px-4 py-3 rounded-xl text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.login.attempt') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Email Admin</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="admin@absapparel.com"
                            class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl px-4 py-3 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-crimson transition"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-[11px] font-extrabold uppercase tracking-[0.14em] text-neutral-400 mb-1.5">Password</label>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="w-full bg-obsidian border border-neutral-700 hover:border-neutral-500 rounded-xl pl-4 pr-16 py-3 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-crimson transition"
                            >
                            <button type="button" id="togglePwBtn" class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-extrabold uppercase tracking-wider text-neutral-400 hover:text-white px-2 py-1 rounded cursor-pointer">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-neutral-400 pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" class="rounded border-neutral-700 bg-obsidian text-maroon focus:ring-crimson">
                            <span>Ingat sesi ini</span>
                        </label>
                        <a href="{{ route('tracking') }}" class="hover:text-white underline underline-offset-4 transition">Cek Tracking PO</a>
                    </div>

                    <button type="submit" class="w-full mt-2 bg-maroon hover:bg-maroon-light border border-white/15 text-white font-extrabold py-3.5 rounded-full text-xs uppercase tracking-[0.18em] transition glow-maroon-soft cursor-pointer">
                        Masuk ke Dashboard
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const pwInput = document.getElementById('password');
        const togglePwBtn = document.getElementById('togglePwBtn');
        if (pwInput && togglePwBtn) {
            togglePwBtn.addEventListener('click', () => {
                const show = pwInput.type === 'password';
                pwInput.type = show ? 'text' : 'password';
                togglePwBtn.textContent = show ? 'Tutup' : 'Lihat';
            });
        }
    </script>
@endpush
