@php
    $iconTicket = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/></svg>';
    $iconClock = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    $iconProgress = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>';
    $iconDone = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    $iconUser = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>';
    $iconApproval = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M9 8h6M7.5 3.75h9A2.25 2.25 0 0118.75 6v12A2.25 2.25 0 0116.5 20.25h-9A2.25 2.25 0 015.25 18V6A2.25 2.25 0 017.5 3.75z"/></svg>';

    $statusData = [
        ['label' => 'Belum Ditugaskan', 'value' => $stats['pending'], 'color' => '#f59e0b'],
        ['label' => 'On Progress', 'value' => $stats['on_progress'], 'color' => '#3b82f6'],
        ['label' => 'Done', 'value' => $stats['done'], 'color' => '#10b981'],
        ['label' => 'Ditolak', 'value' => $stats['rejected'], 'color' => '#f43f5e'],
    ];

    // Persentase bulat dengan metode largest remainder agar seluruh segmen
    // selalu berjumlah tepat 100%.
    $statusPercent = [];
    if ($stats['total'] > 0) {
        $raw = array_map(fn ($item) => $item['value'] * 100 / $stats['total'], $statusData);
        $whole = array_map(fn ($f) => (int) floor($f), $raw);
        $leftover = 100 - array_sum($whole);

        $byFrac = [];
        foreach ($raw as $i => $f) {
            $byFrac[] = ['index' => $i, 'frac' => $f - floor($f)];
        }
        usort($byFrac, fn ($a, $b) => $b['frac'] <=> $a['frac']);

        // range() saat end < start akan menghitung mundur, jadi pakai for biasa.
        for ($i = 0; $i < $leftover; $i++) {
            $whole[$byFrac[$i % count($byFrac)]['index']]++;
        }

        foreach ($statusData as $i => $item) {
            $statusPercent[] = $item + ['percent' => $whole[$i]];
        }
    }
@endphp

