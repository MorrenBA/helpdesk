@php
    $iconTicket = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/></svg>';
    $iconClock = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    $iconProgress = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>';
    $iconDone = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    $iconApproval = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M9 8h6M7.5 3.75h9A2.25 2.25 0 0118.75 6v12A2.25 2.25 0 0116.5 20.25h-9A2.25 2.25 0 015.25 18V6A2.25 2.25 0 017.5 3.75z"/></svg>';
@endphp

<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="px-4 sm:px-6 lg:px-8">

            <div class="mb-8" data-aos="fade-down">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-cyan-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-cyan-300 ring-1 ring-cyan-400/[0.2]">
                    Teknisi Panel
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Dashboard</h1>
                <p class="mt-2 text-sm text-white/40">Ringkasan tiket yang ditugaskan kepada Anda</p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4" data-aos="fade-up">
                <x-stat-card big label="Total Ditugaskan" :value="$stats['total']" accent="indigo" :icon="$iconTicket" :href="route('technician.tickets.index')" />
                <x-stat-card big label="Belum Dimulai" :value="$stats['not_started']" accent="amber" :icon="$iconClock" hint="Klik Mulai Pengerjaan" :href="route('technician.tickets.index')" />
                <x-stat-card big label="Sedang Dikerjakan" :value="$stats['on_progress']" accent="blue" :icon="$iconProgress" :href="route('technician.tickets.index')" />
                <x-stat-card big label="Selesai" :value="$stats['done']" accent="emerald" :icon="$iconDone" :href="route('technician.tickets.index')" />
            </div>

            @if($stats['waiting_approval'] > 0)
                <div class="mt-5 flex items-center gap-3 rounded-2xl border border-amber-400/20 bg-amber-500/[0.08] px-5 py-4" data-aos="fade-up" data-aos-delay="50">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-500/[0.15] text-amber-300 ring-1 ring-amber-400/25">{!! $iconApproval !!}</span>
                    <p class="text-sm text-amber-200">
                        <span class="font-bold">{{ $stats['waiting_approval'] }}</span> tiket menunggu validasi admin.
                    </p>
                </div>
            @endif

            @if($stats['revision'] > 0 && $rejected->isNotEmpty())
                <div class="mt-5 glass-card overflow-hidden rounded-2xl" data-aos="fade-up" data-aos-delay="50">
                    <div class="flex items-center justify-between border-b border-white/[0.06] px-5 py-4">
                        <h2 class="flex items-center gap-2 text-sm font-bold text-white">
                            <span class="flex h-6 w-6 items-center justify-center rounded-md bg-rose-500/[0.12] ring-1 ring-rose-400/20">
                                <svg class="h-3.5 w-3.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                            </span>
                            Perlu Revisi
                        </h2>
                        <span class="rounded-full bg-rose-500/[0.12] px-2.5 py-0.5 text-[11px] font-bold text-rose-300 ring-1 ring-rose-400/20">{{ $stats['revision'] }}</span>
                    </div>
                    <div class="divide-y divide-white/[0.04]">
                        @forelse($rejected as $ticket)
                            <a href="{{ route('technician.tickets.show', $ticket) }}" class="flex items-start gap-3 px-5 py-4 transition-colors duration-150 hover:bg-white/[0.03]">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-rose-500/[0.12] text-rose-400 ring-1 ring-rose-400/20">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                        <p class="font-mono text-xs font-semibold text-rose-300">{{ $ticket->ticket_number }}</p>
                                        <span class="text-xs text-slate-500">{{ $ticket->category->name ?? '-' }}</span>
                                    </div>
                                    <p class="mt-0.5 truncate text-sm font-medium text-slate-200">{{ $ticket->subject }}</p>
                                    <p class="mt-1 text-xs leading-relaxed text-rose-200/80 line-clamp-2">
                                        <span class="font-semibold text-rose-300">Alasan penolakan:</span> {{ $ticket->rejection_reason }}
                                    </p>
                                </div>
                                <span class="mt-1 shrink-0 inline-flex items-center gap-1 rounded-lg bg-rose-500/[0.1] px-2.5 py-1 text-[11px] font-semibold text-rose-300 ring-1 ring-rose-400/20">
                                    Revisi
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </a>
                        @empty
                            <p class="px-5 py-12 text-center text-sm text-slate-500">Tidak ada tiket yang perlu direvisi.</p>
                        @endforelse
                    </div>
                </div>
            @endif

            {{-- Performance --}}
            @php($totalAssigned = max($stats['total'], 1))
            <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-3">

                <div class="glass-card overflow-hidden rounded-2xl lg:col-span-2" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center justify-between border-b border-white/[0.06] px-5 py-4">
                        <h2 class="text-sm font-bold text-white">Tiket Aktif</h2>
                        <a href="{{ route('technician.tickets.index') }}" class="text-xs font-medium text-indigo-300 transition-colors hover:text-indigo-200">Lihat semua</a>
                    </div>
                    <div class="divide-y divide-white/[0.04]">
                        @forelse($active as $ticket)
                            <a href="{{ route('technician.tickets.show', $ticket) }}" class="flex items-center justify-between gap-4 px-5 py-4 transition-colors duration-150 hover:bg-white/[0.03]">
                                <div class="min-w-0">
                                    <p class="font-mono text-xs font-semibold text-indigo-300">{{ $ticket->ticket_number }}</p>
                                    <p class="mt-1 truncate text-sm font-medium text-slate-200">{{ $ticket->subject }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $ticket->category->name ?? '-' }}</p>
                                </div>
                                @if($ticket->waiting_approval)
                                    <span class="shrink-0 rounded-full bg-amber-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-amber-300 ring-1 ring-amber-400/20">Menunggu Validasi</span>
                                @elseif($ticket->status === 'pending')
                                    <span class="shrink-0 rounded-full bg-amber-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-amber-300 ring-1 ring-amber-400/20">Pending</span>
                                @else
                                    <div class="flex shrink-0 items-center gap-1.5">
                                        <span class="rounded-full bg-blue-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-blue-300 ring-1 ring-blue-400/20">On Progress</span>
                                        @if($ticket->started_at)
                                            <span class="rounded-full bg-emerald-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-emerald-300 ring-1 ring-emerald-400/20">Sedang Dikerjakan</span>
                                        @else
                                            <span class="rounded-full bg-slate-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-slate-300 ring-1 ring-slate-400/20">Belum Dikerjakan</span>
                                        @endif
                                    </div>
                                @endif
                            </a>
                        @empty
                            <p class="px-5 py-12 text-center text-sm text-slate-500">Tidak ada tiket aktif. Kerja bagus!</p>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-5">
                    {{-- Progress --}}
                    <div class="glass-card rounded-2xl p-5" data-aos="fade-up" data-aos-delay="150">
                        <h2 class="text-sm font-bold text-white">Penyelesaian</h2>
                        <p class="mt-1 text-xs text-slate-500">Tiket yang sudah tuntas dari total penugasan</p>
                        <p class="mt-4 text-4xl font-extrabold tracking-tight text-white">{{ $stats['done'] }}<span class="ml-1 text-lg font-semibold text-slate-500">dari {{ $stats['total'] }}</span></p>
                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/[0.05]">
                            <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-400 transition-all duration-500"
                                 style="width: {{ round(($stats['done'] / $totalAssigned) * 100) }}%"></div>
                        </div>
                        <p class="mt-2 text-xs font-semibold text-emerald-300">{{ round(($stats['done'] / $totalAssigned) * 100) }}% selesai</p>
                    </div>

                    {{-- Category --}}
                    <div class="glass-card rounded-2xl p-5" data-aos="fade-up" data-aos-delay="200">
                        <h2 class="text-sm font-bold text-white">Kategori Tiket</h2>
                        <p class="mt-1 text-xs text-slate-500">Penugasan berdasarkan kategori</p>

                        <div class="mt-4 space-y-4">
                            @forelse($categories as $category)
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between gap-3">
                                        <span class="truncate text-sm font-medium text-slate-300">{{ $category->name }}</span>
                                        <span class="shrink-0 text-xs font-semibold text-slate-400">{{ $category->tickets_count }}</span>
                                    </div>
                                    <div class="h-2 overflow-hidden rounded-full bg-white/[0.05]">
                                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 transition-all duration-500"
                                             style="width: {{ min(100, round(($category->tickets_count / $totalAssigned) * 100)) }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="py-6 text-center text-sm text-slate-500">Belum ada penugasan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
