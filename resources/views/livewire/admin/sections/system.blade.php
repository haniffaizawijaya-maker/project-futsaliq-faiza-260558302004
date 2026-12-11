@if($section === 'notifications')
    <div class="grid gap-5 lg:grid-cols-12">
        <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5 lg:col-span-5">
            <h2 class="text-base font-extrabold text-white">Send / Broadcast Notification</h2>
            <p class="text-xs text-[#929B94]">Kirim pengumuman ke seluruh pengguna atau target role tertentu.</p>

            <form wire:submit="sendNotification" class="mt-4 space-y-3 text-xs">
                <div>
                    <label class="mb-1 block font-bold uppercase text-[#929B94]">Judul Notifikasi</label>
                    <input type="text" wire:model="notifTitle" placeholder="Contoh: Jadwal Uji Coba Akhir Pekan" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3.5 py-2.5 text-white outline-none focus:border-[#B6FF3B]">
                    @error('notifTitle') <p class="mt-1 text-rose-400">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="mb-1 block font-bold uppercase text-[#929B94]">Target Role</label>
                        <select wire:model="notifTargetRole" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2.5 text-white outline-none">
                            <option value="all">Semua Pengguna</option>
                            <option value="player">Player</option>
                            <option value="coach">Coach</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block font-bold uppercase text-[#929B94]">Tipe</label>
                        <select wire:model="notifType" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3 py-2.5 text-white outline-none">
                            <option value="info">Info</option>
                            <option value="training">Training</option>
                            <option value="match">Match</option>
                            <option value="alert">Alert</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="mb-1 block font-bold uppercase text-[#929B94]">Pesan</label>
                    <textarea wire:model="notifMessage" rows="3" placeholder="Tulis isi pesan notifikasi..." class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3.5 py-2.5 text-white outline-none focus:border-[#B6FF3B]"></textarea>
                    @error('notifMessage') <p class="mt-1 text-rose-400">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#B6FF3B] py-2.5 font-extrabold text-[#080B0A] hover:bg-[#6DCE35]">Kirim Notifikasi</button>
            </form>
        </div>

        <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5 lg:col-span-7">
            <h3 class="mb-3 text-sm font-extrabold text-white">Notification History</h3>
            <div class="max-h-96 space-y-2.5 overflow-y-auto pr-1 text-xs">
                @forelse($notifications as $n)
                    <div class="flex items-start justify-between gap-3 rounded-xl border border-[#27332B] bg-[#101512] p-3">
                        <div class="min-w-0">
                            <p class="font-bold text-white">{{ $n->title }} <span class="text-[10px] text-[#929B94]">→ {{ $n->user?->name ?? 'User' }}</span></p>
                            <p class="mt-0.5 text-[#929B94]">{{ $n->message }}</p>
                        </div>
                        <span class="shrink-0 rounded-md px-2 py-0.5 text-[10px] font-bold {{ $n->is_read ? 'bg-[#151C18] text-[#929B94]' : 'bg-[#B6FF3B]/15 text-[#B6FF3B]' }}">
                            {{ $n->is_read ? 'Read' : 'Unread' }}
                        </span>
                    </div>
                @empty
                    <p class="py-8 text-center text-[#929B94]">Belum ada riwayat notifikasi.</p>
                @endforelse
            </div>
        </div>
    </div>

@elseif($section === 'feedback')
    <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-white">Feedback &amp; Reports</h2>
                <p class="text-xs text-[#929B94]">Ringkasan laporan penilaian pemain dan umpan balik pelatih.</p>
            </div>
            <a href="{{ route('report.export') }}" class="rounded-xl bg-[#B6FF3B] px-4 py-2 text-xs font-extrabold text-[#080B0A]">Export CSV Report</a>
        </div>
        <div class="mt-4 space-y-2.5 text-xs">
            @forelse($aiReports as $rep)
                <div class="rounded-xl border border-[#27332B] bg-[#101512] p-3.5">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-white">{{ $rep->player?->name ?? 'Pemain' }} • <span class="text-[#B6FF3B]">{{ $rep->weakness_skill ?? $rep->strength_skill ?? 'Fokus Latihan' }}</span></span>
                        <span class="text-[11px] text-[#929B94]">{{ $rep->created_at?->format('d M Y H:i') }}</span>
                    </div>
                    <p class="mt-1 text-[#929B94]">{{ $rep->summary }}</p>
                </div>
            @empty
                <p class="py-8 text-center text-[#929B94]">Belum ada laporan masuk.</p>
            @endforelse
        </div>
    </div>

@elseif($section === 'analytics')
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5">
            <div>
                <h2 class="text-base font-extrabold text-white">Analytics &amp; Reports</h2>
                <p class="text-xs text-[#929B94]">Ekspor statistik performa pemain, tim, pertandingan, dan penggunaan AI.</p>
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="window.print()" class="rounded-xl border border-[#27332B] bg-[#101512] px-4 py-2 text-xs font-bold text-white hover:border-[#B6FF3B]">Export PDF / Print</button>
                <a href="{{ route('report.export') }}" class="rounded-xl bg-[#B6FF3B] px-4 py-2 text-xs font-extrabold text-[#080B0A]">Export Excel / CSV</a>
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-4"><p class="text-[11px] font-bold uppercase text-[#929B94]">Total Assessments</p><p class="mt-1 text-2xl font-extrabold text-[#B6FF3B]">{{ $stats['assessments'] }}</p></div>
            <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-4"><p class="text-[11px] font-bold uppercase text-[#929B94]">Avg Player Score</p><p class="mt-1 text-2xl font-extrabold text-white">{{ $stats['avg_score'] }}/100</p></div>
            <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-4"><p class="text-[11px] font-bold uppercase text-[#929B94]">Training Schedules</p><p class="mt-1 text-2xl font-extrabold text-[#6DCE35]">{{ $stats['schedules'] }}</p></div>
            <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-4"><p class="text-[11px] font-bold uppercase text-[#929B94]">Matches Recorded</p><p class="mt-1 text-2xl font-extrabold text-sky-400">{{ $stats['matches'] }}</p></div>
        </div>
    </div>

@elseif($section === 'logs')
    <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5">
        <h2 class="text-base font-extrabold text-white">Activity Logs</h2>
        <p class="text-xs text-[#929B94]">Audit trail aktivitas admin: Create, Update, Delete, Role Changes, dan Pengaturan.</p>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#27332B] text-[#929B94]">
                        <th class="pb-3 font-bold uppercase">Waktu</th>
                        <th class="pb-3 font-bold uppercase">Admin</th>
                        <th class="pb-3 font-bold uppercase">Aktivitas</th>
                        <th class="pb-3 font-bold uppercase">Target</th>
                        <th class="pb-3 font-bold uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#27332B]/60">
                    @forelse($activityLogs as $log)
                        <tr>
                            <td class="py-3 text-[#929B94]">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                            <td class="py-3 font-bold text-white">{{ $log->admin_name }}</td>
                            <td class="py-3 font-semibold text-[#B6FF3B]">{{ $log->action }}</td>
                            <td class="py-3 text-slate-300">{{ $log->target }}</td>
                            <td class="py-3"><span class="rounded bg-[#6DCE35]/20 px-2 py-0.5 text-[10px] font-bold text-[#B6FF3B]">{{ strtoupper($log->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-[#929B94]">Belum ada log aktivitas admin.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@elseif($section === 'security')
    <div class="space-y-5">
        <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5">
            <h2 class="text-base font-extrabold text-white">Security Center — Role &amp; Account Verification</h2>
            <p class="text-xs text-[#929B94]">Kelola hak akses pengguna (Player, Coach, Admin) serta aktivasi/verifikasi akun.</p>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#27332B] text-[#929B94]">
                            <th class="pb-3 font-bold uppercase">Nama</th>
                            <th class="pb-3 font-bold uppercase">Email</th>
                            <th class="pb-3 font-bold uppercase">Role</th>
                            <th class="pb-3 font-bold uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#27332B]/60">
                        @foreach($users as $u)
                            <tr>
                                <td class="py-3 font-bold text-white">{{ $u->name }}</td>
                                <td class="py-3 text-[#929B94]">{{ $u->email }}</td>
                                <td class="py-3">
                                    <select wire:change="updateRole({{ $u->id }}, $event.target.value)" class="rounded-lg border border-[#27332B] bg-[#101512] px-2.5 py-1 text-xs font-semibold text-white">
                                        <option value="player" @selected($u->role === 'player')>Player</option>
                                        <option value="coach" @selected($u->role === 'coach')>Coach</option>
                                        <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                    </select>
                                </td>
                                <td class="py-3">
                                    <button wire:click="toggleActive({{ $u->id }})" class="rounded-lg px-2.5 py-1 text-[11px] font-bold {{ $u->is_active ? 'bg-[#6DCE35]/20 text-[#B6FF3B]' : 'bg-rose-500/20 text-rose-400' }}">
                                        {{ $u->is_active ? 'Aktif / Verified' : 'Nonaktif' }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5">
            <h3 class="mb-3 text-sm font-extrabold text-white">Active Sessions ({{ $activeSessions->count() }})</h3>
            <div class="space-y-2 text-xs">
                @forelse($activeSessions as $sess)
                    <div class="flex items-center justify-between rounded-xl border border-[#27332B] bg-[#101512] px-3.5 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-white">IP: {{ $sess->ip_address ?? '127.0.0.1' }} <span class="text-[#929B94]">• User ID: {{ $sess->user_id ?? 'Guest' }}</span></p>
                            <p class="truncate text-[11px] text-[#929B94]">{{ \Illuminate\Support\Str::limit($sess->user_agent ?? '-', 70) }}</p>
                        </div>
                        <span class="shrink-0 text-[11px] font-bold text-[#B6FF3B]">{{ \Carbon\Carbon::createFromTimestamp($sess->last_activity)->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-xs text-[#929B94]">Tidak ada sesi aktif di database.</p>
                @endforelse
            </div>
        </div>
    </div>

@elseif($section === 'settings')
    <div class="rounded-2xl border border-[#27332B] bg-[#151C18]/90 p-5">
        <h2 class="text-base font-extrabold text-white">System Settings</h2>
        <p class="text-xs text-[#929B94]">Informasi produk FUTSALIQ, konfigurasi email, tema, dan pemeliharaan sistem.</p>

        <form wire:submit="saveSettings" class="mt-4 grid gap-4 sm:grid-cols-2 text-xs">
            <div>
                <label class="mb-1 block font-bold uppercase text-[#929B94]">Nama Website</label>
                <input type="text" wire:model="siteName" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3.5 py-2.5 text-white outline-none focus:border-[#B6FF3B]">
            </div>
            <div>
                <label class="mb-1 block font-bold uppercase text-[#929B94]">Tagline</label>
                <input type="text" wire:model="siteTagline" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3.5 py-2.5 text-white outline-none focus:border-[#B6FF3B]">
            </div>
            <div>
                <label class="mb-1 block font-bold uppercase text-[#929B94]">Email Pengirim</label>
                <input type="email" wire:model="mailFrom" class="w-full rounded-xl border border-[#27332B] bg-[#101512] px-3.5 py-2.5 text-white outline-none focus:border-[#B6FF3B]">
            </div>
            <div class="flex items-center justify-between rounded-xl border border-[#27332B] bg-[#101512] px-4 py-3">
                <div>
                    <p class="font-bold text-white">Maintenance Mode (Preview)</p>
                    <p class="text-[11px] text-[#929B94]">Tandai status sistem sedang pemeliharaan.</p>
                </div>
                <input type="checkbox" wire:model="maintenanceMode" class="h-4 w-4 accent-[#B6FF3B]">
            </div>
            <div class="sm:col-span-2 flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-[#B6FF3B] px-5 py-2.5 font-extrabold text-[#080B0A] hover:bg-[#6DCE35]">Simpan Pengaturan</button>
                <button type="button" wire:click="clearSystemCache" class="rounded-xl border border-[#27332B] bg-[#101512] px-5 py-2.5 font-bold text-white hover:border-[#B6FF3B]">Bersihkan View Cache</button>
                <button type="button" onclick="window.futsaliqTheme.toggle()" class="rounded-xl border border-[#27332B] bg-[#101512] px-5 py-2.5 font-bold text-[#B6FF3B]">Toggle Dark/Light Theme</button>
            </div>
        </form>
    </div>
@endif