<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-6" data-aos="fade-down">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-indigo-400 opacity-50"></span>
                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                    </span>
                    Admin Panel
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Dashboard</h1>
                <p class="mt-2 text-sm text-white/40">Ringkasan aktivitas tiket dan kesiapan teknisi</p>
            </div>

            @if($stats['waiting_approval'] > 0)
                <a href="{{ route('admin.tickets.index', ['filter' => 'waiting_approval']) }}"
                   class="group mb-6 flex items-center gap-3 rounded-2xl border border-amber-400/25 bg-amber-500/[0.08] px-5 py-4 transition-colors duration-200 hover:bg-amber-500/[0.14]" data-aos="fade-up">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-500/[0.15] text-amber-300 ring-1 ring-amber-400/25">{!! $iconApproval !!}</span>
                    <p class="text-sm text-amber-200">
                        <span class="font-bold">{{ $stats['waiting_approval'] }}</span> tiket menunggu validasi. Klik untuk meninjau.
                    </p>
                    <svg class="ml-auto h-4 w-4 shrink-0 text-amber-300 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            @endif

            {{-- Toolbar laporan: baris kendali sendiri, sejajar penuh dan terpisah dari kartu statistik --}}
            <div class="glass-card rounded-2xl" data-aos="fade-up"
                 x-data="{
                     mode: '{{ old('mode', 'month') }}',
                     printing: false,
                     error: '',
                     async submitReport() {
                         this.error = '';
                         this.printing = true;
                         try {
                             const params = new URLSearchParams(new FormData(this.$refs.reportForm));
                             const res = await fetch('{{ route('admin.tickets.report') }}?' + params, {
                                 headers: { 'Accept': 'application/json' }
                             });
                             if (!res.ok) {
                                 if (res.status === 422) {
                                     const body = await res.json().catch(() => null);
                                     this.error = body && body.errors
                                         ? Object.values(body.errors).flat().join(' ')
                                         : 'Parameter laporan tidak valid.';
                                 } else {
                                     this.error = 'Gagal membuat PDF (kode ' + res.status + '). Silakan coba lagi.';
                                 }
                                 return;
                             }
                             const blob = await res.blob();
                             const url = URL.createObjectURL(blob);
                             const link = document.createElement('a');
                             link.href = url;
                             const disposition = res.headers.get('Content-Disposition') || '';
                             const match = disposition.match(/filename\*?=(?:UTF-8'')?([^;]+)/i);
                             link.download = match ? match[1].trim().replace(/^[\x22']|[\x22']$/g, '') : 'laporan-tiket.pdf';
                             document.body.appendChild(link);
                             link.click();
                             link.remove();
                             setTimeout(() => URL.revokeObjectURL(url), 30000);
                         } catch (e) {
                             this.error = 'Terjadi kesalahan saat mengunduh laporan. Periksa koneksi lalu coba lagi.';
                         } finally {
                             this.printing = false;
                         }
                     }
                 }">
                <form x-ref="reportForm" @submit.prevent="submitReport"
                      class="flex flex-col gap-5 p-4 sm:p-5 xl:flex-row xl:items-end xl:gap-6">
                    <input type="hidden" name="mode" x-bind:value="mode">

                    {{-- Identitas toolbar --}}
                    <div class="flex items-center gap-3 xl:w-56 xl:shrink-0">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500/[0.12] text-rose-300 ring-1 ring-rose-400/20">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-white">Laporan Tiket</p>
                            <p class="text-xs text-slate-400">Cetak rekap ke PDF</p>
                        </div>
                    </div>

                    {{-- Pemilih mode: tab state dengan satu indikator aktif yang tegas --}}
                    <div class="xl:w-60 xl:shrink-0">
                        <label class="mb-1.5 block text-[10px] font-semibold uppercase tracking-widest text-slate-500">Mode Laporan</label>
                        <div class="relative grid w-full grid-cols-2 rounded-xl bg-white/[0.05] p-1 ring-1 ring-white/[0.08]"
                             role="tablist" aria-label="Mode laporan">
                            <span class="pointer-events-none absolute inset-y-1 left-1 w-[calc(50%-0.25rem)] rounded-lg bg-gradient-to-r from-indigo-600 to-violet-600 shadow-lg shadow-indigo-500/30 ring-1 ring-indigo-400/30 transition-transform duration-300 ease-out"
                                  :class="mode === 'date' ? 'translate-x-full' : 'translate-x-0'"></span>
                            <button type="button" id="tab-month" role="tab" @click="mode = 'month'"
                                    aria-controls="panel-month" :aria-selected="mode === 'month'"
                                    class="relative z-10 rounded-lg px-4 py-2 text-xs font-semibold tracking-wide transition-colors duration-200"
                                    :class="mode === 'month' ? 'text-white' : 'text-slate-400 hover:text-slate-200'">Per Bulan</button>
                            <button type="button" id="tab-date" role="tab" @click="mode = 'date'"
                                    aria-controls="panel-date" :aria-selected="mode === 'date'"
                                    class="relative z-10 rounded-lg px-4 py-2 text-xs font-semibold tracking-wide transition-colors duration-200"
                                    :class="mode === 'date' ? 'text-white' : 'text-slate-400 hover:text-slate-200'">Per Tanggal</button>
                        </div>
                    </div>

                    {{-- Parameter periode --}}
                    <div class="flex-1">
                        {{-- Per bulan --}}
                        <div id="panel-month" role="tabpanel" aria-labelledby="tab-month"
                             x-show="mode === 'month'" x-cloak
                             class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:max-w-sm">
                            <div>
                                <label for="report_month" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-widest text-slate-500">Bulan</label>
                                <select name="month" id="report_month" class="glass-select !py-2.5 !text-sm">
                                    @foreach($reportMonths as $i => $reportMonthName)
                                        <option value="{{ $i + 1 }}" @selected((int) old('month', now()->month) == $i + 1) class="bg-[#0d1526]">{{ $reportMonthName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="report_year" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-widest text-slate-500">Tahun</label>
                                <select name="year" id="report_year" class="glass-select !py-2.5 !text-sm">
                                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                                        <option value="{{ $y }}" @selected((int) old('year', now()->year) == $y) class="bg-[#0d1526]">{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        {{-- Per tanggal --}}
                        <div id="panel-date" role="tabpanel" aria-labelledby="tab-date"
                             x-show="mode === 'date'" x-cloak
                             class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:max-w-sm">
                            <div>
                                <label for="report_from" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-widest text-slate-500">Dari Tanggal</label>
                                <input type="date" name="from" id="report_from"
                                       value="{{ old('from', now()->startOfMonth()->toDateString()) }}"
                                       max="{{ now()->toDateString() }}"
                                       class="glass-input !py-2.5 !text-sm">
                            </div>
                            <div>
                                <label for="report_to" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-widest text-slate-500">Sampai Tanggal</label>
                                <input type="date" name="to" id="report_to"
                                       value="{{ old('to', now()->toDateString()) }}"
                                       max="{{ now()->toDateString() }}"
                                       class="glass-input !py-2.5 !text-sm">
                            </div>
                        </div>

                        @error('mode')<p class="mt-2 text-xs font-medium text-rose-300">{{ $message }}</p>@enderror
                        @error('month')<p class="mt-2 text-xs font-medium text-rose-300">{{ $message }}</p>@enderror
                        @error('year')<p class="mt-2 text-xs font-medium text-rose-300">{{ $message }}</p>@enderror
                        @error('from')<p class="mt-2 text-xs font-medium text-rose-300">{{ $message }}</p>@enderror
                        @error('to')<p class="mt-2 text-xs font-medium text-rose-300">{{ $message }}</p>@enderror
                    </div>

                    {{-- Aksi utama --}}
                    <div class="flex flex-col gap-3 shrink-0">
                        <button type="submit" :disabled="printing"
                            class="btn-glow btn-scale inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-600 to-orange-600 px-5 py-3 text-sm font-semibold tracking-wide text-white shadow-lg shadow-rose-500/25 ring-1 ring-rose-400/25 transition-all duration-200 hover:from-rose-500 hover:to-orange-500 hover:shadow-rose-500/40 active:scale-[0.97] disabled:cursor-not-allowed disabled:opacity-60">
                            <svg x-show="!printing" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <svg x-show="printing" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span x-text="printing ? 'Mencetak...' : 'Cetak Laporan'">Cetak Laporan</span>
                        </button>
                        <p x-show="error" x-cloak x-text="error"
                           class="text-xs font-medium text-rose-300 xl:w-56"></p>
                    </div>
                </form>
            </div>

            {{-- Kelompok 1: metrik utama tiket --}}
            <div class="mb-5 mt-8 flex flex-wrap items-center gap-x-3 gap-y-1" data-aos="fade-up">
                <span class="h-6 w-1.5 rounded-full bg-gradient-to-b from-indigo-500 to-violet-500"></span>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Status Tiket</h2>
                <span class="text-xs text-slate-500">Ringkasan seluruh tiket yang masuk</span>
            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4" data-aos="fade-up" data-aos-delay="50">
                <x-stat-card big label="Total Tiket" unit="tiket" :value="$stats['total']" accent="indigo" :icon="$iconTicket" hint="Seluruh tiket masuk" :href="route('admin.tickets.index')" />
                <x-stat-card big label="Belum Ditugaskan" unit="tiket" :value="$stats['pending']" accent="amber" :icon="$iconClock" hint="Tiket baru, belum didelegasikan ke teknisi" :href="route('admin.tickets.index', ['status' => 'pending'])" />
                <x-stat-card big label="On Progress" unit="tiket" :value="$stats['on_progress']" accent="blue" :icon="$iconProgress" hint="Sedang diproses" :href="route('admin.tickets.index', ['status' => 'on_progress'])" />
                <x-stat-card big label="Selesai" unit="tiket" :value="$stats['done']" accent="emerald" :icon="$iconDone" hint="Tiket sudah tuntas" :href="route('admin.tickets.index', ['status' => 'done'])" />
            </div>

            {{-- Kelompok 2: metrik operasional teknisi --}}
            <div class="mb-5 mt-8 flex flex-wrap items-center gap-x-3 gap-y-1" data-aos="fade-up" data-aos-delay="100">
                <span class="h-6 w-1.5 rounded-full bg-gradient-to-b from-cyan-500 to-teal-500"></span>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Operasional Teknisi</h2>
                <span class="text-xs text-slate-500">Ketersediaan tim teknisi</span>
            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3" data-aos="fade-up" data-aos-delay="150">
                <x-stat-card big label="Teknisi Siap" unit="orang" :value="$techStats['ready']" accent="emerald" :icon="$iconUser" :hint="'Siap menerima penugasan' . ($techStats['total'] > 0 ? ' dari '.$techStats['total'].' teknisi' : '')" :href="route('admin.technicians.index')" />
                <x-stat-card big label="Teknisi Sibuk" unit="orang" :value="$techStats['busy']" accent="rose" :icon="$iconUser" hint="Sedang mengerjakan tiket" :href="route('admin.technicians.index')" />
                <x-stat-card big label="Total Teknisi" unit="orang" :value="$techStats['total']" accent="indigo" :icon="$iconUser" hint="Seluruh akun teknisi" :href="route('admin.technicians.index')" />
            </div>

            {{-- Detail --}}
            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-3">

                {{-- Recent tickets --}}
                <div class="glass-card overflow-hidden rounded-2xl lg:col-span-2" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center justify-between border-b border-white/[0.06] px-5 py-4">
                        <h2 class="text-sm font-bold text-white">Tiket Terbaru</h2>
                        <a href="{{ route('admin.tickets.index') }}" class="text-xs font-medium text-indigo-300 transition-colors hover:text-indigo-200">Lihat semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-white/[0.06]">
                                    <th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-widest text-slate-500">TANGGAL</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-widest text-slate-500">No. Tiket</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-widest text-slate-500">User</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Subjek</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/[0.04]">
                                @forelse($recent as $ticket)
                                    <tr class="transition-colors duration-150 hover:bg-white/[0.03]">
                                        <td class="px-5 py-3.5 text-slate-400 text-xs whitespace-nowrap">{{ $ticket->created_at->format('d M Y, H:i') }}</td>
                                        <td class="px-5 py-3.5">
                                            <a href="{{ route('admin.tickets.show', $ticket) }}" class="font-mono text-xs font-semibold text-indigo-300 transition-colors hover:text-indigo-200">{{ $ticket->ticket_number }}</a>
                                        </td>
                                        <td class="px-5 py-3.5 text-slate-300">{{ $ticket->user->name ?? '-' }}</td>
                                        <td class="max-w-[220px] truncate px-5 py-3.5 font-medium text-slate-200">{{ $ticket->subject }}</td>
                                        <td class="px-5 py-3.5">
                                            @if($ticket->status === 'pending')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-amber-300 ring-1 ring-amber-400/20">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span> Belum Ditugaskan
                                                </span>
                                            @elseif($ticket->status === 'on_progress')
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-blue-300 ring-1 ring-blue-400/20">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span> On Progress
                                                    </span>
                                                    @if($ticket->started_at)
                                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-emerald-300 ring-1 ring-emerald-400/20">Sedang Dikerjakan</span>
                                                    @else
                                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-slate-300 ring-1 ring-slate-400/20">Belum Dikerjakan</span>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-emerald-300 ring-1 ring-emerald-400/20">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Done
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada tiket masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Waiting approval --}}
                <div class="glass-card rounded-2xl overflow-hidden lg:col-span-1" data-aos="fade-up" data-aos-delay="250">
                    <div class="flex items-center justify-between border-b border-white/[0.06] px-5 py-4">
                        <div>
                            <h2 class="text-sm font-bold text-white">Menunggu Validasi</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Hasil kerja teknisi menunggu ditinjau admin</p>
                        </div>
                        <span class="rounded-full bg-amber-500/[0.12] px-2.5 py-0.5 text-[11px] font-bold text-amber-300 ring-1 ring-amber-400/20">{{ $stats['waiting_approval'] }}</span>
                    </div>
                    <div class="divide-y divide-white/[0.04]">
                        @forelse($waiting as $ticket)
                            <a href="{{ route('admin.tickets.show', $ticket) }}" class="flex items-center gap-3 px-5 py-3.5 transition-colors duration-150 hover:bg-white/[0.03]">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-500/[0.12] text-amber-300 ring-1 ring-amber-400/20">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M9 8h6M7.5 3.75h9A2.25 2.25 0 0118.75 6v12A2.25 2.25 0 0116.5 20.25h-9A2.25 2.25 0 015.25 18V6A2.25 2.25 0 017.5 3.75z"/></svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-mono text-xs font-semibold text-amber-300">{{ $ticket->ticket_number }}</p>
                                    <p class="truncate text-sm font-medium text-slate-200">{{ $ticket->subject }}</p>
                                </div>
                                <span class="shrink-0 text-xs text-slate-500">{{ $ticket->user->name ?? '-' }}</span>
                            </a>
                        @empty
                            <div class="px-5 py-10 text-center">
                                <p class="text-sm font-medium text-slate-300">Tidak ada antrian</p>
                                <p class="mt-1 text-xs text-slate-500">Semua tiket sudah ditinjau.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Insight charts --}}
            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-3">

                {{-- By category (horizontal bar) --}}
                @php
                    $chartLabels = $categories->pluck('name');
                    $chartValues = $categories->pluck('tickets_count');
                    $chartHeight = max(14, 4 + $chartValues->count() * 1.6);
                @endphp
                <div class="glass-card rounded-2xl p-5 lg:col-span-2" data-aos="fade-up" data-aos-delay="250">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-bold text-white">Tiket per Kategori</h2>
                            <p class="mt-1 text-xs text-slate-500">Distribusi seluruh tiket berdasarkan kategori</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-indigo-500/[0.12] px-2.5 py-0.5 text-[11px] font-bold text-indigo-300 ring-1 ring-indigo-400/20">{{ $categories->count() }} kategori</span>
                    </div>

                    @if($stats['total'] > 0 && $categories->isNotEmpty())
                        <div class="relative mt-4" style="height: {{ $chartHeight }}rem;">
                            <canvas
                                data-chart="hbar"
                                data-labels="{{ Js::from($chartLabels) }}"
                                data-values="{{ Js::from($chartValues) }}"
                                class="h-full w-full"
                            ></canvas>
                        </div>
                    @else
                        <div class="mt-5 flex flex-col items-center rounded-xl bg-white/[0.03] px-5 py-10 text-center ring-1 ring-white/[0.06]">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-500/[0.12] text-indigo-300 ring-1 ring-indigo-400/20">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                            </span>
                            <p class="mt-3 text-sm font-medium text-slate-300">Belum ada data untuk grafik</p>
                            <p class="mt-1 text-xs text-slate-500">Grafik kategori akan tampil setelah ada tiket.</p>
                        </div>
                    @endif
                </div>

                {{-- Status distribution (donut) --}}
                <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center justify-between border-b border-white/[0.06] px-5 py-4">
                        <h2 class="text-sm font-bold text-white">Distribusi Status</h2>
                        <span class="rounded-full bg-indigo-500/[0.12] px-2.5 py-0.5 text-[11px] font-bold text-indigo-300 ring-1 ring-indigo-400/20">{{ $stats['total'] }}</span>
                    </div>
                    @if($stats['total'] > 0)
                        <div class="p-5">
                            <div class="relative h-44 sm:h-48">
                                <canvas
                                    data-chart="donut"
                                    data-labels="{{ Js::from(array_column($statusData, 'label')) }}"
                                    data-values="{{ Js::from(array_column($statusData, 'value')) }}"
                                    data-colors="{{ Js::from(array_column($statusData, 'color')) }}"
                                    class="h-full w-full"
                                ></canvas>
                                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-3xl font-extrabold leading-none text-white">{{ $stats['total'] }}</span>
                                    <span class="mt-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">100% Tiket</span>
                                </div>
                            </div>
                            <div class="mt-5 space-y-2.5">
                                @foreach($statusPercent as $item)
                                    <div class="flex items-center gap-2.5">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $item['color'] }};"></span>
                                        <span class="text-xs font-medium text-slate-300">{{ $item['label'] }}</span>
                                        <span class="ml-auto text-xs font-bold text-slate-200">{{ $item['value'] }}</span>
                                        <span class="w-12 shrink-0 text-right text-[11px] text-slate-500">{{ $item['percent'] }}%</span>
                                    </div>
                                @endforeach
                            </div>
                            <p class="mt-4 border-t border-white/[0.06] pt-3 text-center text-[11px] text-slate-500">
                                Lingkaran mewakili <span class="font-semibold text-emerald-300">100%</span> dari seluruh tiket
                                (<span class="font-semibold text-slate-300">{{ $stats['total'] }}</span> tiket)
                            </p>
                        </div>
                    @else
                        <div class="flex flex-col items-center px-5 py-12 text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-500/[0.12] text-indigo-300 ring-1 ring-indigo-400/20">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/></svg>
                            </span>
                            <p class="mt-3 text-sm font-medium text-slate-300">Belum ada tiket</p>
                            <p class="mt-1 text-xs text-slate-500">Donut status akan tampil setelah ada tiket.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Technician load --}}
            <div class="mt-8">
                <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center justify-between border-b border-white/[0.06] px-5 py-4">
                        <h2 class="text-sm font-bold text-white">Beban Teknisi</h2>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-4 text-[11px] font-semibold text-slate-500">
                                <span class="inline-flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Siap</span>
                                <span class="inline-flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span> Sibuk</span>
                            </div>
                            <a href="{{ route('admin.technicians.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-indigo-300 transition-colors hover:text-indigo-200">
                                Kelola Akun
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                            </a>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-1 sm:grid-cols-2 sm:gap-x-6">
                        @forelse($techLoad as $tech)
                            @php($total = $tech->active_count + $tech->done_count)
                            <div class="flex items-center gap-3 px-5 py-3.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-bold text-white ring-1 ring-indigo-400/20">
                                    {{ strtoupper(substr($tech->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="truncate text-sm font-semibold text-slate-200">{{ $tech->name }}</p>
                                        <span class="shrink-0 text-[11px] font-bold {{ $tech->technician_status === 'ready' ? 'text-emerald-300' : 'text-blue-300' }}">{{ $tech->technician_status === 'ready' ? 'Siap' : 'Sibuk' }}</span>
                                    </div>
                                    <div class="mt-1.5 flex items-center gap-2">
                                        <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-white/[0.05]">
                                            <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500"
                                                 style="width: {{ $total > 0 ? round(($tech->active_count / $total) * 100) : 0 }}%"></div>
                                        </div>
                                        <span class="shrink-0 text-[11px] font-semibold text-slate-500">{{ $tech->active_count }} aktif / {{ $total }} total</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="px-5 py-10 text-center text-sm text-slate-500 sm:col-span-2">Belum ada teknisi terdaftar.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
