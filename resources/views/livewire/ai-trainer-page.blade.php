<div class="space-y-6">
    @if(session('status'))
        <div class="rounded-xl border border-sport-500/30 bg-sport-500/10 px-4 py-3 text-xs font-bold text-sport-600 dark:text-sport-400">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-12">
        <!-- Left 7 Columns: Training Reports & Phases Overview (Image 3 Left) -->
        <div class="space-y-6 xl:col-span-7">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800/90 dark:bg-navy-900/55 dark:backdrop-blur-md">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4 dark:border-slate-800">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Training Reports &amp; Statistics</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Ringkasan siklus latihan &amp; distribusi fase</p>
                    </div>
                    <button wire:click="regenerateAnalysis" class="rounded-xl bg-sport-500/15 px-3 py-1.5 text-xs font-bold text-sport-500 transition hover:bg-sport-500/25">
                        Refresh Analisis AI
                    </button>
                </div>

                <!-- 3 Info Header Blocks -->
                <div class="mt-4 grid gap-3 sm:grid-cols-3 text-xs">
                    <div class="rounded-2xl bg-slate-50 p-3.5 dark:bg-navy-800/70">
                        <span class="block text-[10px] font-bold uppercase text-slate-400">Current Cycle</span>
                        <span class="mt-1 block font-extrabold text-slate-900 dark:text-white">Tactical Refinement (64%)</span>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-3.5 dark:bg-navy-800/70">
                        <span class="block text-[10px] font-bold uppercase text-slate-400">Next Training</span>
                        <span class="mt-1 block truncate font-extrabold text-sport-500">{{ $nextSchedule?->scheduled_at->format('d M, H:i') ?? 'Belum Dijadwalkan' }}</span>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-3.5 dark:bg-navy-800/70">
                        <span class="block text-[10px] font-bold uppercase text-slate-400">Last Match</span>
                        <span class="mt-1 block truncate font-extrabold text-slate-900 dark:text-white">vs {{ $lastMatch?->opponent_name ?? 'Garuda FC' }}</span>
                    </div>
                </div>

                <!-- 3 KPI Numbers -->
                <div class="mt-5 grid grid-cols-3 gap-4 border-y border-slate-200 py-4 dark:border-slate-800">
                    <div>
                        <span class="text-xs text-slate-400">Trainings</span>
                        <p class="mt-1 text-2xl font-extrabold text-slate-900 dark:text-white">{{ $totalSessions }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400">Total Duration</span>
                        <p class="mt-1 text-2xl font-extrabold text-slate-900 dark:text-white">{{ number_format($totalMinutes) }} <span class="text-xs font-semibold text-slate-400">min</span></p>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400">Average Duration</span>
                        <p class="mt-1 text-2xl font-extrabold text-sport-500">{{ $avgDuration }} <span class="text-xs font-semibold text-slate-400">min</span></p>
                    </div>
                </div>

                <!-- Phases Overview Table + Donut -->
                <div class="mt-5 grid items-center gap-6 sm:grid-cols-2">
                    <div>
                        <h3 class="mb-3 text-xs font-extrabold uppercase tracking-wider text-slate-400">Phases Overview</h3>
                        <div class="space-y-2 text-xs">
                            @foreach($phases as $phase)
                                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2 dark:bg-navy-800/60">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-sm" style="background-color: {{ $phase['color'] }}"></span>
                                        <span class="font-bold text-slate-700 dark:text-slate-200">{{ $phase['label'] }}</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-slate-400">{{ $phase['minutes'] }}m</span>
                                        <span class="font-extrabold text-slate-900 dark:text-white">{{ $phase['pct'] }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mx-auto h-48 w-48" wire:ignore>
                        <canvas id="aiPhasesDonut"></canvas>
                    </div>
                </div>
            </div>

            <!-- AI Recommended Drills -->
            @if($recommendation)
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800/90 dark:bg-navy-900/55 dark:backdrop-blur-md">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Rekomendasi Drill Personal AI</h3>
                        <span class="rounded-full bg-amber-500/15 px-2.5 py-1 text-[11px] font-bold text-amber-500">Fokus: {{ $recommendation->weakness_skill }}</span>
                    </div>
                    <div class="mt-4 grid gap-3 sm:grid-cols-3">
                        @foreach($recommendation->recommended_drills ?? [] as $drill)
                            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-3.5 text-xs dark:border-slate-800 dark:bg-navy-800/70">
                                <span class="inline-block rounded-md bg-sport-500/15 px-2 py-0.5 text-[10px] font-bold text-sport-500">{{ $drill['duration'] }}</span>
                                <h4 class="mt-2 font-extrabold text-slate-900 dark:text-white">{{ $drill['name'] }}</h4>
                                <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">{{ $drill['focus'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right 5 Columns: FUTSALIQ AI Assistant Panel (Image 3 Right) -->
        <div class="flex h-[42rem] flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl xl:col-span-5 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <!-- Glowing AI Header -->
            <div class="relative border-b border-slate-200 bg-gradient-to-b from-indigo-500/15 via-cyan-500/10 to-transparent px-6 py-5 text-center dark:border-slate-800">
                <div class="mx-auto inline-flex items-center gap-1.5 rounded-full bg-sport-500/15 px-3 py-1 text-[11px] font-bold text-sport-500">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    FUTSALIQ AI Coach
                </div>
                <h2 class="mt-2 text-lg font-extrabold text-slate-900 dark:text-white">Welcome to FUTSALIQ AI</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Ketik pertanyaan atau pilih salah satu prompt di bawah</p>
            </div>

            <!-- Messages / Prompt Cards -->
            <div class="flex-1 space-y-3 overflow-y-auto p-5">
                @if($messages->count() <= 1)
                    <div class="space-y-2">
                        @foreach ([
                            'Analisis kelemahan saya',
                            'Menu latihan stamina futsal',
                            'Tips akurasi shooting',
                            'Perbedaan formasi 3-1 dan 4-0',
                        ] as $prompt)
                            <button type="button" wire:click="sendMessage('{{ $prompt }}')" class="flex w-full items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-left text-xs font-bold text-slate-700 transition hover:border-sport-500 hover:bg-sport-500/5 dark:border-slate-800 dark:bg-navy-800/70 dark:text-slate-200">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-sport-500/15 text-sport-500">✦</span>
                                <span>{{ $prompt }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif

                @foreach($messages as $msg)
                    <div class="flex {{ $msg->role === 'user' ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[88%] whitespace-pre-line rounded-2xl px-4 py-3 text-xs leading-relaxed {{ $msg->role === 'user' ? 'bg-sport-500 font-bold text-navy-950' : 'border border-slate-200 bg-slate-50 text-slate-800 dark:border-slate-800 dark:bg-navy-800 dark:text-slate-100' }}">
                            {{ $msg->message }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Bottom Input -->
            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                <form wire:submit="sendMessage" class="flex items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 px-3 py-1.5 dark:border-slate-700 dark:bg-navy-800">
                    <input type="text" wire:model="messageInput" placeholder="Ask me anything about futsal..." class="flex-1 bg-transparent px-2 py-2 text-xs text-slate-900 outline-none dark:text-white">
                    <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-xl bg-sport-500 text-navy-950 transition hover:bg-sport-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', initAiPhasesChart);
        document.addEventListener('DOMContentLoaded', initAiPhasesChart);
        window.addEventListener('futsaliq-chart-ready', initAiPhasesChart);

        function initAiPhasesChart() {
            const el = document.getElementById('aiPhasesDonut');
            if (!el) return;
            if (typeof window.Chart === 'undefined') {
                window.ensureChart?.().then(initAiPhasesChart);
                return;
            }
            if (el._chart) el._chart.destroy();

            el._chart = new window.Chart(el, {
                type: 'doughnut',
                data: {
                    labels: @json(collect($phases)->pluck('label')),
                    datasets: [{
                        data: @json(collect($phases)->pluck('pct')),
                        backgroundColor: @json(collect($phases)->pluck('color')),
                        borderWidth: 0,
                        cutout: '66%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }
    </script>
</div>
