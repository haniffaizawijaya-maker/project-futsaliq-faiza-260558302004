@if($section === 'ai-analysis')
    <div class="space-y-5">
        <div class="grid gap-3.5 sm:grid-cols-3">
            <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-4">
                <p class="text-[11px] font-bold uppercase text-[#929B94]">Total AI Analyses</p>
                <p class="mt-1.5 text-2xl font-extrabold text-[#B6FF3B]">{{ $stats['ai_reports'] }}</p>
                <p class="mt-0.5 text-[11px] text-[#929B94]">Mode Simulasi / Demo</p>
            </div>
            <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-4">
                <p class="text-[11px] font-bold uppercase text-[#929B94]">Average Player Score</p>
                <p class="mt-1.5 text-2xl font-extrabold text-white">{{ $stats['avg_score'] }}<span class="text-sm text-[#929B94]">/100</span></p>
                <p class="mt-0.5 text-[11px] text-[#6DCE35]">Rata-rata seluruh pemain</p>
            </div>
            <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-4">
                <p class="text-[11px] font-bold uppercase text-[#929B94]">Top Performing Player</p>
                <p class="mt-1.5 truncate text-lg font-extrabold text-[#B6FF3B]">{{ $rankedPlayers->first()['name'] ?? '-' }}</p>
                <p class="mt-0.5 text-[11px] text-[#929B94]">Overall: {{ $rankedPlayers->first()['overall'] ?? 0 }}/100</p>
            </div>
        </div>

        <div class="grid gap-5 lg:grid-cols-12">
            <!-- Radar Chart + Player Compare -->
            <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5 lg:col-span-7">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-extrabold text-white">AI Player Radar Comparison (Demo)</h3>
                        <p class="text-[11px] text-[#929B94]">Perbandingan 6 atribut utama: Ball Control, Passing, Shooting, Speed, Stamina, Defending.</p>
                    </div>
                    <button wire:click="generateDemoAiAnalysis" class="rounded-xl bg-[#B6FF3B] px-3.5 py-2 text-xs font-extrabold text-[#080B0A] hover:bg-[#6DCE35]">
                        + Generate Demo Analysis
                    </button>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase text-[#929B94]">Pemain Utama</label>
                        <select wire:model.live="selectedAiPlayerId" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-xs text-white outline-none focus:border-[#B6FF3B]">
                            @foreach($rankedPlayers as $rp)
                                <option value="{{ $rp['id'] }}">{{ $rp['name'] }} ({{ $rp['overall'] }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase text-[#929B94]">Pembanding</label>
                        <select wire:model.live="compareAiPlayerId" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2 text-xs text-white outline-none focus:border-[#B6FF3B]">
                            <option value="">-- Tanpa Pembanding --</option>
                            @foreach($rankedPlayers as $rp)
                                <option value="{{ $rp['id'] }}">{{ $rp['name'] }} ({{ $rp['overall'] }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-4 h-72" wire:ignore>
                    <canvas id="adminAiRadarChart"></canvas>
                </div>
            </div>

            <!-- Analysis History -->
            <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5 lg:col-span-5">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-white">Analysis History</h3>
                    <a href="{{ route('report.export') }}" class="rounded-lg border border-[#27332B] bg-[#101512] px-2.5 py-1 text-[11px] font-bold text-[#B6FF3B] hover:border-[#B6FF3B]">Download CSV</a>
                </div>
                <div class="max-h-96 space-y-2.5 overflow-y-auto pr-1 text-xs">
                    @forelse($aiReports as $rep)
                        <div class="rounded-xl border border-[#27332B] bg-[#101512] p-3">
                            <div class="flex items-center justify-between">
                                <p class="font-bold text-white">{{ $rep->player?->name ?? 'Pemain' }}</p>
                                <span class="text-[10px] text-[#929B94]">{{ $rep->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="mt-1 text-[11px] font-semibold text-[#B6FF3B]">{{ $rep->weakness_skill ?? $rep->strength_skill ?? 'Fokus Latihan' }}</p>
                            <p class="mt-1 text-[11px] text-[#929B94]">{{ $rep->summary }}</p>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-[#929B94]">Belum ada riwayat analisis. Klik "Generate Demo Analysis" untuk membuat simulasi laporan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

@elseif($section === 'monitoring')
    <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5">
        <h2 class="text-base font-extrabold text-white">Performance Monitoring</h2>
        <p class="text-xs text-[#929B94]">Pemantauan metrik passing, shooting, dribbling, stamina, dan kontrol bola seluruh pemain.</p>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#27332B] text-[#929B94]">
                        <th class="pb-3 font-bold uppercase">Pemain</th>
                        <th class="pb-3 font-bold uppercase">Pass</th>
                        <th class="pb-3 font-bold uppercase">Shoot</th>
                        <th class="pb-3 font-bold uppercase">Dribble</th>
                        <th class="pb-3 font-bold uppercase">Speed</th>
                        <th class="pb-3 font-bold uppercase">Stamina</th>
                        <th class="pb-3 font-bold uppercase">Control</th>
                        <th class="pb-3 font-bold uppercase">Overall</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#27332B]/60">
                    @foreach($rankedPlayers as $rp)
                        <tr>
                            <td class="py-3 font-bold text-white">{{ $rp['name'] }} <span class="text-[11px] font-normal text-[#929B94]">({{ $rp['position'] }})</span></td>
                            <td class="py-3 text-slate-300">{{ $rp['passing'] }}</td>
                            <td class="py-3 text-slate-300">{{ $rp['shooting'] }}</td>
                            <td class="py-3 text-slate-300">{{ $rp['dribbling'] }}</td>
                            <td class="py-3 text-slate-300">{{ $rp['speed'] }}</td>
                            <td class="py-3 text-slate-300">{{ $rp['stamina'] }}</td>
                            <td class="py-3 text-slate-300">{{ $rp['ball_control'] }}</td>
                            <td class="py-3"><span class="rounded-lg bg-[#B6FF3B]/15 px-2.5 py-1 font-extrabold text-[#B6FF3B]">{{ $rp['overall'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@elseif($section === 'ranking')
    <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-extrabold text-white">Player Ranking</h2>
                <p class="text-xs text-[#929B94]">Peringkat performa pemain FUTSALIQ berdasarkan penilaian skill terbaru.</p>
            </div>
            <select wire:model.live="rankingPositionFilter" class="rounded-xl border border-[#27332B] bg-[#101512] px-3.5 py-2 text-xs text-white outline-none focus:border-[#B6FF3B]">
                <option value="">Semua Posisi</option>
                @foreach(['GK', 'Anchor', 'Pivot', 'Left Flank', 'Right Flank', 'Flank Kiri', 'Flank Kanan'] as $pos)
                    <option value="{{ $pos }}">{{ $pos }}</option>
                @endforeach
            </select>
        </div>

        <div class="mt-4 space-y-2.5">
            @forelse($rankedPlayers as $index => $rp)
                <div class="flex items-center justify-between rounded-xl border border-[#27332B] bg-[#101512] px-4 py-3 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg font-extrabold {{ $index < 3 ? 'bg-[#B6FF3B] text-[#080B0A]' : 'bg-[#151C18] text-[#929B94]' }}">#{{ $index + 1 }}</span>
                        <div>
                            <p class="font-extrabold text-white">{{ $rp['name'] }}</p>
                            <p class="text-[11px] text-[#929B94]">{{ $rp['position'] }} • {{ $rp['team'] }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-base font-extrabold text-[#B6FF3B]">{{ $rp['overall'] }}</p>
                        <p class="text-[10px] text-[#929B94]">Overall</p>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-xs text-[#929B94]">Belum ada data peringkat.</p>
            @endforelse
        </div>
    </div>
@endif
