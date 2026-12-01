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
            <div class="mb-8" data-aos="fade-down">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-indigo-400 opacity-50"></span>
                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                    </span>
                    Admin Panel
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 flex items-center justify-center shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Semua Tiket Masuk</h1>
                </div>
                <p class="mt-2 text-sm text-white/40">Kelola dan pantau seluruh tiket yang masuk dari pengguna</p>
            </div>

            {{-- Filter --}}
            @php
                $statusTabs = ['' => 'Semua', 'pending' => 'Belum Ditugaskan', 'on_progress' => 'On Progress', 'done' => 'Done', 'rejected' => 'Ditolak'];
                $currentStatus = request('status') ?? '';
                $currentFilter = request('filter');
            @endphp
            <div class="mb-6 flex flex-wrap items-center gap-2" data-aos="fade-up">
                <div class="mr-1 inline-flex items-center gap-2 pr-3 text-sm font-medium text-white/40">
                    <svg class="h-4 w-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Status:</span>
                </div>
                @foreach($statusTabs as $value => $label)
                    <a href="{{ $value === '' ? route('admin.tickets.index') : route('admin.tickets.index', ['status' => $value]) }}"
                       class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium transition-all duration-200
                              {{ $currentStatus === $value && !$currentFilter
                                  ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white ring-1 ring-indigo-400/40 shadow-lg shadow-indigo-500/25'
                                  : 'bg-white/[0.03] text-slate-400 ring-1 ring-white/[0.08] hover:bg-white/[0.06] hover:text-white hover:ring-white/[0.15]' }}">
                        {{ $label }}
                    </a>
                @endforeach
                <span class="mx-1 hidden h-5 w-px bg-white/[0.1] sm:inline-block"></span>
                <a href="{{ route('admin.tickets.index', ['filter' => 'waiting_approval']) }}"
                   class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition-all duration-200
                          {{ $currentFilter === 'waiting_approval'
                              ? 'bg-gradient-to-r from-amber-500 to-orange-500 text-white ring-1 ring-amber-400/40 shadow-lg shadow-amber-500/25'
                              : 'bg-white/[0.03] text-slate-400 ring-1 ring-white/[0.08] hover:bg-white/[0.06] hover:text-white hover:ring-white/[0.15]' }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                    Menunggu Validasi
                    @if($validationCount > 0)
                        <span class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-amber-500/25 px-1.5 text-[10px] font-bold text-amber-200 ring-1 ring-amber-400/30">{{ $validationCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.tickets.index', ['filter' => 'spare_part']) }}"
                   class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition-all duration-200
                          {{ $currentFilter === 'spare_part'
                              ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white ring-1 ring-violet-400/40 shadow-lg shadow-violet-500/25'
                              : 'bg-white/[0.03] text-slate-400 ring-1 ring-white/[0.08] hover:bg-white/[0.06] hover:text-white hover:ring-white/[0.15]' }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-violet-400"></span>
                    Spare Part Pending
                    @if($sparePartCount > 0)
                        <span class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-violet-500/25 px-1.5 text-[10px] font-bold text-violet-200 ring-1 ring-violet-400/30">{{ $sparePartCount }}</span>
                    @endif
                </a>
            </div>

            {{-- Table --}}
            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-white/[0.06]">
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">TANGGAL</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">No. Tiket</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">User</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Subjek</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Kategori</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Status</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Teknisi</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Sisa Waktu</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.04]">
                            @forelse($tickets as $ticket)
                            <tr class="group transition-colors duration-150 hover:bg-white/[0.03]">
                                <td class="px-5 py-4 text-slate-400 text-xs whitespace-nowrap">{{ $ticket->created_at->format('d M Y, H:i:s') }}</td>
                                <td class="px-5 py-4 font-mono text-xs font-semibold text-indigo-300">{{ $ticket->ticket_number }}</td>
                                <td class="px-5 py-4 text-slate-300">{{ $ticket->user->name }}</td>
                                <td class="px-5 py-4 text-slate-200 font-medium max-w-[200px] truncate">{{ $ticket->subject }}</td>
                                <td class="px-5 py-4 text-slate-400">{{ $ticket->category->name }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        @if($ticket->status === 'pending')
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-amber-500/[0.12] text-amber-300 ring-1 ring-amber-400/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                                Belum Ditugaskan
                                            </span>
                                        @elseif($ticket->status === 'on_progress')
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-blue-500/[0.12] text-blue-300 ring-1 ring-blue-400/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                                                On Progress
                                            </span>
                                        @elseif($ticket->status === 'rejected')
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-rose-500/[0.12] text-rose-300 ring-1 ring-rose-400/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold bg-emerald-500/[0.12] text-emerald-300 ring-1 ring-emerald-400/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                                Done
                                            </span>
                                        @endif
                                        @if($ticket->status === 'on_progress' && !$ticket->waiting_approval)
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
                                        @endif
                                        @if($ticket->waiting_approval)
                                            <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold bg-amber-500/[0.15] text-amber-300 ring-1 ring-amber-400/25">
                                                Menunggu Validasi
                                            </span>
                                        @endif
                                        @if($ticket->pendingSparePartRequest)
                                            <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold bg-violet-500/[0.15] text-violet-300 ring-1 ring-violet-400/25">
                                                Spare Part Pending
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    @if($ticket->assignee)
                                        <span class="inline-flex items-center gap-2 text-slate-300">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-indigo-500/[0.15] text-[10px] font-bold text-indigo-300 ring-1 ring-indigo-400/20">{{ strtoupper(substr($ticket->assignee->name, 0, 1)) }}</span>
                                            <span class="max-w-[140px] truncate">{{ $ticket->assignee->name }}</span>
                                        </span>
                                    @else
                                        <span class="text-slate-500">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <x-ticket-countdown :ticket="$ticket" />
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.tickets.show', $ticket) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-indigo-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-indigo-500/[0.12] hover:text-indigo-200 hover:ring-indigo-400/30">
                                        Kelola
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-5 py-16 text-center">
                                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08]">
                                        <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-slate-300">Belum ada tiket masuk</p>
                                    <p class="mt-1 text-xs text-slate-500">Tiket dari pengguna akan muncul di sini.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            @if($tickets->hasPages())
                <div class="pagination-dark mt-6" data-aos="fade-up" data-aos-delay="200">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>