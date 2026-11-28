<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ABS Apparel — Custom Sportswear & Jersey')</title>
    <meta name="description" content="@yield('description', 'Vendor konveksi jersey custom fullprint sublimasi untuk tim olahraga, komunitas, dan perusahaan di Tangerang.')">

    <!-- Optional web fonts (tetap rapi dengan fallback sistem saat offline) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-obsidian text-ink min-h-screen flex flex-col selection:bg-brand selection:text-white">
    @yield('content')
    @stack('scripts')
</body>
</html>
