<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin | ABS APPAREL')</title>

    <!-- Favicon ABS Apparel -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-abs.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon-abs.png') }}?v=2">

    <!-- Google Fonts: Oswald & Montserrat (seragam dengan halaman publik) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,700&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-obsidian text-white font-sans antialiased min-h-screen flex flex-col selection:bg-maroon selection:text-white">
    @hasSection('hide_navbar')
    @else
        <!-- Floating Pill Glassmorphism Navbar (seragam dengan halaman publik) -->
        <div class="sticky top-4 z-50 px-3 sm:px-6 pointer-events-none">
            <header id="adminNavPill" class="pointer-events-auto mx-auto max-w-7xl rounded-full bg-neutral-950/85 backdrop-blur-xl border border-white/10 shadow-2xl transition-all duration-300">
                <div class="px-4 sm:px-6 h-15 sm:h-16 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-6 min-w-0">
                        <a href="{{ route('admin.index') }}" class="flex items-center gap-2.5 group shrink-0">
                            <img src="{{ asset('images/logo-abs.png') }}" alt="Logo ABS Apparel" class="h-8 sm:h-9 w-auto object-contain transition duration-300 group-hover:scale-105">
                            <span class="font-display text-xl sm:text-2xl font-bold italic tracking-[0.12em] text-white uppercase leading-none">
                                APPAREL
                            </span>
                            <span class="hidden sm:inline-block text-[9px] font-extrabold uppercase tracking-[0.18em] px-2.5 py-0.5 rounded-full bg-maroon/40 text-red-300 border border-crimson/40">
                                Admin
                            </span>
                        </a>

                        <nav aria-label="Navigasi Admin" class="hidden md:flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.14em]">
                            <a href="{{ route('admin.index') }}" class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('admin.index') ? 'bg-maroon text-white border border-crimson/40' : 'text-neutral-400 hover:text-white hover:bg-white/5' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('admin.orders.create') }}" class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('admin.orders.create') ? 'bg-maroon text-white border border-crimson/40' : 'text-neutral-400 hover:text-white hover:bg-white/5' }}">
                                Tambah Pesanan
                            </a>
                        </nav>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/[0.04] hover:bg-white/10 border border-white/15 text-[11px] font-bold uppercase tracking-[0.12em] text-neutral-200 hover:text-white transition whitespace-nowrap">
                            <span>Lihat Web</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>

                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-full bg-maroon/25 hover:bg-maroon border border-crimson/40 hover:border-maroon-light text-[11px] font-extrabold uppercase tracking-[0.12em] text-red-200 hover:text-white transition cursor-pointer whitespace-nowrap">
                                Keluar
                            </button>
                        </form>

                        <button type="button" id="adminMobileMenuBtn" aria-label="Buka menu admin" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/5 hover:bg-white/10 border border-white/15 text-white transition cursor-pointer">
                            <svg id="adminMenuOpenIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg>
                            <svg id="adminMenuCloseIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Mobile Drawer Admin -->
            <div id="adminMobileMenu" class="pointer-events-auto hidden md:hidden mx-auto max-w-7xl mt-2 rounded-3xl bg-neutral-950/95 backdrop-blur-xl border border-white/10 shadow-2xl overflow-hidden">
                <div class="p-3.5 flex flex-col gap-1 text-xs font-bold uppercase tracking-[0.14em] text-neutral-300">
                    <a href="{{ route('admin.index') }}" class="px-4 py-3 rounded-xl {{ request()->routeIs('admin.index') ? 'bg-maroon/30 text-white' : 'hover:bg-white/5 hover:text-white' }} transition">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.orders.create') }}" class="px-4 py-3 rounded-xl {{ request()->routeIs('admin.orders.create') ? 'bg-maroon/30 text-white' : 'hover:bg-white/5 hover:text-white' }} transition">
                        Tambah Pesanan
                    </a>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white transition">
                        Lihat Website Utama &rarr;
                    </a>
                </div>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @hasSection('hide_navbar')
    @else
        <footer class="border-t border-neutral-900 bg-black/70 mt-12">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 py-5 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-neutral-500">
                <p>&copy; {{ date('Y') }} ABS Apparel &middot; Admin Workspace</p>
                <p>Login sebagai: <span class="text-neutral-300 font-semibold">{{ auth()->user()->email ?? 'Admin' }}</span></p>
            </div>
        </footer>

        <script>
            (() => {
                const btn = document.getElementById('adminMobileMenuBtn');
                const drawer = document.getElementById('adminMobileMenu');
                const openIcon = document.getElementById('adminMenuOpenIcon');
                const closeIcon = document.getElementById('adminMenuCloseIcon');

                if (btn && drawer) {
                    btn.addEventListener('click', () => {
                        const isOpen = !drawer.classList.toggle('hidden');
                        btn.setAttribute('aria-expanded', String(isOpen));
                        openIcon.classList.toggle('hidden', isOpen);
                        closeIcon.classList.toggle('hidden', !isOpen);
                    });
                }

                const navPill = document.getElementById('adminNavPill');
                if (navPill) {
                    const sync = () => navPill.classList.toggle('nav-pill-scrolled', window.scrollY > 16);
                    window.addEventListener('scroll', sync, { passive: true });
                    sync();
                }
            })();
        </script>
    @endif

    @stack('scripts')
</body>
</html>
