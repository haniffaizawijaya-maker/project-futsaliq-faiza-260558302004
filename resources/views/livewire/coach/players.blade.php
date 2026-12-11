<div class="space-y-6">
    @if(session('status'))
        <div class="rounded-xl border border-sport-500/30 bg-sport-500/10 px-4 py-3 text-xs font-bold text-sport-600 dark:text-sport-400">
            {{ session('status') }}
        </div>
    @endif

    @if($team)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-sport-500/20 bg-sport-500/5 px-4 py-3 text-xs">
            <div>
                <span class="font-extrabold text-sport-500">{{ $team->name }}</span>
                <span class="text-slate-500 dark:text-slate-400"> • {{ $team->city }} • {{ $team->home_court }}</span>
            </div>
            <span class="font-bold text-slate-600 dark:text-slate-300">{{ $players->count() }} Anggota Terdaftar</span>
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-1 flex-wrap items-center gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau email pemain..." class="w-full max-w-xs rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md dark:text-white">
            <select wire:model.live="positionFilter" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md dark:text-white">
                <option value="">Semua Posisi</option>
                <option value="Kiper">Kiper</option>
                <option value="Anchor">Anchor</option>
                <option value="Flank">Flank</option>
                <option value="Pivot">Pivot</option>
            </select>
        </div>

        <button wire:click="$set('showModal', true)" class="rounded-xl bg-sport-500 px-4 py-2.5 text-xs font-bold text-navy-950 shadow-lg shadow-sport-500/20 transition hover:bg-sport-400">
            + Tambah Pemain
        </button>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($players as $player)
            @php $avatarUrl = $player->avatarUrl(); @endphp
            <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        @if($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="{{ $player->name }}" class="h-12 w-12 rounded-xl object-contain">
                        @else
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sport-500/15 font-extrabold text-sport-500">
                                #{{ $player->playerProfile?->jersey_number ?? 10 }}
                            </div>
                        @endif
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $player->name }}</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">#{{ $player->playerProfile?->jersey_number ?? 10 }} • {{ $player->playerProfile?->position ?? 'Flank' }}</p>
                        </div>
                    </div>
                    <span class="rounded-lg bg-sport-500/15 px-2.5 py-1 text-xs font-extrabold text-sport-500">
                        {{ $player->latestAssessment?->overall_score ?? '-' }}/100
                    </span>
                </div>

                @if($player->latestAssessment)
                    <div class="mt-4 grid grid-cols-3 gap-2 text-center text-[11px]">
                        <div class="rounded-lg bg-slate-50 p-2 dark:bg-navy-800/70">
                            <span class="block text-slate-400">Passing</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $player->latestAssessment->passing }}</span>
                        </div>
                        <div class="rounded-lg bg-slate-50 p-2 dark:bg-navy-800/70">
                            <span class="block text-slate-400">Shooting</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $player->latestAssessment->shooting }}</span>
                        </div>
                        <div class="rounded-lg bg-slate-50 p-2 dark:bg-navy-800/70">
                            <span class="block text-slate-400">Stamina</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $player->latestAssessment->stamina }}</span>
                        </div>
                    </div>
                @endif

                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 dark:border-slate-800">
                    <a href="{{ route('assessment.index', ['player' => $player->id]) }}" wire:navigate class="text-xs font-bold text-sport-500 hover:underline">Nilai Skill &rarr;</a>
                    <button wire:click="deletePlayer({{ $player->id }})" wire:confirm="Yakin hapus pemain ini?" class="text-xs font-semibold text-rose-500 hover:underline">Hapus</button>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center dark:border-slate-700">
                <p class="text-sm font-bold text-slate-700 dark:text-slate-200">Tim Anda belum memiliki anggota pemain.</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Klik tombol <strong>+ Tambah Pemain</strong> di atas untuk mengisi anggota tim beserta foto kartunya agar muncul di Coach Board.</p>
                <button wire:click="$set('showModal', true)" class="mt-4 rounded-xl bg-sport-500 px-4 py-2 text-xs font-bold text-navy-950 hover:bg-sport-400">
                    + Tambah Pemain Pertama
                </button>
            </div>
        @endforelse
    </div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Tambah Anggota Tim Baru</h3>
                <form wire:submit="createPlayer" class="mt-4 space-y-3.5">
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-500">Nama Lengkap</label>
                        <input type="text" wire:model="name" placeholder="Contoh: Moch. Wildan" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                        @error('name') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-500">Posisi</label>
                            <select wire:model="position" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                                <option value="Kiper">Kiper</option>
                                <option value="Anchor">Anchor</option>
                                <option value="Flank Kanan">Flank Kanan</option>
                                <option value="Flank Kiri">Flank Kiri</option>
                                <option value="Pivot">Pivot</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-500">No. Punggung</label>
                            <input type="number" wire:model="jersey_number" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-500">Foto Pemain (untuk Coach Board)</label>
                        <input type="file" wire:model="photo" accept="image/*" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-600 dark:border-slate-700 dark:bg-navy-800 dark:text-slate-300">
                        <p wire:loading wire:target="photo" class="mt-1 text-xs font-semibold text-sport-500">Mengunggah foto...</p>
                        @error('photo') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-3">
                        <button type="button" wire:click="$set('showModal', false)" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-600 dark:border-slate-700 dark:text-slate-300">Batal</button>
                        <button type="submit" class="rounded-xl bg-sport-500 px-4 py-2 text-xs font-bold text-navy-950">Simpan Pemain</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
