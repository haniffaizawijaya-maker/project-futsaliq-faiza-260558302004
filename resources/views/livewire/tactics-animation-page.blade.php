<div x-data="futsalVideoStudio()" x-init="init()" class="space-y-6">
    <!-- Top Info -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Pelajaran Skema &amp; Rotasi Futsal 2D</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Putar animasi interaktif 5v5, atur kecepatan, atau unduh langsung sebagai file video 2D.</p>
        </div>

        <button type="button" @click="recordAndDownload()" :disabled="recording"
            class="inline-flex items-center gap-2 rounded-full bg-sport-500 px-4 py-2 text-xs font-bold text-navy-950 shadow-lg shadow-sport-500/20 transition hover:bg-sport-400 disabled:opacity-60">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            <span x-text="recording ? 'Merekam Video 2D...' : 'Download Video 2D (.webm)'"></span>
        </button>
    </div>

    <div class="grid gap-6 xl:grid-cols-12">
        <!-- Left 4 Cols: Lesson Selector + Step Guide -->
        <div class="space-y-4 xl:col-span-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-xl dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                <h3 class="mb-3 text-xs font-extrabold uppercase tracking-wider text-slate-400">Pilih Materi Skema Futsal</h3>
                <div class="space-y-2">
                    <template x-for="item in lessons" :key="item.id">
                        <button type="button" @click="selectLesson(item.id)"
                            :class="activeId === item.id ? 'border-sport-500 bg-sport-500/15 text-sport-500' : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-sport-500/40 dark:border-slate-800 dark:bg-navy-800/70 dark:text-slate-200'"
                            class="flex w-full items-center justify-between rounded-2xl border px-4 py-3 text-left transition">
                            <div>
                                <p class="text-xs font-extrabold" x-text="item.title"></p>
                                <p class="mt-0.5 text-[11px] opacity-75" x-text="item.subtitle"></p>
                            </div>
                            <span class="rounded-lg bg-black/15 px-2 py-0.5 text-[10px] font-bold" x-text="item.tag"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Step-by-Step Tactical Explanation -->
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-xl dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-sport-500">Penjelasan Tahapan</h3>
                <div class="mt-3 space-y-2.5 text-xs">
                    <template x-for="(step, idx) in currentLesson.steps" :key="idx">
                        <div :class="currentStepIndex === idx ? 'border-sport-500 bg-sport-500/10 text-slate-900 dark:text-white' : 'border-transparent bg-slate-50 text-slate-500 dark:bg-navy-800/60 dark:text-slate-400'"
                            class="rounded-xl border p-3 transition">
                            <span class="font-extrabold text-sport-500" x-text="`Tahap ${idx + 1}: `"></span>
                            <span x-text="step"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Right 8 Cols: 2D Canvas Video Player -->
        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-xl sm:p-6 xl:col-span-8 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white" x-text="currentLesson.title"></h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400" x-text="currentLesson.description"></p>
                </div>
                <div class="flex items-center gap-2 text-[11px] font-bold">
                    <span class="flex items-center gap-1 text-sport-500"><span class="h-2.5 w-2.5 rounded-full bg-sport-500"></span> Tim Kita</span>
                    <span class="flex items-center gap-1 text-rose-500"><span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span> Lawan</span>
                    <span class="flex items-center gap-1 text-cyan-400">&rarr; Umpan</span>
                    <span class="flex items-center gap-1 text-amber-400">&#8674; Lari</span>
                </div>
            </div>

            <!-- 2D Video Canvas -->
            <div class="relative overflow-hidden rounded-2xl border border-emerald-500/35 bg-[#06150e] shadow-inner">
                <canvas x-ref="videoCanvas" width="900" height="460" class="block h-auto w-full"></canvas>
            </div>

            <!-- Video Controls Bar -->
            <div class="mt-4 space-y-3 rounded-2xl bg-slate-50 p-4 dark:bg-navy-800/70">
                <!-- Timeline Scrubber -->
                <div class="flex items-center gap-3">
                    <span class="w-10 text-right font-mono text-[11px] font-bold text-slate-500 dark:text-slate-300" x-text="`${(progress * 6).toFixed(1)}s`"></span>
                    <input type="range" min="0" max="1" step="0.005" x-model.number="progress" @input="pause(); drawFrame()" class="w-full accent-sport-500">
                    <span class="w-10 font-mono text-[11px] font-bold text-slate-400">6.0s</span>
                </div>

                <!-- Buttons -->
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <button type="button" @click="togglePlay()" class="inline-flex items-center gap-1.5 rounded-xl bg-sport-500 px-4 py-2 text-xs font-bold text-navy-950 transition hover:bg-sport-400">
                            <span x-text="playing ? '⏸ Pause' : '▶ Play'"></span>
                        </button>
                        <button type="button" @click="replay()" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:border-sport-500 dark:border-slate-700 dark:bg-navy-900/55 dark:backdrop-blur-md dark:text-slate-200">
                            ↺ Replay
                        </button>
                    </div>

                    <div class="flex items-center gap-1.5 text-xs font-bold">
                        <span class="mr-1 text-slate-400">Speed:</span>
                        <template x-for="spd in [0.5, 1, 1.5]" :key="spd">
                            <button type="button" @click="speed = spd"
                                :class="speed === spd ? 'bg-sport-500 text-navy-950' : 'border border-slate-200 text-slate-600 dark:border-slate-700 dark:text-slate-300'"
                                class="rounded-lg px-2.5 py-1 transition" x-text="`${spd}x`"></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function futsalVideoStudio() {
            return {
                activeId: 'wall-pass',
                playing: true,
                recording: false,
                progress: 0,
                speed: 1,
                rafId: null,
                lastTs: null,

                lessons: [
                    {
                        id: 'wall-pass',
                        title: 'Wall Pass (Give & Go / 1-2)',
                        subtitle: 'Membongkar full press lawan dengan umpan dinding 1-2',
                        tag: 'Dasar',
                        description: 'Lawan melakukan full press tinggi sehingga tercipta ruang kosong besar di belakang garis pertahanan mereka untuk dieksploitasi dengan wall pass.',
                        steps: [
                            'Full Press Lawan: Keempat pemain lawan menekan tinggi (D1, D2, D3, D4) sehingga ruang di belakang mereka terbuka lebar.',
                            'Wall Pass 1-2: #10 yang ditekan D1 mengumpan ke Pivot (#12) lalu langsung sprint melewati D1 ke ruang kosong.',
                            'Finishing Ruang Kosong: #12 memantulkan bola 1-touch ke depan langkah #10 untuk diselesaikan ke gawang.'
                        ],
                        frames: [
                            { t: 0.0, ball: [28, 70], team: [[10,50,'GK'], [20,46,'4'], [28,70,'10'], [32,24,'34'], [52,54,'12']], opp: [[90,50,'1'], [34,68,'D1'], [38,26,'D2'], [26,46,'D3'], [56,52,'D4']] },
                            { t: 0.30, ball: [52, 54], team: [[10,50,'GK'], [22,46,'4'], [38,74,'10'], [36,24,'34'], [52,54,'12']], opp: [[90,50,'1'], [36,66,'D1'], [40,26,'D2'], [28,46,'D3'], [56,52,'D4']] },
                            { t: 0.62, ball: [70, 70], team: [[10,50,'GK'], [28,48,'4'], [70,70,'10'], [46,24,'34'], [54,52,'12']], opp: [[90,50,'1'], [44,66,'D1'], [46,28,'D2'], [34,48,'D3'], [60,54,'D4']] },
                            { t: 1.0, ball: [94, 54], team: [[10,50,'GK'], [32,48,'4'], [78,68,'10'], [54,24,'34'], [58,50,'12']], opp: [[90,50,'1'], [52,66,'D1'], [52,30,'D2'], [40,48,'D3'], [66,54,'D4']] },
                        ],
                        arrows: [
                            { fromT: 0.02, toT: 0.30, type: 'pass', x1: 28, y1: 70, x2: 52, y2: 54 },
                            { fromT: 0.12, toT: 0.62, type: 'move', x1: 28, y1: 70, x2: 70, y2: 70 },
                            { fromT: 0.30, toT: 0.62, type: 'pass', x1: 52, y1: 54, x2: 70, y2: 70 },
                            { fromT: 0.62, toT: 1.0, type: 'shoot', x1: 70, y1: 70, x2: 94, y2: 54 },
                        ]
                    },
                    {
                        id: 'parallel',
                        title: 'Paralela (UEFA / Futsal.tech)',
                        subtitle: 'Kombinasi 2 pemain ke ruang kosong di belakang defender',
                        tag: 'UEFA',
                        description: 'Pemain A (Flank) menguasai bola di sisi lapangan, sementara Pemain B bergerak tanpa bola (Curved/Direct Parallel) ke ruang kosong di belakang defender sejajar garis samping.',
                        steps: [
                            'Ball Possession: Anchor (#4) mengumpan ke Flank (#10) di sisi bawah lapangan, lalu bersiap membaca posisi defender.',
                            'Ball-First Parallel Pass: Flank (#10) menggiring bola sejajar garis samping lalu melepaskan bola terlebih dulu ke ruang kosong di belakang Defender 1.',
                            'Anchor Menjemput Bola & Finishing: Setelah bola meluncur, Anchor (#4) sprint menjemput bola lalu mengoper ke Pivot (#12) di tiang dua untuk finishing.'
                        ],
                        frames: [
                            { t: 0.0, ball: [23, 44], team: [[10,50,'GK'], [23,44,'4'], [27,82,'10'], [28,16,'34'], [72,16,'12']], opp: [[90,50,'1'], [34,68,'D1'], [38,44,'D2'], [48,36,'D3'], [76,34,'D4']] },
                            { t: 0.22, ball: [27, 82], team: [[10,50,'GK'], [25,47,'4'], [27,82,'10'], [30,16,'34'], [74,18,'12']], opp: [[90,50,'1'], [35,66,'D1'], [40,48,'D2'], [50,40,'D3'], [76,42,'D4']] },
                            { t: 0.42, ball: [36, 82], team: [[10,50,'GK'], [28,50,'4'], [36,82,'10'], [34,18,'34'], [76,20,'12']], opp: [[90,50,'1'], [38,68,'D1'], [42,52,'D2'], [52,44,'D3'], [75,52,'D4']] },
                            { t: 0.62, ball: [62, 74], team: [[10,50,'GK'], [46,66,'4'], [40,82,'10'], [38,20,'34'], [80,24,'12']], opp: [[90,50,'1'], [41,70,'D1'], [46,56,'D2'], [56,48,'D3'], [74,62,'D4']] },
                            { t: 0.78, ball: [64, 74], team: [[10,50,'GK'], [64,74,'4'], [42,82,'10'], [42,22,'34'], [84,28,'12']], opp: [[90,50,'1'], [44,72,'D1'], [50,58,'D2'], [60,52,'D3'], [74,67,'D4']] },
                            { t: 0.90, ball: [84, 28], team: [[10,50,'GK'], [66,73,'4'], [44,80,'10'], [46,24,'34'], [84,28,'12']], opp: [[90,50,'1'], [46,72,'D1'], [53,60,'D2'], [64,54,'D3'], [75,67,'D4']] },
                            { t: 1.0, ball: [94, 46], team: [[10,50,'GK'], [68,72,'4'], [46,80,'10'], [48,24,'34'], [85,30,'12']], opp: [[90,50,'1'], [48,72,'D1'], [55,60,'D2'], [66,56,'D3'], [76,66,'D4']] },
                        ],
                        arrows: [
                            { fromT: 0.02, toT: 0.22, type: 'pass', x1: 23, y1: 44, x2: 27, y2: 82 },
                            { fromT: 0.24, toT: 0.42, type: 'move', x1: 27, y1: 82, x2: 36, y2: 82 },
                            { fromT: 0.42, toT: 0.62, type: 'pass', x1: 36, y1: 82, x2: 64, y2: 74 },
                            { fromT: 0.46, toT: 0.78, type: 'move', x1: 28, y1: 50, x2: 64, y2: 74 },
                            { fromT: 0.78, toT: 0.90, type: 'pass', x1: 64, y1: 74, x2: 84, y2: 28 },
                            { fromT: 0.90, toT: 1.0, type: 'shoot', x1: 84, y1: 28, x2: 94, y2: 46 },
                        ]
                    },
                    {
                        id: 'overlap',
                        title: 'Overlap (Lari Memutar)',
                        subtitle: 'Menciptakan situasi 2v1 di sisi flank',
                        tag: 'Taktik',
                        description: 'Pembawa bola memancing bek ke tengah sementara rekan berlari memutar di belakangnya.',
                        steps: [
                            'Anchor (#4) mengumpan ke Flank Kiri (#10) lalu langsung berlari memutar di belakang #10.',
                            'Flank Kiri (#10) melakukan dribble memotong ke tengah (cut-inside) menarik 2 bek.',
                            'Flank Kiri melepas umpan ke Anchor yang overlap bebas di sisi luar untuk menembak.'
                        ],
                        frames: [
                            { t: 0.0, ball: [34, 52], team: [[10,50,'GK'], [34,52,'ANC'], [46,74,'10'], [50,24,'34'], [70,48,'12']], opp: [[90,50,'1'], [48,54,'2'], [58,70,'3'], [64,34,'4'], [74,48,'5']] },
                            { t: 0.35, ball: [52, 62], team: [[10,50,'GK'], [44,82,'ANC'], [52,62,'10'], [56,24,'34'], [72,46,'12']], opp: [[90,50,'1'], [56,56,'2'], [62,64,'3'], [68,36,'4'], [76,46,'5']] },
                            { t: 0.72, ball: [74, 80], team: [[10,50,'GK'], [74,80,'ANC'], [56,54,'10'], [64,26,'34'], [76,44,'12']], opp: [[90,50,'1'], [62,52,'2'], [66,58,'3'], [72,36,'4'], [78,46,'5']] },
                            { t: 1.0, ball: [93, 52], team: [[10,50,'GK'], [76,78,'ANC'], [58,54,'10'], [68,28,'34'], [78,44,'12']], opp: [[90,50,'1'], [64,52,'2'], [70,58,'3'], [74,38,'4'], [80,46,'5']] },
                        ],
                        arrows: [
                            { fromT: 0.05, toT: 0.3, type: 'pass', x1: 34, y1: 52, x2: 46, y2: 74 },
                            { fromT: 0.15, toT: 0.72, type: 'move', x1: 34, y1: 52, x2: 74, y2: 80 },
                            { fromT: 0.4, toT: 0.72, type: 'pass', x1: 52, y1: 62, x2: 74, y2: 80 },
                            { fromT: 0.75, toT: 1.0, type: 'shoot', x1: 74, y1: 80, x2: 92, y2: 52 },
                        ]
                    },
                    {
                        id: 'rotasi-4-0',
                        title: 'Rotasi 4-0 (Posisi Dinamis)',
                        subtitle: 'Membongkar man-to-man marking dengan rotasi',
                        tag: 'Pro',
                        description: 'Keempat pemain outfield bertukar posisi terus-menerus untuk membuka ruang di tengah.',
                        steps: [
                            'Pemain #4 mengumpan ke #34 lalu bergerak turun ke area tengah-depan.',
                            'Pemain #10 mengisi posisi yang ditinggalkan #4, menjaga keseimbangan 4 sejajar.',
                            'Setelah ruang terbuka, #34 mengirim umpan terobosan ke pemain yang memotong ke tengah.'
                        ],
                        frames: [
                            { t: 0.0, ball: [36, 36], team: [[10,50,'GK'], [36,36,'ANC'], [36,64,'10'], [52,20,'34'], [52,80,'12']], opp: [[90,50,'1'], [52,40,'2'], [52,60,'3'], [66,26,'4'], [66,74,'5']] },
                            { t: 0.45, ball: [56, 20], team: [[10,50,'GK'], [60,46,'ANC'], [38,38,'10'], [56,20,'34'], [40,66,'12']], opp: [[90,50,'1'], [62,44,'2'], [52,42,'3'], [66,24,'4'], [56,66,'5']] },
                            { t: 0.8, ball: [76, 48], team: [[10,50,'GK'], [76,48,'ANC'], [42,36,'10'], [58,22,'34'], [56,74,'12']], opp: [[90,50,'1'], [72,48,'2'], [56,42,'3'], [68,26,'4'], [64,68,'5']] },
                            { t: 1.0, ball: [93, 50], team: [[10,50,'GK'], [80,48,'ANC'], [44,36,'10'], [60,24,'34'], [62,70,'12']], opp: [[90,50,'1'], [76,48,'2'], [58,42,'3'], [70,28,'4'], [68,66,'5']] },
                        ],
                        arrows: [
                            { fromT: 0.05, toT: 0.45, type: 'pass', x1: 36, y1: 36, x2: 56, y2: 20 },
                            { fromT: 0.1, toT: 0.8, type: 'move', x1: 36, y1: 36, x2: 76, y2: 48 },
                            { fromT: 0.5, toT: 0.8, type: 'pass', x1: 56, y1: 20, x2: 76, y2: 48 },
                            { fromT: 0.82, toT: 1.0, type: 'shoot', x1: 76, y1: 48, x2: 92, y2: 50 },
                        ]
                    },
                ],

                get currentLesson() {
                    return this.lessons.find(l => l.id === this.activeId) || this.lessons[0];
                },

                get currentStepIndex() {
                    if (this.progress < 0.35) return 0;
                    if (this.progress < 0.72) return 1;
                    return 2;
                },

                init() {
                    this.lastTs = performance.now();
                    this.loop(this.lastTs);
                },

                selectLesson(id) {
                    this.activeId = id;
                    this.progress = 0;
                    this.playing = true;
                    this.drawFrame();
                },

                togglePlay() {
                    this.playing = !this.playing;
                },

                pause() {
                    this.playing = false;
                },

                replay() {
                    this.progress = 0;
                    this.playing = true;
                },

                loop(ts) {
                    const dt = (ts - (this.lastTs || ts)) / 1000;
                    this.lastTs = ts;

                    if (this.playing) {
                        this.progress += (dt / 6) * this.speed;
                        if (this.progress >= 1) {
                            this.progress = 0;
                        }
                    }

                    this.drawFrame();
                    this.rafId = requestAnimationFrame((t) => this.loop(t));
                },

                interpolate(frames, t) {
                    let prev = frames[0];
                    let next = frames[frames.length - 1];
                    for (let i = 0; i < frames.length - 1; i++) {
                        if (t >= frames[i].t && t <= frames[i + 1].t) {
                            prev = frames[i];
                            next = frames[i + 1];
                            break;
                        }
                    }
                    const span = Math.max(0.001, next.t - prev.t);
                    const localT = Math.max(0, Math.min(1, (t - prev.t) / span));
                    const ease = localT < 0.5 ? 2 * localT * localT : 1 - Math.pow(-2 * localT + 2, 2) / 2;
                    const lerp = (a, b) => a + (b - a) * ease;

                    return {
                        ball: [lerp(prev.ball[0], next.ball[0]), lerp(prev.ball[1], next.ball[1])],
                        team: prev.team.map((p, i) => [lerp(p[0], next.team[i][0]), lerp(p[1], next.team[i][1]), p[2]]),
                        opp: prev.opp.map((p, i) => [lerp(p[0], next.opp[i][0]), lerp(p[1], next.opp[i][1]), p[2]]),
                    };
                },

                drawFrame() {
                    const canvas = this.$refs.videoCanvas;
                    if (!canvas) return;
                    const ctx = canvas.getContext('2d');
                    const w = canvas.width;
                    const h = canvas.height;
                    const lesson = this.currentLesson;

                    // Background & Futsal Pitch
                    ctx.fillStyle = '#06150e';
                    ctx.fillRect(0, 0, w, h);

                    const grad = ctx.createLinearGradient(0, 0, 0, h);
                    grad.addColorStop(0, '#071810');
                    grad.addColorStop(0.5, '#0b2619');
                    grad.addColorStop(1, '#071810');
                    ctx.fillStyle = grad;
                    ctx.fillRect(16, 16, w - 32, h - 32);

                    ctx.strokeStyle = 'rgba(34, 197, 94, 0.55)';
                    ctx.lineWidth = 2.5;
                    ctx.strokeRect(20, 20, w - 40, h - 40);

                    // Center line & circle
                    ctx.beginPath();
                    ctx.moveTo(w / 2, 20);
                    ctx.lineTo(w / 2, h - 20);
                    ctx.stroke();

                    ctx.beginPath();
                    ctx.arc(w / 2, h / 2, 58, 0, Math.PI * 2);
                    ctx.stroke();

                    // Penalty Arcs
                    ctx.beginPath();
                    ctx.arc(20, h / 2, 95, -Math.PI / 2, Math.PI / 2);
                    ctx.stroke();

                    ctx.beginPath();
                    ctx.arc(w - 20, h / 2, 95, Math.PI / 2, -Math.PI / 2);
                    ctx.stroke();

                    // Draw active tactical arrows
                    for (const arr of lesson.arrows) {
                        if (this.progress >= arr.fromT) {
                            const prog = Math.min(1, (this.progress - arr.fromT) / Math.max(0.05, arr.toT - arr.fromT));
                            const x1 = (arr.x1 / 100) * w;
                            const y1 = (arr.y1 / 100) * h;
                            const x2 = x1 + ((arr.x2 / 100) * w - x1) * prog;
                            const y2 = y1 + ((arr.y2 / 100) * h - y1) * prog;
                            this.drawArrow(ctx, x1, y1, x2, y2, arr.type);
                        }
                    }

                    const state = this.interpolate(lesson.frames, this.progress);

                    // Opponents (Red)
                    for (const [px, py, label] of state.opp) {
                        this.drawToken(ctx, (px / 100) * w, (py / 100) * h, label, '#e11d48', '#fecdd3');
                    }

                    // Our Team (Sport Green)
                    for (const [px, py, label] of state.team) {
                        this.drawToken(ctx, (px / 100) * w, (py / 100) * h, label, '#22c55e', '#ffffff');
                    }

                    // Ball
                    const bx = (state.ball[0] / 100) * w;
                    const by = (state.ball[1] / 100) * h;
                    ctx.save();
                    ctx.font = '22px sans-serif';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.shadowColor = 'rgba(0,0,0,0.8)';
                    ctx.shadowBlur = 8;
                    ctx.fillText('⚽', bx, by);
                    ctx.restore();

                    // Watermark Title
                    ctx.fillStyle = 'rgba(255,255,255,0.75)';
                    ctx.font = 'bold 13px sans-serif';
                    ctx.fillText(`FUTSALIQ 2D • ${lesson.title}`, 34, 42);
                },

                drawToken(ctx, x, y, label, fill, border) {
                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(x, y, 16, 0, Math.PI * 2);
                    ctx.fillStyle = fill;
                    ctx.fill();
                    ctx.lineWidth = 2.5;
                    ctx.strokeStyle = border;
                    ctx.stroke();

                    ctx.fillStyle = fill === '#22c55e' ? '#090e14' : '#ffffff';
                    ctx.font = 'bold 11px sans-serif';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(label, x, y);
                    ctx.restore();
                },

                drawArrow(ctx, x1, y1, x2, y2, type) {
                    const dx = x2 - x1;
                    const dy = y2 - y1;
                    const len = Math.hypot(dx, dy);
                    if (len < 6) return;
                    const angle = Math.atan2(dy, dx);
                    const color = type === 'pass' ? '#22D3EE' : (type === 'shoot' ? '#F43F5E' : '#F59E0B');

                    ctx.save();
                    ctx.strokeStyle = color;
                    ctx.fillStyle = color;
                    ctx.lineWidth = type === 'shoot' ? 4 : 3;
                    ctx.setLineDash(type === 'move' ? [9, 6] : []);
                    ctx.beginPath();
                    ctx.moveTo(x1, y1);
                    ctx.lineTo(x2, y2);
                    ctx.stroke();

                    ctx.setLineDash([]);
                    ctx.beginPath();
                    ctx.moveTo(x2, y2);
                    ctx.lineTo(x2 - 11 * Math.cos(angle - Math.PI / 6), y2 - 11 * Math.sin(angle - Math.PI / 6));
                    ctx.lineTo(x2 - 11 * Math.cos(angle + Math.PI / 6), y2 - 11 * Math.sin(angle + Math.PI / 6));
                    ctx.closePath();
                    ctx.fill();
                    ctx.restore();
                },

                recordAndDownload() {
                    const canvas = this.$refs.videoCanvas;
                    if (!canvas || typeof MediaRecorder === 'undefined') {
                        alert('Browser Anda tidak mendukung perekaman video Canvas.');
                        return;
                    }

                    this.recording = true;
                    this.progress = 0;
                    this.playing = true;
                    this.speed = 1;

                    const stream = canvas.captureStream(30);
                    const recorder = new MediaRecorder(stream, { mimeType: 'video/webm' });
                    const chunks = [];

                    recorder.ondataavailable = (e) => {
                        if (e.data.size > 0) chunks.push(e.data);
                    };

                    recorder.onstop = () => {
                        const blob = new Blob(chunks, { type: 'video/webm' });
                        const url = URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = `futsaliq-${this.activeId}.webm`;
                        a.click();
                        URL.revokeObjectURL(url);
                        this.recording = false;
                    };

                    recorder.start();
                    setTimeout(() => {
                        if (recorder.state === 'recording') {
                            recorder.stop();
                        }
                    }, 6000);
                }
            };
        }
    </script>
</div>
