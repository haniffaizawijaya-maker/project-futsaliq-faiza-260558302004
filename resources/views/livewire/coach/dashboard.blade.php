<div class="space-y-5">
    <!-- Greeting -->
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl dark:text-white">
                Selamat datang, {{ explode(' ', auth()->user()->name)[0] }}
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola taktik, latihan, analisis, dan perkembangan tim futsalmu di FUTSALIQ.</p>
        </div>
        <a href="{{ route('coach.board') }}" wire:navigate class="inline-flex w-fit items-center gap-1.5 rounded-xl bg-lime-400 px-3.5 py-2 text-xs font-extrabold text-[#080C14] transition hover:bg-lime-300">
            Buka Coach Board &rarr;
        </a>
    </div>

    @if($totalPlayers === 0)
        <div class="flex flex-col gap-3 rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4 text-xs sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="font-extrabold text-amber-500">Skuad Tim Masih Kosong (0 Pemain)</p>
                <p class="mt-0.5 text-slate-600 dark:text-slate-300">Tambahkan anggota tim Anda terlebih dahulu (termasuk upload foto kartu) agar tampil di Coach Board.</p>
            </div>
            <a href="{{ route('coach.players') }}" wire:navigate class="inline-flex shrink-0 items-center justify-center rounded-lg bg-lime-400 px-4 py-2 font-extrabold text-[#080C14] hover:bg-lime-300">
                + Tambah Anggota Tim
            </a>
        </div>
    @endif

    <!-- Row 1: 4 KPI Stat Cards -->
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 dark:border-white/[0.12] dark:bg-[#0D1320]/65">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-lime-400/15 text-lime-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-400">Squad Aktif</p>
                <p class="text-lg font-extrabold tabular-nums text-slate-900 sm:text-xl dark:text-white">{{ $totalPlayers }} <span class="text-xs font-semibold text-slate-400">Pemain</span></p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 dark:border-white/[0.12] dark:bg-[#0D1320]/65">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-lime-400/15 text-lime-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-400">Rata-rata Performa</p>
                <p class="text-lg font-extrabold tabular-nums text-slate-900 sm:text-xl dark:text-white">{{ $avgTeamScore }}<span class="text-xs font-semibold text-slate-400">/100</span></p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 dark:border-white/[0.12] dark:bg-[#0D1320]/65">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-lime-400/15 text-lime-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-400">Latihan Aktif</p>
                <p class="text-lg font-extrabold tabular-nums text-slate-900 sm:text-xl dark:text-white">{{ $upcomingCount }} <span class="text-xs font-semibold text-slate-400">Sesi</span></p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 dark:border-white/[0.12] dark:bg-[#0D1320]/65">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-lime-400/15 text-lime-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-400">Win Rate</p>
                <p class="text-lg font-extrabold tabular-nums text-lime-400 sm:text-xl">{{ $winRate }}%</p>
            </div>
        </div>
    </div>

    <!-- Row 2: Taktik Pilihan (Left 7) + AI Tactical Advisor (Right 5) -->
    <div class="grid gap-5 lg:grid-cols-12">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 lg:col-span-7 dark:border-white/[0.12] dark:bg-[#0D1320]/65">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Taktik Pilihan</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Formasi yang sedang digunakan tim</p>
                </div>
                <a href="{{ route('coach.board') }}" wire:navigate class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:border-lime-400 dark:border-white/10 dark:text-slate-200">
                    Ubah Taktik
                </a>
            </div>

            <div class="grid items-center gap-5 sm:grid-cols-12">
                <div class="relative mx-auto aspect-[4/3] w-full max-w-[260px] overflow-hidden rounded-xl border border-sky-400/30 bg-gradient-to-b from-[#0b2349] to-[#061329] p-3 sm:col-span-6">
                    <svg viewBox="0 0 200 150" class="h-full w-full">
                        <rect x="6" y="6" width="188" height="138" rx="4" fill="none" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                        <line x1="6" y1="75" x2="194" y2="75" stroke="rgba(255,255,255,0.35)" stroke-width="1"/>
                        <circle cx="100" cy="75" r="18" fill="none" stroke="rgba(255,255,255,0.35)" stroke-width="1"/>
                        <path d="M 65 6 A 35 28 0 0 0 135 6" fill="none" stroke="rgba(255,255,255,0.45)" stroke-width="1.2"/>
                        <path d="M 65 144 A 35 28 0 0 1 135 144" fill="none" stroke="rgba(255,255,255,0.45)" stroke-width="1.2"/>
                        <path d="M 42 82 Q 35 55 58 40" fill="none" stroke="#a3e635" stroke-width="1.5" stroke-dasharray="4 3"/>
                        <path d="M 158 82 Q 165 55 142 40" fill="none" stroke="#a3e635" stroke-width="1.5" stroke-dasharray="4 3"/>
                        <line x1="100" y1="96" x2="100" y2="54" stroke="#a3e635" stroke-width="1.5" stroke-dasharray="4 3"/>
                        <circle cx="100" cy="134" r="9" fill="#a3e635"/><text x="100" y="137" text-anchor="middle" font-size="8" font-weight="800" fill="#080C14">GK</text>
                        <circle cx="100" cy="104" r="9" fill="#a3e635"/><text x="100" y="107" text-anchor="middle" font-size="8" font-weight="800" fill="#080C14">F</text>
                        <circle cx="42" cy="86" r="9" fill="#a3e635"/><text x="42" y="89" text-anchor="middle" font-size="8" font-weight="800" fill="#080C14">A</text>
                        <circle cx="158" cy="86" r="9" fill="#a3e635"/><text x="158" y="89" text-anchor="middle" font-size="8" font-weight="800" fill="#080C14">A</text>
                        <circle cx="100" cy="40" r="9" fill="#a3e635"/><text x="100" y="43" text-anchor="middle" font-size="8" font-weight="800" fill="#080C14">P</text>
                    </svg>
                </div>

                <div class="space-y-3 sm:col-span-6">
                    <div>
                        <h4 class="text-lg font-extrabold text-slate-900 dark:text-white">{{ $featuredPlay?->title ?? 'Diamond 1-2-1' }}</h4>
                        <div class="mt-1.5 flex flex-wrap gap-1.5 text-[10px] font-bold">
                            <span class="rounded-md bg-lime-400/15 px-2 py-0.5 text-lime-400">Seimbang</span>
                            <span class="rounded-md bg-sky-500/15 px-2 py-0.5 text-sky-400">Fleksibel</span>
                        </div>
                    </div>
                    <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                        {{ $featuredPlay?->overview ?? 'Formasi seimbang antara serangan dan pertahanan untuk kontrol permainan 5v5.' }}
                    </p>
                    <ul class="space-y-1 text-[11px] text-slate-600 dark:text-slate-300">
                        <li class="flex items-center gap-1.5"><span class="text-lime-400">✓</span> Sirkulasi bola segitiga lebih variatif</li>
                        <li class="flex items-center gap-1.5"><span class="text-lime-400">✓</span> Kontrol area tengah kuat</li>
                    </ul>
                    @if($featuredPlay)
                        <a href="{{ route('playbook.show', $featuredPlay->slug) }}" wire:navigate class="inline-flex w-full items-center justify-center rounded-xl bg-lime-400 py-2.5 text-xs font-extrabold text-[#080C14] transition hover:bg-lime-300">
                            Pelajari Detail &rarr;
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 lg:col-span-5 dark:border-white/[0.12] dark:bg-[#0D1320]/65">
            <div>
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900 dark:text-white">AI Tactical Advisor</h3>
                        <p class="text-[11px] text-slate-400">Rekomendasi berbasis data DB aktual</p>
                    </div>
                    <span class="rounded-md bg-lime-400/20 px-2 py-0.5 text-[10px] font-extrabold text-lime-400">Pro</span>
                </div>

                <div class="mt-4 rounded-xl border border-lime-400/25 bg-lime-400/10 p-3.5 text-xs">
                    <p class="font-extrabold text-lime-400">{{ $aiFocus['title'] }}</p>
                    <p class="mt-1 leading-relaxed text-slate-700 dark:text-slate-300">{{ $aiFocus['summary'] }}</p>
                </div>

                <div class="mt-3 space-y-2">
                    @foreach($aiFocus['drills'] as $drill)
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-white/[0.06] dark:bg-white/[0.03]">
                            <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $drill['name'] }}</span>
                            <span class="text-[11px] font-bold text-slate-400">{{ $drill['duration'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5">
                <a href="{{ route('training.index') }}" wire:navigate class="flex items-center justify-center rounded-xl bg-lime-400 py-2.5 text-xs font-extrabold text-[#080C14] transition hover:bg-lime-300">
                    Buat Sesi Latihan
                </a>
                <a href="{{ route('ai.trainer') }}" wire:navigate class="flex items-center justify-center rounded-xl border border-slate-200 py-2.5 text-xs font-bold text-slate-700 transition hover:border-lime-400 dark:border-white/10 dark:text-slate-200">
                    Analisis Lengkap
                </a>
            </div>
        </div>
    </div>

    <!-- Row 3: 4 Quick Feature Cards -->
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Formasi & Skema', 'Pelajari 40+ formasi (3-1, 2-2, 4-0, 1-2-1) dengan animasi 2D.', 'playbook.index'],
            ['Latihan Tim', 'Rancang program latihan teknik, taktik, fisik, dan mental.', 'training.index'],
            ['Pertahanan (Defense)', 'Pelajari sistem Man-to-Man, Zonal, Low Block & Pressing Trap.', 'defense.playbook'],
            ['Perkembangan Pemain', 'Pantau progres skill & evaluasi penilaian pemain.', 'assessment.index'],
        ] as [$title, $desc, $rName])
            <a href="{{ route($rName) }}" wire:navigate class="group flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-lime-400/50 dark:border-white/[0.12] dark:bg-[#0D1320]/65">
                <div class="pr-3">
                    <h4 class="text-sm font-extrabold text-slate-900 group-hover:text-lime-400 dark:text-white">{{ $title }}</h4>
                    <p class="mt-1 text-[11px] leading-relaxed text-slate-500 dark:text-slate-400">{{ $desc }}</p>
                </div>
                <span class="text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-lime-400">&rsaquo;</span>
            </a>
        @endforeach
    </div>

    <!-- Row 4: Jadwal Latihan + Perkembangan Tim Chart + Akses Cepat -->
    <div class="grid gap-5 lg:grid-cols-12">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 lg:col-span-4 dark:border-white/[0.12] dark:bg-[#0D1320]/65">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Jadwal Latihan</h3>
                <a href="{{ route('training.index') }}" wire:navigate class="text-xs font-bold text-lime-400 hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="space-y-2.5 text-xs">
                @forelse($schedules->take(3) as $sch)
                    <div class="flex items-center justify-between gap-2 rounded-xl bg-slate-50 px-3 py-2.5 dark:bg-white/[0.03]">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-slate-900 dark:text-white">{{ $sch->title }}</p>
                            <p class="text-[10px] text-slate-400">{{ $sch->scheduled_at->format('D, d M • H:i') }}</p>
                        </div>
                        <span class="shrink-0 rounded bg-lime-400/15 px-2 py-0.5 text-[10px] font-bold text-lime-400">{{ $sch->target_position }}</span>
                    </div>
                @empty
                    <p class="py-4 text-center text-xs text-slate-500">Belum ada jadwal latihan.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 lg:col-span-4 dark:border-white/[0.12] dark:bg-[#0D1320]/65" wire:ignore>
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Perkembangan Tim</h3>
                    <p class="text-[11px] text-slate-400">Tren rata-rata performa skuad</p>
                </div>
                <span class="rounded-lg bg-lime-400 px-2 py-0.5 text-xs font-extrabold tabular-nums text-[#080C14]">{{ $avgTeamScore }}</span>
            </div>
            <div class="mt-3 h-40">
                <canvas id="coachTrendChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 lg:col-span-4 dark:border-white/[0.12] dark:bg-[#0D1320]/65">
            <h3 class="mb-3 text-sm font-extrabold text-slate-900 dark:text-white">Akses Cepat</h3>
            <div class="grid grid-cols-2 gap-2.5 text-center text-xs font-bold">
                <a href="{{ route('training.index') }}" wire:navigate class="rounded-xl border border-slate-200 bg-slate-50 p-3 transition hover:border-lime-400 dark:border-white/[0.06] dark:bg-white/[0.03]">
                    <span class="block text-lime-400">▶</span>
                    <span class="mt-1 block text-slate-700 dark:text-slate-200">Library Latihan</span>
                </a>
                <a href="{{ route('coach.board') }}" wire:navigate class="rounded-xl border border-slate-200 bg-slate-50 p-3 transition hover:border-lime-400 dark:border-white/[0.06] dark:bg-white/[0.03]">
                    <span class="block text-lime-400">✕○</span>
                    <span class="mt-1 block text-slate-700 dark:text-slate-200">Coach Board</span>
                </a>
                <a href="{{ route('tactics.video') }}" wire:navigate class="rounded-xl border border-slate-200 bg-slate-50 p-3 transition hover:border-lime-400 dark:border-white/[0.06] dark:bg-white/[0.03]">
                    <span class="block text-lime-400">🎥</span>
                    <span class="mt-1 block text-slate-700 dark:text-slate-200">Video 2D</span>
                </a>
                <a href="{{ route('coach.players') }}" wire:navigate class="rounded-xl border border-slate-200 bg-slate-50 p-3 transition hover:border-lime-400 dark:border-white/[0.06] dark:bg-white/[0.03]">
                    <span class="block text-lime-400">👥</span>
                    <span class="mt-1 block text-slate-700 dark:text-slate-200">Kelola Squad</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', initCoachTrendChart);
        document.addEventListener('DOMContentLoaded', initCoachTrendChart);
        window.addEventListener('futsaliq-chart-ready', initCoachTrendChart);

        function initCoachTrendChart() {
            const el = document.getElementById('coachTrendChart');
            if (!el) return;
            if (typeof window.Chart === 'undefined') {
                window.ensureChart?.().then(initCoachTrendChart);
                return;
            }
            if (el._chart) el._chart.destroy();

            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#94a3b8' : '#475569';
            const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(15,23,42,0.08)';

            el._chart = new window.Chart(el, {
                type: 'line',
                data: {
                    labels: @json($trendLabels),
                    datasets: [{
                        label: 'Performa Tim',
                        data: @json($trendValues),
                        borderColor: '#a3e635',
                        backgroundColor: 'rgba(163, 230, 53, 0.14)',
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#a3e635',
                        pointRadius: 3.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { min: 50, max: 100, ticks: { color: textColor, font: { size: 10 } }, grid: { color: gridColor } },
                        x: { ticks: { color: textColor, font: { size: 10 } }, grid: { display: false } }
                    }
                }
            });
        }
    </script>
</div>
