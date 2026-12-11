<div class="space-y-5">
    <!-- Top Admin Console Header -->
    <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5 dark:border-[#27332B] dark:bg-[#101512]/90">
        <div>
            <div class="flex items-center gap-2">
                <span class="rounded-md bg-[#B6FF3B]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#B6FF3B]">Admin Console</span>
                <span class="text-[11px] font-semibold text-slate-400 dark:text-[#929B94]">{{ $siteTagline }}</span>
            </div>
            <h1 class="mt-1 text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl dark:text-white">{{ $siteName }} Control Center</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <button wire:click="setSection('overview')" class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $section === 'overview' ? 'bg-[#B6FF3B] text-[#080B0A]' : 'border border-[#27332B] bg-[#151C18] text-[#929B94] hover:text-white' }}">Overview</button>
            <button wire:click="setSection('players')" class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $section === 'players' ? 'bg-[#B6FF3B] text-[#080B0A]' : 'border border-[#27332B] bg-[#151C18] text-[#929B94] hover:text-white' }}">Players</button>
            <button wire:click="setSection('ai-analysis')" class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $section === 'ai-analysis' ? 'bg-[#B6FF3B] text-[#080B0A]' : 'border border-[#27332B] bg-[#151C18] text-[#929B94] hover:text-white' }}">AI Analysis</button>
            <button wire:click="setSection('security')" class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $section === 'security' ? 'bg-[#B6FF3B] text-[#080B0A]' : 'border border-[#27332B] bg-[#151C18] text-[#929B94] hover:text-white' }}">Security</button>
        </div>
    </div>

    <!-- Mobile Section Selector -->
    <div class="lg:hidden">
        <select wire:change="setSection($event.target.value)" class="w-full rounded-xl border border-[#27332B] bg-[#151C18] px-3.5 py-2.5 text-xs font-bold text-white outline-none focus:border-[#B6FF3B]">
            <optgroup label="MAIN MENU">
                <option value="overview" @selected($section === 'overview')>Dashboard Overview</option>
                <option value="players" @selected($section === 'players')>Player Management</option>
                <option value="coaches" @selected($section === 'coaches')>Coach Management</option>
                <option value="teams" @selected($section === 'teams')>Team Management</option>
                <option value="matches" @selected($section === 'matches')>Match Management</option>
            </optgroup>
            <optgroup label="AI &amp; PERFORMANCE">
                <option value="ai-analysis" @selected($section === 'ai-analysis')>AI Player Analysis</option>
                <option value="monitoring" @selected($section === 'monitoring')>Performance Monitoring</option>
                <option value="ranking" @selected($section === 'ranking')>Player Ranking</option>
                <option value="training" @selected($section === 'training')>Training Programs</option>
            </optgroup>
            <optgroup label="SYSTEM MANAGEMENT">
                <option value="notifications" @selected($section === 'notifications')>Notifications</option>
                <option value="feedback" @selected($section === 'feedback')>Feedback &amp; Reports</option>
                <option value="analytics" @selected($section === 'analytics')>Analytics &amp; Reports</option>
                <option value="logs" @selected($section === 'logs')>Activity Logs</option>
                <option value="security" @selected($section === 'security')>Security Center</option>
                <option value="settings" @selected($section === 'settings')>System Settings</option>
            </optgroup>
        </select>
    </div>

    @if(session('status'))
        <div class="rounded-xl border border-[#B6FF3B]/35 bg-[#B6FF3B]/10 px-4 py-3 text-xs font-bold text-[#B6FF3B]">
            {{ session('status') }}
        </div>
    @endif

    @if($section === 'overview')
        @include('livewire.admin.sections.overview')
    @elseif(in_array($section, ['players', 'coaches', 'teams', 'matches', 'training'], true))
        @include('livewire.admin.sections.management')
    @elseif(in_array($section, ['ai-analysis', 'monitoring', 'ranking'], true))
        @include('livewire.admin.sections.ai-performance')
    @else
        @include('livewire.admin.sections.system')
    @endif

    <!-- Player Add/Edit Modal -->
    @if($showPlayerModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
            <div class="w-full max-w-md rounded-2xl border border-[#27332B] bg-[#151C18] p-5 text-xs shadow-2xl">
                <h3 class="text-sm font-extrabold text-white">{{ $editingPlayerId ? 'Edit Player' : 'Add New Player' }}</h3>
                <form wire:submit="savePlayer" class="mt-4 space-y-3">
                    <div>
                        <label class="mb-1 block font-bold text-[#929B94]">Nama Lengkap</label>
                        <input type="text" wire:model="playerName" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white outline-none focus:border-[#B6FF3B]">
                        @error('playerName') <p class="mt-1 text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block font-bold text-[#929B94]">Email</label>
                        <input type="email" wire:model="playerEmail" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white outline-none focus:border-[#B6FF3B]">
                        @error('playerEmail') <p class="mt-1 text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="mb-1 block font-bold text-[#929B94]">Posisi</label>
                            <select wire:model="playerPosition" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white">
                                @foreach(['GK', 'Anchor', 'Pivot', 'Left Flank', 'Right Flank'] as $pos)
                                    <option value="{{ $pos }}">{{ $pos }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block font-bold text-[#929B94]">Tim</label>
                            <select wire:model="playerTeamId" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white">
                                <option value="">-- Pilih Tim --</option>
                                @foreach($teams as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <div><label class="mb-1 block font-bold text-[#929B94]">Umur</label><input type="number" wire:model="playerAge" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-2.5 py-2 text-white"></div>
                        <div><label class="mb-1 block font-bold text-[#929B94]">Tinggi</label><input type="number" wire:model="playerHeight" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-2.5 py-2 text-white"></div>
                        <div><label class="mb-1 block font-bold text-[#929B94]">Berat</label><input type="number" wire:model="playerWeight" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-2.5 py-2 text-white"></div>
                        <div><label class="mb-1 block font-bold text-[#929B94]">No.</label><input type="number" wire:model="playerJersey" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-2.5 py-2 text-white"></div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showPlayerModal', false)" class="rounded-xl border border-[#27332B] px-4 py-2 font-bold text-[#929B94]">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#B6FF3B] px-4 py-2 font-extrabold text-[#080B0A]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Player Detail Modal -->
    @if($viewingPlayer)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
            <div class="w-full max-w-lg rounded-2xl border border-[#27332B] bg-[#151C18] p-5 text-xs shadow-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-extrabold text-white">{{ $viewingPlayer->name }}</h3>
                        <p class="text-[#929B94]">{{ $viewingPlayer->email }} • {{ $viewingPlayer->playerProfile?->position ?? 'Pivot' }}</p>
                    </div>
                    <button wire:click="$set('viewingPlayerId', null)" class="rounded-lg border border-[#27332B] px-2.5 py-1 font-bold text-[#929B94]">Tutup</button>
                </div>
                <div class="mt-4 grid grid-cols-3 gap-2.5">
                    <div class="rounded-xl border border-[#27332B] bg-[#101512] p-3"><p class="text-[10px] text-[#929B94]">Tim</p><p class="mt-1 font-bold text-white">{{ $viewingPlayer->playerProfile?->team?->name ?? ($viewingPlayer->playerProfile?->team_name ?? '-') }}</p></div>
                    <div class="rounded-xl border border-[#27332B] bg-[#101512] p-3"><p class="text-[10px] text-[#929B94]">Fisik</p><p class="mt-1 font-bold text-white">{{ $viewingPlayer->playerProfile?->height_cm ?? '-' }}cm / {{ $viewingPlayer->playerProfile?->weight_kg ?? '-' }}kg</p></div>
                    <div class="rounded-xl border border-[#27332B] bg-[#101512] p-3"><p class="text-[10px] text-[#929B94]">Terdaftar</p><p class="mt-1 font-bold text-[#B6FF3B]">{{ $viewingPlayer->created_at?->format('d M Y') }}</p></div>
                </div>
                <h4 class="mt-4 font-bold uppercase text-[#929B94]">Riwayat Assessment</h4>
                <div class="mt-2 max-h-48 space-y-2 overflow-y-auto">
                    @forelse($viewingPlayer->skillAssessments->sortByDesc('assessed_at') as $sa)
                        <div class="flex items-center justify-between rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2">
                            <span class="text-[#929B94]">{{ $sa->assessed_at?->format('d M Y') }}</span>
                            <span class="font-bold text-white">Pass {{ $sa->passing }} • Shoot {{ $sa->shooting }} • Stamina {{ $sa->stamina }}</span>
                            <span class="rounded bg-[#B6FF3B]/15 px-2 py-0.5 font-extrabold text-[#B6FF3B]">{{ $sa->overall_score }}</span>
                        </div>
                    @empty
                        <p class="py-4 text-center text-[#929B94]">Belum ada riwayat assessment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    <!-- Coach Modal -->
    @if($showCoachModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
            <div class="w-full max-w-md rounded-2xl border border-[#27332B] bg-[#151C18] p-5 text-xs shadow-2xl">
                <h3 class="text-sm font-extrabold text-white">{{ $editingCoachId ? 'Edit Pelatih' : 'Tambah Pelatih' }}</h3>
                <form wire:submit="saveCoach" class="mt-4 space-y-3">
                    <div><label class="mb-1 block font-bold text-[#929B94]">Nama Pelatih</label><input type="text" wire:model="coachName" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white">@error('coachName')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                    <div><label class="mb-1 block font-bold text-[#929B94]">Email</label><input type="email" wire:model="coachEmail" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white">@error('coachEmail')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showCoachModal', false)" class="rounded-xl border border-[#27332B] px-4 py-2 font-bold text-[#929B94]">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#B6FF3B] px-4 py-2 font-extrabold text-[#080B0A]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Team Modal -->
    @if($showTeamModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
            <div class="w-full max-w-md rounded-2xl border border-[#27332B] bg-[#151C18] p-5 text-xs shadow-2xl">
                <h3 class="text-sm font-extrabold text-white">{{ $editingTeamId ? 'Edit Team' : 'Create Team' }}</h3>
                <form wire:submit="saveTeam" class="mt-4 space-y-3">
                    <div><label class="mb-1 block font-bold text-[#929B94]">Nama Tim</label><input type="text" wire:model="teamName" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white">@error('teamName')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div><label class="mb-1 block font-bold text-[#929B94]">Kode</label><input type="text" wire:model="teamShortCode" placeholder="GFC" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white"></div>
                        <div><label class="mb-1 block font-bold text-[#929B94]">Kota</label><input type="text" wire:model="teamCity" placeholder="Jakarta" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white"></div>
                    </div>
                    <div><label class="mb-1 block font-bold text-[#929B94]">Home Court</label><input type="text" wire:model="teamHomeCourt" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white"></div>
                    <div>
                        <label class="mb-1 block font-bold text-[#929B94]">Pelatih</label>
                        <select wire:model="teamCoachId" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white">
                            <option value="">-- Pilih Pelatih --</option>
                            @foreach($coaches as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showTeamModal', false)" class="rounded-xl border border-[#27332B] px-4 py-2 font-bold text-[#929B94]">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#B6FF3B] px-4 py-2 font-extrabold text-[#080B0A]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Match Modal -->
    @if($showMatchModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
            <div class="w-full max-w-md rounded-2xl border border-[#27332B] bg-[#151C18] p-5 text-xs shadow-2xl">
                <h3 class="text-sm font-extrabold text-white">{{ $editingMatchId ? 'Edit Match' : 'Create Match' }}</h3>
                <form wire:submit="saveMatch" class="mt-4 space-y-3">
                    <div class="grid grid-cols-2 gap-2.5">
                        <div><label class="mb-1 block font-bold text-[#929B94]">Tim</label><input type="text" wire:model="matchTeamName" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white"></div>
                        <div><label class="mb-1 block font-bold text-[#929B94]">Lawan</label><input type="text" wire:model="matchOpponentName" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white"></div>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div><label class="mb-1 block font-bold text-[#929B94]">Tanggal</label><input type="date" wire:model="matchDate" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-2.5 py-2 text-white"></div>
                        <div><label class="mb-1 block font-bold text-[#929B94]">Gol Tim</label><input type="number" wire:model="matchGoalsFor" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-2.5 py-2 text-white"></div>
                        <div><label class="mb-1 block font-bold text-[#929B94]">Gol Lawan</label><input type="number" wire:model="matchGoalsAgainst" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-2.5 py-2 text-white"></div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="mb-1 block font-bold text-[#929B94]">Hasil</label>
                            <select wire:model="matchResult" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white">
                                <option value="win">Win</option><option value="draw">Draw</option><option value="loss">Loss</option>
                            </select>
                        </div>
                        <div><label class="mb-1 block font-bold text-[#929B94]">Possession %</label><input type="number" wire:model="matchPossession" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white"></div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showMatchModal', false)" class="rounded-xl border border-[#27332B] px-4 py-2 font-bold text-[#929B94]">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#B6FF3B] px-4 py-2 font-extrabold text-[#080B0A]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Training Modal -->
    @if($showTrainingModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
            <div class="w-full max-w-md rounded-2xl border border-[#27332B] bg-[#151C18] p-5 text-xs shadow-2xl">
                <h3 class="text-sm font-extrabold text-white">{{ $editingTrainingId ? 'Edit Training Program' : 'Create Training Program' }}</h3>
                <form wire:submit="saveTraining" class="mt-4 space-y-3">
                    <div><label class="mb-1 block font-bold text-[#929B94]">Judul Program</label><input type="text" wire:model="trainingTitle" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white">@error('trainingTitle')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="mb-1 block font-bold text-[#929B94]">Kategori</label>
                            <select wire:model="trainingCategory" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-2.5 py-2 text-white">
                                <option value="Tactical">Tactical</option><option value="Technical">Technical</option><option value="Physical">Physical</option><option value="Finishing">Finishing</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block font-bold text-[#929B94]">Level</label>
                            <select wire:model="trainingDifficulty" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-2.5 py-2 text-white">
                                <option value="Beginner">Beginner</option><option value="Intermediate">Intermediate</option><option value="Pro">Pro</option>
                            </select>
                        </div>
                        <div><label class="mb-1 block font-bold text-[#929B94]">Durasi (m)</label><input type="number" wire:model="trainingDuration" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-2.5 py-2 text-white"></div>
                    </div>
                    <div><label class="mb-1 block font-bold text-[#929B94]">Deskripsi</label><textarea wire:model="trainingDescription" rows="2" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-white"></textarea></div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showTrainingModal', false)" class="rounded-xl border border-[#27332B] px-4 py-2 font-bold text-[#929B94]">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#B6FF3B] px-4 py-2 font-extrabold text-[#080B0A]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('livewire:navigated', initAdminCharts);
        document.addEventListener('DOMContentLoaded', initAdminCharts);
        window.addEventListener('futsaliq-chart-ready', initAdminCharts);

        function initAdminCharts() {
            if (typeof window.Chart === 'undefined') {
                window.ensureChart?.().then(initAdminCharts);
                return;
            }

            const opts = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#929B94', font: { size: 10 } }, grid: { display: false } },
                    y: { ticks: { color: '#929B94', font: { size: 10 } }, grid: { color: 'rgba(146,155,148,0.12)' } }
                }
            };

            const ug = document.getElementById('adminUserGrowthChart');
            if (ug) {
                if (ug._chart) ug._chart.destroy();
                ug._chart = new window.Chart(ug, {
                    type: 'line',
                    data: {
                        labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                        datasets: [{ data: [12, 19, 28, 36, 48, {{ max(52, $stats['users'] * 5) }}], borderColor: '#B6FF3B', backgroundColor: 'rgba(182,255,59,0.14)', fill: true, tension: 0.35 }]
                    },
                    options: opts
                });
            }

            const pa = document.getElementById('adminPlayerActivityChart');
            if (pa) {
                if (pa._chart) pa._chart.destroy();
                pa._chart = new window.Chart(pa, {
                    type: 'bar',
                    data: {
                        labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
                        datasets: [{ data: [18, 24, 21, 29, 34, 40], backgroundColor: '#6DCE35', borderRadius: 6 }]
                    },
                    options: opts
                });
            }

            const ai = document.getElementById('adminAiUsageChart');
            if (ai) {
                if (ai._chart) ai._chart.destroy();
                ai._chart = new window.Chart(ai, {
                    type: 'line',
                    data: {
                        labels: ['M1', 'M2', 'M3', 'M4'],
                        datasets: [{ data: [14, 26, 33, {{ max(38, $stats['ai_reports'] * 6) }}], borderColor: '#38bdf8', backgroundColor: 'rgba(56,189,248,0.14)', fill: true, tension: 0.35 }]
                    },
                    options: opts
                });
            }

            const radar = document.getElementById('adminAiRadarChart');
            if (radar) {
                if (radar._chart) radar._chart.destroy();
                const p1 = @json($selectedAiPlayer);
                const p2 = @json($compareAiPlayer);
                const ds = [];
                if (p1) {
                    ds.push({
                        label: p1.name,
                        data: [p1.ball_control, p1.passing, p1.shooting, p1.speed, p1.stamina, Math.round((p1.passing + p1.stamina) / 2)],
                        borderColor: '#B6FF3B',
                        backgroundColor: 'rgba(182,255,59,0.2)',
                        pointBackgroundColor: '#B6FF3B'
                    });
                }
                if (p2 && (!p1 || p2.id !== p1.id)) {
                    ds.push({
                        label: p2.name,
                        data: [p2.ball_control, p2.passing, p2.shooting, p2.speed, p2.stamina, Math.round((p2.passing + p2.stamina) / 2)],
                        borderColor: '#38bdf8',
                        backgroundColor: 'rgba(56,189,248,0.16)',
                        pointBackgroundColor: '#38bdf8'
                    });
                }
                radar._chart = new window.Chart(radar, {
                    type: 'radar',
                    data: {
                        labels: ['Ball Control', 'Passing', 'Shooting', 'Speed', 'Stamina', 'Defending'],
                        datasets: ds
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { labels: { color: '#FFFFFF', font: { size: 11 } } } },
                        scales: {
                            r: {
                                min: 40,
                                max: 100,
                                ticks: { display: false },
                                grid: { color: 'rgba(146,155,148,0.2)' },
                                angleLines: { color: 'rgba(146,155,148,0.2)' },
                                pointLabels: { color: '#929B94', font: { size: 11 } }
                            }
                        }
                    }
                });
            }
        }
    </script>
</div>
