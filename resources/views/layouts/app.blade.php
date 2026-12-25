<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ABS APPAREL | Premium Sportswear Vendor')</title>
    <meta name="description" content="@yield('description', 'Vendor konveksi jersey buatan lokal kualitas standar liga. Menggunakan bahan Drifit Airflow anti-bakteri, teknik Fullprint Sublimasi HD, serta jahitan rantai presisi.')">

    <!-- Favicon ABS Apparel -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-abs.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon-abs.png') }}?v=2">

    <!-- Google Fonts: Oswald (Display Editorial) & Montserrat (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,700&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-obsidian text-white font-sans antialiased min-h-screen flex flex-col selection:bg-maroon selection:text-white">
    @yield('content')
    @stack('scripts')
</body>
</html>
