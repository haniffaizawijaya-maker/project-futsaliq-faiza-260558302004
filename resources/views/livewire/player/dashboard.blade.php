<div class="space-y-6">
    <!-- Sub-header Tabs (Mobile scrollable) -->
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3 dark:border-white/[0.08]">
        <div class="flex items-center gap-5 overflow-x-auto whitespace-nowrap text-xs font-bold sm:text-sm">
            <span class="border-b-2 border-cyan-400 pb-3 text-cyan-500 dark:text-cyan-400">Performance &amp; Metrics</span>
            <a href="{{ route('assessment.index') }}" wire:navigate class="pb-3 text-slate-500 transition hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">Isi Skill Assessment</a>
            <a href="{{ route('ai.trainer') }}" wire:navigate class="pb-3 text-slate-500 transition hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">AI Personal Trainer</a>
        </div>
        <span class="rounded-lg bg-cyan-500/10 px-2.5 py-1 text-[11px] font-bold text-cyan-500 dark:text-cyan-400">
            {{ $user->playerProfile?->position ?? 'Flank' }} • #{{ $user->playerProfile?->jersey_number ?? 10 }}
        </span>
    </div>

    @if (session('status'))
        <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs font-semibold text-emerald-700 dark:text-emerald-300">
            {{ session('status') }}
        </div>
    @endif

    <!-- Team Membership & Request Card -->
    @php
        $profile = $user->playerProfile;
        $currentTeam = $profile?->team;
        $pendingTeam = $profile?->pendingTeam;
    @endphp
    <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5 dark:border-slate-800/90 dark:bg-navy-900/55 dark:backdrop-blur-md">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">Tim Saya:</span>
                @if($currentTeam)
                    <span class="rounded-lg bg-emerald-500/15 px-2.5 py-1 text-xs font-bold text-emerald-600 dark:text-emerald-400">
                        {{ $currentTeam->name }}
                    </span>
                @else
                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-500 dark:bg-navy-800 dark:text-slate-400">
                        Belum bergabung di tim
                    </span>
                @endif

                @if($profile?->isTeamPending() && $pendingTeam)
                    <span class="rounded-lg bg-amber-500/15 px-2.5 py-1 text-[11px] font-bold text-amber-600 dark:text-amber-300">
                        Menunggu Accept Admin: {{ $pendingTeam->name }}
                    </span>
                @elseif($profile?->team_status === 'rejected')
                    <span class="rounded-lg bg-rose-500/15 px-2.5 py-1 text-[11px] font-bold text-rose-500">
                        Permintaan tim ditolak
                    </span>
                @endif
            </div>
            <p class="text-[11px] text-slate-500 dark:text-slate-400">
                Pilih tim yang ingin kamu masuki. Perubahan tim akan aktif setelah di-accept oleh Admin.
            </p>
        </div>

        <form wire:submit="requestTeam" class="flex flex-wrap items-center gap-2">
            <select wire:model="selectedTeamId" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-900 outline-none focus:border-cyan-400 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                <option value="">-- Pilih Tim --</option>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-cyan-500 px-3.5 py-2 text-xs font-extrabold text-navy-950 transition hover:bg-cyan-400">
                {{ $currentTeam ? 'Ajukan Pindah Tim' : 'Ajukan Gabung Tim' }}
            </button>
            @if($profile?->isTeamPending())
                <button type="button" wire:click="cancelTeamRequest" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-navy-800">
                    Batalkan
                </button>
            @endif
        </form>
    </div>

    <!-- Top Row: Radar Chart + Donut Ring with Center Overall Score -->
    <div class="grid gap-6 lg:grid-cols-2" wire:ignore>
        <!-- Left: Radar Chart -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800/90 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900 dark:text-white">Player Skill Metrics</h2>
                <span class="rounded-lg border border-slate-200 px-2.5 py-1 text-[11px] font-semibold text-slate-500 dark:border-slate-700 dark:text-slate-300">vs Team Average</span>
            </div>
            <div class="mt-4 h-72">
                <canvas id="playerRadarChart"></canvas>
            </div>
        </div>

        <!-- Right: Donut Ring with Center Score + Legend -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800/90 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <h2 class="text-sm font-extrabold text-slate-900 dark:text-white">Player Performance Profile</h2>
            <div class="mt-4 grid items-center gap-6 sm:grid-cols-2">
                <div class="relative mx-auto h-56 w-56">
                    <canvas id="playerProfileRing"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-4xl font-extrabold text-slate-900 dark:text-white">{{ $latest?->overall_score ?? 82 }}</span>
                        <span class="text-[11px] font-semibold text-slate-400">Overall Skill Rating</span>
                    </div>
                </div>
                <div class="space-y-2.5 text-xs">
                    @foreach ([
                        ['Passing', $latest?->passing ?? 85, 'bg-cyan-400'],
                        ['Dribbling', $latest?->dribbling ?? 90, 'bg-emerald-400'],
                        ['Ball Control', $latest?->ball_control ?? 85, 'bg-sky-400'],
                        ['Speed', $latest?->speed ?? 78, 'bg-indigo-400'],
                        ['Shooting', $latest?->shooting ?? 72, 'bg-blue-500'],
                        ['Stamina', $latest?->stamina ?? 65, 'bg-teal-500'],
                    ] as [$label, $val, $dot])
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full {{ $dot }}"></span>
                                <span class="text-slate-600 dark:text-slate-300">{{ $label }}</span>
                            </div>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $val }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Grouped Bar Chart + 2x2 Mini Cards (Image 2 Style) -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Grouped Bar Chart -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800/90 dark:bg-navy-900/55 dark:backdrop-blur-md" wire:ignore>
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900 dark:text-white">Player Key Attributes</h2>
                <div class="flex items-center gap-3 text-[11px] font-semibold text-slate-400">
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-cyan-400"></span> Player</span>
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-blue-500"></span> Team Target</span>
                </div>
            </div>
            <div class="mt-4 h-64">
                <canvas id="playerGroupedBarChart"></canvas>
            </div>
        </div>

        <!-- 2x2 Mini Grid -->
        <div class="grid gap-4 sm:grid-cols-2">
            <!-- Recent Performance -->
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xl dark:border-slate-800/90 dark:bg-navy-900/55 dark:backdrop-blur-md" wire:ignore>
                <h3 class="text-xs font-extrabold text-slate-900 dark:text-white">Recent Performance</h3>
                <div class="mt-2 h-28">
                    <canvas id="recentPerfChart"></canvas>
                </div>
            </div>

            <!-- Skill Development -->
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xl dark:border-slate-800/90 dark:bg-navy-900/55 dark:backdrop-blur-md" wire:ignore>
                <h3 class="text-xs font-extrabold text-slate-900 dark:text-white">Skill Development</h3>
                <div class="mt-2 h-28">
                    <canvas id="skillDevChart"></canvas>
                </div>
            </div>

            <!-- Summary Stats -->
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xl dark:border-slate-800/90 dark:bg-navy-900/55 dark:backdrop-blur-md">
                <h3 class="text-xs font-extrabold text-slate-900 dark:text-white">Summary Stats</h3>
                <div class="mt-3 grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="block text-[11px] text-slate-400">Total Sesi</span>
                        <span class="text-xl font-extrabold text-slate-900 dark:text-white">{{ $sessionsCount }}</span>
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-400">Win Rate</span>
                        <span class="text-xl font-extrabold text-cyan-400">{{ $winRate }}%</span>
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-400">Matches</span>
                        <span class="text-xl font-extrabold text-slate-900 dark:text-white">{{ $totalMatches }}</span>
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-400">Overall Avg</span>
                        <span class="text-xl font-extrabold text-sport-500">{{ $latest?->overall_score ?? 82 }}</span>
                    </div>
                </div>
            </div>

            <!-- Next Match / AI Insight -->
            <div class="flex flex-col justify-between rounded-2xl border border-cyan-500/30 bg-gradient-to-br from-navy-900 to-navy-800 p-4 text-white shadow-xl">
                <div>
                    <h3 class="text-xs font-extrabold text-cyan-400">Next Match AI Insight</h3>
                    <p class="mt-2 line-clamp-4 text-[11px] leading-relaxed text-slate-300">
                        {{ $user->latestAiRecommendation?->summary ?? 'Isi Skill Assessment untuk melihat insight AI menghadapi pertandingan berikutnya.' }}
                    </p>
                </div>
                <a href="{{ route('ai.trainer') }}" wire:navigate class="mt-3 text-[11px] font-bold text-cyan-400 hover:underline">Buka AI Assistant &rarr;</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', initTacticalPlayerCharts);
        document.addEventListener('DOMContentLoaded', initTacticalPlayerCharts);
        window.addEventListener('futsaliq-chart-ready', initTacticalPlayerCharts);

        function initTacticalPlayerCharts() {
            if (typeof window.Chart === 'undefined') {
                window.ensureChart?.().then(initTacticalPlayerCharts);
                return;
            }

            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#94a3b8' : '#475569';
            const gridColor = isDark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(100, 116, 139, 0.14)';
            const skillLabels = ['Passing', 'Shooting', 'Dribbling', 'Speed', 'Stamina', 'Control'];
            const playerData = @json($playerSkills);
            const teamData = @json($teamSkills);

            const radarEl = document.getElementById('playerRadarChart');
            if (radarEl) {
                if (radarEl._chart) radarEl._chart.destroy();
                radarEl._chart = new window.Chart(radarEl, {
                    type: 'radar',
                    data: {
                        labels: skillLabels,
                        datasets: [
                            {
                                label: 'Current Player',
                                data: playerData,
                                backgroundColor: 'rgba(34, 211, 238, 0.25)',
                                borderColor: '#22D3EE',
                                pointBackgroundColor: '#22D3EE',
                                borderWidth: 2
                            },
                            {
                                label: 'Team Average',
                                data: teamData,
                                backgroundColor: 'rgba(148, 163, 184, 0.1)',
                                borderColor: '#64748B',
                                pointBackgroundColor: '#64748B',
                                borderWidth: 1.5
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom', labels: { color: textColor } } },
                        scales: {
                            r: {
                                min: 40,
                                max: 100,
                                ticks: { display: false },
                                grid: { color: gridColor },
                                angleLines: { color: gridColor },
                                pointLabels: { color: textColor, font: { size: 11, weight: '600' } }
                            }
                        }
                    }
                });
            }

            const ringEl = document.getElementById('playerProfileRing');
            if (ringEl) {
                if (ringEl._chart) ringEl._chart.destroy();
                ringEl._chart = new window.Chart(ringEl, {
                    type: 'doughnut',
                    data: {
                        labels: skillLabels,
                        datasets: [{
                            data: playerData,
                            backgroundColor: ['#22D3EE', '#22C55E', '#38BDF8', '#818CF8', '#3B82F6', '#14B8A6'],
                            borderWidth: 0,
                            cutout: '72%'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } }
                    }
                });
            }

            const barEl = document.getElementById('playerGroupedBarChart');
            if (barEl) {
                if (barEl._chart) barEl._chart.destroy();
                barEl._chart = new window.Chart(barEl, {
                    type: 'bar',
                    data: {
                        labels: skillLabels,
                        datasets: [
                            { label: 'Player', data: playerData, backgroundColor: '#22D3EE', borderRadius: 6 },
                            { label: 'Team Target', data: [85, 82, 85, 82, 85, 85], backgroundColor: '#3B82F6', borderRadius: 6 }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { min: 0, max: 100, ticks: { color: textColor }, grid: { color: gridColor } },
                            x: { ticks: { color: textColor }, grid: { display: false } }
                        }
                    }
                });
            }

            const recentEl = document.getElementById('recentPerfChart');
            if (recentEl) {
                if (recentEl._chart) recentEl._chart.destroy();
                recentEl._chart = new window.Chart(recentEl, {
                    type: 'line',
                    data: {
                        labels: @json($progressLabels),
                        datasets: [
                            { label: 'Passing', data: @json($passingSeries), borderColor: '#22D3EE', tension: 0.4, pointRadius: 2 },
                            { label: 'Shooting', data: @json($shootingSeries), borderColor: '#3B82F6', tension: 0.4, pointRadius: 2 }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { min: 40, max: 100, ticks: { display: false }, grid: { color: gridColor } },
                            x: { ticks: { color: textColor, font: { size: 10 } }, grid: { display: false } }
                        }
                    }
                });
            }

            const devEl = document.getElementById('skillDevChart');
            if (devEl) {
                if (devEl._chart) devEl._chart.destroy();
                devEl._chart = new window.Chart(devEl, {
                    type: 'line',
                    data: {
                        labels: @json($progressLabels),
                        datasets: [{
                            label: 'Overall',
                            data: @json($overallSeries),
                            borderColor: '#22C55E',
                            backgroundColor: 'rgba(34, 197, 94, 0.18)',
                            fill: true,
                            tension: 0.4,
                            pointRadius: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { min: 40, max: 100, ticks: { color: textColor, font: { size: 10 } }, grid: { color: gridColor } },
                            x: { ticks: { color: textColor, font: { size: 10 } }, grid: { display: false } }
                        }
                    }
                });
            }
        }
    </script>
</div>
