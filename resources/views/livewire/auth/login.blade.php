<div class="flex min-h-screen items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center rounded-2xl bg-[#0D1320] px-4 py-2 dark:bg-transparent dark:p-0">
                <img src="{{ asset('images/futsaliq-logo.webp') }}" alt="FUTSALIQ" width="242" height="56" decoding="async" class="h-14 w-auto object-contain">
            </a>
            <h1 class="mt-4 text-2xl font-extrabold text-slate-900 dark:text-white">Masuk ke Akun Anda</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Train Smarter. Play Better.</p>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl sm:p-8 dark:border-slate-800 dark:bg-navy-900/55 dark:backdrop-blur-md">
            <form wire:submit="login" class="space-y-4">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Email</label>
                    <input type="email" wire:model="email" placeholder="nama@futsaliq.id" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                    @error('email') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Password</label>
                    <input type="password" wire:model="password" placeholder="••••••••" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 outline-none focus:border-sport-500 dark:border-slate-700 dark:bg-navy-800 dark:text-white">
                    @error('password') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-slate-600 dark:text-slate-300">
                        <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-sport-500 focus:ring-sport-500">
                        Ingat saya
                    </label>
                    <a href="{{ route('register') }}" wire:navigate class="font-semibold text-sport-500 hover:underline">Belum punya akun?</a>
                </div>

                <button type="submit" class="w-full rounded-xl bg-sport-500 py-3 text-sm font-bold text-navy-950 shadow-lg shadow-sport-500/20 transition hover:bg-sport-400">
                    <span wire:loading.remove wire:target="login">Masuk</span>
                    <span wire:loading wire:target="login">Memproses...</span>
                </button>
            </form>

            <div class="mt-6 border-t border-slate-200 pt-5 dark:border-slate-800">
                <p class="mb-3 text-center text-xs font-bold uppercase tracking-wider text-slate-400">Akses Demo Cepat (1-Klik)</p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" wire:click="demoLogin('player')" class="rounded-xl border border-sport-500/30 bg-sport-500/10 px-3 py-2 text-xs font-bold text-sport-600 transition hover:bg-sport-500/20 dark:text-sport-400">
                        Player
                    </button>
                    <button type="button" wire:click="demoLogin('coach')" class="rounded-xl border border-sky-500/30 bg-sky-500/10 px-3 py-2 text-xs font-bold text-sky-600 transition hover:bg-sky-500/20 dark:text-sky-400">
                        Coach
                    </button>
                    <button type="button" wire:click="demoLogin('admin')" class="rounded-xl border border-amber-500/30 bg-amber-500/10 px-3 py-2 text-xs font-bold text-amber-600 transition hover:bg-amber-500/20 dark:text-amber-400">
                        Admin
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
