<x-app-layout>
    @php
        $timestampFormat = 'd M Y, H:i:s';
    @endphp
    <div class="relative min-h-screen py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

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
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-rose-400/20 bg-rose-500/[0.08] px-5 py-3.5 text-sm font-medium text-rose-300 shadow-sm backdrop-blur-xl">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-500/20 ring-1 ring-rose-400/30">
                        <svg class="h-3 w-3 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    </span>
                    {{ session('error') }}
                    <button @click="show = false" class="ml-auto text-rose-400/50 hover:text-rose-300 transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{-- Back Link --}}
            <a href="{{ route('user.tickets.index') }}" class="mb-6 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2 text-sm text-slate-400 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.06] hover:text-indigo-300 hover:ring-indigo-400/30" data-aos="fade-down">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke daftar tiket
            </a>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Main Column: Ticket + Discussion --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Ticket Header Card --}}
                    <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up">
                        <div class="absolute inset-x-0 top-0 h-[1px] bg-gradient-to-r from-transparent via-indigo-400/30 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                        <div class="p-6 sm:p-7">
                            <div class="flex items-start justify-between flex-wrap gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2.5 mb-3">
                                        <span class="inline-flex items-center font-mono text-[11px] font-bold text-indigo-300 bg-indigo-500/[0.1] px-2.5 py-1 rounded-md ring-1 ring-indigo-400/20 shadow-sm">
                                            {{ $ticket->ticket_number }}
                                        </span>
                                        {{-- Status Badge --}}
                                        @switch($ticket->status)
                                            @case('pending')
                                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-amber-500/[0.12] text-amber-300 ring-1 ring-amber-400/20 shadow-sm shadow-amber-500/10">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-400 shadow-[0_0_6px_rgba(251,191,36,0.6)]"></span>
                                                    Pending
                                                </span>
                                                @break
                                            @case('on_progress')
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
                                                @break
                                            @case('done')
                                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-emerald-500/[0.12] text-emerald-300 ring-1 ring-emerald-400/20 shadow-sm shadow-emerald-500/10">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_rgba(52,211,153,0.6)]"></span>
                                                    Done
                                                </span>
                                                @break
                                            @case('rejected')
                                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-rose-500/[0.12] text-rose-300 ring-1 ring-rose-400/20 shadow-sm shadow-rose-500/10">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-400 shadow-[0_0_6px_rgba(244,63,94,0.6)]"></span>
                                                    Ditolak / Perlu Revisi
                                                </span>
                                                @break
                                        @endswitch
                                        @if($ticket->pendingSparePartRequest)
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold tracking-wide bg-violet-500/[0.12] text-violet-300 ring-1 ring-violet-400/20 shadow-sm shadow-violet-500/10">
                                                <span class="h-1.5 w-1.5 rounded-full bg-violet-400 animate-pulse"></span>
                                                Menunggu Spare Part
                                            </span>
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
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-indigo-500/[0.1] px-2.5 py-1 font-medium text-indigo-300 ring-1 ring-indigo-400/20">
                                            <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-indigo-500/[0.2] text-[9px] font-bold text-indigo-100 ring-1 ring-indigo-400/30">{{ $ticket->assignee ? strtoupper(substr($ticket->assignee->name, 0, 1)) : '?' }}</span>
                                            <span>Teknisi:</span>
                                            @if($ticket->assignee)
                                                <span class="font-semibold text-indigo-200">{{ $ticket->assignee->name }}</span>
                                            @else
                                                <span class="text-slate-500">-</span>
                                            @endif
                                        </span>
                                        <span class="inline-flex items-center gap-1 text-slate-500">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            {{ $ticket->created_at->format($timestampFormat) }}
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
                                       class="mt-4 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2.5 text-sm font-medium text-slate-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-indigo-500/[0.08] hover:text-indigo-300 hover:ring-indigo-400/30 hover:shadow-lg hover:shadow-indigo-500/10">
                                        <svg class="h-4 w-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                        {{ $isImage ? 'Lihat Foto Ukuran Penuh' : 'Lihat Lampiran' }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Rejection / Resubmit Panel --}}
                @if($ticket->status === 'rejected')
                    <div class="overflow-hidden rounded-2xl border border-rose-400/25 bg-rose-500/[0.07] backdrop-blur-xl shadow-xl shadow-rose-500/5" data-aos="fade-up">
                        <div class="flex items-start gap-3 p-6 border-b border-rose-400/15">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500/[0.15] ring-1 ring-rose-400/25">
                                <svg class="h-5 w-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-rose-200">Tiket Anda Ditolak oleh Admin</h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-300">
                                    Foto bukti yang Anda lampirkan tidak diterima. Ganti dengan foto <span class="font-semibold text-rose-300">asli kerusakan yang jelas</span> (JPG/JPEG/PNG, maks. 2MB) lalu kirim ulang untuk diverifikasi kembali.
                                </p>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="rounded-xl bg-white/[0.04] px-4 py-3 ring-1 ring-rose-400/15">
                                <p class="text-[11px] font-semibold uppercase tracking-widest text-rose-400">Alasan Penolakan</p>
                                <p class="mt-1 text-sm leading-relaxed text-slate-200">{{ $ticket->rejection_reason }}</p>
                                @if($ticket->rejected_at)
                                    <p class="mt-2 text-[11px] text-slate-500">Ditolak pada {{ $ticket->rejected_at->format($timestampFormat) }}</p>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('user.tickets.resubmit', $ticket) }}" enctype="multipart/form-data" class="mt-5">
                                @csrf
                                <label class="mb-1.5 block text-sm font-semibold text-slate-200">
                                    Foto Bukti Baru <span class="text-rose-400">*</span>
                                </label>
                                <div x-data="{ fileName: '', previewUrl: '' }" class="relative">
                                    <input type="file" name="attachment" id="resubmit_attachment" class="sr-only"
                                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                        @change="fileName = $event.target.files[0]?.name || ''; previewUrl = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : ''">
                                    <label for="resubmit_attachment"
                                        class="flex cursor-pointer items-center gap-3 rounded-xl border-2 border-dashed border-rose-400/25 bg-white/[0.02] px-4 py-4 transition-all duration-200 hover:border-rose-400/50 hover:bg-rose-500/[0.04]">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-rose-500/[0.12] ring-1 ring-rose-400/25">
                                            <svg class="h-5 w-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                        </div>
                                        <div class="flex-1 text-sm">
                                            <p class="font-medium text-slate-300" x-text="fileName || 'Pilih file gambar baru'"></p>
                                            <p class="mt-0.5 text-xs text-slate-500">Wajib gambar (JPG / JPEG / PNG), maksimal 2MB.</p>
                                        </div>
                                        <span class="shrink-0 rounded-lg bg-rose-500/[0.14] px-3 py-1.5 text-[11px] font-semibold text-rose-300 ring-1 ring-rose-400/25">Pilih File</span>
                                    </label>
                                </div>

                                <div x-show="previewUrl" x-cloak x-transition class="mt-3">
                                    <img :src="previewUrl" alt="Pratinjau foto baru" class="max-h-48 w-full rounded-xl object-cover ring-1 ring-white/[0.08] shadow-lg">
                                </div>

                                <x-input-error :messages="$errors->get('attachment')" class="mt-2 text-rose-300" />

                                <button type="submit"
                                    class="btn-glow btn-shine btn-scale mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-red-600 px-5 py-3 text-sm font-semibold tracking-wide text-white shadow-lg shadow-rose-500/25 ring-1 ring-rose-400/30 transition-all duration-200 hover:from-rose-400 hover:to-red-500 hover:shadow-rose-500/40 active:scale-[0.98]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    Kirim Ulang Bukti
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                    {{-- Discussion Thread --}}
                    <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <div class="px-6 py-4 border-b border-white/[0.06]">
                            <h2 class="text-base font-semibold text-white">Percakapan</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Riwayat komunikasi antara Anda dan tim support</p>
                        </div>

                        <div class="p-6 space-y-5 max-h-[500px] overflow-y-auto custom-scrollbar" id="discussion" style="scroll-behavior: smooth;">
                            @php $hasReplies = false; @endphp
                            @foreach($ticket->replies as $reply)
                                @continue($reply->is_internal_note)
                                @continue($reply->user->role !== 'admin' && $reply->user_id !== auth()->id())
                                @php $hasReplies = true; @endphp
                                @if($reply->user_id === auth()->id())
                                    {{-- My message --}}
                                    <div class="flex justify-end animate-fade-up">
                                        <div class="max-w-[85%] sm:max-w-md">
                                            <div class="bg-gradient-to-br from-indigo-600 to-violet-600 text-white px-4 py-3 rounded-2xl rounded-br-sm shadow-lg shadow-indigo-500/20 ring-1 ring-indigo-400/20">
                                                <p class="text-sm leading-relaxed">{{ $reply->message }}</p>
                                            </div>
                                            <div class="mt-1.5 flex justify-end items-center gap-1.5 text-[11px] text-slate-500">
                                                <span>Anda</span>
                                                <span class="w-1 h-1 rounded-full bg-slate-600"></span>
                                                <span>{{ $reply->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    {{-- Support message (admin/technician) --}}
                                    <div class="flex items-start gap-3 animate-fade-up">
                                        <div class="h-9 w-9 shrink-0 rounded-full bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center text-sm font-bold text-white shadow-md shadow-emerald-500/20 ring-1 ring-emerald-400/30">
                                            {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                                        </div>
                                        <div class="max-w-[85%] sm:max-w-md">
                                            <div class="rounded-2xl rounded-tl-sm bg-white/[0.05] px-4 py-3 ring-1 ring-white/[0.06]">
                                                <p class="mb-1 text-[11px] font-medium text-emerald-300">{{ $reply->user->name }} <span class="text-slate-500">({{ \Illuminate\Support\Str::headline($reply->user->role) }})</span></p>
                                                <p class="text-sm leading-relaxed text-slate-200">{{ $reply->message }}</p>
                                            </div>
                                            <div class="mt-1.5 text-[11px] text-slate-500">
                                                {{ $reply->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach

                            @unless($hasReplies)
                                <div class="py-10 text-center">
                                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] shadow-lg">
                                        <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.94 9.94 0 01-3.9-.79L3 20l1.51-3.94A7.97 7.97 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-slate-300">Belum ada balasan</p>
                                    <p class="mt-1 text-xs text-slate-500">Tim support akan merespons tiket Anda segera.</p>
                                </div>
                            @endunless
                        </div>

                        {{-- Reply Form --}}
                        <div class="px-6 py-4 border-t border-white/[0.06] bg-white/[0.02]">
                            <form method="POST" action="{{ route('user.tickets.reply', $ticket) }}" class="flex items-end gap-3">
                                @csrf
                                <div class="flex-1">
                                    <textarea name="message" rows="2" required
                                        class="glass-input !py-3 !px-4"
                                        placeholder="Tulis balasan Anda..."></textarea>
                                </div>
                                <button type="submit"
                                    class="btn-glow btn-shine btn-scale inline-flex shrink-0 items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500 hover:shadow-indigo-500/40 active:scale-[0.97]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    Kirim
                                </button>
                            </form>
                        </div>
                    </div>

                </div>

                {{-- Sidebar: Ticket Details --}}
                <div class="space-y-6" data-aos="fade-up" data-aos-delay="150">

                    {{-- Status Timeline --}}
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="mb-5 flex items-center gap-2 text-sm font-semibold text-white">
                            <div class="flex h-6 w-6 items-center justify-center rounded-md bg-indigo-500/[0.12] ring-1 ring-indigo-400/20">
                                <svg class="h-3.5 w-3.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                            </div>
                            Status Tiket
                        </h3>
                        <div class="space-y-0">
                            @php
                                $statusFlow = ['pending' => 'Pending', 'on_progress' => 'On Progress', 'done' => 'Done'];
                                $currentStatus = $ticket->status === 'rejected' ? 'pending' : $ticket->status;
                                $currentIdx = array_search($currentStatus, array_keys($statusFlow));
                                $statusKey = array_keys($statusFlow);
                            @endphp
                            @foreach($statusFlow as $key => $label)
                                @php
                                    $idx = array_search($key, $statusKey);
                                    $isDone = $idx <= $currentIdx;
                                @endphp
                                <div class="flex items-start gap-3">
                                    <div class="flex flex-col items-center">
                                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $isDone
                                            ? 'bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-md shadow-indigo-500/30 ring-1 ring-indigo-400/30'
                                            : 'bg-white/[0.06] text-slate-500 ring-1 ring-white/[0.08]' }}">
                                            @if($isDone)
                                                @if($idx < $currentIdx)
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                @else
                                                    <span class="h-1.5 w-1.5 rounded-full bg-white shadow-[0_0_4px_rgba(255,255,255,0.6)]"></span>
                                                @endif
                                            @else
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-600"></span>
                                            @endif
                                        </div>
                                        @if(!$loop->last)
                                            <div class="w-0.5 flex-1 {{ $idx < $currentIdx ? 'bg-gradient-to-b from-indigo-500 to-violet-500' : 'bg-white/[0.08]' }}" style="min-height: 20px;"></div>
                                        @endif
                                    </div>
                                    <div class="pb-5 -mt-1">
                                        <p class="text-sm font-medium {{ $isDone ? 'text-slate-200' : 'text-slate-500' }}">{{ $label }}</p>
                                        @if($idx === $currentIdx)
                                            <p class="text-[11px] font-medium text-indigo-400">Status saat ini</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Ticket Info Card --}}
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="mb-5 flex items-center gap-2 text-sm font-semibold text-white">
                            <div class="flex h-6 w-6 items-center justify-center rounded-md bg-indigo-500/[0.12] ring-1 ring-indigo-400/20">
                                <svg class="h-3.5 w-3.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            Informasi Tiket
                        </h3>
                        <dl class="space-y-4">
                            {{-- Kategori --}}
                            <div class="flex items-center gap-3">
                                <dt class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-500/[0.12] ring-1 ring-indigo-400/20">
                                    <svg class="h-4 w-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                </dt>
                                <dd class="text-sm">
                                    <span class="text-xs text-slate-500 block">Kategori</span>
                                    <span class="text-slate-200 font-medium">{{ $ticket->category->name }}</span>
                                </dd>
                            </div>
                            {{-- Dibuat --}}
                            <div class="flex items-center gap-3">
                                <dt class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-500/[0.12] ring-1 ring-blue-400/20">
                                    <svg class="h-4 w-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </dt>
                                <dd class="text-sm">
                                    <span class="text-xs text-slate-500 block">Dibuat</span>
                                    <span class="text-slate-200 font-medium">{{ $ticket->created_at->format($timestampFormat) }}</span>
                                </dd>
                            </div>
                            @if($ticket->started_at)
                            <div class="flex items-center gap-3">
                                <dt class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-500/[0.12] ring-1 ring-amber-400/20">
                                    <svg class="h-4 w-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </dt>
                                <dd class="text-sm">
                                    <span class="text-xs text-slate-500 block">Mulai Dikerjakan</span>
                                    <span class="text-slate-200 font-medium">{{ $ticket->started_at->format($timestampFormat) }}</span>
                                </dd>
                            </div>
                            @endif
                            @if($ticket->resolved_at)
                            <div class="flex items-center gap-3">
                                <dt class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/[0.12] ring-1 ring-emerald-400/20">
                                    <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </dt>
                                <dd class="text-sm">
                                    <span class="text-xs text-slate-500 block">Selesai</span>
                                    <span class="text-slate-200 font-medium">{{ $ticket->resolved_at->format($timestampFormat) }}</span>
                                </dd>
                            </div>
                            @endif
                            @if($ticket->assignee)
                            <div class="flex items-center gap-3">
                                <dt class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-violet-500/[0.12] ring-1 ring-violet-400/20">
                                    <svg class="h-4 w-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </dt>
                                <dd class="text-sm">
                                    <span class="text-xs text-slate-500 block">Ditangani Oleh</span>
                                    <span class="inline-flex items-center gap-1.5 text-slate-200 font-medium">
                                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 text-[10px] font-bold text-white shadow-sm ring-1 ring-indigo-400/30">
                                            {{ strtoupper(substr($ticket->assignee->name, 0, 1)) }}
                                        </span>
                                        {{ $ticket->assignee->name }}
                                    </span>
                                </dd>
                            </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Custom scrollbar for discussion thread --}}
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.15); }
    </style>

    <script>
        window.addEventListener('load', function() {
            var el = document.getElementById('discussion');
            if (el) el.scrollTop = el.scrollHeight;
        });
    </script>
</x-app-layout>