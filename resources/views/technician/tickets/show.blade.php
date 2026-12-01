<x-app-layout>
    <div class="relative min-h-screen py-8" x-data="{ sparePartModal: false }">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Alerts --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-400/20 bg-emerald-500/[0.08] px-5 py-3.5 text-sm font-medium text-emerald-300 shadow-sm backdrop-blur-xl">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 ring-1 ring-emerald-400/30">
                        <svg class="h-3 w-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-rose-400/20 bg-rose-500/[0.08] px-5 py-3.5 text-sm font-medium text-rose-300 shadow-sm backdrop-blur-xl">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-500/20 ring-1 ring-rose-400/30">
                        <svg class="h-3 w-3 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </span>
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-400/20 bg-rose-500/[0.08] px-5 py-3.5 text-sm font-medium text-rose-300 shadow-sm backdrop-blur-xl">
                    <ul class="list-disc ml-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Back Link --}}
            <a href="{{ route('technician.tickets.index') }}" class="mb-6 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2 text-sm text-slate-400 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.06] hover:text-emerald-300 hover:ring-emerald-400/30" data-aos="fade-down">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke daftar tugas
            </a>

            {{-- Rejection Notice --}}
            @if($ticket->rejection_reason && !$ticket->waiting_approval && $ticket->status !== 'done')
                <div class="mb-5 rounded-2xl border border-rose-400/20 bg-rose-500/[0.08] p-5 ring-1 ring-rose-400/10" data-aos="fade-down" data-aos-delay="50">
                    <div class="flex items-start gap-3.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500/[0.15] text-rose-400 ring-1 ring-rose-400/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-bold text-rose-300">Validasi Ditolak &mdash; Perlu Revisi</h2>
                                <span class="inline-flex items-center gap-1 rounded-full bg-rose-500/[0.12] px-2 py-0.5 text-[10px] font-semibold text-rose-300 ring-1 ring-rose-400/20">
                                    <span class="h-1 w-1 rounded-full bg-rose-400 animate-pulse"></span>
                                    On Progress
                                </span>
                            </div>
                            <p class="mt-1 text-sm leading-relaxed text-rose-100/90 whitespace-pre-line">{{ $ticket->rejection_reason }}</p>
                            <p class="mt-2 text-xs text-rose-200/60">Perbaiki sesuai alasan di atas, lalu unggah ulang bukti penyelesaian untuk dikirim kembali ke admin.</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($ticket->response_due_at && $ticket->status === 'on_progress' && ! $ticket->waiting_approval)
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-amber-400/20 bg-amber-500/[0.06] px-5 py-4 ring-1 ring-amber-400/15"
                     data-aos="fade-down" data-aos-delay="75">
                    <div>
                        <p class="text-sm font-bold text-amber-300">Batas Respons Teknisi</p>
                        <p class="mt-0.5 text-xs text-slate-400">
                            Balas atau klik Mulai Pengerjaan sebelum waktu habis. Jika tidak, tiket kembali ke admin.
                        </p>
                    </div>
                    <x-ticket-countdown :ticket="$ticket" />
                </div>
            @endif

            {{-- Ticket Details Card --}}
            <div class="glass-card rounded-2xl overflow-hidden mb-4" data-aos="fade-up">
                <div class="p-6 sm:p-7">
                    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:gap-10">

                        {{-- Left: subject + compact info tiles --}}
                        <div class="min-w-0">
                            <h1 class="text-xl sm:text-2xl font-extrabold text-white leading-tight tracking-tight break-words">{{ $ticket->subject }}</h1>

                            <dl class="mt-6 grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                <div class="rounded-xl bg-white/[0.03] px-3.5 py-3 ring-1 ring-white/[0.06]">
                                    <dt class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                                        <svg class="h-3 w-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5l-3.9 19.5m-6 0l-3.9-19.5"/></svg>
                                        No. Tiket
                                    </dt>
                                    <dd class="mt-1 font-mono text-sm font-semibold text-emerald-300">{{ $ticket->ticket_number }}</dd>
                                </div>

                                <div class="rounded-xl bg-white/[0.03] px-3.5 py-3 ring-1 ring-white/[0.06]">
                                    <dt class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                                        <svg class="h-3 w-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75m6-3v9a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15.75v-9a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 6.75z"/></svg>
                                        Status
                                    </dt>
                                    <dd class="mt-1.5">
                                        @if($ticket->waiting_approval)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-violet-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-violet-300 ring-1 ring-violet-400/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-violet-400"></span> Menunggu Validasi
                                            </span>
                                        @elseif($ticket->status === 'pending')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-amber-300 ring-1 ring-amber-400/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span> Pending
                                            </span>
                                        @elseif($ticket->status === 'on_progress')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-blue-300 ring-1 ring-blue-400/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span> On Progress
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/[0.12] px-2.5 py-1 text-[11px] font-semibold text-emerald-300 ring-1 ring-emerald-400/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Done
                                            </span>
                                        @endif
                                    </dd>
                                </div>

                                <div class="rounded-xl bg-white/[0.03] px-3.5 py-3 ring-1 ring-white/[0.06]">
                                    <dt class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                                        <svg class="h-3 w-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6h.008v.008H6V6z"/></svg>
                                        Kategori
                                    </dt>
                                    <dd class="mt-1 text-sm font-medium text-slate-200">
                                        {{ $ticket->category->name }}
                                        @if($ticket->subItem)<span class="block text-xs text-slate-500">{{ $ticket->subItem->name }}</span>@endif
                                        @if($ticket->brand)<span class="block text-xs text-slate-500">{{ $ticket->brand->name }}</span>@endif
                                    </dd>
                                </div>

                                @if($ticket->damaged_part_name)
                                    <div class="rounded-xl bg-amber-500/[0.06] px-3.5 py-3 ring-1 ring-amber-400/20">
                                        <dt class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-amber-300/80">
                                            <svg class="h-3 w-3 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.42 15.17A5.25 5.25 0 105.83 9.58l8.49 8.49a2.25 2.25 0 003.182-3.182l-6.081-6.081a1.5 1.5 0 012.121-2.121l6.081 6.081a5.25 5.25 0 01-7.425 7.425L3.71 11.7a1.5 1.5 0 012.121-2.121l5.589 5.59z"/></svg>
                                            Komponen Rusak
                                        </dt>
                                        <dd class="mt-1 text-sm font-semibold text-amber-200">{{ $ticket->damaged_part_name }}</dd>
                                    </div>
                                @endif

                                <div class="rounded-xl bg-white/[0.03] px-3.5 py-3 ring-1 ring-white/[0.06]">
                                    <dt class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                                        <svg class="h-3 w-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                        Lokasi
                                    </dt>
                                    <dd class="mt-1 text-sm font-medium text-slate-200">{{ $ticket->location->name ?? '-' }}</dd>
                                </div>

                                <div class="rounded-xl bg-white/[0.03] px-3.5 py-3 ring-1 ring-white/[0.06]">
                                    <dt class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                                        <svg class="h-3 w-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                        Dilaporkan oleh
                                    </dt>
                                    <dd class="mt-1 text-sm font-medium text-slate-200">{{ $ticket->user->name }}</dd>
                                </div>

                                <div class="rounded-xl bg-white/[0.03] px-3.5 py-3 ring-1 ring-white/[0.06]">
                                    <dt class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                                        <svg class="h-3 w-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                        Waktu
                                    </dt>
                                    <dd class="mt-1 text-sm font-medium text-slate-200">{{ $ticket->created_at->format('d M Y, H:i') }}</dd>
                                </div>
                             </dl>
                         </div>

                         {{-- Right: description --}}
                        <div class="flex min-w-0 flex-col justify-between border-t border-white/[0.06] pt-6 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8">
                            <h3 class="text-[11px] font-semibold uppercase tracking-widest text-slate-500">Deskripsi Kendala</h3>
                            <div class="mt-3 flex-1 rounded-xl bg-white/[0.03] p-4 ring-1 ring-white/[0.06]">
                                <p class="text-slate-300 whitespace-pre-line leading-relaxed">{{ $ticket->description }}</p>
                            </div>
                            @if($ticket->attachment)
                                <a href="{{ Storage::url($ticket->attachment) }}" target="_blank"
                                   class="mt-4 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2.5 text-sm font-medium text-slate-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-emerald-500/[0.08] hover:text-emerald-300 hover:ring-emerald-400/30">
                                    <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                    Lihat Lampiran Awal
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Technician Action Panel --}}
            <div class="glass-card rounded-2xl overflow-hidden mb-6" data-aos="fade-up" data-aos-delay="100">
                <div class="px-6 py-4 border-b border-white/[0.06]">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-white">
                        <div class="flex h-6 w-6 items-center justify-center rounded-md bg-emerald-500/[0.12] ring-1 ring-emerald-400/20">
                            <svg class="h-3.5 w-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        Tindakan Teknisi
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- Step 1: Mulai Kerja --}}
                        <div class="rounded-2xl bg-white/[0.03] p-5 ring-1 ring-white/[0.06]">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 text-[11px] font-bold text-white shadow-md shadow-emerald-500/20 ring-1 ring-emerald-400/30">1</span>
                                <h4 class="font-semibold text-slate-200">Mulai Kerja</h4>
                            </div>
                            @if($ticket->waiting_approval)
                                <p class="mt-2 inline-flex items-center gap-1.5 text-sm font-semibold text-violet-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-violet-400 animate-pulse"></span>
                                    Menunggu validasi admin
                                </p>
                            @elseif($ticket->status == 'on_progress' && !$ticket->started_at)
                                @if($ticket->requiresSparePart() && $ticket->pendingSparePartRequest)
                                    <div class="mt-2 rounded-xl bg-violet-500/[0.08] p-3 ring-1 ring-violet-400/20">
                                        <p class="text-sm font-semibold text-violet-200">Menunggu persetujuan admin</p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $ticket->pendingSparePartRequest->sparePart?->name }}
                                            ({{ $ticket->pendingSparePartRequest->quantity }}) sudah diajukan.
                                        </p>
                                    </div>
                                @else
                                    @if($ticket->requiresSparePart() && $ticket->sparePartRequests()->first()?->isRejected())
                                        <p class="mb-2 rounded-lg bg-rose-500/[0.08] px-3 py-2 text-xs font-medium text-rose-300 ring-1 ring-rose-400/20">
                                            Permintaan sebelumnya ditolak: {{ $ticket->sparePartRequests()->first()->rejection_reason }}
                                        </p>
                                    @endif
                                    @if($ticket->requiresSparePart())
                                        <button type="button" @click="sparePartModal = true"
                                            class="btn-glow w-full mt-2 inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-amber-500/20 ring-1 ring-amber-400/20 transition-all duration-200 hover:from-amber-400 hover:to-orange-400 active:scale-[0.97]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ $ticket->sparePartRequests()->exists() ? 'Ajukan Ulang Spare Part' : 'Mulai Pengerjaan' }}
                                        </button>

                                        <div x-teleport="body" x-show="sparePartModal" x-transition.opacity
                                             @click.self="sparePartModal = false" x-cloak
                                             class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 px-4 py-6 backdrop-blur-sm">
                                            <div class="glass-card w-full max-w-lg rounded-2xl p-6" @click.stop>
                                                <div class="mb-5 flex items-start justify-between gap-4">
                                                    <div>
                                                        <h3 class="text-lg font-bold text-white">Ambil Spare Part</h3>
                                                        <p class="mt-1 text-xs text-slate-400">Komponen rusak: {{ $ticket->damaged_part_name }}</p>
                                                    </div>
                                                    <button type="button" @click="sparePartModal = false" class="rounded-lg p-1.5 text-slate-500 hover:bg-white/[0.06] hover:text-white">
                                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </div>
                                                <form method="POST" action="{{ route('technician.tickets.spare-parts.store', $ticket) }}" class="space-y-4">
                                                    @csrf
                                                    <div>
                                                        <label for="spare_part_id" class="mb-1.5 block text-sm font-semibold text-slate-200">Spare Part</label>
                                                        <select id="spare_part_id" name="spare_part_id" class="glass-select mt-1.5" required>
                                                            <option value="" class="bg-[#0d1526]">-- Pilih Spare Part --</option>
                                                            @foreach($spareParts as $part)
                                                                <option value="{{ $part->id }}" @selected(old('spare_part_id') == $part->id) class="bg-[#0d1526]">{{ $part->name }} (stok: {{ $part->stock }})</option>
                                                            @endforeach
                                                        </select>
                                                        @error('spare_part_id')<p class="mt-2 text-xs text-rose-400">{{ $message }}</p>@enderror
                                                    </div>
                                                    <div>
                                                        <label for="quantity" class="mb-1.5 block text-sm font-semibold text-slate-200">Jumlah</label>
                                                        <x-text-input id="quantity" name="quantity" type="number" min="1" max="100" class="mt-1.5" :value="old('quantity', 1)" required />
                                                        @error('quantity')<p class="mt-2 text-xs text-rose-400">{{ $message }}</p>@enderror
                                                    </div>
                                                    <div>
                                                        <label for="note" class="mb-1.5 block text-sm font-semibold text-slate-200">Catatan (opsional)</label>
                                                        <textarea id="note" name="note" rows="3" class="glass-input resize-none" maxlength="500">{{ old('note') }}</textarea>
                                                    </div>
                                                    <button type="submit" class="btn-glow w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-amber-500/20 ring-1 ring-amber-400/20 transition-all duration-200 hover:from-amber-400 hover:to-orange-400 active:scale-[0.97]">
                                                        Kirim ke Admin
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <form action="{{ route('technician.tickets.start', $ticket) }}" method="POST">
                                            @csrf
                                            <button onclick="return confirm('Mulai kerjakan tiket ini? Tanggal & jam mulai akan tercatat otomatis.')"
                                                class="btn-glow w-full mt-2 inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-amber-500/20 ring-1 ring-amber-400/20 transition-all duration-200 hover:from-amber-400 hover:to-orange-400 active:scale-[0.97]">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                Mulai Pengerjaan
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            @elseif($ticket->status == 'on_progress')
                                <p class="mt-2 inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                    Sedang dikerjakan
                                </p>
                                @if($ticket->rejection_reason)
                                    <p class="mt-3 rounded-lg bg-rose-500/[0.08] px-3 py-2 text-xs font-medium text-rose-300 ring-1 ring-rose-400/20">
                                        Dikembalikan admin untuk direvisi. Perbaiki lalu unggah ulang bukti penyelesaian.
                                    </p>
                                @endif
                            @else
                                <p class="mt-2 text-sm font-semibold text-slate-500">Selesai</p>
                            @endif
                            @if($ticket->started_at)
                                <p class="mt-3 text-xs text-slate-400">Mulai: <span class="font-medium text-slate-300">{{ $ticket->started_at->format('d M Y, H:i') }}</span></p>
                            @endif
                        </div>

                        {{-- Step 2: Selesai & Bukti --}}
                        <div class="rounded-2xl bg-white/[0.03] p-5 ring-1 ring-white/[0.06]">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 text-[11px] font-bold text-white shadow-md shadow-emerald-500/20 ring-1 ring-emerald-400/30">2</span>
                                <h4 class="font-semibold text-slate-200">Selesai & Bukti</h4>
                            </div>
                            @if($ticket->waiting_approval)
                                <div>
                                    @if($ticket->proof_attachment)
                                        <a href="{{ Storage::url($ticket->proof_attachment) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sm text-violet-300 hover:underline">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                            Lihat Bukti yang Dikirim
                                        </a>
                                    @endif
                                    <p class="mt-2 inline-flex items-center gap-1.5 text-sm font-semibold text-violet-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-violet-400 animate-pulse"></span>
                                        Menunggu validasi admin...
                                    </p>
                                </div>
                            @elseif($ticket->status == 'on_progress' && $ticket->started_at)
                                <form action="{{ route('technician.tickets.resolve', $ticket) }}" method="POST" enctype="multipart/form-data" x-data="{ fileName: '' }">
                                    @csrf
                                    <label class="mb-2 block w-full cursor-pointer rounded-xl border border-dashed px-4 py-3 text-xs text-slate-400 transition-colors duration-200 hover:border-emerald-400/40 hover:bg-emerald-500/[0.04] bg-white/[0.02] border-white/[0.12]"
                                        :class="fileName ? '!border-emerald-400/40 !bg-emerald-500/[0.05]' : ''">
                                        <input type="file" name="proof_attachment" required class="sr-only"
                                            @change="fileName = $event.target.files[0]?.name || ''">
                                        <span class="flex items-center gap-2">
                                            <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!fileName"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                            <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="fileName"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span x-text="fileName || 'Unggah bukti penyelesaian (JPG/PNG, maks 5MB)'" class="truncate" :class="fileName ? 'font-semibold text-emerald-300' : ''"></span>
                                        </span>
                                    </label>
                                    <button onclick="return confirm('Kirim penyelesaian untuk divalidasi admin?')" class="btn-glow w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-emerald-500/20 ring-1 ring-emerald-400/20 transition-all duration-200 hover:from-emerald-500 hover:to-teal-500 active:scale-[0.97]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                        Kirim ke Admin
                                    </button>
                                </form>
                            @elseif($ticket->status == 'on_progress')
                                <p class="mt-2 text-sm font-semibold text-amber-300">Klik "Mulai Pengerjaan" terlebih dahulu sebelum mengirim bukti penyelesaian.</p>
                            @elseif($ticket->status == 'done')
                                @if($ticket->proof_attachment)
                                    <a href="{{ Storage::url($ticket->proof_attachment) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sm text-emerald-300 hover:underline">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                        Lihat Bukti Selesai
                                    </a>
                                @else
                                    <p class="mt-2 text-sm text-slate-500">Selesai tanpa lampiran</p>
                                @endif
                            @else
                                <p class="mt-2 text-sm font-semibold text-slate-500">Tunggu pengerjaan</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Discussion --}}
            <div class="mb-6" data-aos="fade-up" data-aos-delay="150">
                <div class="flex items-center gap-2 mb-4">
                    <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-white/[0.04] ring-1 ring-white/[0.08]">
                        <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.94 9.94 0 01-3.9-.79L3 20l1.51-3.94A7.97 7.97 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <h3 class="text-base font-semibold text-white">Diskusi & Log</h3>
                </div>

                @php
                    $visibleReplies = $ticket->replies->filter(
                        fn($r) => $r->user->role === 'admin' || $r->user_id === auth()->id()
                    );
                @endphp
                @forelse($visibleReplies as $reply)
                    <div class="@if($reply->user->role === 'admin')
                        ml-8 bg-indigo-500/[0.06] ring-1 ring-indigo-400/15
                    @elseif($reply->user->role === 'technician')
                        ml-8 bg-emerald-500/[0.06] ring-1 ring-emerald-400/15
                    @else
                        mr-8 bg-white/[0.04] ring-1 ring-white/[0.08]
                    @endif mb-3 rounded-2xl px-5 py-4">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[10px] font-bold text-white
                                @if($reply->user->role === 'admin') bg-gradient-to-br from-indigo-500 to-violet-600 ring-1 ring-indigo-400/30
                                @elseif($reply->user->role === 'technician') bg-gradient-to-br from-emerald-500 to-teal-500 ring-1 ring-emerald-400/30
                                @else bg-gradient-to-br from-sky-500 to-blue-600 ring-1 ring-sky-400/30 @endif">
                                {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                            </span>
                            <p class="text-xs font-semibold text-slate-400">
                                <span class="@if($reply->user->role === 'admin') text-indigo-300 @elseif($reply->user->role === 'technician') text-emerald-300 @else text-sky-300 @endif">{{ $reply->user->name }}</span>
                                <span class="text-slate-600">({{ ucfirst($reply->user->role) }})</span>
                                <span class="text-slate-600">&middot; {{ $reply->created_at->diffForHumans() }}</span>
                                @if($reply->is_internal_note)
                                    <span class="ml-1 inline-flex items-center rounded-full bg-amber-500/[0.12] px-2 py-0.5 text-[10px] font-semibold text-amber-300 ring-1 ring-amber-400/20">Catatan Internal</span>
                                @endif
                            </p>
                        </div>
                        <p class="text-sm leading-relaxed text-slate-300">{{ $reply->message }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl bg-white/[0.03] px-6 py-10 text-center ring-1 ring-white/[0.06]">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08]">
                            <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.94 9.94 0 01-3.9-.79L3 20l1.51-3.94A7.97 7.97 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <p class="text-sm font-medium text-slate-300">Belum ada diskusi pada tiket ini</p>
                    </div>
                @endforelse
            </div>

            {{-- Reply Form --}}
            @if($ticket->status !== 'done' && !$ticket->waiting_approval)
                <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    <div class="px-6 py-4 border-b border-white/[0.06]">
                        <h3 class="text-sm font-semibold text-white">Balas ke Admin</h3>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('technician.tickets.reply', $ticket) }}" method="POST">
                            @csrf
                            <textarea name="message" rows="3" required
                                class="glass-input !py-3 resize-none"
                                placeholder="Tulis pesan untuk admin..."></textarea>
                            <div class="mt-4 flex justify-end">
                                <button type="submit" class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-emerald-500/25 ring-1 ring-emerald-400/20 transition-all duration-200 hover:from-emerald-500 hover:to-teal-500 active:scale-[0.97]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    Kirim Balasan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>