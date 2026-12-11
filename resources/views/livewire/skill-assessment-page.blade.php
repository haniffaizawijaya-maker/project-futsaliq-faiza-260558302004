<div class="space-y-6">
    @if(session('status'))
        <div class="rounded-xl border border-sport-500/30 bg-sport-500/10 px-4 py-3 text-xs font-bold text-sport-600 dark:text-sport-400">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <form wire:submit="saveAssessment" class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-2 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-4 dark:border-slate-800">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Formulir Penilaian Kemampuan</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Geser nilai 1–100, sistem AI akan otomatis memperbarui rekomendasi latihan.</p>
                </div>
                <div class="rounded-2xl bg-sport-500/15 px-4 py-2 text-right">
                    <span class="block text-[10px] font-bold uppercase text-sport-500">Overall Score</span>
                    <span class="text-2xl font-extrabold text-sport-500">{{ $this->overall }}<span class="text-xs text-slate-400">/100</span></span>
                </div>
            </div>

            @if($canSelectPlayer)
                <div class="mt-4">
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Pilih Pemain</label>
                    <select wire:model.live="player_id" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                        @foreach($players as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->playerProfile?->position ?? 'Flank' }})</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                @foreach ([
                    ['passing', 'Passing (Akurasi Umpan)'],
                    ['shooting', 'Shooting (Ketepatan Tembakan)'],
                    ['dribbling', 'Dribbling (Kelincahan Bola)'],
                    ['speed', 'Speed (Kecepatan Sprint)'],
                    ['stamina', 'Stamina (Daya Tahan)'],
                    ['ball_control', 'Ball Control (Kontrol Sole)'],
                ] as [$field, $label])
                    <div class="rounded-xl bg-slate-50 p-4 dark:bg-navy-800/70">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <label class="text-slate-700 dark:text-slate-200">{{ $label }}</label>
                            <span class="text-sport-500">{{ $this->$field }}/100</span>
                        </div>
                        <input type="range" min="1" max="100" wire:model.live="{{ $field }}" class="mt-3 w-full accent-sport-500">
                    </div>
                @endforeach
            </div>

            <div class="mt-5">
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Catatan Evaluasi</label>
                <textarea wire:model="notes" rows="2" placeholder="Catatan kondisi fisik atau teknik..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white"></textarea>
            </div>

            <div class="mt-5 flex items-center justify-end gap-3">
                <a href="{{ route('ai.trainer') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-600 dark:border-slate-700 dark:text-slate-300">
                    Lihat Hasil AI
                </a>
                <button type="submit" class="rounded-xl bg-sport-500 px-5 py-2.5 text-xs font-bold text-navy-950 shadow-lg shadow-sport-500/20 transition hover:bg-sport-400">
                    Simpan & Analisis dengan AI
                </button>
            </div>
        </form>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Riwayat Assessment Terakhir</h3>
            <div class="mt-4 space-y-3">
                @forelse($history as $item)
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3.5 text-xs dark:border-slate-800 dark:bg-navy-800/60">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-900 dark:text-white">{{ $item->assessed_at->format('d M Y') }}</span>
                            <span class="rounded-md bg-sport-500/15 px-2 py-0.5 font-extrabold text-sport-500">{{ $item->overall_score }}/100</span>
                        </div>
                        <p class="mt-1.5 text-[11px] text-slate-500 dark:text-slate-400">
                            PAS {{ $item->passing }} • SHT {{ $item->shooting }} • DRB {{ $item->dribbling }} • STA {{ $item->stamina }}
                        </p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada riwayat assessment.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
