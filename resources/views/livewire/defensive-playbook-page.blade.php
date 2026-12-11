<div class="space-y-6">
    @if(session('status'))
        <div class="rounded-xl border border-sport-500/30 bg-sport-500/10 px-4 py-3 text-xs font-bold text-sport-600 dark:text-sport-400">
            {{ session('status') }}
        </div>
    @endif

    <!-- Header Banner -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-sky-500/25 bg-gradient-to-r from-navy-900 via-navy-800 to-navy-900 p-6 text-white shadow-xl">
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-500/20 px-3 py-1 text-[11px] font-bold text-sky-400">
                DEFENSIVE TACTICAL PLAYBOOK • INDOOR FUTSAL 5V5
            </span>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight">Sistem, Formasi &amp; Pergerakan Pertahanan</h2>
            <p class="mt-1 text-xs text-slate-300">Simulasi video 2D pertahanan (Biru: Tim Kita + GK, Merah: Lawan, Zona Transparan) lengkap dengan AI Defensive Advisor.</p>
        </div>

        <div class="flex flex-wrap gap-1.5 text-xs font-bold">
            @foreach (['All' => 'Semua', 'Defensive Systems' => 'Systems', 'Defensive Formations' => 'Formations', 'Defensive Movement Library' => 'Movements'] as $key => $label)
                <button type="button" wire:click="$set('categoryTab', '{{ $key }}')"
                    class="rounded-full px-3.5 py-1.5 transition {{ $categoryTab === $key ? 'bg-sport-500 text-navy-950' : 'border border-white/15 text-slate-300 hover:border-sport-400' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-12">
        <!-- Left 4 Cols: Defense Library List -->
        <div class="space-y-4 xl:col-span-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari taktik defense (mis: Low Block, Covering)..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">

                <div class="mt-3 max-h-[34rem] space-y-2 overflow-y-auto pr-1">
                    @foreach($plays as $item)
                        @php $isActive = $activePlay && $activePlay->id === $item->id; @endphp
                        <button type="button" wire:click="selectPlay('{{ $item->slug }}')"
                            class="flex w-full items-center justify-between rounded-xl border px-3.5 py-2.5 text-left transition {{ $isActive ? 'border-sport-500 bg-sport-500/15 text-sport-500' : 'border-slate-100 bg-slate-50 text-slate-700 hover:border-sport-500/40 dark:border-slate-800 dark:bg-navy-800/70 dark:text-slate-200' }}">
                            <div class="min-w-0 pr-2">
                                <p class="truncate text-xs font-extrabold">{{ $item->title }}</p>
                                <p class="truncate text-[10px] opacity-75">{{ $item->category }}</p>
                            </div>
                            <span class="shrink-0 rounded-md px-2 py-0.5 text-[10px] font-bold {{ $item->difficulty === 'Pro' ? 'bg-rose-500/15 text-rose-500' : ($item->difficulty === 'Intermediate' ? 'bg-amber-500/15 text-amber-500' : 'bg-sky-500/15 text-sky-500') }}">
                                {{ $item->difficulty }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right 8 Cols: Interactive Defensive Board & Video Simulation -->
        <div class="space-y-6 xl:col-span-8">
            @if($activePlay)
                <div wire:key="def-board-{{ $activePlay->slug }}"
                    x-data="defenseVideoBoard(@js($activePlay->frames), @js($activePlay->arrows), @js($activePlay->zones ?? []), @js($activePlay->title))"
                    x-init="init()"
                    class="rounded-3xl border border-slate-200 bg-white p-5 shadow-xl sm:p-6 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">{{ $activePlay->title }}</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $activePlay->overview }}</p>
                        </div>
                        <button type="button" @click="recordAndDownload()" :disabled="recording"
                            class="rounded-full bg-sport-500 px-3.5 py-1.5 text-xs font-bold text-navy-950 transition hover:bg-sport-400 disabled:opacity-60">
                            <span x-text="recording ? 'Merekam Video...' : 'Download Video (.webm)'"></span>
                        </button>
                    </div>

                    <!-- Legend -->
                    <div class="mb-3 flex flex-wrap items-center gap-4 text-[11px] font-bold">
                        <span class="flex items-center gap-1.5 text-sky-400"><span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span> Bertahan (FUTSALIQ + GK)</span>
                        <span class="flex items-center gap-1.5 text-rose-400"><span class="h-2.5 w-2.5 rounded-full bg-red-500"></span> Lawan Menyerang</span>
                        <span class="flex items-center gap-1.5 text-cyan-400">&rarr; Passing Lawan</span>
                        <span class="flex items-center gap-1.5 text-amber-400">&#8674; Pergerakan</span>
                        <span class="flex items-center gap-1.5 text-emerald-400"><span class="h-2.5 w-2.5 rounded-sm bg-emerald-500/40 border border-emerald-400"></span> Zona Pertahanan</span>
                    </div>

                    <div class="relative overflow-hidden rounded-2xl border border-emerald-500/35 bg-[#06150e] shadow-inner" wire:ignore>
                        <canvas x-ref="canvas" width="900" height="460" class="block h-auto w-full"></canvas>
                    </div>

                    <!-- Controls + 5-Step Simulation -->
                    <div class="mt-4 space-y-3 rounded-2xl bg-slate-50 p-4 dark:bg-navy-800/70">
                        <div class="flex items-center gap-3">
                            <span class="w-10 text-right font-mono text-[11px] font-bold text-slate-500 dark:text-slate-300" x-text="`${(progress * 6).toFixed(1)}s`"></span>
                            <input type="range" min="0" max="1" step="0.005" x-model.number="progress" @input="playing = false; drawFrame()" class="w-full accent-sport-500">
                            <span class="w-10 font-mono text-[11px] font-bold text-slate-400">6.0s</span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <button type="button" @click="playing = !playing" class="rounded-xl bg-sport-500 px-3.5 py-2 text-xs font-bold text-navy-950">
                                    <span x-text="playing ? '⏸ Pause' : '▶ Play'"></span>
                                </button>
                                <button type="button" @click="progress = 0; playing = false; drawFrame()" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 dark:border-slate-700 dark:bg-navy-900/55 dark:backdrop-blur-md dark:text-slate-200">
                                    Reset
                                </button>
                                @foreach ([0.0, 0.25, 0.50, 0.75, 1.0] as $idx => $tVal)
                                    <button type="button" @click="jumpStep({{ $tVal }})" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-[11px] font-bold text-slate-600 hover:border-sport-500 dark:border-slate-700 dark:text-slate-300">
                                        Step {{ $idx + 1 }}
                                    </button>
                                @endforeach
                            </div>

                            <div class="flex items-center gap-1 text-xs font-bold">
                                <template x-for="spd in [0.5, 1, 1.5]" :key="spd">
                                    <button type="button" @click="speed = spd" :class="speed === spd ? 'bg-sport-500 text-navy-950' : 'border border-slate-200 text-slate-500 dark:border-slate-700'" class="rounded-lg px-2 py-1" x-text="`${spd}x`"></button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- 5-Stage Tactical Sequence -->
                    <div class="mt-4 grid gap-2 sm:grid-cols-5 text-[11px]">
                        @foreach($activePlay->steps as $idx => $step)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-2.5 dark:border-slate-800 dark:bg-navy-800/60">
                                <span class="block font-extrabold text-sport-500">Tahap {{ $idx + 1 }}</span>
                                <span class="mt-0.5 block text-slate-600 dark:text-slate-300">{{ $step }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tactical Explanation + AI Defensive Advisor + Training Planner -->
                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5 text-xs dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                        <h4 class="text-sm font-extrabold text-slate-900 dark:text-white">Penjelasan Taktik Lengkap</h4>
                        <p><strong class="text-sport-500">Defensive Objective:</strong> {{ $activePlay->objective }}</p>
                        <p><strong class="text-cyan-500">Starting &amp; Movement:</strong> {{ implode(' ', $activePlay->coaching_instructions) }}</p>
                        <p><strong class="text-amber-500">Best Situations:</strong> {{ $activePlay->when_to_use }}</p>
                        <div class="grid gap-2 pt-1 sm:grid-cols-2">
                            <div class="rounded-xl bg-sport-500/10 p-3">
                                <span class="font-bold text-sport-500">Advantages</span>
                                <ul class="mt-1 list-disc pl-4 text-slate-600 dark:text-slate-300">
                                    @foreach($activePlay->advantages as $a) <li>{{ $a }}</li> @endforeach
                                </ul>
                            </div>
                            <div class="rounded-xl bg-rose-500/10 p-3">
                                <span class="font-bold text-rose-500">Common Mistakes</span>
                                <ul class="mt-1 list-disc pl-4 text-slate-600 dark:text-slate-300">
                                    @foreach($activePlay->common_mistakes as $m) <li>{{ $m }}</li> @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <!-- AI Defensive Advisor -->
                        <div class="rounded-2xl border border-sky-500/30 bg-gradient-to-br from-navy-900 to-navy-800 p-5 text-white shadow-xl">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-500/20 px-3 py-1 text-[10px] font-bold text-sky-400">
                                ✦ AI DEFENSIVE ADVISOR (DATA DB AKTUAL)
                            </span>
                            <p class="mt-3 text-xs leading-relaxed text-slate-200">{{ $aiAdvice['recommendation'] }}</p>
                            <p class="mt-2 text-xs font-bold text-sport-400">Rekomendasi Latihan: {{ $aiAdvice['drill'] }}</p>
                        </div>

                        <!-- Training Integration -->
                        @if($canManageTraining)
                            <form wire:submit="scheduleDefenseTraining" class="rounded-2xl border border-slate-200 bg-white p-5 space-y-3 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                                <h4 class="text-sm font-extrabold text-slate-900 dark:text-white">Jadwalkan Latihan Defense</h4>
                                <input type="text" wire:model="scheduleTitle" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="datetime-local" wire:model="scheduledAt" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                                    <input type="text" wire:model="location" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                                </div>
                                <button type="submit" class="w-full rounded-xl bg-sport-500 py-2 text-xs font-bold text-navy-950 hover:bg-sport-400">
                                    + Simpan ke Jadwal Latihan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function defenseVideoBoard(frames, arrows, zones, title) {
            return {
                frames: frames || [],
                arrows: arrows || [],
                zones: zones || [],
                title: title || 'Defense',
                playing: true,
                recording: false,
                progress: 0,
                speed: 1,
                lastTs: null,

                init() {
                    this.lastTs = performance.now();
                    this.loop(this.lastTs);
                },

                jumpStep(t) {
                    this.playing = false;
                    this.progress = t;
                    this.drawFrame();
                },

                loop(ts) {
                    const dt = (ts - (this.lastTs || ts)) / 1000;
                    this.lastTs = ts;
                    if (this.playing) {
                        this.progress += (dt / 6) * this.speed;
                        if (this.progress >= 1) this.progress = 0;
                    }
                    this.drawFrame();
                    requestAnimationFrame((t) => this.loop(t));
                },

                interpolate(t) {
                    if (!this.frames.length) return { ball: [50, 50], team: [], opp: [] };
                    let prev = this.frames[0], next = this.frames[this.frames.length - 1];
                    for (let i = 0; i < this.frames.length - 1; i++) {
                        if (t >= this.frames[i].t && t <= this.frames[i + 1].t) {
                            prev = this.frames[i]; next = this.frames[i + 1]; break;
                        }
                    }
                    const span = Math.max(0.001, next.t - prev.t);
                    const lt = Math.max(0, Math.min(1, (t - prev.t) / span));
                    const ease = lt < 0.5 ? 2 * lt * lt : 1 - Math.pow(-2 * lt + 2, 2) / 2;
                    const lerp = (a, b) => a + (b - a) * ease;

                    return {
                        ball: [lerp(prev.ball[0], next.ball[0]), lerp(prev.ball[1], next.ball[1])],
                        team: prev.team.map((p, i) => [lerp(p[0], next.team[i][0]), lerp(p[1], next.team[i][1]), p[2]]),
                        opp: prev.opp.map((p, i) => [lerp(p[0], next.opp[i][0]), lerp(p[1], next.opp[i][1]), p[2]]),
                    };
                },

                drawFrame() {
                    const canvas = this.$refs.canvas;
                    if (!canvas) return;
                    const ctx = canvas.getContext('2d');
                    const w = canvas.width, h = canvas.height;

                    ctx.fillStyle = '#06150e';
                    ctx.fillRect(0, 0, w, h);

                    // Futsal Court Lines
                    ctx.strokeStyle = 'rgba(34, 197, 94, 0.5)';
                    ctx.lineWidth = 2.5;
                    ctx.strokeRect(20, 20, w - 40, h - 40);
                    ctx.beginPath(); ctx.moveTo(w / 2, 20); ctx.lineTo(w / 2, h - 20); ctx.stroke();
                    ctx.beginPath(); ctx.arc(w / 2, h / 2, 58, 0, Math.PI * 2); ctx.stroke();
                    ctx.beginPath(); ctx.arc(20, h / 2, 95, -Math.PI / 2, Math.PI / 2); ctx.stroke();
                    ctx.beginPath(); ctx.arc(w - 20, h / 2, 95, Math.PI / 2, -Math.PI / 2); ctx.stroke();

                    // Transparent Defensive Zones
                    for (const z of this.zones) {
                        ctx.save();
                        ctx.fillStyle = 'rgba(34, 197, 94, 0.16)';
                        ctx.strokeStyle = 'rgba(74, 222, 128, 0.65)';
                        ctx.lineWidth = 1.5;
                        ctx.setLineDash([6, 4]);
                        ctx.fillRect((z.x / 100) * w, (z.y / 100) * h, (z.w / 100) * w, (z.h / 100) * h);
                        ctx.strokeRect((z.x / 100) * w, (z.y / 100) * h, (z.w / 100) * w, (z.h / 100) * h);
                        ctx.fillStyle = 'rgba(134, 239, 172, 0.85)';
                        ctx.font = 'bold 11px sans-serif';
                        ctx.fillText(z.label || 'Defense Zone', (z.x / 100) * w + 8, (z.y / 100) * h + 16);
                        ctx.restore();
                    }

                    // Solid Passing & Dashed Movement Arrows
                    for (const arr of this.arrows) {
                        if (this.progress >= arr.fromT) {
                            const prog = Math.min(1, (this.progress - arr.fromT) / Math.max(0.05, arr.toT - arr.fromT));
                            const x1 = (arr.x1 / 100) * w, y1 = (arr.y1 / 100) * h;
                            const x2 = x1 + ((arr.x2 / 100) * w - x1) * prog;
                            const y2 = y1 + ((arr.y2 / 100) * h - y1) * prog;
                            this.drawArrow(ctx, x1, y1, x2, y2, arr.type);
                        }
                    }

                    const st = this.interpolate(this.progress);

                    // Opponents (Red)
                    for (const [px, py, label] of st.opp) {
                        this.drawToken(ctx, (px / 100) * w, (py / 100) * h, label, '#ef4444', '#fecaca');
                    }

                    // FUTSALIQ Defenders (Blue, special Gold-trimmed GK)
                    for (const [px, py, label] of st.team) {
                        const isGk = label === 'GK';
                        this.drawToken(ctx, (px / 100) * w, (py / 100) * h, isGk ? '🧤GK' : label, isGk ? '#1d4ed8' : '#3b82f6', isGk ? '#facc15' : '#ffffff');
                    }

                    // Ball
                    ctx.save();
                    ctx.font = '22px sans-serif'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                    ctx.fillText('⚽', (st.ball[0] / 100) * w, (st.ball[1] / 100) * h);
                    ctx.restore();
                },

                drawToken(ctx, x, y, label, fill, border) {
                    ctx.save();
                    ctx.beginPath(); ctx.arc(x, y, 16, 0, Math.PI * 2);
                    ctx.fillStyle = fill; ctx.fill();
                    ctx.lineWidth = 2.5; ctx.strokeStyle = border; ctx.stroke();
                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 10px sans-serif'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                    ctx.fillText(label, x, y);
                    ctx.restore();
                },

                drawArrow(ctx, x1, y1, x2, y2, type) {
                    const dx = x2 - x1, dy = y2 - y1;
                    if (Math.hypot(dx, dy) < 6) return;
                    const angle = Math.atan2(dy, dx);
                    const color = type === 'pass' ? '#22D3EE' : '#F59E0B';
                    ctx.save();
                    ctx.strokeStyle = color; ctx.fillStyle = color; ctx.lineWidth = 3;
                    ctx.setLineDash(type === 'move' ? [9, 6] : []);
                    ctx.beginPath(); ctx.moveTo(x1, y1); ctx.lineTo(x2, y2); ctx.stroke();
                    ctx.setLineDash([]);
                    ctx.beginPath();
                    ctx.moveTo(x2, y2);
                    ctx.lineTo(x2 - 11 * Math.cos(angle - Math.PI / 6), y2 - 11 * Math.sin(angle - Math.PI / 6));
                    ctx.lineTo(x2 - 11 * Math.cos(angle + Math.PI / 6), y2 - 11 * Math.sin(angle + Math.PI / 6));
                    ctx.closePath(); ctx.fill();
                    ctx.restore();
                },

                recordAndDownload() {
                    const canvas = this.$refs.canvas;
                    if (!canvas || typeof MediaRecorder === 'undefined') return;
                    this.recording = true; this.progress = 0; this.playing = true; this.speed = 1;
                    const recorder = new MediaRecorder(canvas.captureStream(30), { mimeType: 'video/webm' });
                    const chunks = [];
                    recorder.ondataavailable = (e) => { if (e.data.size > 0) chunks.push(e.data); };
                    recorder.onstop = () => {
                        const url = URL.createObjectURL(new Blob(chunks, { type: 'video/webm' }));
                        const a = document.createElement('a');
                        a.href = url; a.download = `futsaliq-defense.webm`; a.click();
                        URL.revokeObjectURL(url); this.recording = false;
                    };
                    recorder.start();
                    setTimeout(() => { if (recorder.state === 'recording') recorder.stop(); }, 6000);
                }
            };
        }
    </script>
</div>
