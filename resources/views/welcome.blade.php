<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FUTSALIQ – Platform manajemen tim, coach board interaktif 5v5, simulasi taktik 2D, dan analisis performa pemain futsal.">
    <link rel="icon" type="image/png" href="{{ asset('images/futsaliq-favicon.png') }}">
    <title>FUTSALIQ – Train Smarter. Play Better.</title>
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
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-[#0B0F17] dark:text-slate-100">
    <!-- Top Navbar -->
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur-md dark:border-white/[0.08] dark:bg-[#0B0F17]/90">
        <div class="mx-auto flex h-14 max-w-6xl items-center justify-between px-4 sm:h-16 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center rounded-xl bg-[#0D1320] px-2.5 py-1 dark:bg-transparent dark:p-0">
                <img src="{{ asset('images/futsaliq-logo.webp') }}" alt="FUTSALIQ" width="173" height="40" decoding="async" class="h-10 w-auto object-contain">
            </a>

            <nav class="hidden items-center gap-7 text-xs font-bold text-slate-600 md:flex dark:text-slate-300">
                <a href="#fitur" class="transition hover:text-sport-500">Fitur</a>
                <a href="#roles" class="transition hover:text-sport-500">Hak Akses</a>
            </nav>

            <div class="flex items-center gap-2">
                <button type="button" onclick="window.futsaliqTheme.toggle()" title="Ubah Tema" class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 dark:border-white/10 dark:bg-[#111827] dark:text-slate-300">
                    <svg class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/5">
                            Keluar
                        </button>
                    </form>
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="rounded-lg bg-sport-500 px-3.5 py-1.5 text-xs font-bold text-navy-950 transition hover:bg-sport-400">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-white/5">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-sport-500 px-3.5 py-1.5 text-xs font-bold text-navy-950 transition hover:bg-sport-400">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="py-10 sm:py-16 lg:py-20">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <p class="inline-flex items-center gap-2 rounded-md border border-sport-500/25 bg-sport-500/10 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-sport-600 dark:text-sport-400">
                    Indoor Futsal 5v5 Performance System
                </p>
                <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl dark:text-white">
                    Train Smarter. <span class="text-sport-500">Play Better.</span>
                </h1>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-400">
                    Platform manajemen tim, papan taktik interaktif 5v5, simulasi video 2D, dan analisis performa pemain berbasis data aktual untuk pelatih dan pemain futsal.
                </p>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-sport-500 px-5 py-3 text-sm font-bold text-navy-950 transition hover:bg-sport-400">
                        Coba Demo Sekarang &rarr;
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50 dark:border-white/10 dark:bg-[#111827] dark:text-slate-200 dark:hover:bg-white/5">
                        Daftarkan Tim Baru
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-3 gap-4 border-t border-slate-200 pt-6 tabular-nums dark:border-white/[0.08]">
                    <div>
                        <p class="text-xl font-extrabold text-slate-900 sm:text-2xl dark:text-white">{{ $stats['players'] }}+</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Pemain Terdaftar</p>
                    </div>
                    <div>
                        <p class="text-xl font-extrabold text-sport-500 sm:text-2xl">{{ $stats['programs'] }}</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Program Latihan</p>
                    </div>
                    <div>
                        <p class="text-xl font-extrabold text-slate-900 sm:text-2xl dark:text-white">{{ $stats['win_rate'] }}%</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Win Rate Tim</p>
                    </div>
                </div>
            </div>

            <!-- Structured Tactical Preview Card -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-lg lg:col-span-5 dark:border-white/[0.08] dark:bg-[#111827]">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3.5 dark:border-white/[0.08]">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Sample Player Card</p>
                        <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Hanif Faiza • Flank Kiri</h2>
                    </div>
                    <div class="rounded-xl bg-sport-500/15 px-3 py-1.5 text-right tabular-nums">
                        <span class="block text-[9px] font-bold uppercase text-sport-500">Overall</span>
                        <span class="text-lg font-extrabold text-sport-500">82<span class="text-xs text-slate-400">/100</span></span>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-2.5 tabular-nums">
                    @foreach ([['Passing', 85], ['Shooting', 72], ['Dribbling', 90], ['Speed', 78], ['Stamina', 65], ['Control', 85]] as [$skill, $val])
                        <div class="rounded-xl bg-slate-50 p-3 dark:bg-white/[0.03]">
                            <div class="flex items-center justify-between text-xs font-bold">
                                <span class="text-slate-500 dark:text-slate-400">{{ $skill }}</span>
                                <span class="text-slate-900 dark:text-white">{{ $val }}</span>
                            </div>
                            <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-white/10">
                                <div class="h-full rounded-full {{ $val >= 80 ? 'bg-sport-500' : ($val >= 70 ? 'bg-amber-400' : 'bg-rose-500') }}" style="width: {{ $val }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 rounded-xl border border-sport-500/20 bg-sport-500/10 p-3.5 text-xs text-slate-700 dark:text-slate-300">
                    <span class="font-bold text-sport-500">AI Focus:</span> Tingkatkan <strong>Stamina (65)</strong> dengan HIIT Shuttle Run 20m &amp; transisi 4v4.
                </div>
            </div>
        </div>
    </section>

    <!-- Core Modules -->
    <section id="fitur" class="border-t border-slate-200 bg-white py-12 sm:py-16 dark:border-white/[0.08] dark:bg-[#111827]/40">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="text-xl font-extrabold text-slate-900 sm:text-2xl dark:text-white">Modul Inti FUTSALIQ 5v5</h2>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['Tactical Coach Board', 'Lapangan futsal indoor 20x40m dengan drag & drop kartu pemain, 5 lawan, serta garis Line Pass, Move, dan Shoot.'],
                    ['Playbook & Video 2D', '60+ strategi serangan dan pertahanan lengkap dengan animasi 2D interaktif serta export video .webm.'],
                    ['AI Personal Trainer', 'Analisis kekuatan & kelemahan pemain berbasis data penilaian aktual beserta menu latihan mingguan.'],
                    ['Skill Assessment', 'Evaluasi Passing, Shooting, Dribbling, Speed, Stamina, dan Ball Control dengan kalkulasi Overall otomatis.'],
                    ['Analytics Chart.js', 'Radar Chart, Donut Ring, Grouped Bar, dan Line Chart perkembangan bulanan dari database.'],
                    ['Manajemen Tim & Export', 'Registrasi tim baru dari 0 pemain, upload foto kartu otomatis hapus background putih, dan export CSV.'],
                ] as [$title, $desc])
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5 dark:border-white/[0.08] dark:bg-[#111827]">
                        <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $title }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Roles -->
    <section id="roles" class="py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="text-xl font-extrabold text-slate-900 sm:text-2xl dark:text-white">Hak Akses Pengguna</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['Player (Pemain)', 'Pantau statistik pribadi, isi Skill Assessment, tonton video taktik 2D, dan konsultasi AI Trainer.', 'player@futsaliq.id'],
                    ['Coach (Pelatih)', 'Kelola skuad, atur Coach Board 5v5, buat jadwal latihan, nilai pemain, dan simpan formasi.', 'coach@futsaliq.id'],
                    ['Admin', 'Kelola seluruh akun pengguna, ubah role, dan pantau aktivitas sistem.', 'admin@futsaliq.id'],
                ] as [$roleTitle, $roleDesc, $demoEmail])
                    <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 dark:border-white/[0.08] dark:bg-[#111827]">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $roleTitle }}</h3>
                            <p class="mt-1.5 text-xs text-slate-600 dark:text-slate-400">{{ $roleDesc }}</p>
                        </div>
                        <p class="mt-4 rounded-lg bg-slate-100 px-3 py-1.5 font-mono text-[11px] text-slate-600 dark:bg-white/[0.04] dark:text-slate-300">Demo: {{ $demoEmail }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-500 dark:border-white/[0.08] dark:text-slate-400">
        &copy; {{ date('Y') }} FUTSALIQ – Indoor Futsal 5v5 Performance System.
    </footer>
</body>
</html>
