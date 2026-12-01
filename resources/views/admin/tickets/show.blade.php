<x-app-layout>
    <div class="relative min-h-screen py-8"
         x-data="{ submissionRejectModal: {{ $errors->has('rejection_reason') ? 'true' : 'false' }}, rejectModal: {{ $errors->has('rejection_reason') ? 'true' : 'false' }} }">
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
                    <button @click="show = false" class="ml-auto text-emerald-400/50 hover:text-emerald-300 transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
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
            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-400/20 bg-rose-500/[0.08] px-5 py-3.5 text-sm font-medium text-rose-300 shadow-sm backdrop-blur-xl">
                    <ul class="list-disc ml-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($ticket->last_timeout_at)
                <div class="mb-6 rounded-2xl border border-rose-400/20 bg-rose-500/[0.08] px-5 py-3.5 text-sm text-rose-200">
                    Tiket ini dikembalikan otomatis karena teknisi tidak memberi balasan sebelum batas waktu.
                    Terakhir: {{ $ticket->last_timeout_at->format('d M Y, H:i') }} ({{ $ticket->timeout_count }}x).
                    Silakan pilih teknisi lain.
                </div>
            @endif

            {{-- Back Link --}}
            <a href="{{ route('admin.tickets.index') }}" class="mb-6 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2 text-sm text-slate-400 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.06] hover:text-indigo-300 hover:ring-indigo-400/30" data-aos="fade-down">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke daftar tiket
            </a>

            {{-- Ticket Header Card --}}
            <div class="glass-card rounded-2xl overflow-hidden mb-6" data-aos="fade-up">
                <div class="p-6 sm:p-7">
                    <div class="flex items-start justify-between flex-wrap gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2.5 mb-3">
                                <span class="inline-flex items-center font-mono text-[11px] font-bold text-indigo-300 bg-indigo-500/[0.1] px-2.5 py-1 rounded-md ring-1 ring-indigo-400/20 shadow-sm">
                                    {{ $ticket->ticket_number }}
                                </span>
                                @if($ticket->waiting_approval)
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-amber-500/[0.12] text-amber-300 ring-1 ring-amber-400/20 shadow-sm shadow-amber-500/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400 shadow-[0_0_6px_rgba(251,191,36,0.6)]"></span>
                                        Menunggu Validasi
                                    </span>
                                @elseif($ticket->status === 'done')
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-emerald-500/[0.12] text-emerald-300 ring-1 ring-emerald-400/20 shadow-sm shadow-emerald-500/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_rgba(52,211,153,0.6)]"></span>
                                        Done
                                    </span>
                                @elseif($ticket->status === 'rejected')
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-rose-500/[0.12] text-rose-300 ring-1 ring-rose-400/20 shadow-sm shadow-rose-500/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-400 shadow-[0_0_6px_rgba(244,63,94,0.6)]"></span>
                                        Ditolak / Perlu Revisi
                                    </span>
                                @elseif($ticket->status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-amber-500/[0.12] text-amber-300 ring-1 ring-amber-400/20 shadow-sm shadow-amber-500/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400 shadow-[0_0_6px_rgba(251,191,36,0.6)]"></span>
                                        Belum Ditugaskan
                                    </span>
                                @elseif($ticket->status === 'on_progress')
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-blue-500/[0.12] text-blue-300 ring-1 ring-blue-400/20 shadow-sm shadow-blue-500/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-400 shadow-[0_0_6px_rgba(96,165,250,0.6)] animate-pulse"></span>
                                        On Progress
                                    </span>
                                @endif
                                @if($ticket->status === 'on_progress' && !$ticket->waiting_approval)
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
                            </div>
                            <h1 class="text-xl sm:text-2xl font-extrabold text-white leading-tight tracking-tight break-words">{{ $ticket->subject }}</h1>
                            <div class="flex flex-wrap items-center gap-2 mt-3 text-xs">
                                <span class="inline-flex items-center gap-1 rounded-md bg-indigo-500/[0.1] px-2.5 py-1 font-medium text-indigo-300 ring-1 ring-indigo-400/20">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                    {{ $ticket->category->name }}
                                </span>
                                @if($ticket->subItem)
                                    <span class="rounded-md bg-white/[0.04] px-2.5 py-1 font-medium text-slate-400 ring-1 ring-white/[0.06]">{{ $ticket->subItem->name }}</span>
                                @endif
                                @if($ticket->brand)
                                    <span class="rounded-md bg-white/[0.04] px-2.5 py-1 font-medium text-slate-400 ring-1 ring-white/[0.06]">{{ $ticket->brand->name }}</span>
                                @endif
                                @if($ticket->location)
                                    <span class="rounded-md bg-white/[0.04] px-2.5 py-1 font-medium text-slate-400 ring-1 ring-white/[0.06]">{{ $ticket->location->name }}</span>
                                @endif
                                @if($ticket->damaged_part_name)
                                    <span class="rounded-md bg-amber-500/[0.08] px-2.5 py-1 font-medium text-amber-300 ring-1 ring-amber-400/20">Rusak: {{ $ticket->damaged_part_name }}</span>
                                @endif
                            </div>
                            <div class="mt-3 flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    Dilaporkan oleh <span class="text-slate-300 font-medium">{{ $ticket->user->name }}</span>
                                </span>
                                <span class="w-1 h-1 rounded-full bg-slate-600"></span>
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $ticket->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-white/[0.06]">
                        <h3 class="text-[11px] font-semibold text-slate-500 uppercase tracking-widest mb-2.5">Deskripsi Kendala</h3>
                        <p class="text-slate-300 whitespace-pre-line leading-relaxed">{{ $ticket->description }}</p>
                        @if($ticket->attachment)
                            @php $isImage = \Illuminate\Support\Str::startsWith(Storage::mimeType($ticket->attachment), 'image/'); @endphp
                            @if($isImage)
                                <div class="mt-4">
                                    <p class="mb-2 text-[11px] font-semibold text-slate-500 uppercase tracking-widest">Lampiran Foto</p>
                                    <a href="{{ Storage::url($ticket->attachment) }}" target="_blank"
                                       class="group/att block overflow-hidden rounded-xl ring-1 ring-white/[0.08] shadow-lg transition-all duration-200 hover:ring-indigo-400/30">
                                        <img src="{{ Storage::url($ticket->attachment) }}" alt="Lampiran tiket"
                                             class="max-h-64 w-full object-cover transition-transform duration-300 group-hover/att:scale-[1.02]">
                                    </a>
                                </div>
                            @endif
                            <a href="{{ Storage::url($ticket->attachment) }}" target="_blank"
                               class="mt-4 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2.5 text-sm font-medium text-slate-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-indigo-500/[0.08] hover:text-indigo-300 hover:ring-indigo-400/30">
                                <svg class="h-4 w-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                {{ $isImage ? 'Lihat Foto Ukuran Penuh' : 'Lihat Lampiran' }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Verifikasi Foto & Penolakan Tiket Baru --}}
            @if(in_array($ticket->status, ['pending', 'rejected'], true))
            <div class="glass-card rounded-2xl overflow-hidden mb-6" data-aos="fade-up" data-aos-delay="50">
                <div class="px-6 py-4 border-b border-white/[0.06]">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-white">
                        <div class="flex h-6 w-6 items-center justify-center rounded-md bg-rose-500/[0.12] ring-1 ring-rose-400/20">
                            <svg class="h-3.5 w-3.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        Verifikasi Foto Bukti
                    </h3>
                </div>
                <div class="p-6">
                    @if($ticket->status === 'rejected')
                        <div class="rounded-xl bg-rose-500/[0.07] px-4 py-4 ring-1 ring-rose-400/20">
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-rose-500/[0.15] ring-1 ring-rose-400/25">
                                    <svg class="h-5 w-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-bold text-rose-200">Tiket ditolak (Foto Tidak Valid)</p>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-300">Alasan: <span class="font-medium text-rose-300">{{ $ticket->rejection_reason }}</span></p>
                                    @if($ticket->rejected_at)
                                        <p class="mt-1 text-[11px] text-slate-500">Ditolak pada {{ $ticket->rejected_at->format('d M Y, H:i') }} — menunggu user mengganti foto dan mengirim ulang</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @elseif($ticket->status === 'pending')
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-500/[0.12] ring-1 ring-indigo-400/20">
                                    <svg class="h-5 w-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-200">Periksa kevalidan foto lampiran tiket ini</p>
                                    <p class="mt-0.5 text-xs leading-relaxed text-slate-400">Jika foto tidak jelas, tidak sesuai kendala, atau berisiko, tolak tiket dengan alasan yang jelas. User akan mengganti foto pada tiket yang sama dan status kembali ke Belum Ditugaskan.</p>
                                </div>
                            </div>
                            <button type="button" @click="submissionRejectModal = true; $nextTick(() => $refs.rejectionTextarea?.focus())"
                                class="btn-glow btn-shine btn-scale inline-flex shrink-0 items-center gap-2 rounded-xl bg-gradient-to-r from-rose-600 to-red-600 px-5 py-2.5 text-xs font-semibold tracking-wide text-white shadow-lg shadow-rose-500/25 ring-1 ring-rose-400/25 transition-all duration-200 hover:from-rose-500 hover:to-red-500 hover:shadow-rose-500/40 active:scale-[0.97]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Tolak Tiket (Foto Tidak Valid)
                            </button>
                        </div>

                    @endif
                </div>
            </div>
            @endif

            @if($ticket->requiresSparePart())
            <div class="glass-card rounded-2xl overflow-hidden mb-6" data-aos="fade-up" data-aos-delay="75">
                <div class="px-6 py-4 border-b border-white/[0.06]">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-white">
                        <div class="flex h-6 w-6 items-center justify-center rounded-md bg-amber-500/[0.12] ring-1 ring-amber-400/20">
                            <svg class="h-3.5 w-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.42 15.17A5.25 5.25 0 105.83 9.58l8.49 8.49a2.25 2.25 0 003.182-3.182l-6.081-6.081a1.5 1.5 0 012.121-2.121l6.081 6.081a5.25 5.25 0 01-7.425 7.425L3.71 11.7a1.5 1.5 0 012.121-2.121l5.589 5.59z"/></svg>
                        </div>
                        Permintaan Spare Part
                    </h3>
                </div>
                <div class="p-6">
                    <p class="mb-4 text-sm text-slate-400">Komponen rusak: <span class="font-semibold text-amber-300">{{ $ticket->damaged_part_name }}</span></p>
                    @forelse($ticket->sparePartRequests as $spareRequest)
                        <div class="rounded-xl bg-white/[0.03] p-4 ring-1 ring-white/[0.06]">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-200">
                                        {{ $spareRequest->sparePart?->name }} <span class="text-slate-500">({{ $spareRequest->quantity }} unit)</span>
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Diajukan oleh {{ $spareRequest->requester?->name }} · {{ $spareRequest->created_at->format('d M Y, H:i') }}
                                    </p>
                                    @if($spareRequest->note)
                                        <p class="mt-2 text-xs text-slate-400">Catatan: {{ $spareRequest->note }}</p>
                                    @endif
                                    @if($spareRequest->rejection_reason)
                                        <p class="mt-2 text-xs text-rose-300">Alasan penolakan: {{ $spareRequest->rejection_reason }}</p>
                                    @endif
                                </div>
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide {{ $spareRequest->isPending() ? 'bg-amber-500/[0.12] text-amber-300 ring-1 ring-amber-400/20' : ($spareRequest->isApproved() ? 'bg-emerald-500/[0.12] text-emerald-300 ring-1 ring-emerald-400/20' : 'bg-rose-500/[0.12] text-rose-300 ring-1 ring-rose-400/20') }}">
                                    {{ $spareRequest->isPending() ? 'Menunggu' : ($spareRequest->isApproved() ? 'Disetujui' : 'Ditolak') }}
                                </span>
                            </div>

                            @if($spareRequest->isPending())
                                <div class="mt-4 grid gap-3 border-t border-white/[0.06] pt-4 sm:grid-cols-2">
                                    <form method="POST" action="{{ route('admin.tickets.spare-parts.approve', [$ticket, $spareRequest]) }}">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Setujui spare part ini? Stok akan berkurang dan pengerjaan dimulai otomatis.')"
                                            class="btn-glow w-full inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-emerald-500/20 ring-1 ring-emerald-400/20 transition-all duration-200 hover:from-emerald-400 hover:to-teal-400 active:scale-[0.97]">
                                            Setujui & Kurangi Stok
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.tickets.spare-parts.reject', [$ticket, $spareRequest]) }}">
                                        @csrf
                                        <label for="rejection_reason_{{ $spareRequest->id }}" class="mb-1.5 block text-xs font-semibold text-slate-400">Alasan Penolakan</label>
                                        <x-text-input id="rejection_reason_{{ $spareRequest->id }}" name="rejection_reason" type="text" maxlength="500" class="w-full" :value="old('rejection_reason')" required />
                                        @error('rejection_reason')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
                                        <button type="submit" class="mt-2 w-full rounded-xl bg-rose-500/[0.08] px-4 py-2.5 text-sm font-semibold text-rose-300 ring-1 ring-rose-400/20 transition-all duration-200 hover:bg-rose-500/[0.14] active:scale-[0.97]">
                                            Tolak Permintaan
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="rounded-xl bg-white/[0.03] px-4 py-3 text-sm text-slate-500 ring-1 ring-white/[0.06]">
                            Teknisi belum mengajukan spare part.
                        </p>
                    @endforelse
                </div>
            </div>
            @endif

            {{-- Technician Assignment Card --}}
            <div class="glass-card rounded-2xl overflow-hidden mb-6" data-aos="fade-up" data-aos-delay="100">
                <div class="px-6 py-4 border-b border-white/[0.06]">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-white">
                        <div class="flex h-6 w-6 items-center justify-center rounded-md bg-violet-500/[0.12] ring-1 ring-violet-400/20">
                            <svg class="h-3.5 w-3.5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        Penugasan Teknisi
                    </h3>
                </div>
                <div class="p-6">
                    @if($ticket->assignee)
                        <div class="mb-5 flex items-center gap-4 rounded-xl bg-white/[0.03] px-4 py-3 ring-1 ring-white/[0.06]">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-indigo-600 text-sm font-bold text-white shadow-md ring-1 ring-violet-400/30">
                                {{ strtoupper(substr($ticket->assignee->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-200">{{ $ticket->assignee->name }}</p>
                                <p class="text-xs text-slate-500">
                                    Status:
                                    <span class="inline-flex items-center rounded px-1.5 py-0.5 text-[10px] font-semibold {{ $ticket->assignee->technician_status === 'ready' ? 'bg-emerald-500/[0.12] text-emerald-300 ring-1 ring-emerald-400/20' : 'bg-rose-500/[0.12] text-rose-300 ring-1 ring-rose-400/20' }}">
                                        {{ ucfirst(str_replace('_', ' ', $ticket->assignee->technician_status)) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        @if($ticket->response_due_at && $ticket->status === 'on_progress' && ! $ticket->waiting_approval)
                            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-xl bg-amber-500/[0.06] px-4 py-3 ring-1 ring-amber-400/20">
                                <p class="text-sm text-amber-200">
                                    Batas balasan teknisi:
                                    <span class="font-semibold">{{ $ticket->response_due_at->format('d M Y, H:i') }}</span>
                                </p>
                                <x-ticket-countdown :ticket="$ticket" />
                            </div>
                        @endif
                        @if($ticket->started_at)
                            <p class="mb-4 flex items-center gap-2 text-sm text-slate-400">
                                <svg class="h-4 w-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Mulai dikerjakan: <span class="font-medium text-slate-300">{{ $ticket->started_at->format('d M Y, H:i') }}</span>
                            </p>
                        @endif
                        @if($ticket->proof_attachment)
                            <div class="mb-5">
                                <p class="mb-2 text-xs font-semibold text-slate-400 uppercase tracking-wider">Bukti Penyelesaian</p>
                                <img src="{{ Storage::url($ticket->proof_attachment) }}" alt="Bukti Selesai" class="w-full max-w-sm rounded-xl ring-1 ring-white/[0.08] shadow-lg">
                            </div>
                        @endif
                        @if($ticket->waiting_approval)
                            <div class="mb-5 rounded-xl bg-amber-500/[0.06] p-4 ring-1 ring-amber-400/20">
                                <p class="mb-3 text-sm text-amber-200">Teknisi telah menyelesaikan pengerjaan dan mengunggah bukti. Periksa bukti, lalu setujui atau tolak.</p>
                                <div class="flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('admin.tickets.approve', $ticket) }}">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Setujui tiket ini sebagai selesai?')"
                                            class="btn-glow inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-2 text-xs font-semibold text-white shadow-md shadow-emerald-500/20 ring-1 ring-emerald-400/20 transition-all duration-200 hover:from-emerald-500 hover:to-teal-500">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Setujui (Done)
                                        </button>
                                    </form>
                                    <button type="button" @click="rejectModal = true"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-rose-500/[0.12] px-4 py-2 text-xs font-semibold text-rose-300 ring-1 ring-rose-400/20 transition-all duration-200 hover:bg-rose-500/20 hover:text-rose-200 active:scale-[0.97]">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Tolak
                                    </button>
                                </div>

                            </div>
                        @endif

                        @if(!$ticket->waiting_approval && $ticket->status !== 'done' && $ticket->status !== 'rejected')
                            <div class="flex items-center gap-3 rounded-xl bg-emerald-500/[0.06] px-4 py-3 ring-1 ring-emerald-400/15">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/[0.12] ring-1 ring-emerald-400/20">
                                    <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-emerald-300">Tiket sudah ditugaskan</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Tiket ini sudah ditugaskan ke <span class="font-medium text-slate-300">{{ $ticket->assignee->name }}</span> dan tidak dapat ditugaskan ulang.</p>
                                </div>
                            </div>
                        @endif
                    @else

                    @if(! $ticket->waiting_approval && $ticket->status !== 'done' && $ticket->status !== 'rejected')
                        <form method="POST" action="{{ route('admin.tickets.assign', $ticket) }}" class="flex items-end gap-3">
                            @csrf
                            <div class="flex-1">
                                <label class="mb-1.5 block text-xs font-semibold text-slate-400">Pilih Teknisi</label>
                                <select name="assigned_to" class="glass-select !text-xs" required>
                                    <option value="" class="bg-[#0d1526]">-- Pilih Teknisi --</option>
                                    @foreach($technicians as $tech)
                                        <option value="{{ $tech->id }}" @selected($ticket->assigned_to == $tech->id) @disabled($tech->technician_status !== 'ready' && $ticket->assigned_to != $tech->id) class="bg-[#0d1526]">
                                            {{ $tech->name }} ({{ $tech->technician_status == 'ready' ? 'Ready' : 'Sibuk' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn-glow btn-shine btn-scale inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-xs font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500 active:scale-[0.97]">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                Tugaskan
                            </button>
                        </form>
                    @endif
                    @endif
                </div>
            </div>

            {{-- Replies --}}
            <div class="space-y-4 mb-6" data-aos="fade-up" data-aos-delay="150">
                @foreach($ticket->replies as $reply)
                    <div class="@if($reply->user->role === 'admin')
                        ml-8 bg-indigo-500/[0.06] ring-1 ring-indigo-400/15
                    @elseif($reply->user->role === 'technician')
                        ml-8 bg-emerald-500/[0.06] ring-1 ring-emerald-400/15
                    @else
                        mr-8 bg-white/[0.04] ring-1 ring-white/[0.08]
                    @endif rounded-2xl px-5 py-4">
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
                @endforeach

                @if($ticket->replies->isEmpty())
                    <div class="py-10 text-center">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08]">
                            <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.94 9.94 0 01-3.9-.79L3 20l1.51-3.94A7.97 7.97 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <p class="text-sm font-medium text-slate-300">Belum ada balasan</p>
                    </div>
                @endif
            </div>

            {{-- Reply Form --}}
            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="px-6 py-4 border-b border-white/[0.06]">
                    <h3 class="text-sm font-semibold text-white">Kirim Balasan</h3>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}">
                        @csrf
                        <textarea name="message" rows="3" required
                            class="glass-input !py-3"
                            placeholder="Tulis balasan Anda..."></textarea>
                        <div class="mt-3 flex items-center justify-between">
                            <label class="flex items-center gap-2.5 cursor-pointer text-sm text-slate-400 transition-colors hover:text-slate-200">
                                <input type="checkbox" name="is_internal_note" value="1"
                                    class="h-4 w-4 rounded border-white/20 bg-white/[0.04] text-indigo-500 shadow-sm focus:ring-indigo-500/20 focus:ring-offset-0">
                                Catatan internal (tidak terlihat oleh user)
                            </label>
                            <button type="submit" class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500 active:scale-[0.97]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                Kirim Balasan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        {{-- Modal Tolak Tiket (root-level, ditelport ke body) --}}
        <template x-teleport="body">
            <div x-show="submissionRejectModal"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 x-init="if (submissionRejectModal) { $nextTick(() => $refs.rejectionTextarea?.focus()); }"
                 @keydown.escape.window="submissionRejectModal = false"
                 role="dialog" aria-modal="true" aria-labelledby="submission-reject-title"
                 class="fixed inset-0 z-50 overflow-y-auto"
                 style="display: none;">
                <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" @click="submissionRejectModal = false"></div>
                <div class="relative z-10 flex min-h-full items-center justify-center p-4">
                    <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-white/10 bg-slate-900 shadow-2xl shadow-black/60">
                        <div class="border-b border-white/[0.06] bg-slate-900 px-6 py-4">
                            <h3 id="submission-reject-title" class="flex items-center gap-2 text-base font-bold text-white">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-500/[0.12] ring-1 ring-rose-400/20">
                                    <svg class="h-4 w-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </span>
                                Alasan Penolakan
                            </h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-400">
                                Tiket <span class="font-mono font-semibold text-rose-300">{{ $ticket->ticket_number }}</span> akan berstatus
                                <span class="font-semibold text-rose-300">Ditolak / Perlu Revisi</span>, dan alasan penolakan akan terlihat oleh user.
                            </p>
                        </div>
                        <form method="POST" action="{{ route('admin.tickets.reject', $ticket) }}" id="submission-reject-form">
                            @csrf
                            <div class="bg-slate-900 px-6 py-5">
                                <label for="submission_rejection_reason" class="mb-1.5 block text-sm font-semibold text-slate-200">Alasan Penolakan <span class="text-rose-400">*</span></label>
                                <textarea name="rejection_reason" id="submission_rejection_reason" rows="4" required minlength="3" maxlength="1000"
                                    x-ref="rejectionTextarea"
                                    placeholder="Contoh: foto buram / tidak terbaca, foto tidak sesuai deskripsi kerusakan, dll."
                                    class="glass-input !bg-slate-800 !py-3 resize-none {{ $errors->has('rejection_reason') ? '!border-rose-400/50 !ring-2 !ring-rose-500/20' : '' }}">{{ old('rejection_reason') }}</textarea>
                                <p class="mt-2 text-xs text-slate-500">Alasan wajib diisi dan akan dikirim ke user agar dapat mengganti foto yang benar.</p>
                                <div class="mt-4 flex flex-wrap items-center justify-end gap-2 border-t border-white/[0.06] pt-4">
                                    <button type="button" @click="submissionRejectModal = false"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-white/[0.04] px-4 py-2 text-xs font-semibold text-slate-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.08] hover:text-white">
                                        Batal
                                    </button>
                                    <button type="submit"
                                        class="btn-glow btn-shine inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-rose-600 to-red-600 px-6 py-2.5 text-xs font-semibold text-white shadow-md shadow-rose-500/25 ring-1 ring-rose-400/20 transition-all duration-200 hover:from-rose-500 hover:to-red-500 active:scale-[0.97]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9.75V15m0 2.25h.008v.008H12V17.25zm.75-11.25a.75.75 0 00-1.5 0v2.25c0 .414.336.75.75.75h1.5a.75.75 0 00.75-.75V6c0-.414-.336-.75-.75-.75H12.75z"/></svg>
                                        Kirim Penolakan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </template>

        {{-- Modal Tolak Validasi (root-level, ditelport ke body) --}}
        <template x-teleport="body">
            <div x-show="rejectModal"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @keydown.escape.window="rejectModal = false"
                 role="dialog" aria-modal="true" aria-labelledby="approval-reject-title"
                 class="fixed inset-0 z-50 overflow-y-auto"
                 style="display: none;">
                <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" @click="rejectModal = false"></div>
                <div class="relative z-10 flex min-h-full items-center justify-center p-4">
                    <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-white/10 bg-slate-900 shadow-2xl shadow-black/60">
                        <div class="border-b border-white/[0.06] bg-slate-900 px-6 py-4">
                            <h3 id="approval-reject-title" class="flex items-center gap-2 text-base font-bold text-white">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-500/[0.12] ring-1 ring-rose-400/20">
                                    <svg class="h-4 w-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </span>
                                Tolak Validasi
                            </h3>
                            <p class="mt-1.5 text-xs text-slate-400">Tiket <span class="font-mono font-semibold text-rose-300">{{ $ticket->ticket_number }}</span> akan dikembalikan ke <span class="font-semibold text-slate-200">On Progress</span> untuk direvisi teknisi.</p>
                        </div>
                        <form method="POST" action="{{ route('admin.tickets.reject', $ticket) }}">
                            @csrf
                            <div class="bg-slate-900 px-6 py-5">
                                <label for="rejection_reason" class="mb-1.5 block text-sm font-semibold text-slate-200">Alasan Penolakan <span class="text-rose-400">*</span></label>
                                <textarea name="rejection_reason" id="rejection_reason" rows="4" required minlength="3" maxlength="1000"
                                    placeholder="Jelaskan alasan penolakan secara jelas, misalnya: bukti tidak terbaca / foto belum lengkap..."
                                    class="glass-input !bg-slate-800 !py-3 resize-none {{ $errors->has('rejection_reason') ? '!border-rose-400/50 !ring-2 !ring-rose-500/20' : '' }}">{{ old('rejection_reason') }}</textarea>
                                <p class="mt-2 text-xs text-slate-500">Alasan ini akan dikirim ke teknisi dan tercatat pada log diskusi tiket.</p>
                                <div class="mt-4 flex flex-wrap items-center justify-end gap-2 border-t border-white/[0.06] pt-4">
                                    <button type="button" @click="rejectModal = false"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-white/[0.04] px-4 py-2 text-xs font-semibold text-slate-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.08] hover:text-white">
                                        Batal
                                    </button>
                                    <button type="submit"
                                        class="btn-glow btn-shine inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-rose-600 to-red-600 px-6 py-2.5 text-xs font-semibold text-white shadow-md shadow-rose-500/25 ring-1 ring-rose-400/20 transition-all duration-200 hover:from-rose-500 hover:to-red-500 active:scale-[0.97]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Kirim Penolakan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>