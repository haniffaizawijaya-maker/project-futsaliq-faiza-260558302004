<div class="space-y-5">
    @if(session('status'))
        <div class="rounded-xl border border-lime-400/30 bg-lime-400/10 px-4 py-3 text-xs font-bold text-lime-500">
            {{ session('status') }}
        </div>
    @endif

    @error('playerPhoto')
        <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs font-bold text-rose-500">
            {{ $message }}
        </div>
    @enderror

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 sm:text-2xl dark:text-white">Coach Board (5v5)</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Drag &amp; drop kartu pemain, 5 lawan, bola, atau gambar garis Line Pass, Line Move &amp; Line Shoot.</p>
        </div>
        <a href="{{ route('coach.dashboard') }}" wire:navigate class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:border-lime-400 dark:border-white/10 dark:bg-[#0D1320]/50 dark:backdrop-blur-md dark:text-slate-200">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    <div class="grid gap-5 xl:grid-cols-12">
        <!-- Full-Width Larger Pitch Area -->
        <div x-data="tacticalBoard($wire)" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 xl:col-span-12 dark:border-white/[0.12] dark:bg-[#0D1320]/50 dark:backdrop-blur-md">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="flex items-center gap-2.5 text-[11px] font-bold text-slate-500 dark:text-slate-400">
                        <span class="flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-lime-400"></span> Tim Kita</span>
                        <span class="flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span> Musuh (5)</span>
                    </div>
                    @if($selectedPlayer)
                        <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-lime-400/35 bg-lime-400/10 px-2.5 py-1 text-[11px] font-bold text-lime-400 hover:bg-lime-400/20">
                            <span>Ganti Foto {{ explode(' ', $selectedPlayer->name)[0] }}</span>
                            <input type="file" wire:model="playerPhoto" accept="image/*" class="hidden">
                        </label>
                    @endif
                </div>

                <div class="flex items-center gap-1.5 overflow-x-auto text-[11px] font-bold">
                    @foreach ([['3-1', 'Formasi 3-1'], ['4-0', 'Formasi 4-0'], ['power-play', 'Power Play']] as [$key, $label])
                        <button type="button" wire:click="applyFormation('{{ $key }}')"
                            class="whitespace-nowrap rounded-lg px-2.5 py-1 transition {{ $activeFormation === $key ? 'bg-lime-400 text-[#080C14]' : 'border border-slate-200 text-slate-600 dark:border-white/10 dark:text-slate-300' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mb-3 flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px] font-bold">
                <button type="button" @click="tool = 'drag'" :class="tool === 'drag' ? 'bg-lime-400 text-[#080C14]' : 'border border-slate-200 text-slate-600 dark:border-white/10 dark:text-slate-300'" class="whitespace-nowrap rounded-lg px-3 py-1.5">Geser</button>
                <button type="button" @click="tool = 'pass'" :class="tool === 'pass' ? 'bg-cyan-400 text-[#080C14]' : 'border border-slate-200 text-cyan-500 dark:border-white/10'" class="whitespace-nowrap rounded-lg px-3 py-1.5">&rarr; Line Pass</button>
                <button type="button" @click="tool = 'move'" :class="tool === 'move' ? 'bg-amber-400 text-[#080C14]' : 'border border-slate-200 text-amber-500 dark:border-white/10'" class="whitespace-nowrap rounded-lg px-3 py-1.5">&#8674; Line Move</button>
                <button type="button" @click="tool = 'shoot'" :class="tool === 'shoot' ? 'bg-rose-500 text-white' : 'border border-slate-200 text-rose-500 dark:border-white/10'" class="whitespace-nowrap rounded-lg px-3 py-1.5">⚡ Line Shoot</button>
                <button type="button" @click="undoLine()" class="whitespace-nowrap rounded-lg border border-slate-200 px-2.5 py-1.5 text-slate-500 dark:border-white/10 dark:text-slate-300">Undo</button>
                <button type="button" @click="clearLines()" class="whitespace-nowrap rounded-lg border border-rose-500/30 bg-rose-500/10 px-2.5 py-1.5 text-rose-500">Hapus Garis</button>
            </div>

            <div
                x-ref="pitch"
                @pointerdown="onPitchPointerDown($event)"
                @pointermove.window="onDrag($event)"
                @pointerup.window="stopDrag()"
                :class="tool === 'drag' ? '' : 'cursor-crosshair'"
                class="relative aspect-[16/10] min-h-[280px] w-full max-h-[640px] select-none overflow-hidden rounded-xl border border-emerald-500/35 bg-gradient-to-b from-[#06150e] via-[#0b2418] to-[#06150e] touch-none sm:aspect-[2/1]"
            >
                <svg viewBox="0 0 800 400" class="pointer-events-none h-full w-full opacity-55" preserveAspectRatio="none">
                    <rect x="10" y="10" width="780" height="380" rx="8" fill="none" stroke="#22C55E" stroke-width="2.5"/>
                    <line x1="400" y1="10" x2="400" y2="390" stroke="#22C55E" stroke-width="2"/>
                    <circle cx="400" cy="200" r="55" fill="none" stroke="#22C55E" stroke-width="2"/>
                    <circle cx="400" cy="200" r="4" fill="#22C55E"/>
                    <path d="M 10 115 A 85 85 0 0 1 10 285" fill="none" stroke="#22C55E" stroke-width="2"/>
                    <rect x="10" y="160" width="22" height="80" fill="none" stroke="#22C55E" stroke-width="2"/>
                    <path d="M 790 115 A 85 85 0 0 0 790 285" fill="none" stroke="#22C55E" stroke-width="2"/>
                    <rect x="768" y="160" width="22" height="80" fill="none" stroke="#22C55E" stroke-width="2"/>
                </svg>

                <canvas wire:ignore x-ref="drawCanvas" :class="tool === 'drag' ? 'pointer-events-none z-10' : 'pointer-events-auto z-30 cursor-crosshair'" class="absolute inset-0 h-full w-full"></canvas>

                <div @pointerdown.stop.prevent="startDrag('ball', null, $event)" :style="`left: ${ball.x}%; top: ${ball.y}%;`" class="absolute z-20 flex -translate-x-1/2 -translate-y-1/2 cursor-grab select-none items-center justify-center bg-transparent text-lg leading-none drop-shadow-[0_4px_8px_rgba(0,0,0,0.75)] active:cursor-grabbing sm:text-2xl">
                    ⚽
                </div>

                @foreach($pitchPlayers as $pp)
                    @php $isSelected = $selectedPlayer && $selectedPlayer->id === $pp['id']; @endphp
                    <div wire:key="pitch-player-{{ $pp['id'] }}" @pointerdown.stop.prevent="startDrag('player', {{ $pp['id'] }}, $event)" :style="`left: ${getCoord({{ $pp['id'] }}, 'x', {{ $pp['x'] }})}%; top: ${getCoord({{ $pp['id'] }}, 'y', {{ $pp['y'] }})}%;`" class="group absolute z-10 flex -translate-x-1/2 -translate-y-1/2 cursor-grab flex-col items-center active:cursor-grabbing">
                        @if($pp['avatar_url'])
                            <img src="{{ $pp['avatar_url'] }}" alt="{{ $pp['name'] }}" class="h-10 w-10 object-contain transition-transform sm:h-14 sm:w-14 lg:h-16 lg:w-16 {{ $isSelected ? 'scale-110 drop-shadow-[0_0_12px_#a3e635]' : 'drop-shadow-[0_4px_10px_rgba(0,0,0,0.75)] group-hover:scale-105' }}">
                        @else
                            <div class="flex h-9 w-9 items-center justify-center rounded-full border-2 bg-navy-900 text-[10px] font-extrabold text-lime-400 sm:h-12 sm:w-12 sm:text-xs {{ $isSelected ? 'scale-110 border-white' : 'border-lime-400' }}">
                                {{ $pp['initials'] }}
                            </div>
                        @endif
                        <span class="pointer-events-none mt-0.5 whitespace-nowrap rounded px-1.5 py-0.5 text-[8px] font-extrabold shadow sm:text-[10px] {{ $isSelected ? 'bg-lime-400 text-[#080C14]' : 'bg-navy-950/90 text-white' }}">
                            {{ $pp['short_name'] }}
                        </span>
                    </div>
                @endforeach

                @foreach($opponents as $opp)
                    <div wire:key="pitch-opponent-{{ $opp['key'] }}" @pointerdown.stop.prevent="startDrag('opponent', '{{ $opp['key'] }}', $event)" :style="`left: ${getOpponentCoord('{{ $opp['key'] }}', 'x', {{ $opp['x'] }})}%; top: ${getOpponentCoord('{{ $opp['key'] }}', 'y', {{ $opp['y'] }})}%;`" class="group absolute z-10 flex -translate-x-1/2 -translate-y-1/2 cursor-grab flex-col items-center active:cursor-grabbing">
                        <div class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-rose-200 bg-rose-600 text-[10px] font-extrabold text-white shadow sm:h-9 sm:w-9 sm:text-xs">{{ $opp['number'] }}</div>
                        <span class="pointer-events-none mt-0.5 hidden whitespace-nowrap rounded bg-rose-950/90 px-1.5 py-0.5 text-[9px] font-bold text-rose-100 sm:block">{{ $opp['label'] }}</span>
                    </div>
                @endforeach
            </div>

            @if($players->isEmpty())
                <div class="mt-4 flex flex-col gap-3 rounded-xl border border-amber-500/30 bg-amber-500/10 p-4 text-xs sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-extrabold text-amber-500">Skuad Tim Masih Kosong (0 Pemain)</p>
                        <p class="mt-0.5 text-slate-600 dark:text-slate-300">Tambahkan anggota tim Anda terlebih dahulu (termasuk upload foto kartu) agar tampil di Coach Board.</p>
                    </div>
                    <a href="{{ route('coach.players') }}" wire:navigate class="inline-flex shrink-0 items-center justify-center rounded-lg bg-lime-400 px-4 py-2 font-extrabold text-[#080C14] hover:bg-lime-300">
                        + Tambah Anggota Tim
                    </a>
                </div>
            @endif
        </div>

        <!-- Selected Player Stats (Full width grid below) -->
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 xl:col-span-12 dark:border-white/[0.12] dark:bg-[#0D1320]/50 dark:backdrop-blur-md">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900 sm:text-base dark:text-white">Player's Stats</h3>
                @if($selectedPlayer)
                    <a href="{{ route('assessment.index', ['player' => $selectedPlayer->id]) }}" wire:navigate class="rounded-lg bg-lime-400 px-3 py-1 text-[11px] font-extrabold text-[#080C14]">Nilai Skill</a>
                @endif
            </div>

            @if($selectedPlayer)
                <div class="mt-3">
                    <select wire:model.live="selectedPlayerId" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-800 outline-none dark:border-white/10 dark:bg-white/[0.04] dark:text-white">
                        @foreach($players as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->playerProfile?->position ?? 'Flank' }})</option>
                        @endforeach
                    </select>
                </div>

                @php
                    $profile = $selectedPlayer->playerProfile;
                    $stat = $selectedPlayer->latestAssessment;
                    $overall = $stat?->overall_score ?? 0;
                    $dashOffset = 283 - (283 * $overall / 100);
                    $avatarUrl = $selectedPlayer->avatarUrl();
                @endphp

                <div class="mt-5 flex flex-col items-center text-center">
                    <div class="relative flex h-24 w-24 items-center justify-center">
                        <svg class="h-24 w-24 -rotate-90" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="45" fill="none" stroke="currentColor" stroke-width="6" class="text-slate-200 dark:text-white/10" />
                            <circle cx="50" cy="50" r="45" fill="none" stroke="#a3e635" stroke-width="6" stroke-linecap="round" stroke-dasharray="283" stroke-dashoffset="{{ $dashOffset }}" />
                        </svg>
                        @if($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="{{ $selectedPlayer->name }}" class="absolute h-16 w-16 rounded-xl object-contain">
                        @else
                            <div class="absolute flex h-16 w-16 items-center justify-center rounded-full bg-navy-800 text-lg font-extrabold text-lime-400">
                                {{ $selectedPlayer->initials() }}
                            </div>
                        @endif
                    </div>

                    <label class="mt-2 inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1 text-[11px] font-bold text-slate-700 hover:border-lime-400 dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-200">
                        <span wire:loading.remove wire:target="playerPhoto">Upload / Ganti Foto</span>
                        <span wire:loading wire:target="playerPhoto">Mengunggah...</span>
                        <input type="file" wire:model="playerPhoto" accept="image/*" class="hidden">
                    </label>

                    <h4 class="mt-2 text-sm font-extrabold text-slate-900 dark:text-white">{{ $selectedPlayer->name }}</h4>
                    <p class="text-[11px] font-semibold text-lime-400">{{ $profile?->position ?? 'Flank' }}</p>
                </div>

                <div class="mt-4 space-y-2 text-xs tabular-nums">
                    @foreach ([
                        ['Overall Rating', ($stat?->overall_score ?? 0).'/100'],
                        ['Passing Accuracy', ($stat?->passing ?? 0).'%'],
                        ['Shooting Power', ($stat?->shooting ?? 0).'/100'],
                        ['Dribbling Control', ($stat?->dribbling ?? 0).'/100'],
                        ['Stamina Fitness', ($stat?->stamina ?? 0).'%'],
                    ] as [$k, $v])
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2 dark:bg-white/[0.03]">
                            <span class="text-slate-500 dark:text-slate-400">{{ $k }}</span>
                            <span class="font-extrabold text-slate-900 dark:text-white">{{ $v }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-4 rounded-xl border border-dashed border-slate-300 p-6 text-center text-xs dark:border-white/15">
                    <p class="font-bold text-slate-700 dark:text-slate-200">Belum ada pemain di tim Anda.</p>
                    <a href="{{ route('coach.players') }}" wire:navigate class="mt-3 inline-block rounded-lg bg-lime-400 px-4 py-2 font-extrabold text-[#080C14]">+ Isi Anggota Tim</a>
                </div>
            @endif
        </div>
    </div>

    <script>
        function tacticalBoard(wire) {
            return {
                tool: 'drag',
                draggingType: null,
                draggingId: null,
                moved: false,
                draftLine: null,
                coords: wire.entangle('positions'),
                opponentCoords: wire.entangle('opponentPositions'),
                ball: wire.entangle('ballPosition'),
                lines: wire.entangle('tacticalLines'),

                init() {
                    this.$nextTick(() => this.redrawCanvas());
                    this.$watch('lines', () => this.redrawCanvas());
                    window.addEventListener('resize', () => this.redrawCanvas());
                },

                redrawCanvas() {
                    const canvas = this.$refs.drawCanvas;
                    const pitch = this.$refs.pitch;
                    if (!canvas || !pitch) return;

                    const rect = pitch.getBoundingClientRect();
                    if (rect.width === 0 || rect.height === 0) return;

                    const dpr = window.devicePixelRatio || 1;
                    canvas.width = Math.round(rect.width * dpr);
                    canvas.height = Math.round(rect.height * dpr);

                    const ctx = canvas.getContext('2d');
                    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                    ctx.clearRect(0, 0, rect.width, rect.height);

                    const allLines = Array.isArray(this.lines) ? [...this.lines] : [];
                    if (this.draftLine) {
                        allLines.push(this.draftLine);
                    }

                    for (const line of allLines) {
                        this.drawArrow(
                            ctx,
                            (line.x1 / 100) * rect.width,
                            (line.y1 / 100) * rect.height,
                            (line.x2 / 100) * rect.width,
                            (line.y2 / 100) * rect.height,
                            line.type
                        );
                    }
                },

                drawArrow(ctx, x1, y1, x2, y2, type) {
                    const dx = x2 - x1;
                    const dy = y2 - y1;
                    if (Math.hypot(dx, dy) < 4) return;

                    const angle = Math.atan2(dy, dx);
                    const headLen = type === 'shoot' ? 15 : 12;
                    const color = type === 'pass' ? '#22D3EE' : (type === 'shoot' ? '#F43F5E' : '#F59E0B');

                    ctx.save();
                    ctx.strokeStyle = color;
                    ctx.fillStyle = color;
                    ctx.lineWidth = type === 'shoot' ? 4 : 3;
                    ctx.lineCap = 'round';
                    ctx.setLineDash(type === 'move' ? [9, 6] : []);

                    ctx.beginPath();
                    ctx.moveTo(x1, y1);
                    ctx.lineTo(x2 - Math.cos(angle) * (headLen * 0.65), y2 - Math.sin(angle) * (headLen * 0.65));
                    ctx.stroke();

                    ctx.setLineDash([]);
                    ctx.beginPath();
                    ctx.moveTo(x2, y2);
                    ctx.lineTo(x2 - headLen * Math.cos(angle - Math.PI / 6), y2 - headLen * Math.sin(angle - Math.PI / 6));
                    ctx.lineTo(x2 - headLen * Math.cos(angle + Math.PI / 6), y2 - headLen * Math.sin(angle + Math.PI / 6));
                    ctx.closePath();
                    ctx.fill();
                    ctx.restore();
                },

                undoLine() {
                    if (Array.isArray(this.lines) && this.lines.length > 0) {
                        this.lines = this.lines.slice(0, -1);
                        this.redrawCanvas();
                        wire.undoTacticalLine();
                    }
                },

                clearLines() {
                    this.lines = [];
                    this.draftLine = null;
                    this.redrawCanvas();
                    wire.clearTacticalLines();
                },

                getCoord(id, axis, fallback) {
                    if (this.coords && this.coords[id] && this.coords[id][axis] !== undefined) {
                        return this.coords[id][axis];
                    }
                    return fallback;
                },

                getOpponentCoord(key, axis, fallback) {
                    if (this.opponentCoords && this.opponentCoords[key] && this.opponentCoords[key][axis] !== undefined) {
                        return this.opponentCoords[key][axis];
                    }
                    return fallback;
                },

                pitchPoint(event) {
                    const rect = this.$refs.pitch.getBoundingClientRect();
                    return {
                        x: Number(Math.max(2, Math.min(98, ((event.clientX - rect.left) / rect.width) * 100)).toFixed(1)),
                        y: Number(Math.max(4, Math.min(96, ((event.clientY - rect.top) / rect.height) * 100)).toFixed(1)),
                    };
                },

                onPitchPointerDown(event) {
                    if (this.tool === 'drag') return;
                    const pt = this.pitchPoint(event);
                    this.draggingType = 'line';
                    this.draftLine = { type: this.tool, x1: pt.x, y1: pt.y, x2: pt.x, y2: pt.y };
                    this.redrawCanvas();
                },

                startDrag(type, id, event) {
                    if (this.tool !== 'drag') {
                        const pt = this.pitchPoint(event);
                        this.draggingType = 'line';
                        this.draftLine = { type: this.tool, x1: pt.x, y1: pt.y, x2: pt.x, y2: pt.y };
                        this.redrawCanvas();
                        return;
                    }
                    this.draggingType = type;
                    this.draggingId = id;
                    this.moved = false;
                },

                onDrag(event) {
                    if (!this.draggingType || !this.$refs.pitch) return;

                    if (this.draggingType === 'line' && this.draftLine) {
                        const pt = this.pitchPoint(event);
                        this.draftLine = { ...this.draftLine, x2: pt.x, y2: pt.y };
                        this.redrawCanvas();
                        return;
                    }

                    const rect = this.$refs.pitch.getBoundingClientRect();
                    const x = Math.max(4, Math.min(96, ((event.clientX - rect.left) / rect.width) * 100));
                    const y = Math.max(6, Math.min(94, ((event.clientY - rect.top) / rect.height) * 100));

                    this.moved = true;

                    if (this.draggingType === 'ball') {
                        this.ball = { x: Number(x.toFixed(1)), y: Number(y.toFixed(1)) };
                    } else if (this.draggingType === 'player' && this.draggingId !== null) {
                        this.coords = {
                            ...this.coords,
                            [this.draggingId]: { x: Number(x.toFixed(1)), y: Number(y.toFixed(1)) }
                        };
                    } else if (this.draggingType === 'opponent' && this.draggingId !== null) {
                        this.opponentCoords = {
                            ...this.opponentCoords,
                            [this.draggingId]: { x: Number(x.toFixed(1)), y: Number(y.toFixed(1)) }
                        };
                    }
                },

                stopDrag() {
                    if (!this.draggingType) return;

                    if (this.draggingType === 'line' && this.draftLine) {
                        const dx = Math.abs(this.draftLine.x2 - this.draftLine.x1);
                        const dy = Math.abs(this.draftLine.y2 - this.draftLine.y1);
                        if (dx > 1.5 || dy > 1.5) {
                            const line = this.draftLine;
                            this.lines = [...(Array.isArray(this.lines) ? this.lines : []), line];
                            wire.addTacticalLine(line.type, line.x1, line.y1, line.x2, line.y2);
                        }
                        this.draftLine = null;
                        this.redrawCanvas();
                    } else if (this.draggingType === 'ball' && this.moved) {
                        wire.updateBallPosition(this.ball.x, this.ball.y);
                    } else if (this.draggingType === 'player' && this.draggingId !== null) {
                        if (this.moved) {
                            const pos = this.coords[this.draggingId];
                            if (pos) {
                                wire.updatePlayerPosition(this.draggingId, pos.x, pos.y);
                            }
                        } else {
                            wire.selectPlayer(this.draggingId);
                        }
                    } else if (this.draggingType === 'opponent' && this.draggingId !== null && this.moved) {
                        const pos = this.opponentCoords[this.draggingId];
                        if (pos) {
                            wire.updateOpponentPosition(this.draggingId, pos.x, pos.y);
                        }
                    }

                    this.draggingType = null;
                    this.draggingId = null;
                    this.moved = false;
                }
            };
        }
    </script>
</div>
