<div class="space-y-6">
    <!-- 6 Stat Cards -->
    <div class="grid gap-3.5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        @php
            $cards = [
                ['label' => 'Total Players', 'val' => $stats['players'], 'accent' => 'text-[#B6FF3B]', 'sub' => 'Terdaftar'],
                ['label' => 'Total Coaches', 'val' => $stats['coaches'], 'accent' => 'text-[#6DCE35]', 'sub' => 'Pelatih aktif'],
                ['label' => 'Total Teams', 'val' => $stats['teams'], 'accent' => 'text-white', 'sub' => 'Skuad 5v5'],
                ['label' => 'Total Matches', 'val' => $stats['matches'], 'accent' => 'text-sky-400', 'sub' => 'Tercatat'],
                ['label' => 'Total AI Analyses', 'val' => $stats['ai_reports'], 'accent' => 'text-[#B6FF3B]', 'sub' => 'Laporan AI'],
                ['label' => 'Active Users', 'val' => $stats['active_users'], 'accent' => 'text-emerald-400', 'sub' => 'Dari ' . $stats['users'] . ' akun'],
            ];
        @endphp
        @foreach($cards as $c)
            <div class="rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-[#B6FF3B]/50 dark:border-[#27332B] dark:bg-[#151C18]/90">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-[#929B94]">{{ $c['label'] }}</p>
                <p class="mt-2 text-2xl font-extrabold {{ $c['accent'] === 'text-white' ? 'text-slate-900 dark:text-white' : $c['accent'] }}">{{ $c['val'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500 dark:text-[#929B94]">{{ $c['sub'] }}</p>
            </div>
        @endforeach
    </div>

    <!-- 3 Interactive Charts -->
    <div class="grid gap-4 lg:grid-cols-3" wire:ignore>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-[#27332B] dark:bg-[#151C18]/90">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 dark:text-white">Pertumbuhan Pengguna</h3>
                <span class="rounded-full bg-[#B6FF3B]/15 px-2 py-0.5 text-[10px] font-bold text-[#B6FF3B]">6 Bulan</span>
            </div>
            <div class="h-44"><canvas id="adminUserGrowthChart"></canvas></div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-[#27332B] dark:bg-[#151C18]/90">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 dark:text-white">Aktivitas Pemain</h3>
                <span class="rounded-full bg-[#6DCE35]/15 px-2 py-0.5 text-[10px] font-bold text-[#6DCE35]">Mingguan</span>
            </div>
            <div class="h-44"><canvas id="adminPlayerActivityChart"></canvas></div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-[#27332B] dark:bg-[#151C18]/90">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 dark:text-white">AI Analysis Usage</h3>
                <span class="rounded-full bg-sky-500/15 px-2 py-0.5 text-[10px] font-bold text-sky-400">Simulasi &amp; Live</span>
            </div>
            <div class="h-44"><canvas id="adminAiUsageChart"></canvas></div>
        </div>
    </div>

    <!-- Bottom Grid: Recent Activities, Recent Players, Upcoming Matches, System Status -->
    <div class="grid gap-4 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-[#27332B] dark:bg-[#151C18]/90">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Recent Activities</h3>
                <button wire:click="setSection('logs')" class="text-xs font-bold text-[#B6FF3B] hover:underline">Lihat Logs →</button>
            </div>
            <div class="space-y-2.5 text-xs">
                @forelse($activityLogs->take(5) as $log)
                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50 px-3 py-2 dark:border-[#27332B] dark:bg-[#101512]">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-slate-900 dark:text-white">{{ $log->action }} <span class="font-normal text-slate-400">• {{ $log->target }}</span></p>
                            <p class="text-[11px] text-slate-500 dark:text-[#929B94]">Oleh {{ $log->admin_name }} • {{ $log->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="rounded-md bg-[#B6FF3B]/15 px-2 py-0.5 text-[10px] font-bold text-[#B6FF3B]">{{ strtoupper($log->status) }}</span>
                    </div>
                @empty
                    <p class="py-4 text-center text-xs text-slate-400 dark:text-[#929B94]">Belum ada aktivitas tercatat.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-[#27332B] dark:bg-[#151C18]/90">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Recent Registered Players</h3>
                <button wire:click="setSection('players')" class="text-xs font-bold text-[#B6FF3B] hover:underline">Kelola Pemain →</button>
            </div>
            <div class="space-y-2.5 text-xs">
                @forelse($players->take(5) as $p)
                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50 px-3 py-2 dark:border-[#27332B] dark:bg-[#101512]">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-slate-900 dark:text-white">{{ $p->name }}</p>
                            <p class="truncate text-[11px] text-slate-500 dark:text-[#929B94]">{{ $p->playerProfile?->position ?? 'Pivot' }} • {{ $p->playerProfile?->team?->name ?? ($p->playerProfile?->team_name ?? 'FUTSALIQ FC') }}</p>
                        </div>
                        <span class="rounded-md px-2 py-0.5 text-[10px] font-bold {{ $p->is_active ? 'bg-[#6DCE35]/20 text-[#B6FF3B]' : 'bg-rose-500/20 text-rose-400' }}">
                            {{ $p->is_active ? 'Verified' : 'Pending' }}
                        </span>
                    </div>
                @empty
                    <p class="py-4 text-center text-xs text-slate-400 dark:text-[#929B94]">Belum ada pemain terdaftar.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-[#27332B] dark:bg-[#151C18]/90">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Matches &amp; Results</h3>
                <button wire:click="setSection('matches')" class="text-xs font-bold text-[#B6FF3B] hover:underline">Kelola Match →</button>
            </div>
            <div class="space-y-2.5 text-xs">
                @forelse($matches->take(4) as $m)
                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50 px-3 py-2 dark:border-[#27332B] dark:bg-[#101512]">
                        <div>
                            <p class="font-bold text-slate-900 dark:text-white">{{ $m->team_name }} vs {{ $m->opponent_name }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-[#929B94]">{{ $m->match_date->format('d M Y') }} • Penguasaan {{ $m->possession_pct }}%</p>
                        </div>
                        <span class="rounded-lg bg-[#151C18] px-2.5 py-1 font-extrabold text-[#B6FF3B] border border-[#27332B]">{{ $m->goals_for }} - {{ $m->goals_against }}</span>
                    </div>
                @empty
                    <p class="py-4 text-center text-xs text-slate-400 dark:text-[#929B94]">Belum ada jadwal pertandingan.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-[#27332B] dark:bg-[#151C18]/90">
            <h3 class="mb-3 text-sm font-extrabold text-slate-900 dark:text-white">System Status</h3>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="rounded-xl border border-[#27332B] bg-[#101512] p-3">
                    <p class="text-[10px] font-bold uppercase text-[#929B94]">Database Engine</p>
                    <p class="mt-1 font-extrabold text-[#B6FF3B]">● Connected (OK)</p>
                </div>
                <div class="rounded-xl border border-[#27332B] bg-[#101512] p-3">
                    <p class="text-[10px] font-bold uppercase text-[#929B94]">Livewire Engine</p>
                    <p class="mt-1 font-extrabold text-[#6DCE35]">● Active v4</p>
                </div>
                <div class="rounded-xl border border-[#27332B] bg-[#101512] p-3">
                    <p class="text-[10px] font-bold uppercase text-[#929B94]">AI Analysis Mode</p>
                    <p class="mt-1 font-extrabold text-amber-400">● Demo Simulation</p>
                </div>
                <div class="rounded-xl border border-[#27332B] bg-[#101512] p-3">
                    <p class="text-[10px] font-bold uppercase text-[#929B94]">Maintenance Mode</p>
                    <p class="mt-1 font-extrabold {{ $maintenanceMode ? 'text-rose-400' : 'text-emerald-400' }}">{{ $maintenanceMode ? '● Enabled' : '● Online' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
