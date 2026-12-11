<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FUTSALIQ – Masuk atau daftar ke sistem manajemen dan latihan futsal 5v5.">
    <link rel="icon" type="image/png" href="{{ asset('images/futsaliq-favicon.png') }}">
    <link rel="preload" as="image" href="{{ asset('images/arena-bg.webp') }}" fetchpriority="high">
    <title>{{ $title ?? 'FUTSALIQ – AI-Powered Futsal Training System' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
    <noscript><link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" /></noscript>
    <script>
        (function () {
            const stored = localStorage.getItem('futsaliq_theme');
            const prefersDark = stored ? stored === 'dark' : true;
            document.documentElement.classList.toggle('dark', prefersDark);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-[#080C14] dark:text-slate-100">
    <!-- Futsal Arena Background (Dark Mode) -->
    <div class="pointer-events-none fixed inset-0 z-0 hidden dark:block">
        <img src="{{ asset('images/arena-bg.webp') }}" alt="" width="1024" height="576" fetchpriority="high" decoding="async" class="h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-[#080C14]/35"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-[#080C14]/30 via-transparent to-[#080C14]/70"></div>
    </div>
    <div class="relative z-10 min-h-screen">
        {{ $slot }}
    </div>
    @livewireScriptConfig
</body>
</html>
