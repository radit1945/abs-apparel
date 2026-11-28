@extends('layouts.admin')

@section('title', 'Login Admin — ABS Apparel')
@section('hide_navbar', '1')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-12 bg-obsidian">
        <div class="w-full max-w-md bg-panel border border-white/10 rounded-lg overflow-hidden shadow-2xl">
            <div class="bg-surface text-white px-7 py-6 border-b border-white/10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    @if(file_exists(public_path('images/logo-abs.png')))
                        <img src="{{ asset('images/logo-abs.png') }}" alt="ABS Apparel" class="h-8 w-auto object-contain">
                    @else
                        <span class="bg-brand text-white font-display font-bold px-2 py-0.5 text-lg">ABS</span>
                    @endif
                    <div class="leading-none">
                        <span class="font-display text-2xl font-bold tracking-wider uppercase block">ABS Apparel</span>
                        <span class="text-[10px] uppercase tracking-[0.2em] text-zinc-400">Admin Sign In</span>
                    </div>
                </a>
            </div>

            <div class="p-7">
                <p class="text-xs text-ink-muted mb-6">
                    Masuk dengan akun admin untuk mengelola pesanan produksi dan katalog jersey.
                </p>

                @if(session('status'))
                    <div class="mb-5 bg-emerald-950/60 border border-emerald-700 text-emerald-200 px-4 py-3 rounded-md text-xs font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 bg-red-950/60 border border-red-800 text-red-200 px-4 py-3 rounded-md text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.login.attempt') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold text-zinc-300 mb-1.5">Email Admin</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="admin@absapparel.com"
                            class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text transition"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-zinc-300 mb-1.5">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full bg-obsidian border border-white/15 rounded-md px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-brand-text transition"
                        >
                    </div>

                    <div class="flex items-center justify-between text-xs text-zinc-400 pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" class="rounded border-white/20 bg-obsidian text-brand focus:ring-brand">
                            <span>Ingat sesi ini</span>
                        </label>
                        <a href="{{ route('home') }}" class="hover:text-white underline underline-offset-2 transition">Kembali ke Web</a>
                    </div>

                    <button type="submit" class="w-full mt-2 bg-brand hover:bg-brand-hover text-white font-bold py-3 rounded-md text-xs uppercase tracking-[0.14em] transition cursor-pointer">
                        Masuk ke Dashboard
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
