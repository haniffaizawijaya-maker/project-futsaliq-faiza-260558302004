<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FUTSALIQ – AI-Powered Futsal Training, Tactical Coach Board 5v5, dan Performance Analysis.">
    <link rel="icon" type="image/png" href="{{ asset('images/futsaliq-favicon.png') }}">
    <link rel="preload" as="image" href="{{ asset('images/arena-bg.webp') }}" fetchpriority="high">
    <title>{{ $title ?? 'FUTSALIQ – AI-Powered Futsal Training' }}</title>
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
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-[#080C14] dark:text-slate-100" x-data="{ sidebarOpen: false, playbookOpen: true }">
    <!-- Futsal Arena Background (Dark Mode) -->
    <div class="pointer-events-none fixed inset-0 z-0 hidden dark:block">
        <img src="{{ asset('images/arena-bg.webp') }}" alt="" width="1024" height="576" fetchpriority="high" decoding="async" class="h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-[#080C14]/35"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-[#080C14]/30 via-transparent to-[#080C14]/70"></div>
    </div>

    @php
        $user = auth()->user();
        $unreadCount = $user ? $user->appNotifications()->where('is_read', false)->count() : 0;
        $teamLabel = $user?->managedTeam?->name ?? ($user?->playerProfile?->team_name ?? 'FUTSALIQ FC');
        $dashboardRoute = $user?->dashboardRoute() ?? route('home');
        $isDashboardActive = request()->routeIs('coach.dashboard', 'player.dashboard', 'admin.dashboard');
    @endphp

    <div class="relative z-10 flex min-h-screen">
        <!-- Mobile Overlay -->
        <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/75 backdrop-blur-xs lg:hidden" style="display: none;"></div>

        <!-- Sidebar (Reference FUTSALIQ Style) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:static lg:translate-x-0 dark:border-white/[0.10] dark:bg-[#0D1320]/80">
            <!-- Brand -->
            <div class="flex items-center justify-between px-4 pt-5 pb-4">
                <a href="{{ route('home') }}" class="flex items-center rounded-xl bg-[#0D1320] px-2.5 py-1.5 dark:bg-transparent dark:p-0">
                    <img src="{{ asset('images/futsaliq-logo.webp') }}" alt="FUTSALIQ – AI-Powered Futsal Training &amp; Analysis" width="190" height="44" decoding="async" class="h-11 w-auto object-contain">
                </a>
                <button @click="sidebarOpen = false" aria-label="Tutup Menu" class="rounded-lg p-1.5 text-slate-400 hover:bg-white/5 lg:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Nav Links -->
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-2 text-[13px] font-semibold">
                @if($user?->isAdmin() && request()->routeIs('admin.dashboard'))
                    @php
                        $adminSection = request()->query('section', 'overview');
                        $adminGroups = [
                            'MAIN MENU' => [
                                ['key' => 'overview', 'label' => 'Dashboard', 'icon' => 'grid'],
                                ['key' => 'players', 'label' => 'Player Management', 'icon' => 'users'],
                                ['key' => 'coaches', 'label' => 'Coach Management', 'icon' => 'shield'],
                                ['key' => 'teams', 'label' => 'Team Management', 'icon' => 'board'],
                                ['key' => 'matches', 'label' => 'Match Management', 'icon' => 'calendar'],
                            ],
                            'AI & PERFORMANCE' => [
                                ['key' => 'ai-analysis', 'label' => 'AI Player Analysis', 'icon' => 'sparkles'],
                                ['key' => 'monitoring', 'label' => 'Performance Monitoring', 'icon' => 'chart'],
                                ['key' => 'ranking', 'label' => 'Player Ranking', 'icon' => 'chart'],
                                ['key' => 'training', 'label' => 'Training Programs', 'icon' => 'book'],
                            ],
                            'SYSTEM MANAGEMENT' => [
                                ['key' => 'notifications', 'label' => 'Notifications', 'icon' => 'sparkles'],
                                ['key' => 'feedback', 'label' => 'Feedback & Reports', 'icon' => 'book'],
                                ['key' => 'analytics', 'label' => 'Analytics & Reports', 'icon' => 'chart'],
                                ['key' => 'logs', 'label' => 'Activity Logs', 'icon' => 'calendar'],
                                ['key' => 'security', 'label' => 'Security Center', 'icon' => 'shield'],
                                ['key' => 'settings', 'label' => 'System Settings', 'icon' => 'grid'],
                            ],
                        ];
                    @endphp
                    @foreach($adminGroups as $groupLabel => $items)
                        <p class="px-3 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-widest text-slate-400 dark:text-[#929B94]">{{ $groupLabel }}</p>
                        @foreach($items as $item)
                            @php $isActive = $adminSection === $item['key']; @endphp
                            <a href="{{ route('admin.dashboard', ['section' => $item['key']]) }}" wire:navigate @click="sidebarOpen = false"
                                class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ $isActive ? 'bg-[#B6FF3B] font-extrabold text-[#080B0A] shadow-md shadow-[#B6FF3B]/20' : 'text-slate-600 hover:bg-slate-100 dark:text-[#929B94] dark:hover:bg-[#151C18] dark:hover:text-white' }}">
                                @include('partials.nav-icon', ['icon' => $item['icon']])
                                <span class="truncate">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    @endforeach
                @else
                    <a href="{{ $dashboardRoute }}" wire:navigate @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ $isDashboardActive ? 'bg-lime-400 font-extrabold text-[#080C14] shadow-md shadow-lime-400/20' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/[0.05]' }}">
                        @include('partials.nav-icon', ['icon' => 'grid'])
                        <span>Dashboard</span>
                    </a>

                    @if($user?->isCoach() || $user?->isAdmin())
                        <a href="{{ route('coach.board') }}" wire:navigate @click="sidebarOpen = false"
                            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('coach.board') ? 'bg-lime-400 font-extrabold text-[#080C14] shadow-md shadow-lime-400/20' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/[0.05]' }}">
                            @include('partials.nav-icon', ['icon' => 'board'])
                            <span>Coach Board</span>
                        </a>
                    @endif

                    <!-- Tactical Playbook Collapsible Group -->
                    <div>
                        <button type="button" @click="playbookOpen = !playbookOpen"
                            class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/[0.05]">
                            <span class="flex items-center gap-3">
                                @include('partials.nav-icon', ['icon' => 'book'])
                                <span>Tactical Playbook</span>
                            </span>
                            <svg :class="playbookOpen ? 'rotate-180' : ''" class="h-3.5 w-3.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="playbookOpen" class="mt-1 space-y-0.5 pl-9 text-xs">
                            <a href="{{ route('playbook.index') }}" wire:navigate @click="sidebarOpen = false" class="block rounded-lg px-2.5 py-1.5 transition {{ request()->routeIs('playbook.index', 'playbook.show') ? 'font-bold text-lime-400' : 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }}">
                                • Formasi &amp; Skema
                            </a>
                            <a href="{{ route('tactics.video') }}" wire:navigate @click="sidebarOpen = false" class="block rounded-lg px-2.5 py-1.5 transition {{ request()->routeIs('tactics.video') ? 'font-bold text-lime-400' : 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }}">
                                • Animasi Skema 2D
                            </a>
                            <a href="{{ route('defense.playbook') }}" wire:navigate @click="sidebarOpen = false" class="block rounded-lg px-2.5 py-1.5 transition {{ request()->routeIs('defense.playbook') ? 'font-bold text-lime-400' : 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }}">
                                • Pertahanan (Defense)
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('training.index') }}" wire:navigate @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('training.index') ? 'bg-lime-400 font-extrabold text-[#080C14]' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/[0.05]' }}">
                        @include('partials.nav-icon', ['icon' => 'calendar'])
                        <span>Training Planner</span>
                    </a>

                    <a href="{{ route('assessment.index') }}" wire:navigate @click="sidebarOpen = false"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('assessment.index') ? 'bg-lime-400 font-extrabold text-[#080C14]' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/[0.05]' }}">
                        @include('partials.nav-icon', ['icon' => 'chart'])
                        <span>Player Development</span>
                    </a>

                    <a href="{{ route('ai.trainer') }}" wire:navigate @click="sidebarOpen = false"
                        class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('ai.trainer') ? 'bg-lime-400 font-extrabold text-[#080C14]' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/[0.05]' }}">
                        <span class="flex items-center gap-3">
                            @include('partials.nav-icon', ['icon' => 'sparkles'])
                            <span>AI Tactical Advisor</span>
                        </span>
                        <span class="rounded bg-lime-400/20 px-1.5 py-0.5 text-[9px] font-extrabold text-lime-400 {{ request()->routeIs('ai.trainer') ? 'bg-[#080C14]/20 text-[#080C14]' : '' }}">AI</span>
                    </a>

                    @if($user?->isCoach() || $user?->isAdmin())
                        <a href="{{ route('coach.players') }}" wire:navigate @click="sidebarOpen = false"
                            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('coach.players') ? 'bg-lime-400 font-extrabold text-[#080C14]' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/[0.05]' }}">
                            @include('partials.nav-icon', ['icon' => 'users'])
                            <span>Team &amp; Squad</span>
                        </a>
                    @endif
                @endif
            </nav>

            <!-- Bottom Promo & User Card -->
            <div class="space-y-3 p-3.5">
                <div class="rounded-2xl border border-lime-400/20 bg-gradient-to-br from-[#132238] to-[#0B1220] p-3.5 text-white">
                    <p class="text-xs font-extrabold leading-snug">Tingkatkan Performa Tim</p>
                    <p class="mt-1 text-[10px] text-slate-400">Dengan analisis &amp; latihan berbasis data 5v5.</p>
                    <a href="{{ route('ai.trainer') }}" wire:navigate class="mt-2.5 block w-full rounded-lg bg-lime-400 py-1.5 text-center text-[11px] font-extrabold text-[#080C14] transition hover:bg-lime-300">
                        Buka AI Advisor
                    </a>
                </div>

                <div class="flex items-center gap-2.5 border-t border-slate-200 pt-3 dark:border-white/[0.07]">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-lime-400/15 text-xs font-extrabold text-lime-500">
                        {{ $user?->initials() }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-bold text-slate-900 dark:text-white">{{ $user?->name }}</p>
                        <p class="truncate text-[10px] capitalize text-slate-400">{{ $user?->role }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-500/10 hover:text-rose-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex min-w-0 flex-1 flex-col pb-16 lg:pb-0">
            <!-- Top Header (Search + Bell + Theme + Team Pill) -->
            <header class="sticky top-0 z-30 flex h-14 items-center justify-between gap-3 border-b border-slate-200 bg-white/90 px-3.5 backdrop-blur-md sm:h-16 sm:px-6 dark:border-white/[0.10] dark:bg-[#080C14]/50">
                <div class="flex min-w-0 flex-1 items-center gap-2.5">
                    <button @click="sidebarOpen = true" aria-label="Buka Menu" class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 lg:hidden dark:text-slate-300 dark:hover:bg-white/5">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <!-- Global Search -->
                    <form action="{{ route('playbook.index') }}" method="GET" class="hidden w-full max-w-sm sm:block">
                        <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 dark:border-white/[0.08] dark:bg-[#0D1320]">
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" placeholder="Cari formasi, latihan, atau taktik..." class="w-full bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400 dark:text-white">
                        </div>
                    </form>

                    <h1 class="truncate text-sm font-extrabold text-slate-900 sm:hidden dark:text-white">{{ $header ?? 'Dashboard' }}</h1>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <button type="button" onclick="window.futsaliqTheme.toggle()" title="Ubah Tema" class="flex h-8 w-8 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 dark:border-white/[0.08] dark:bg-[#0D1320] dark:text-slate-300">
                        <svg class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>

                    <div class="relative" x-data="{ openNotif: false }">
                        <button @click="openNotif = !openNotif" class="relative flex h-8 w-8 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 dark:border-white/[0.08] dark:bg-[#0D1320] dark:text-slate-300">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            @if($unreadCount > 0)
                                <span class="absolute -right-1 -top-1 flex h-4 w-4 items-center justify-center rounded-full bg-lime-400 text-[9px] font-extrabold text-[#080C14]">{{ $unreadCount }}</span>
                            @endif
                        </button>
                        <div x-show="openNotif" @click.outside="openNotif = false" x-transition class="fixed inset-x-3 top-16 z-50 rounded-2xl border border-slate-200 bg-white p-3 shadow-2xl sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-80 dark:border-white/10 dark:bg-[#0D1320]" style="display: none;">
                            <p class="mb-2 px-1 text-[10px] font-bold uppercase tracking-widest text-slate-400">Notifikasi</p>
                            <div class="max-h-60 space-y-2 overflow-y-auto">
                                @forelse($user?->appNotifications()->latest()->take(4)->get() ?? [] as $notif)
                                    <div class="rounded-xl bg-slate-50 p-2.5 text-xs dark:bg-white/[0.04]">
                                        <p class="font-bold text-slate-900 dark:text-white">{{ $notif->title }}</p>
                                        <p class="mt-0.5 text-slate-500 dark:text-slate-400">{{ $notif->message }}</p>
                                    </div>
                                @empty
                                    <p class="py-4 text-center text-xs text-slate-500">Belum ada notifikasi.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Team Pill -->
                    <div class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-800 sm:flex dark:border-white/[0.08] dark:bg-[#0D1320] dark:text-white">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-lime-400 text-[10px] font-black text-[#080C14]">FQ</span>
                        <span class="max-w-[110px] truncate">{{ $teamLabel }}</span>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 p-3.5 sm:p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Bar -->
    <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-5 border-t border-slate-200 bg-white/95 backdrop-blur-md lg:hidden dark:border-white/[0.10] dark:bg-[#0D1320]/70">
        <a href="{{ $dashboardRoute }}" wire:navigate class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-bold {{ $isDashboardActive ? 'text-lime-400' : 'text-slate-500 dark:text-slate-400' }}">
            @include('partials.nav-icon', ['icon' => 'grid'])
            <span>Dashboard</span>
        </a>
        <a href="{{ route('playbook.index') }}" wire:navigate class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-bold {{ request()->routeIs('playbook.*') ? 'text-lime-400' : 'text-slate-500 dark:text-slate-400' }}">
            @include('partials.nav-icon', ['icon' => 'book'])
            <span>Playbook</span>
        </a>
        <a href="{{ route('defense.playbook') }}" wire:navigate class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-bold {{ request()->routeIs('defense.playbook') ? 'text-lime-400' : 'text-slate-500 dark:text-slate-400' }}">
            @include('partials.nav-icon', ['icon' => 'shield'])
            <span>Defense</span>
        </a>
        <a href="{{ route('training.index') }}" wire:navigate class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-bold {{ request()->routeIs('training.index') ? 'text-lime-400' : 'text-slate-500 dark:text-slate-400' }}">
            @include('partials.nav-icon', ['icon' => 'calendar'])
            <span>Latihan</span>
        </a>
        <a href="{{ route('ai.trainer') }}" wire:navigate class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-bold {{ request()->routeIs('ai.trainer') ? 'text-lime-400' : 'text-slate-500 dark:text-slate-400' }}">
            @include('partials.nav-icon', ['icon' => 'sparkles'])
            <span>AI</span>
        </a>
    </nav>

    @livewireScriptConfig
</body>
</html>
