<div class="space-y-6">
    @if(session('status'))
        <div class="rounded-xl border border-sport-500/30 bg-sport-500/10 px-4 py-3 text-xs font-bold text-sport-600 dark:text-sport-400">
            {{ session('status') }}
        </div>
    @endif

    <!-- Schedules -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Jadwal Sesi Latihan</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Agenda latihan tim dan sesi teknik khusus</p>
            </div>
            @if($canManage)
                <button wire:click="$set('showScheduleModal', true)" class="rounded-xl bg-sport-500 px-4 py-2 text-xs font-bold text-navy-950 shadow-lg shadow-sport-500/20 hover:bg-sport-400">
                    + Buat Jadwal
                </button>
            @endif
        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-3">
            @forelse($schedules as $schedule)
                <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-navy-800/70">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="rounded-md bg-sport-500/15 px-2 py-0.5 text-[10px] font-bold text-sport-500">{{ $schedule->target_position }}</span>
                            @if($canManage)
                                <button wire:click="deleteSchedule({{ $schedule->id }})" class="text-[11px] font-semibold text-rose-500 hover:underline">Hapus</button>
                            @endif
                        </div>
                        <h3 class="mt-2 text-sm font-extrabold text-slate-900 dark:text-white">{{ $schedule->title }}</h3>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $schedule->scheduled_at->format('d M Y • H:i') }}</p>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ $schedule->location }}</p>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada jadwal latihan.</p>
            @endforelse
        </div>
    </div>

    <!-- Training Programs -->
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Pustaka Program Latihan</h2>
            <div class="flex flex-wrap gap-2">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari program..." class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md dark:text-white">
                <select wire:model.live="categoryFilter" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md dark:text-white">
                    <option value="">Semua Kategori</option>
                    <option value="Passing">Passing</option>
                    <option value="Shooting">Shooting</option>
                    <option value="Dribbling">Dribbling</option>
                    <option value="Fitness">Fitness</option>
                </select>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            @foreach($programs as $prog)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                    <div class="flex items-center justify-between">
                        <span class="rounded-lg bg-sport-500/15 px-2.5 py-1 text-[11px] font-bold text-sport-500">{{ $prog->category }} • {{ $prog->difficulty }}</span>
                        <span class="text-xs font-bold text-slate-400">{{ $prog->duration_minutes }} Menit</span>
                    </div>
                    <h3 class="mt-3 text-base font-extrabold text-slate-900 dark:text-white">{{ $prog->title }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $prog->description }}</p>
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach($prog->drills ?? [] as $drill)
                            <span class="rounded-md bg-slate-100 px-2 py-1 text-[11px] font-medium text-slate-700 dark:bg-navy-800 dark:text-slate-300">{{ $drill }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @if($showScheduleModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Buat Jadwal Latihan</h3>
                <form wire:submit="createSchedule" class="mt-4 space-y-3.5">
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-500">Judul Sesi</label>
                        <input type="text" wire:model="title" placeholder="Contoh: Drill Transisi 4v4" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                        @error('title') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-500">Waktu Latihan</label>
                        <input type="datetime-local" wire:model="scheduled_at" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-500">Lokasi</label>
                        <input type="text" wire:model="location" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-500">Target Posisi</label>
                        <input type="text" wire:model="target_position" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                    </div>
                    <div class="flex justify-end gap-2 pt-3">
                        <button type="button" wire:click="$set('showScheduleModal', false)" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-600 dark:border-slate-700 dark:text-slate-300">Batal</button>
                        <button type="submit" class="rounded-xl bg-sport-500 px-4 py-2 text-xs font-bold text-navy-950">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
