<div class="space-y-6">
    <!-- Header Banner -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-sport-500/25 bg-gradient-to-r from-navy-900 via-navy-800 to-navy-900 p-6 text-white shadow-xl">
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-sport-500/15 px-3 py-1 text-[11px] font-bold text-sport-400">
                INDOOR FUTSAL 5 VS 5 • {{ $totalCount }} STRATEGI
            </span>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight">Complete Futsal Tactical Playbook</h2>
            <p class="mt-1 text-xs text-slate-300">Pelajari formasi, pola serangan, sistem bertahan, transisi, bola mati, dan taktik lanjutan lengkap dengan simulasi video 2D &amp; AI Advisor.</p>
        </div>
        <a href="{{ route('tactics.video') }}" wire:navigate class="rounded-full border border-sport-500/40 bg-sport-500/10 px-4 py-2 text-xs font-bold text-sport-400 transition hover:bg-sport-500/20">
            Studio Video Cepat &rarr;
        </a>
    </div>

    <!-- Search & Multi-Filter -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama taktik (mis: Paralela)..." class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">

            <select wire:model.live="category" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                <option value="">Semua Kategori (6)</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>

            <select wire:model.live="difficulty" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                <option value="">Semua Level</option>
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Pro">Pro</option>
            </select>

            <select wire:model.live="position" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                <option value="">Semua Posisi</option>
                <option value="Semua Posisi">Semua Posisi</option>
                <option value="Kiper">Kiper</option>
                <option value="Anchor">Anchor</option>
                <option value="Flank">Flank</option>
                <option value="Pivot">Pivot</option>
            </select>

            <input type="text" wire:model.live.debounce.300ms="objective" placeholder="Filter tujuan (mis: 2v1, Press)..." class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">

            <button type="button" wire:click="resetFilters" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-sport-500 hover:text-sport-500 dark:border-slate-700 dark:text-slate-300">
                Reset Filter
            </button>
        </div>
    </div>

    <!-- Playbook Grid -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($plays as $play)
            <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-sport-500/50 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-lg bg-sport-500/15 px-2.5 py-1 text-[10px] font-bold text-sport-500">{{ $play->category }}</span>
                        <span class="rounded-lg px-2 py-0.5 text-[10px] font-bold {{ $play->difficulty === 'Pro' ? 'bg-rose-500/15 text-rose-500' : ($play->difficulty === 'Intermediate' ? 'bg-amber-500/15 text-amber-500' : 'bg-sky-500/15 text-sky-500') }}">
                            {{ $play->difficulty }}
                        </span>
                    </div>
                    <h3 class="mt-3 text-base font-extrabold text-slate-900 dark:text-white">{{ $play->title }}</h3>
                    <p class="mt-1 text-xs font-semibold text-cyan-500">Target: {{ $play->objective }} • {{ $play->target_position }}</p>
                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $play->overview }}</p>
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 dark:border-slate-800">
                    <span class="text-[11px] font-semibold text-slate-400">Video 2D + AI Advisor</span>
                    <a href="{{ route('playbook.show', $play->slug) }}" wire:navigate class="inline-flex items-center gap-1 rounded-xl bg-sport-500 px-3 py-1.5 text-xs font-bold text-navy-950 transition hover:bg-sport-400">
                        Buka Taktik &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500 dark:border-slate-700">
                Tidak ada strategi yang sesuai dengan pencarian/filter Anda.
            </div>
        @endforelse
    </div>
</div>
