<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="px-4 sm:px-6 lg:px-8">

            {{-- Success Alert --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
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

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8" data-aos="fade-down">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-indigo-400 opacity-50"></span>
                            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                        </span>
                        Dashboard Tiket
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 flex items-center justify-center shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Tiket Saya</h1>
                    </div>
                    <p class="mt-2 text-sm text-white/40">Kelola dan pantau semua tiket bantuan Anda</p>
                </div>
                <a href="{{ route('user.tickets.create') }}"
                   class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500 hover:shadow-indigo-500/40">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Buat Tiket Baru
                </a>
            </div>

            {{-- Stats Cards (klik untuk filter daftar tiket) --}}
            @php
                $statusLabels = ['pending' => 'Pending', 'on_progress' => 'On Progress', 'done' => 'Done', 'rejected' => 'Ditolak'];
                $statusLabel = $status ? $statusLabels[$status] : 'Total';
                $activeCard = 'cursor-pointer ring-2 ring-indigo-400/50 shadow-lg shadow-indigo-500/20';
            @endphp
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8" data-aos="fade-up" data-aos-delay="100">
                {{-- Total --}}
                <a href="{{ route('user.tickets.index') }}" title="Tampilkan semua tiket"
                   class="glass-card glass-card-hover rounded-2xl p-5 {{ $status === null ? $activeCard : '' }}">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-500/20 to-blue-500/20 flex items-center justify-center ring-1 ring-sky-400/20 shadow-sm">
                            <svg class="w-5 h-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white leading-none">{{ $stats['total'] }}</p>
                            <p class="mt-1 text-xs text-slate-400 font-medium">Total</p>
                        </div>
                    </div>
                </a>
                {{-- Pending --}}
                <a href="{{ route('user.tickets.index', ['status' => 'pending']) }}" title="Filter tiket berstatus Pending"
                   class="glass-card glass-card-hover rounded-2xl p-5 {{ $status === 'pending' ? $activeCard : '' }}">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center ring-1 ring-amber-400/20 shadow-sm">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white leading-none">{{ $stats['pending'] }}</p>
                            <p class="mt-1 text-xs text-slate-400 font-medium">Pending</p>
                        </div>
                    </div>
                </a>
                {{-- On Progress --}}
                <a href="{{ route('user.tickets.index', ['status' => 'on_progress']) }}" title="Filter tiket berstatus On Progress"
                   class="glass-card glass-card-hover rounded-2xl p-5 {{ $status === 'on_progress' ? $activeCard : '' }}">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500/20 to-blue-500/20 flex items-center justify-center ring-1 ring-indigo-400/20 shadow-sm">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white leading-none">{{ $stats['on_progress'] }}</p>
                            <p class="mt-1 text-xs text-slate-400 font-medium">On Progress</p>
                        </div>
                    </div>
                </a>
                {{-- Done --}}
                <a href="{{ route('user.tickets.index', ['status' => 'done']) }}" title="Filter tiket berstatus Done"
                   class="glass-card glass-card-hover rounded-2xl p-5 {{ $status === 'done' ? $activeCard : '' }}">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-500/20 to-teal-500/20 flex items-center justify-center ring-1 ring-emerald-400/20 shadow-sm">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white leading-none">{{ $stats['done'] }}</p>
                            <p class="mt-1 text-xs text-slate-400 font-medium">Done</p>
                        </div>
                    </div>
                </a>
                {{-- Ditolak --}}
                <a href="{{ route('user.tickets.index', ['status' => 'rejected']) }}" title="Filter tiket berstatus Ditolak"
                   class="glass-card glass-card-hover rounded-2xl p-5 {{ $status === 'rejected' ? $activeCard : '' }}">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-500/20 to-red-500/20 flex items-center justify-center ring-1 ring-rose-400/20 shadow-sm">
                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white leading-none">{{ $stats['rejected'] }}</p>
                            <p class="mt-1 text-xs text-slate-400 font-medium">Ditolak</p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Ticket List --}}
            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="200">
{{-- Error Alert --}}
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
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
                <div class="px-6 py-4 border-b border-white/[0.06]">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-white">
                                Daftar Tiket
                                @if($status)
                                    <span class="text-sm font-medium text-slate-500"> &middot; filter <span class="text-indigo-400 font-semibold">{{ $statusLabel }}</span></span>
                                @endif
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $tickets->total() }} tiket ditemukan</p>
                        </div>
                        @if($status)
                            <a href="{{ route('user.tickets.index') }}"
                               class="btn-glow btn-shine btn-scale inline-flex shrink-0 items-center gap-2 rounded-lg bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2 text-xs font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Reset Filter
                            </a>
                        @endif
                    </div>
                </div>

                @forelse($tickets as $ticket)
                    <a href="{{ route('user.tickets.show', $ticket) }}"
                       class="group relative block border-b border-white/[0.04] px-6 py-4 transition-all duration-200 hover:bg-white/[0.03]">
                        {{-- Hover accent line --}}
                        <div class="absolute inset-y-0 left-0 w-0.5 bg-gradient-to-b from-indigo-500 to-violet-500 opacity-0 transition-opacity duration-200 group-hover:opacity-100 rounded-r"></div>

                        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                            {{-- Left: Ticket Info --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="inline-flex items-center font-mono text-[11px] font-bold text-indigo-300 bg-indigo-500/[0.1] px-2.5 py-1 rounded-md ring-1 ring-indigo-400/20">
                                        {{ $ticket->ticket_number }}
                                    </span>
                                </div>
                                <h3 class="text-sm font-semibold text-slate-200 group-hover:text-indigo-300 transition-colors truncate">{{ $ticket->subject }}</h3>
                                <div class="flex items-center gap-2 mt-1.5 text-xs text-slate-500">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                        <span>{{ $ticket->category->name }}</span>
                                    </span>
                                    <span class="w-1 h-1 rounded-full bg-slate-600"></span>
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-indigo-500/[0.1] px-2 py-1 font-medium text-indigo-300 ring-1 ring-indigo-400/20">
                                        <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-indigo-500/[0.2] text-[9px] font-bold text-indigo-100 ring-1 ring-indigo-400/30">{{ $ticket->assignee ? strtoupper(substr($ticket->assignee->name, 0, 1)) : '?' }}</span>
                                        <span>Teknisi:</span>
                                        @if($ticket->assignee)
                                            <span class="font-semibold text-indigo-200">{{ $ticket->assignee->name }}</span>
                                        @else
                                            <span class="text-slate-500">-</span>
                                        @endif
                                    </span>
                                    <span class="w-1 h-1 rounded-full bg-slate-600"></span>
                                    <span>{{ $ticket->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            {{-- Right: Status Badge + Arrow --}}
                            <div class="flex items-center gap-4 shrink-0">
                                @if($ticket->status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-amber-500/[0.12] text-amber-300 ring-1 ring-amber-400/20 shadow-sm shadow-amber-500/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400 shadow-[0_0_6px_rgba(251,191,36,0.6)]"></span>
                                        Pending
                                    </span>
                                @elseif($ticket->status === 'on_progress')
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-blue-500/[0.12] text-blue-300 ring-1 ring-blue-400/20 shadow-sm shadow-blue-500/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-400 shadow-[0_0_6px_rgba(96,165,250,0.6)] animate-pulse"></span>
                                        On Progress
                                    </span>
                                    @if(!$ticket->waiting_approval)
                                        @if($ticket->started_at)
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-emerald-500/[0.12] text-emerald-300 ring-1 ring-emerald-400/20 shadow-sm shadow-emerald-500/10">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_rgba(52,211,153,0.6)] animate-pulse"></span>
                                                Sedang Dikerjakan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-slate-500/[0.12] text-slate-300 ring-1 ring-slate-400/20 shadow-sm">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                Belum Dikerjakan
                                            </span>
                                        @endif
                                    @endif
                                @elseif($ticket->status === 'rejected')
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-rose-500/[0.12] text-rose-300 ring-1 ring-rose-400/20 shadow-sm shadow-rose-500/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-400 shadow-[0_0_6px_rgba(244,63,94,0.6)]"></span>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-emerald-500/[0.12] text-emerald-300 ring-1 ring-emerald-400/20 shadow-sm shadow-emerald-500/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_rgba(52,211,153,0.6)]"></span>
                                        Done
                                    </span>
                                @endif
                                <svg class="h-4 w-4 text-slate-600 transition-all duration-200 group-hover:text-indigo-400 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </div>
                    </a>
                @empty
                    @if($status)
                        {{-- Empty State untuk hasil filter --}}
                        <div class="px-6 py-16 text-center">
                            <div class="w-20 h-20 mx-auto mb-5 rounded-2xl bg-white/[0.04] flex items-center justify-center ring-1 ring-white/[0.08] shadow-lg">
                                <svg class="w-9 h-9 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white/80 mb-1.5">Tidak ada tiket dalam status ini.</h3>
                            <p class="text-sm text-slate-400 max-w-sm mx-auto">Belum ada tiket berstatus <span class="font-semibold text-indigo-300">{{ $statusLabel }}</span>. Gunakan tombol Reset Filter untuk menampilkan semua tiket Anda.</p>
                        </div>
                    @else
                        {{-- Empty State --}}
                        <div class="px-6 py-20 text-center">
                            <div class="w-20 h-20 mx-auto mb-5 rounded-2xl bg-white/[0.04] flex items-center justify-center ring-1 ring-white/[0.08] shadow-lg">
                                <svg class="w-9 h-9 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white/80 mb-1.5">Belum ada tiket</h3>
                            <p class="text-sm text-slate-400 mb-7 max-w-sm mx-auto">Mulai dengan membuat tiket baru untuk melaporkan kendala yang Anda alami.</p>
                            <a href="{{ route('user.tickets.create') }}"
                               class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Buat Tiket Pertama
                            </a>
                        </div>
                    @endif
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($tickets->hasPages())
                <div class="pagination-dark mt-6" data-aos="fade-up" data-aos-delay="300">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>