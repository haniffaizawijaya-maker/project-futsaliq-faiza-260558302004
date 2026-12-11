<div class="space-y-6">
    @if(session('status'))
        <div class="rounded-xl border border-sport-500/30 bg-sport-500/10 px-4 py-3 text-xs font-bold text-sport-600 dark:text-sport-400">
            {{ session('status') }}
        </div>
    @endif

    <!-- Breadcrumb & Header -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('playbook.index') }}" wire:navigate class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-600 transition hover:border-sport-500 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md dark:text-slate-300">
                &larr; Playbook
            </a>
            <span class="rounded-lg bg-sport-500/15 px-2.5 py-1 text-xs font-bold text-sport-500">{{ $play->category }}</span>
            <span class="rounded-lg bg-slate-200 px-2.5 py-1 text-xs font-bold text-slate-700 dark:bg-navy-800 dark:text-slate-300">{{ $play->difficulty }}</span>
        </div>
        <span class="text-xs font-bold text-cyan-500">Fokus Posisi: {{ $play->target_position }}</span>
    </div>

    <!-- Interactive 2D Video Simulation & Tactical Board -->
    <div x-data="playSimulator($wire, @js($play->frames), @js($play->arrows))" x-init="init()"
        class="rounded-3xl border border-slate-200 bg-white p-5 shadow-xl sm:p-6 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Simulasi Video 2D &amp; Interactive Board</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $play->overview }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="editMode = !editMode; if(editMode) pause(); drawFrame();"
                    :class="editMode ? 'bg-amber-400 text-navy-950' : 'border border-slate-200 text-slate-700 dark:border-slate-700 dark:text-slate-200'"
                    class="rounded-full px-3.5 py-1.5 text-xs font-bold transition">
                    <span x-text="editMode ? '✓ Mode Edit (Drag Aktif)' : '✎ Edit / Drag Posisi'"></span>
                </button>
                <button type="button" @click="saveBoardSetup()" class="rounded-full border border-sport-500/40 bg-sport-500/10 px-3.5 py-1.5 text-xs font-bold text-sport-500 transition hover:bg-sport-500/20">
                    Simpan Setup Taktik
                </button>
                <button type="button" @click="recordAndDownload()" :disabled="recording"
                    class="rounded-full bg-sport-500 px-3.5 py-1.5 text-xs font-bold text-navy-950 transition hover:bg-sport-400 disabled:opacity-60">
                    <span x-text="recording ? 'Merekam...' : 'Download Video (.webm)'"></span>
                </button>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-emerald-500/35 bg-[#06150e] shadow-inner" wire:ignore>
            <canvas x-ref="canvas" width="900" height="460"
                @pointerdown="onPointerDown($event)"
                @pointermove.window="onPointerMove($event)"
                @pointerup.window="onPointerUp()"
                :class="editMode ? 'cursor-grab active:cursor-grabbing' : ''"
                class="block h-auto w-full touch-none"></canvas>
        </div>

        <!-- Playback & Step-by-Step Controls -->
        <div class="mt-4 space-y-3 rounded-2xl bg-slate-50 p-4 dark:bg-navy-800/70">
            <div class="flex items-center gap-3">
                <span class="w-10 text-right font-mono text-[11px] font-bold text-slate-500 dark:text-slate-300" x-text="`${(progress * 6).toFixed(1)}s`"></span>
                <input type="range" min="0" max="1" step="0.005" x-model.number="progress" @input="pause(); editMode = false; drawFrame()" class="w-full accent-sport-500">
                <span class="w-10 font-mono text-[11px] font-bold text-slate-400">6.0s</span>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="editMode = false; playing = !playing" class="rounded-xl bg-sport-500 px-4 py-2 text-xs font-bold text-navy-950 transition hover:bg-sport-400">
                        <span x-text="playing ? '⏸ Pause' : '▶ Play / Resume'"></span>
                    </button>
                    <button type="button" @click="editMode = false; progress = 0; playing = true" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 dark:border-slate-700 dark:bg-navy-900/55 dark:backdrop-blur-md dark:text-slate-200">
                        ↺ Replay
                    </button>
                    <button type="button" @click="stepJump(0)" class="rounded-xl border border-slate-200 px-2.5 py-2 text-[11px] font-bold text-slate-600 dark:border-slate-700 dark:text-slate-300">Step 1</button>
                    <button type="button" @click="stepJump(0.45)" class="rounded-xl border border-slate-200 px-2.5 py-2 text-[11px] font-bold text-slate-600 dark:border-slate-700 dark:text-slate-300">Step 2</button>
                    <button type="button" @click="stepJump(0.85)" class="rounded-xl border border-slate-200 px-2.5 py-2 text-[11px] font-bold text-slate-600 dark:border-slate-700 dark:text-slate-300">Step 3</button>
                </div>

                <div class="flex items-center gap-1.5 text-xs font-bold">
                    <span class="text-slate-400">Speed:</span>
                    <template x-for="spd in [0.5, 1, 1.5]" :key="spd">
                        <button type="button" @click="speed = spd" :class="speed === spd ? 'bg-sport-500 text-navy-950' : 'border border-slate-200 text-slate-600 dark:border-slate-700 dark:text-slate-300'" class="rounded-lg px-2.5 py-1" x-text="`${spd}x`"></button>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Tactical Detail Grid -->
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Movement &amp; Passing Sequence</h3>
            <div class="space-y-2.5 text-xs">
                @foreach($play->steps as $idx => $step)
                    <div class="rounded-xl bg-slate-50 p-3.5 dark:bg-navy-800/70">
                        <span class="font-extrabold text-sport-500">Tahap {{ $idx + 1 }}:</span>
                        <span class="text-slate-700 dark:text-slate-200">{{ $step }}</span>
                    </div>
                @endforeach
            </div>

            <h4 class="pt-2 text-xs font-extrabold uppercase tracking-wider text-slate-400">Tactical Objectives</h4>
            <ul class="list-disc space-y-1 pl-4 text-xs text-slate-600 dark:text-slate-300">
                @foreach($play->objectives as $obj)
                    <li>{{ $obj }}</li>
                @endforeach
            </ul>

            <h4 class="pt-2 text-xs font-extrabold uppercase tracking-wider text-slate-400">When to Use</h4>
            <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ $play->when_to_use }}</p>
        </div>

        <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-sport-500/10 p-4">
                    <h4 class="text-xs font-extrabold text-sport-500">Kelebihan (Advantages)</h4>
                    <ul class="mt-2 list-disc space-y-1 pl-4 text-xs text-slate-700 dark:text-slate-200">
                        @foreach($play->advantages as $adv) <li>{{ $adv }}</li> @endforeach
                    </ul>
                </div>
                <div class="rounded-xl bg-rose-500/10 p-4">
                    <h4 class="text-xs font-extrabold text-rose-500">Kelemahan (Disadvantages)</h4>
                    <ul class="mt-2 list-disc space-y-1 pl-4 text-xs text-slate-700 dark:text-slate-200">
                        @foreach($play->disadvantages as $dis) <li>{{ $dis }}</li> @endforeach
                    </ul>
                </div>
            </div>

            <div>
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-amber-500">Common Mistakes</h4>
                <ul class="mt-1.5 list-disc space-y-1 pl-4 text-xs text-slate-600 dark:text-slate-300">
                    @foreach($play->common_mistakes as $m) <li>{{ $m }}</li> @endforeach
                </ul>
            </div>

            <div>
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-cyan-500">Coaching Instructions &amp; Drills</h4>
                <ul class="mt-1.5 list-disc space-y-1 pl-4 text-xs text-slate-600 dark:text-slate-300">
                    @foreach($play->coaching_instructions as $ci) <li>{{ $ci }}</li> @endforeach
                    @foreach($play->recommended_drills as $dr) <li class="font-semibold text-sport-500">Drill: {{ $dr }}</li> @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- AI Tactical Advisor + Training Integration -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- AI Tactical Advisor -->
        <div class="rounded-2xl border border-sport-500/30 bg-gradient-to-br from-navy-900 to-navy-800 p-6 text-white shadow-xl">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-sport-500/20 px-3 py-1 text-[11px] font-bold text-sport-400">
                ✦ AI TACTICAL ADVISOR (DATA AKTUAL DB)
            </span>
            <p class="mt-3 text-xs leading-relaxed text-slate-200">{{ $aiAdvice['verdict'] }}</p>
            <p class="mt-2 text-xs font-semibold text-cyan-400">{{ $aiAdvice['alternative'] }}</p>

            @if($aiAdvice['has_data'])
                <div class="mt-4 grid grid-cols-3 gap-2 text-center text-[11px]">
                    @foreach($aiAdvice['team_avg'] as $k => $v)
                        <div class="rounded-xl bg-white/5 p-2">
                            <span class="block text-slate-400">{{ $k }}</span>
                            <span class="font-extrabold text-sport-400">{{ $v }}/100</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Compare Two Strategies -->
            <div class="mt-5 border-t border-white/10 pt-4">
                <label class="mb-1.5 block text-[11px] font-bold uppercase text-slate-400">Bandingkan dengan Strategi Lain</label>
                <select wire:model.live="compareSlug" class="w-full rounded-xl border border-white/15 bg-navy-950 px-3 py-2 text-xs text-white outline-none">
                    <option value="">-- Pilih strategi pembanding --</option>
                    @foreach($allPlays as $opt)
                        @if($opt->id !== $play->id)
                            <option value="{{ $opt->slug }}">{{ $opt->title }} ({{ $opt->category }})</option>
                        @endif
                    @endforeach
                </select>

                @if($comparedPlay)
                    <div class="mt-3 grid grid-cols-2 gap-3 rounded-xl bg-white/5 p-3 text-xs">
                        <div>
                            <p class="font-extrabold text-sport-400">{{ $play->title }}</p>
                            <p class="mt-1 text-[11px] text-slate-300">Level: {{ $play->difficulty }} • {{ $play->target_position }}</p>
                            <p class="mt-1 text-[11px] text-slate-400">{{ $play->objective }}</p>
                        </div>
                        <div>
                            <p class="font-extrabold text-cyan-400">{{ $comparedPlay->title }}</p>
                            <p class="mt-1 text-[11px] text-slate-300">Level: {{ $comparedPlay->difficulty }} • {{ $comparedPlay->target_position }}</p>
                            <p class="mt-1 text-[11px] text-slate-400">{{ $comparedPlay->objective }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Training Planner Integration -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Jadwalkan ke Training Planner</h3>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Hubungkan strategi {{ $play->title }} langsung menjadi sesi latihan tim.</p>

            @if($canManageTraining)
                <form wire:submit="scheduleTraining" class="mt-4 space-y-3">
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-500">Judul Sesi Latihan</label>
                        <input type="text" wire:model="scheduleTitle" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-500">Waktu Latihan</label>
                            <input type="datetime-local" wire:model="scheduledAt" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-500">Lokasi Lapangan</label>
                            <input type="text" wire:model="location" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-500">Target &amp; Catatan Latihan</label>
                        <textarea wire:model="notes" rows="2" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs dark:border-slate-700 dark:bg-navy-800 dark:text-white"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-sport-500 py-2.5 text-xs font-bold text-navy-950 transition hover:bg-sport-400">
                        + Simpan ke Jadwal Latihan Tim
                    </button>
                </form>
            @else
                <div class="mt-4 rounded-xl bg-slate-50 p-4 text-xs text-slate-500 dark:bg-navy-800/70 dark:text-slate-300">
                    Login sebagai <strong>Coach</strong> atau <strong>Admin</strong> untuk menjadwalkan strategi ini ke Training Planner.
                </div>
            @endif
        </div>
    </div>

    <script>
        function playSimulator(wire, initialFrames, initialArrows) {
            return {
                frames: initialFrames || [],
                arrows: initialArrows || [],
                playing: true,
                editMode: false,
                recording: false,
                progress: 0,
                speed: 1,
                lastTs: null,
                customState: null,
                dragging: null,

                init() {
                    this.lastTs = performance.now();
                    this.loop(this.lastTs);
                },

                pause() {
                    this.playing = false;
                },

                stepJump(t) {
                    this.editMode = false;
                    this.playing = false;
                    this.progress = t;
                    this.drawFrame();
                },

                loop(ts) {
                    const dt = (ts - (this.lastTs || ts)) / 1000;
                    this.lastTs = ts;
                    if (this.playing && !this.editMode) {
                        this.progress += (dt / 6) * this.speed;
                        if (this.progress >= 1) this.progress = 0;
                    }
                    this.drawFrame();
                    requestAnimationFrame((t) => this.loop(t));
                },

                currentState() {
                    if (this.editMode && this.customState) return this.customState;
                    const frames = this.frames;
                    if (!frames.length) return { ball: [50, 50], team: [], opp: [] };

                    let prev = frames[0], next = frames[frames.length - 1];
                    for (let i = 0; i < frames.length - 1; i++) {
                        if (this.progress >= frames[i].t && this.progress <= frames[i + 1].t) {
                            prev = frames[i]; next = frames[i + 1]; break;
                        }
                    }
                    const span = Math.max(0.001, next.t - prev.t);
                    const lt = Math.max(0, Math.min(1, (this.progress - prev.t) / span));
                    const ease = lt < 0.5 ? 2 * lt * lt : 1 - Math.pow(-2 * lt + 2, 2) / 2;
                    const lerp = (a, b) => a + (b - a) * ease;

                    const state = {
                        ball: [lerp(prev.ball[0], next.ball[0]), lerp(prev.ball[1], next.ball[1])],
                        team: prev.team.map((p, i) => [lerp(p[0], next.team[i][0]), lerp(p[1], next.team[i][1]), p[2]]),
                        opp: prev.opp.map((p, i) => [lerp(p[0], next.opp[i][0]), lerp(p[1], next.opp[i][1]), p[2]]),
                    };
                    if (!this.editMode) this.customState = JSON.parse(JSON.stringify(state));
                    return state;
                },

                onPointerDown(e) {
                    if (!this.editMode) return;
                    const canvas = this.$refs.canvas;
                    const rect = canvas.getBoundingClientRect();
                    const px = ((e.clientX - rect.left) / rect.width) * 100;
                    const py = ((e.clientY - rect.top) / rect.height) * 100;
                    const st = this.currentState();

                    if (Math.hypot(px - st.ball[0], py - st.ball[1]) < 4.5) {
                        this.dragging = { type: 'ball' }; return;
                    }
                    for (let i = 0; i < st.team.length; i++) {
                        if (Math.hypot(px - st.team[i][0], py - st.team[i][1]) < 4.5) {
                            this.dragging = { type: 'team', idx: i }; return;
                        }
                    }
                    for (let i = 0; i < st.opp.length; i++) {
                        if (Math.hypot(px - st.opp[i][0], py - st.opp[i][1]) < 4.5) {
                            this.dragging = { type: 'opp', idx: i }; return;
                        }
                    }
                },

                onPointerMove(e) {
                    if (!this.editMode || !this.dragging || !this.customState) return;
                    const rect = this.$refs.canvas.getBoundingClientRect();
                    const x = Math.max(4, Math.min(96, ((e.clientX - rect.left) / rect.width) * 100));
                    const y = Math.max(6, Math.min(94, ((e.clientY - rect.top) / rect.height) * 100));

                    if (this.dragging.type === 'ball') {
                        this.customState.ball = [x, y];
                    } else if (this.dragging.type === 'team') {
                        this.customState.team[this.dragging.idx][0] = x;
                        this.customState.team[this.dragging.idx][1] = y;
                    } else if (this.dragging.type === 'opp') {
                        this.customState.opp[this.dragging.idx][0] = x;
                        this.customState.opp[this.dragging.idx][1] = y;
                    }
                    this.drawFrame();
                },

                onPointerUp() {
                    this.dragging = null;
                },

                saveBoardSetup() {
                    const st = this.currentState();
                    wire.saveSetupToBoard(st.team, st.opp, { x: st.ball[0], y: st.ball[1] }, this.arrows);
                },

                drawFrame() {
                    const canvas = this.$refs.canvas;
                    if (!canvas) return;
                    const ctx = canvas.getContext('2d');
                    const w = canvas.width, h = canvas.height;

                    ctx.fillStyle = '#06150e';
                    ctx.fillRect(0, 0, w, h);

                    ctx.strokeStyle = 'rgba(34, 197, 94, 0.55)';
                    ctx.lineWidth = 2.5;
                    ctx.strokeRect(20, 20, w - 40, h - 40);
                    ctx.beginPath(); ctx.moveTo(w / 2, 20); ctx.lineTo(w / 2, h - 20); ctx.stroke();
                    ctx.beginPath(); ctx.arc(w / 2, h / 2, 58, 0, Math.PI * 2); ctx.stroke();
                    ctx.beginPath(); ctx.arc(20, h / 2, 95, -Math.PI / 2, Math.PI / 2); ctx.stroke();
                    ctx.beginPath(); ctx.arc(w - 20, h / 2, 95, Math.PI / 2, -Math.PI / 2); ctx.stroke();

                    for (const arr of this.arrows) {
                        if (this.editMode || this.progress >= arr.fromT) {
                            const prog = this.editMode ? 1 : Math.min(1, (this.progress - arr.fromT) / Math.max(0.05, arr.toT - arr.fromT));
                            const x1 = (arr.x1 / 100) * w, y1 = (arr.y1 / 100) * h;
                            const x2 = x1 + ((arr.x2 / 100) * w - x1) * prog;
                            const y2 = y1 + ((arr.y2 / 100) * h - y1) * prog;
                            this.drawArrow(ctx, x1, y1, x2, y2, arr.type);
                        }
                    }

                    const st = this.currentState();
                    for (const [px, py, label] of st.opp) this.drawToken(ctx, (px / 100) * w, (py / 100) * h, label, '#e11d48', '#fecdd3');
                    for (const [px, py, label] of st.team) this.drawToken(ctx, (px / 100) * w, (py / 100) * h, label, '#22c55e', '#ffffff');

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
                    ctx.fillStyle = fill === '#22c55e' ? '#090e14' : '#ffffff';
                    ctx.font = 'bold 11px sans-serif'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                    ctx.fillText(label, x, y);
                    ctx.restore();
                },

                drawArrow(ctx, x1, y1, x2, y2, type) {
                    const dx = x2 - x1, dy = y2 - y1;
                    if (Math.hypot(dx, dy) < 6) return;
                    const angle = Math.atan2(dy, dx);
                    const color = type === 'pass' ? '#22D3EE' : (type === 'shoot' ? '#F43F5E' : '#F59E0B');
                    ctx.save();
                    ctx.strokeStyle = color; ctx.fillStyle = color;
                    ctx.lineWidth = type === 'shoot' ? 4 : 3;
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
                    this.editMode = false; this.recording = true; this.progress = 0; this.playing = true; this.speed = 1;
                    const recorder = new MediaRecorder(canvas.captureStream(30), { mimeType: 'video/webm' });
                    const chunks = [];
                    recorder.ondataavailable = (e) => { if (e.data.size > 0) chunks.push(e.data); };
                    recorder.onstop = () => {
                        const url = URL.createObjectURL(new Blob(chunks, { type: 'video/webm' }));
                        const a = document.createElement('a');
                        a.href = url; a.download = `futsaliq-{{ $play->slug }}.webm`; a.click();
                        URL.revokeObjectURL(url); this.recording = false;
                    };
                    recorder.start();
                    setTimeout(() => { if (recorder.state === 'recording') recorder.stop(); }, 6000);
                }
            };
        }
    </script>
</div>
