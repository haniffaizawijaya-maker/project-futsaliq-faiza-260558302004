@if($section === 'players')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-6 dark:border-[#27332B] dark:bg-[#151C18]/90">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Player Management</h2>
                <p class="text-xs text-slate-500 dark:text-[#929B94]">Kelola daftar pemain, verifikasi akun, statistik fisik, dan detail performa.</p>
            </div>
            <button wire:click="openPlayerModal()" class="rounded-xl bg-[#B6FF3B] px-4 py-2 text-xs font-extrabold text-[#080B0A] transition hover:bg-[#6DCE35]">+ Add New Player</button>
        </div>

        <div class="mt-4 grid gap-2.5 sm:grid-cols-3">
            <input type="text" wire:model.live.debounce.300ms="playerSearch" placeholder="Cari nama atau email pemain..." class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 outline-none focus:border-[#B6FF3B] dark:border-[#27332B] dark:bg-[#101512] dark:text-white">
            <select wire:model.live="playerPositionFilter" class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 outline-none focus:border-[#B6FF3B] dark:border-[#27332B] dark:bg-[#101512] dark:text-white">
                <option value="">Semua Posisi</option>
                @foreach(['GK', 'Anchor', 'Pivot', 'Left Flank', 'Right Flank', 'Flank Kiri', 'Flank Kanan'] as $pos)
                    <option value="{{ $pos }}">{{ $pos }}</option>
                @endforeach
            </select>
            <select wire:model.live="playerStatusFilter" class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 outline-none focus:border-[#B6FF3B] dark:border-[#27332B] dark:bg-[#101512] dark:text-white">
                <option value="">Semua Status</option>
                <option value="pending">Menunggu Accept</option>
                <option value="active">Verified / Aktif</option>
                <option value="inactive">Nonaktif</option>
            </select>
        </div>

        @if(isset($pendingPlayers) && $pendingPlayers->isNotEmpty())
            <div class="mt-4 rounded-2xl border border-amber-400/40 bg-amber-500/10 p-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-amber-600 dark:text-amber-300">
                            Permintaan Gabung Tim / Akun Menunggu Accept ({{ $pendingPlayers->count() }})
                        </p>
                        <p class="text-[11px] text-slate-600 dark:text-slate-300">
                            Pemain berikut memilih tim dan menunggu persetujuan Admin sebelum aktif di tim.
                        </p>
                    </div>
                </div>
                <div class="mt-3 space-y-2">
                    @foreach($pendingPlayers as $pp)
                        @php $pProf = $pp->playerProfile; @endphp
                        <div class="flex flex-col gap-2 rounded-xl border border-amber-400/25 bg-white/80 px-3.5 py-2.5 text-xs sm:flex-row sm:items-center sm:justify-between dark:bg-[#101512]">
                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">
                                    {{ $pp->name }}
                                    <span class="font-normal text-slate-500 dark:text-[#929B94]">({{ $pp->email }})</span>
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-600 dark:text-slate-300">
                                    Posisi: <span class="font-semibold">{{ $pProf?->position ?? '-' }}</span>
                                    • No. #{{ $pProf?->jersey_number ?? '-' }}
                                    • Tujuan Tim: <span class="font-bold text-amber-600 dark:text-amber-300">{{ $pProf?->pendingTeam?->name ?? ($pProf?->team_name ?? '-') }}</span>
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button wire:click="approvePlayer({{ $pp->id }})" class="rounded-lg bg-[#B6FF3B] px-3 py-1.5 text-[11px] font-extrabold text-[#080B0A] hover:bg-[#6DCE35]">Accept</button>
                                <button wire:click="rejectPlayer({{ $pp->id }})" class="rounded-lg bg-rose-500/15 px-3 py-1.5 text-[11px] font-bold text-rose-400 hover:bg-rose-500/25">Tolak</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-[#929B94] dark:border-[#27332B]">
                        <th class="pb-3 font-bold uppercase">Pemain</th>
                        <th class="pb-3 font-bold uppercase">Posisi</th>
                        <th class="pb-3 font-bold uppercase">Tim</th>
                        <th class="pb-3 font-bold uppercase">Fisik</th>
                        <th class="pb-3 font-bold uppercase">Status</th>
                        <th class="pb-3 text-right font-bold uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-[#27332B]/60">
                    @forelse($players as $p)
                        @php $prof = $p->playerProfile; @endphp
                        <tr>
                            <td class="py-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#B6FF3B]/15 text-[11px] font-extrabold text-[#B6FF3B]">
                                        {{ $p->initials() }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 dark:text-white">{{ $p->name }}</p>
                                        <p class="text-[11px] text-slate-400 dark:text-[#929B94]">{{ $p->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 font-semibold text-slate-700 dark:text-slate-200">{{ $prof?->position ?? 'Pivot' }}</td>
                            <td class="py-3 text-slate-500 dark:text-[#929B94]">
                                {{ $prof?->team?->name ?? ($prof?->team_name ?? '-') }}
                                @if($prof?->isTeamPending() && $prof?->pendingTeam)
                                    <span class="block text-[10px] font-semibold text-amber-500">Menunggu: {{ $prof->pendingTeam->name }}</span>
                                @endif
                            </td>
                            <td class="py-3 text-slate-500 dark:text-[#929B94]">{{ $prof?->age ?? '-' }}th • {{ $prof?->height_cm ?? '-' }}cm / {{ $prof?->weight_kg ?? '-' }}kg</td>
                            <td class="py-3">
                                @if(!$p->is_active || $prof?->isTeamPending())
                                    <span class="rounded-lg bg-amber-500/20 px-2.5 py-1 text-[10px] font-bold text-amber-400">
                                        Menunggu Accept
                                    </span>
                                @else
                                    <button wire:click="toggleActive({{ $p->id }})" class="rounded-lg bg-[#6DCE35]/20 px-2.5 py-1 text-[10px] font-bold text-[#B6FF3B]">
                                        Verified
                                    </button>
                                @endif
                            </td>
                            <td class="py-3 text-right">
                                <div class="inline-flex gap-1.5">
                                    @if(!$p->is_active || $prof?->isTeamPending())
                                        <button wire:click="approvePlayer({{ $p->id }})" class="rounded-lg bg-[#B6FF3B] px-2.5 py-1 text-[11px] font-extrabold text-[#080B0A] hover:bg-[#6DCE35]">Accept</button>
                                    @endif
                                    <button wire:click="viewPlayer({{ $p->id }})" class="rounded-lg border border-[#27332B] bg-[#101512] px-2.5 py-1 text-[11px] font-bold text-slate-200 hover:border-[#B6FF3B]">Detail</button>
                                    <button wire:click="openPlayerModal({{ $p->id }})" class="rounded-lg border border-[#27332B] bg-[#101512] px-2.5 py-1 text-[11px] font-bold text-[#B6FF3B] hover:bg-[#B6FF3B]/10">Edit</button>
                                    <button wire:click="deletePlayer({{ $p->id }})" wire:confirm="Hapus pemain ini?" class="rounded-lg bg-rose-500/15 px-2.5 py-1 text-[11px] font-bold text-rose-400 hover:bg-rose-500/25">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400 dark:text-[#929B94]">Tidak ada pemain yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@elseif($section === 'coaches')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-6 dark:border-[#27332B] dark:bg-[#151C18]/90">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Coach Management</h2>
                <p class="text-xs text-slate-500 dark:text-[#929B94]">Kelola akun pelatih, verifikasi, tim yang dilatih, dan program latihan.</p>
            </div>
            <button wire:click="openCoachModal()" class="rounded-xl bg-[#B6FF3B] px-4 py-2 text-xs font-extrabold text-[#080B0A] transition hover:bg-[#6DCE35]">+ Tambah Pelatih</button>
        </div>

        <input type="text" wire:model.live.debounce.300ms="coachSearch" placeholder="Cari pelatih..." class="mt-4 w-full max-w-sm rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 outline-none focus:border-[#B6FF3B] dark:border-[#27332B] dark:bg-[#101512] dark:text-white">

        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($coaches as $c)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-[#27332B] dark:bg-[#101512]">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $c->name }}</p>
                            <p class="text-[11px] text-slate-400 dark:text-[#929B94]">{{ $c->email }}</p>
                        </div>
                        <button wire:click="toggleActive({{ $c->id }})" class="rounded-lg px-2 py-0.5 text-[10px] font-bold {{ $c->is_active ? 'bg-[#6DCE35]/20 text-[#B6FF3B]' : 'bg-rose-500/20 text-rose-400' }}">
                            {{ $c->is_active ? 'Verified' : 'Pending' }}
                        </button>
                    </div>
                    <div class="mt-3 space-y-1 text-xs text-slate-500 dark:text-[#929B94]">
                        <p>Tim: <span class="font-bold text-slate-800 dark:text-white">{{ $c->managedTeam?->name ?? 'Belum ditugaskan' }}</span></p>
                        <p>Program Latihan: <span class="font-bold text-[#B6FF3B]">{{ $c->trainingPrograms->count() }} program</span></p>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <button wire:click="openCoachModal({{ $c->id }})" class="flex-1 rounded-lg border border-[#27332B] bg-[#151C18] py-1.5 text-xs font-bold text-[#B6FF3B]">Edit</button>
                        <button wire:click="deleteCoach({{ $c->id }})" wire:confirm="Hapus pelatih ini?" class="rounded-lg bg-rose-500/15 px-3 py-1.5 text-xs font-bold text-rose-400">Hapus</button>
                    </div>
                </div>
            @empty
                <p class="col-span-full py-6 text-center text-xs text-[#929B94]">Belum ada pelatih ditemukan.</p>
            @endforelse
        </div>
    </div>

@elseif($section === 'teams')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-6 dark:border-[#27332B] dark:bg-[#151C18]/90">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Team Management</h2>
                <p class="text-xs text-slate-500 dark:text-[#929B94]">Kelola tim futsal 5v5, pelatih kepala, jumlah pemain, dan markas tim.</p>
            </div>
            <button wire:click="openTeamModal()" class="rounded-xl bg-[#B6FF3B] px-4 py-2 text-xs font-extrabold text-[#080B0A] transition hover:bg-[#6DCE35]">+ Create Team</button>
        </div>

        <input type="text" wire:model.live.debounce.300ms="teamSearch" placeholder="Cari nama tim..." class="mt-4 w-full max-w-sm rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 outline-none focus:border-[#B6FF3B] dark:border-[#27332B] dark:bg-[#101512] dark:text-white">

        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($teams as $t)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-[#27332B] dark:bg-[#101512]">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#B6FF3B] text-xs font-black text-[#080B0A]">{{ $t->short_code ?: 'FQ' }}</span>
                            <div>
                                <p class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $t->name }}</p>
                                <p class="text-[11px] text-slate-400 dark:text-[#929B94]">{{ $t->city ?? 'Indonesia' }}</p>
                            </div>
                        </div>
                        <span class="rounded-lg bg-[#B6FF3B]/15 px-2 py-0.5 text-[10px] font-bold text-[#B6FF3B]">{{ $t->playerProfiles->count() }} Pemain</span>
                    </div>
                    <div class="mt-3 space-y-1 text-xs text-slate-500 dark:text-[#929B94]">
                        <p>Pelatih: <span class="font-bold text-slate-800 dark:text-white">{{ $t->coach?->name ?? '-' }}</span></p>
                        <p>Home Court: <span class="text-slate-700 dark:text-slate-300">{{ $t->home_court ?? '-' }}</span></p>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <button wire:click="openTeamModal({{ $t->id }})" class="flex-1 rounded-lg border border-[#27332B] bg-[#151C18] py-1.5 text-xs font-bold text-[#B6FF3B]">Edit Tim</button>
                        <button wire:click="deleteTeam({{ $t->id }})" wire:confirm="Hapus tim ini?" class="rounded-lg bg-rose-500/15 px-3 py-1.5 text-xs font-bold text-rose-400">Hapus</button>
                    </div>
                </div>
            @empty
                <p class="col-span-full py-6 text-center text-xs text-[#929B94]">Belum ada tim terdaftar.</p>
            @endforelse
        </div>
    </div>

@elseif($section === 'matches')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-6 dark:border-[#27332B] dark:bg-[#151C18]/90">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Match Management</h2>
                <p class="text-xs text-slate-500 dark:text-[#929B94]">Jadwal pertandingan, hasil skor, penguasaan bola, dan statistik akurasi.</p>
            </div>
            <button wire:click="openMatchModal()" class="rounded-xl bg-[#B6FF3B] px-4 py-2 text-xs font-extrabold text-[#080B0A] transition hover:bg-[#6DCE35]">+ Create Match</button>
        </div>

        <input type="text" wire:model.live.debounce.300ms="matchSearch" placeholder="Cari tim atau lawan..." class="mt-4 w-full max-w-sm rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 outline-none focus:border-[#B6FF3B] dark:border-[#27332B] dark:bg-[#101512] dark:text-white">

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-[#929B94] dark:border-[#27332B]">
                        <th class="pb-3 font-bold uppercase">Tanggal</th>
                        <th class="pb-3 font-bold uppercase">Pertandingan</th>
                        <th class="pb-3 font-bold uppercase">Skor</th>
                        <th class="pb-3 font-bold uppercase">Statistik</th>
                        <th class="pb-3 text-right font-bold uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-[#27332B]/60">
                    @forelse($matches as $m)
                        <tr>
                            <td class="py-3 font-semibold text-slate-500 dark:text-[#929B94]">{{ $m->match_date->format('d M Y') }}</td>
                            <td class="py-3 font-bold text-slate-900 dark:text-white">{{ $m->team_name }} vs {{ $m->opponent_name }}</td>
                            <td class="py-3">
                                <span class="rounded-lg px-2.5 py-1 font-extrabold {{ $m->result === 'win' ? 'bg-[#6DCE35]/20 text-[#B6FF3B]' : ($m->result === 'draw' ? 'bg-amber-500/20 text-amber-400' : 'bg-rose-500/20 text-rose-400') }}">
                                    {{ $m->goals_for }} - {{ $m->goals_against }} ({{ strtoupper($m->result) }})
                                </span>
                            </td>
                            <td class="py-3 text-slate-500 dark:text-[#929B94]">Poss {{ $m->possession_pct }}% • Shots {{ $m->shots_on_target }} • Pass {{ $m->pass_accuracy_pct }}%</td>
                            <td class="py-3 text-right">
                                <button wire:click="openMatchModal({{ $m->id }})" class="rounded-lg border border-[#27332B] bg-[#101512] px-2.5 py-1 text-[11px] font-bold text-[#B6FF3B]">Edit</button>
                                <button wire:click="deleteMatch({{ $m->id }})" wire:confirm="Hapus pertandingan?" class="ml-1 rounded-lg bg-rose-500/15 px-2.5 py-1 text-[11px] font-bold text-rose-400">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-xs text-[#929B94]">Belum ada data pertandingan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@elseif($section === 'training')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-6 dark:border-[#27332B] dark:bg-[#151C18]/90">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Training Programs</h2>
                <p class="text-xs text-slate-500 dark:text-[#929B94]">Kelola kurikulum latihan teknik, taktik, fisik, dan intensitas futsal 5v5.</p>
            </div>
            <button wire:click="openTrainingModal()" class="rounded-xl bg-[#B6FF3B] px-4 py-2 text-xs font-extrabold text-[#080B0A] transition hover:bg-[#6DCE35]">+ Create Program</button>
        </div>

        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($trainings as $tr)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-[#27332B] dark:bg-[#101512]">
                    <div class="flex items-center justify-between">
                        <span class="rounded-md bg-[#B6FF3B]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase text-[#B6FF3B]">{{ $tr->category }}</span>
                        <span class="text-[11px] font-bold text-[#929B94]">{{ $tr->duration_minutes }} menit</span>
                    </div>
                    <h3 class="mt-2 text-sm font-extrabold text-slate-900 dark:text-white">{{ $tr->title }}</h3>
                    <p class="mt-1 line-clamp-2 text-xs text-slate-500 dark:text-[#929B94]">{{ $tr->description }}</p>
                    <div class="mt-3 flex items-center justify-between text-[11px] text-[#929B94]">
                        <span>Level: <strong class="text-white">{{ $tr->difficulty }}</strong></span>
                        <span>Coach: {{ $tr->coach?->name ?? 'Admin' }}</span>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <button wire:click="openTrainingModal({{ $tr->id }})" class="flex-1 rounded-lg border border-[#27332B] bg-[#151C18] py-1.5 text-xs font-bold text-[#B6FF3B]">Edit</button>
                        <button wire:click="deleteTraining({{ $tr->id }})" wire:confirm="Hapus program latihan?" class="rounded-lg bg-rose-500/15 px-3 py-1.5 text-xs font-bold text-rose-400">Hapus</button>
                    </div>
                </div>
            @empty
                <p class="col-span-full py-6 text-center text-xs text-[#929B94]">Belum ada program latihan.</p>
            @endforelse
        </div>
    </div>
@endif
