<x-app-layout>
    @php
        $myStatus = Auth::user()->technician_status;
        $stats = [
            'total' => $tickets->count(),
            'not_started' => $tickets->where('status', 'on_progress')->where('waiting_approval', false)->whereNull('started_at')->count(),
            'on_progress' => $tickets->where('status', 'on_progress')->where('waiting_approval', false)->count(),
            'waiting' => $tickets->where('waiting_approval', true)->count(),
            'done' => $tickets->where('status', 'done')->count(),
        ];
    @endphp

    <div class="relative min-h-screen py-8">
        <div class="px-4 sm:px-6 lg:px-8">

            {{-- Success Alert --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-400/20 bg-emerald-500/[0.08] px-5 py-3.5 text-sm font-medium text-emerald-300 shadow-sm backdrop-blur-xl">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 ring-1 ring-emerald-400/30">
                        <svg class="h-3 w-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    {{ session('success') }}
                    <button @click="show = false" class="ml-auto text-emerald-400/50 hover:text-emerald-300 transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{-- Error Alert --}}
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-rose-400/20 bg-rose-500/[0.08] px-5 py-3.5 text-sm font-medium text-rose-300 shadow-sm backdrop-blur-xl">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-500/20 ring-1 ring-rose-400/30">
                        <svg class="h-3 w-3 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </span>
                    {{ session('error') }}
                    <button @click="show = false" class="ml-auto text-rose-400/50 hover:text-rose-300 transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8" data-aos="fade-down">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-emerald-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-emerald-400 ring-1 ring-emerald-400/[0.2]">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-emerald-400 opacity-50"></span>
                            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        </span>
                        Panel Teknisi
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/25 ring-1 ring-emerald-400/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient-emerald">Tugas Saya</h1>
                    </div>
                    <p class="mt-2 text-sm text-white/40">Kerjakan dan selesaikan tiket yang ditugaskan kepada Anda</p>
                </div>
                <div class="inline-flex items-center gap-2.5 rounded-2xl bg-white/[0.04] px-4 py-2.5 ring-1 ring-white/[0.08]">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 text-xs font-bold text-white ring-1 ring-emerald-400/30">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    <div>
                        <p class="text-xs text-slate-400">Status kamu</p>
                        <p class="text-sm font-semibold
                            @if($myStatus === 'ready') text-emerald-400 @else text-amber-400 @endif">
                            {{ $myStatus === 'ready' ? 'Ready' : 'Sibuk' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8" data-aos="fade-up" data-aos-delay="100">
                <div class="glass-card glass-card-hover rounded-2xl p-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-500/20 to-blue-500/20 flex items-center justify-center ring-1 ring-sky-400/20 shadow-sm">
                            <svg class="w-5 h-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white leading-none">{{ $stats['total'] }}</p>
                            <p class="mt-1 text-xs text-slate-400 font-medium">Total Tugas</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card glass-card-hover rounded-2xl p-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center ring-1 ring-amber-400/20 shadow-sm">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white leading-none">{{ $stats['on_progress'] }}</p>
                            <p class="mt-1 text-xs text-slate-400 font-medium">Aktif</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card glass-card-hover rounded-2xl p-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-violet-500/20 to-purple-500/20 flex items-center justify-center ring-1 ring-violet-400/20 shadow-sm">
                            <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white leading-none">{{ $stats['waiting'] }}</p>
                            <p class="mt-1 text-xs text-slate-400 font-medium">Menunggu Validasi</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card glass-card-hover rounded-2xl p-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-500/20 to-teal-500/20 flex items-center justify-center ring-1 ring-emerald-400/20 shadow-sm">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white leading-none">{{ $stats['done'] }}</p>
                            <p class="mt-1 text-xs text-slate-400 font-medium">Selesai</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="px-6 py-4 border-b border-white/[0.06] flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-white">Daftar Tugas</h2>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $stats['total'] }} tiket ditugaskan kepada Anda</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-white/[0.06]">
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">No. Tiket</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Kategori</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Subjek</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Status</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Mulai Dikerjakan</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Sisa Waktu</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.04]">
                            @forelse($tickets as $ticket)
                            <tr class="group transition-colors duration-150 hover:bg-white/[0.03]">
                                <td class="px-5 py-4 font-mono text-xs font-semibold text-emerald-300">{{ $ticket->ticket_number }}</td>
                                <td class="px-5 py-4 text-slate-400">{{ $ticket->category->name }}</td>
                                <td class="px-5 py-4 text-slate-200 font-medium max-w-[220px] truncate">
                                    {{ $ticket->subject }}
                                    @if($ticket->rejection_reason && !$ticket->waiting_approval && $ticket->status !== 'done')
                                        <span class="mt-1 block max-w-[220px] truncate text-[11px] font-normal text-rose-300/80" title="{{ $ticket->rejection_reason }}">Alasan: {{ $ticket->rejection_reason }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @if($ticket->rejection_reason && !$ticket->waiting_approval && $ticket->status !== 'done')
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-rose-500/[0.12] text-rose-300 ring-1 ring-rose-400/20 mb-1.5">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-400 animate-pulse"></span>
                                            Perlu Revisi
                                        </span>
                                    @endif
                                    @if($ticket->waiting_approval)
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-violet-500/[0.12] text-violet-300 ring-1 ring-violet-400/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-violet-400 animate-pulse"></span>
                                            Menunggu Validasi
                                        </span>
                                    @elseif($ticket->status === 'pending')
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-amber-500/[0.12] text-amber-300 ring-1 ring-amber-400/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                            Pending
                                        </span>
                                    @elseif($ticket->status === 'on_progress')
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-blue-500/[0.12] text-blue-300 ring-1 ring-blue-400/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                                            On Progress
                                        </span>
                                        @if($ticket->started_at)
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-emerald-500/[0.12] text-emerald-300 ring-1 ring-emerald-400/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                                Sedang Dikerjakan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-slate-500/[0.12] text-slate-300 ring-1 ring-slate-400/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                Belum Dikerjakan
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-emerald-500/[0.12] text-emerald-300 ring-1 ring-emerald-400/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                            Done
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-slate-400">{{ $ticket->started_at ? $ticket->started_at->format('d M Y, H:i') : '-' }}</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <x-ticket-countdown :ticket="$ticket" />
                                </td>
                                <td class="px-5 py-4 text-right">
                                    @if($ticket->status === 'done')
                                        <a href="{{ route('technician.tickets.show', $ticket) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/[0.04] px-3.5 py-1.5 text-xs font-medium text-slate-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.06] hover:text-white hover:ring-white/[0.15]">
                                            Lihat Riwayat
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    @elseif($ticket->waiting_approval)
                                        <a href="{{ route('technician.tickets.show', $ticket) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-violet-500/[0.1] px-3.5 py-1.5 text-xs font-medium text-violet-300 ring-1 ring-violet-400/20 transition-all duration-200 hover:bg-violet-500/[0.15] hover:text-violet-200 hover:ring-violet-400/30">
                                            Lihat Detail
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    @else
                                        <a href="{{ route('technician.tickets.show', $ticket) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-500/[0.1] px-3.5 py-1.5 text-xs font-medium text-emerald-300 ring-1 ring-emerald-400/20 transition-all duration-200 hover:bg-emerald-500/[0.15] hover:text-emerald-200 hover:ring-emerald-400/30">
                                            Lihat &amp; Kerjakan
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center">
                                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08]">
                                        <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-slate-300">Belum ada tiket yang ditugaskan</p>
                                    <p class="mt-1 text-xs text-slate-500">Tiket yang ditugaskan admin akan muncul di sini.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>