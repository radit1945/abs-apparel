<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — ABS Apparel')</title>

    <!-- Favicon ABS Apparel -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-abs.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon-abs.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-obsidian text-ink min-h-screen flex flex-col selection:bg-brand selection:text-white">
    @hasSection('hide_navbar')
    @else
        <header class="bg-surface text-white border-b border-white/10 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.index') }}" class="flex items-center gap-3">
                        @if(file_exists(public_path('images/logo-abs.png')))
                            <img src="{{ asset('images/logo-abs.png') }}" alt="ABS Apparel" class="h-8 w-auto object-contain">
                        @else
                            <span class="bg-brand text-white font-display font-bold px-2 py-0.5 text-lg tracking-wider">ABS</span>
                        @endif
                        <div class="leading-none">
                            <span class="font-display text-xl font-bold tracking-wider uppercase block">ABS Apparel</span>
                            <span class="text-[10px] uppercase tracking-[0.2em] text-zinc-400">Panel Admin</span>
                        </div>
                    </a>

                    <nav class="hidden md:flex items-center gap-1 text-xs font-semibold">
                        <a href="{{ route('admin.index') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('admin.index') ? 'bg-white/10 text-white' : 'text-zinc-400 hover:text-white' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.orders.create') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('admin.orders.create') ? 'bg-white/10 text-white' : 'text-zinc-400 hover:text-white' }}">
                            Tambah Pesanan
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-white/15 text-xs font-medium text-zinc-300 hover:text-white hover:border-white/30 transition">
                        <span>Lihat Web</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-md bg-white/10 hover:bg-brand text-xs font-semibold text-white transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
