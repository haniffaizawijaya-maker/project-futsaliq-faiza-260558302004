<div class="flex min-h-screen items-center justify-center px-4 py-12">
    <div class="w-full max-w-lg">
        <div class="mb-8 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center rounded-2xl bg-[#0D1320] px-4 py-2 dark:bg-transparent dark:p-0">
                <img src="{{ asset('images/futsaliq-logo.webp') }}" alt="FUTSALIQ" width="242" height="56" decoding="async" class="h-14 w-auto object-contain">
            </a>
            <h1 class="mt-4 text-2xl font-extrabold text-slate-900 dark:text-white">Registrasi Tim &amp; Akun Futsal</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Daftarkan tim futsal 5v5 Anda atau bergabung sebagai pemain/pelatih</p>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl sm:p-8 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <!-- Mode Tabs -->
            <div class="mb-6 grid grid-cols-3 gap-1.5 rounded-2xl bg-slate-100 p-1.5 text-xs font-bold dark:bg-navy-800">
                <button type="button" wire:click="setMode('team')"
                    class="rounded-xl py-2.5 transition {{ $mode === 'team' ? 'bg-sport-500 text-navy-950 shadow' : 'text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white' }}">
                    Daftar Tim Baru
                </button>
                <button type="button" wire:click="setMode('player')"
                    class="rounded-xl py-2.5 transition {{ $mode === 'player' ? 'bg-sport-500 text-navy-950 shadow' : 'text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white' }}">
                    Gabung Pemain
                </button>
                <button type="button" wire:click="setMode('coach')"
                    class="rounded-xl py-2.5 transition {{ $mode === 'coach' ? 'bg-sport-500 text-navy-950 shadow' : 'text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white' }}">
                    Akun Pelatih
                </button>
            </div>

            @if($pendingNotice)
                <div class="mb-5 rounded-2xl border border-amber-400/40 bg-amber-500/10 p-4 text-xs text-amber-800 dark:text-amber-200">
                    <p class="font-bold">Menunggu Persetujuan Admin</p>
                    <p class="mt-1 leading-relaxed">{{ $pendingNotice }}</p>
                    <a href="{{ route('login') }}" wire:navigate class="mt-3 inline-flex items-center rounded-xl bg-amber-400 px-3.5 py-2 text-[11px] font-extrabold text-navy-950 hover:bg-amber-300">
                        Ke Halaman Login →
                    </a>
                </div>
            @endif

            <form wire:submit="register" class="space-y-4">
                @if($mode === 'team')
                    <div class="space-y-4 rounded-2xl border border-sport-500/25 bg-sport-500/5 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-sport-500">Informasi Tim Futsal 5v5</p>
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-xs font-bold text-slate-600 dark:text-slate-300">Nama Tim</label>
                                <input type="text" wire:model="team_name" placeholder="Contoh: Garuda Futsal Club" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                                @error('team_name') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-bold text-slate-600 dark:text-slate-300">Kode (3 Huruf)</label>
                                <input type="text" wire:model="short_code" placeholder="GFC" maxlength="10" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm uppercase text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                            </div>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-bold text-slate-600 dark:text-slate-300">Kota / Basecamp</label>
                                <input type="text" wire:model="city" placeholder="Contoh: Bandung" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-bold text-slate-600 dark:text-slate-300">Lapangan Kandang</label>
                                <input type="text" wire:model="home_court" placeholder="GOR Futsal Indoor" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                            </div>
                        </div>
                    </div>
                @endif

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        {{ $mode === 'team' ? 'Nama Pelatih / Manajer Tim' : 'Nama Lengkap' }}
                    </label>
                    <input type="text" wire:model="name" placeholder="Contoh: Coach Dimas / Hanif Faiza" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                    @error('name') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Email</label>
                    <input type="email" wire:model="email" placeholder="nama@email.com" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                    @error('email') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                </div>

                @if($mode === 'player')
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="sm:col-span-1">
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Pilih Tim</label>
                            <select wire:model="team_id" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                                <option value="">-- Pilih Tim --</option>
                                @foreach($teams as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                            @error('team_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Posisi</label>
                            <select wire:model="position" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                                <option value="Kiper">Kiper</option>
                                <option value="Anchor">Anchor</option>
                                <option value="Flank Kanan">Flank Kanan</option>
                                <option value="Flank Kiri">Flank Kiri</option>
                                <option value="Pivot">Pivot</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">No. Punggung</label>
                            <input type="number" min="1" max="99" wire:model="jersey_number" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                        </div>
                    </div>
                @endif

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Password</label>
                        <input type="password" wire:model="password" placeholder="Minimal 6 karakter" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                        @error('password') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Konfirmasi Password</label>
                        <input type="password" wire:model="password_confirmation" placeholder="Ulangi password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                    </div>
                </div>

                <button type="submit" class="w-full rounded-xl bg-sport-500 py-3 text-sm font-bold text-navy-950 shadow-lg shadow-sport-500/20 transition hover:bg-sport-400">
                    @if($mode === 'team')
                        Daftarkan Tim &amp; Masuk Coach Board
                    @elseif($mode === 'player')
                        Ajukan Gabung Tim (Menunggu Accept Admin)
                    @else
                        Daftar Sekarang
                    @endif
                </button>
            </form>

            <p class="mt-5 text-center text-xs text-slate-500 dark:text-slate-400">
                Sudah punya akun? <a href="{{ route('login') }}" wire:navigate class="font-bold text-sport-500 hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
