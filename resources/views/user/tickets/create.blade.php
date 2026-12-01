<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Back Link --}}
            <a href="{{ route('user.tickets.index') }}" class="mb-6 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2 text-sm text-slate-400 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.06] hover:text-indigo-300 hover:ring-indigo-400/30" data-aos="fade-down">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke daftar tiket
            </a>

            {{-- Header --}}
            <div class="mb-8" data-aos="fade-down">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">
                    Buat Tiket Baru
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 flex items-center justify-center shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Buat Tiket Baru</h1>
                </div>
                <p class="mt-2 text-sm text-white/40">Laporkan kendala yang Anda alami, tim support akan segera membantu.</p>
            </div>

            @if($hasActiveTicket)
                @if($activeTicket->status === 'rejected')
                    {{-- Peringatan: Tiket Ditolak -> perlu ganti foto --}}
                    <div class="mb-6 overflow-hidden rounded-2xl border border-rose-400/25 bg-rose-500/[0.08] shadow-lg shadow-rose-500/5 backdrop-blur-xl" data-aos="fade-up">
                        <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:p-7">
                            <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-rose-500/25 to-red-500/25 ring-1 ring-rose-400/30">
                                <div class="absolute inset-0 rounded-2xl animate-pulse-ring bg-rose-400/25"></div>
                                <svg class="relative h-7 w-7 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <h2 class="text-base font-bold text-rose-200">Tiket Anda Ditolak — Perlu Perbaikan Foto</h2>
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-500/[0.12] px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-rose-300 ring-1 ring-rose-400/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span> Ditolak
                                    </span>
                                </div>
                                <p class="mt-1 text-sm leading-relaxed text-slate-300">
                                    Anda tidak dapat membuat tiket baru selama masih ada tiket yang ditolak. Ganti foto lampiran yang benar melalui tiket yang sama, lalu kirim ulang bukti.
                                </p>
                            </div>
                            <a href="{{ route('user.tickets.show', $activeTicket) }}"
                               class="btn-glow btn-scale inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-red-600 px-5 py-3 text-sm font-semibold tracking-wide text-white shadow-lg shadow-rose-500/25 ring-1 ring-rose-400/25 transition-all duration-200 hover:from-rose-400 hover:to-red-500 hover:shadow-rose-500/40">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                Ganti Foto & Kirim Ulang
                            </a>
                        </div>
                    </div>
                @else
                {{-- Peringatan: Tiket Aktif --}}
                <div class="mb-6 overflow-hidden rounded-2xl border border-amber-400/25 bg-amber-500/[0.08] shadow-lg shadow-amber-500/5 backdrop-blur-xl" data-aos="fade-up">
                    <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:p-7">
                        <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500/25 to-orange-500/25 ring-1 ring-amber-400/30">
                            <div class="absolute inset-0 rounded-2xl animate-pulse-ring bg-amber-400/25"></div>
                            <svg class="relative h-7 w-7 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <h2 class="text-base font-bold text-amber-200">Tiket Anda Sedang Diproses</h2>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/[0.12] px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-amber-300 ring-1 ring-amber-400/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-400 animate-pulse"></span> Aktif
                                </span>
                            </div>
                            <p class="mt-1 text-sm leading-relaxed text-slate-300">
                                Anda memiliki tiket yang sedang diproses. Harap tunggu hingga tiket sebelumnya selesai (<span class="font-semibold text-emerald-300">Done</span>) sebelum membuat tiket baru.
                            </p>
                        </div>
                        <a href="{{ route('user.tickets.show', $activeTicket) }}"
                           class="btn-glow btn-scale inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 px-5 py-3 text-sm font-semibold tracking-wide text-white shadow-lg shadow-amber-500/25 ring-1 ring-amber-400/25 transition-all duration-200 hover:from-amber-400 hover:to-orange-500 hover:shadow-amber-500/40">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            Lihat Status Tiket Saya
                        </a>
                    </div>
                    @endif
                    @if($errors->has('active_ticket'))
                        <div class="border-t border-amber-400/15 bg-amber-500/[0.06] px-6 py-3 text-xs text-amber-300">
                            {{ $errors->first('active_ticket') }}
                        </div>
                    @endif
                </div>
            @endif

            @if(!$hasActiveTicket)
            {{-- Form Card --}}
            @php
                $assetPayload = $assets->map(fn ($asset) => [
                    'id' => $asset->id,
                    'name' => $asset->name,
                    'identifier' => $asset->identifier,
                    'type_label' => $asset->typeLabel(),
                    'identifier_label' => $asset->identifierLabel(),
                    'location_name' => $asset->location?->name,
                    'sub_item_id' => $asset->sub_item_id,
                    'sub_item_name' => $asset->subItem?->name,
                    'category_name' => $asset->category?->name,
                ])->values()->all();
                $sparePartsPayload = $spareParts->map(fn ($part) => [
                    'id' => $part->id,
                    'name' => $part->name,
                    'sub_item_id' => $part->sub_item_id,
                ])->values()->all();
            @endphp

            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up">
                {{-- Step Indicator --}}
                <div class="px-6 sm:px-8 pt-6 border-b border-white/[0.06]">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="flex items-center gap-1.5">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-indigo-600 to-violet-600 text-[11px] font-bold text-white shadow-md shadow-indigo-500/30 ring-1 ring-indigo-400/30">1</span>
                            <span class="text-xs font-semibold text-slate-200">Pilih Aset</span>
                        </div>
                        <div class="mx-2 h-px flex-1 bg-white/[0.08]"></div>
                        <div class="flex items-center gap-1.5">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/[0.06] text-[11px] font-bold text-slate-500 ring-1 ring-white/[0.08]">2</span>
                            <span class="text-xs font-medium text-slate-500">Bukti Kerusakan</span>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('user.tickets.store') }}" enctype="multipart/form-data" class="p-6 sm:p-8"
                      x-data="ticketForm()"
                      x-init="init()">
                    @csrf

                    {{-- Aset terdaftar milik user --}}
                    <div class="mb-7">
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-200">Aset Anda yang Terdaftar</p>
                                <p class="mt-1 text-xs text-slate-500">Data ini sudah tercatat di sistem, jadi tidak perlu memilih kategori lagi.</p>
                            </div>
                            @if($assets->isNotEmpty())
                                <span class="shrink-0 rounded-lg bg-indigo-500/[0.1] px-2.5 py-1 text-[11px] font-semibold text-indigo-300 ring-1 ring-indigo-400/20">{{ $assets->count() }} aset</span>
                            @endif
                        </div>

                        @if($assets->isEmpty())
                            <div class="rounded-xl border border-dashed border-white/[0.12] bg-white/[0.02] px-4 py-8 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-500/[0.10] ring-1 ring-indigo-400/20">
                                    <svg class="h-6 w-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-200">Belum ada aset terdaftar atas nama Anda</p>
                                <p class="mx-auto mt-1 max-w-sm text-xs leading-relaxed text-slate-500">Hubungi admin untuk mendaftarkan laptop, keyboard, atau software Web sebelum membuat tiket.</p>
                                <a href="{{ route('user.tickets.index') }}" class="btn-glow mt-4 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2.5 text-xs font-semibold text-white shadow-lg shadow-indigo-500/20 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500">
                                    Lihat Daftar Tiket
                                </a>
                            </div>
                        @else
                            <div class="space-y-2.5">
                                @foreach($assets as $asset)
                                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border px-4 py-3.5 ring-1 transition-all duration-200 hover:border-indigo-400/40 hover:bg-indigo-500/[0.05]"
                                           :class="selectedAssetId == {{ $asset->id }}
                                                ? 'border-indigo-400/50 bg-indigo-500/[0.08] ring-indigo-400/30'
                                                : 'border-white/[0.08] bg-white/[0.02] ring-white/[0.06]'">
                                        <input type="radio" name="user_asset_id" value="{{ $asset->id }}"
                                               class="mt-0.5 h-4 w-4 shrink-0 border-white/20 bg-white/5 text-indigo-500 focus:ring-indigo-400"
                                                 x-model="selectedAssetId"
                                                 @change="syncAssetSubject(); damagedSparePartId = ''"
                                                required
                                                @checked(old('user_asset_id', $assets->count() === 1 ? $assets->first()->id : null) == $asset->id)>
                                        <span class="min-w-0 flex-1">
                                            <span class="flex flex-wrap items-center gap-2">
                                                <span class="font-semibold text-slate-200">{{ $asset->name }}</span>
                                                <span class="rounded-md bg-white/[0.05] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-400 ring-1 ring-white/[0.08]">{{ $asset->typeLabel() }}</span>
                                            </span>
                                            <span class="mt-1 block truncate font-mono text-[11px] text-slate-500">{{ $asset->identifier ? $asset->identifierLabel().': '.$asset->identifier : $asset->identifierLabel().': -' }}</span>
                                            @if($asset->subItem || $asset->brand)
                                                <span class="mt-0.5 block text-[11px] text-slate-500">
                                                    {{ $asset->subItem?->name ?? '-' }}{{ $asset->brand ? ' · '.$asset->brand->name : '' }}
                                                </span>
                                            @endif
                                            @if($asset->location)
                                                <span class="mt-0.5 block text-[11px] text-slate-500">{{ $asset->location->name }}</span>
                                            @endif
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        <x-input-error :messages="$errors->get('user_asset_id')" class="mt-2" />
                    </div>

                    <div class="mb-6" x-show="needsSparePart" x-transition x-cloak>
                        <label for="damaged_spare_part_id" class="mb-1.5 block text-sm font-semibold text-slate-200">
                            Komponen yang Rusak <span class="text-rose-400">*</span>
                        </label>
                        <select id="damaged_spare_part_id" name="damaged_spare_part_id" class="glass-select"
                                x-model="damagedSparePartId" :required="needsSparePart">
                            <option value="" class="bg-[#0d1526]">-- Pilih Komponen --</option>
                            <template x-for="part in availableSpareParts" :key="part.id">
                                <option :value="part.id" x-text="part.name" class="bg-[#0d1526]"></option>
                            </template>
                        </select>
                        <p class="mt-1.5 text-xs text-slate-500">Komponen ini akan diminta teknisi ke admin sebelum pengerjaan dimulai.</p>
                        <x-input-error :messages="$errors->get('damaged_spare_part_id')" class="mt-2" />
                    </div>

                    {{-- Subjek (dihasilkan otomatis dari aset) --}}
                    <div class="mb-6" x-show="subject" x-transition x-cloak>
                        <div class="flex items-center gap-3 rounded-xl bg-indigo-500/[0.08] px-4 py-3 ring-1 ring-indigo-400/20">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-500/[0.12]">
                                <svg class="h-4 w-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-widest text-indigo-400">Subjek Tiket</p>
                                <p class="text-sm font-semibold text-indigo-200" x-text="subject"></p>
                            </div>
                        </div>
                    </div>

                    @if($assets->isNotEmpty())
                    {{-- Deskripsi --}}
                    <div class="mb-6">
                        <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-200">
                            Deskripsi Kendala <span class="text-rose-400">*</span>
                        </label>
                        <div class="group relative">
                            <div class="pointer-events-none absolute top-3 left-0 flex items-center pl-3.5">
                                <svg class="h-4 w-4 text-slate-500 transition-colors group-focus-within:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </div>
                            <textarea name="description" id="description" rows="6"
                                class="glass-input !pl-10 !py-3 resize-none"
                                placeholder="Jelaskan detail kendala yang Anda alami secara lengkap..."
                                required>{{ old('description') }}</textarea>
                        </div>
                        <div class="flex items-center justify-between">
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            <span class="ml-auto mt-2 text-[11px] text-slate-500">Semakin detail, semakin cepat kami membantu</span>
                        </div>
                    </div>

                    {{-- Lampiran --}}
                    <div class="mb-8">
                        <label for="attachment" class="mb-1.5 block text-sm font-semibold text-slate-200">
                            Foto Bukti Kerusakan <span class="text-slate-500 font-normal">(disarankan)</span>
                        </label>
                        <div x-data="{ fileName: '', previewUrl: '' }" class="relative">
                            <input type="file" name="attachment" id="attachment" class="sr-only"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                @change="fileName = $event.target.files[0]?.name || ''; previewUrl = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : ''">
                            <label for="attachment"
                                class="flex cursor-pointer items-center gap-3 rounded-xl border-2 border-dashed border-white/[0.08] bg-white/[0.02] px-4 py-4 transition-all duration-200 hover:border-indigo-400/40 hover:bg-indigo-500/[0.04] hover:shadow-lg hover:shadow-indigo-500/5">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/[0.06] ring-1 ring-white/[0.08]">
                                    <svg class="h-5 w-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                </div>
                                <div class="flex-1 text-sm">
                                    <p class="font-medium text-slate-300" x-text="fileName || 'Pilih file atau seret ke sini'"></p>
                                    <p class="mt-0.5 text-xs text-slate-500">Wajib gambar (JPG / JPEG / PNG), maksimal 2MB.</p>
                                </div>
                                <span class="shrink-0 rounded-lg bg-indigo-500/[0.12] px-3 py-1.5 text-[11px] font-semibold text-indigo-300 ring-1 ring-indigo-400/20">Pilih File</span>
                            </label>
                        </div>

                        {{-- Pratinjau gambar sebelum submit --}}
                        <div x-show="previewUrl" x-cloak x-transition class="mt-3">
                            <p class="mb-1.5 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Pratinjau Lampiran</p>
                            <img :src="previewUrl" alt="Pratinjau lampiran" class="max-h-56 w-full rounded-xl object-cover ring-1 ring-white/[0.08] shadow-lg">
                        </div>

                        {{-- Peringatan foto tidak valid --}}
                        <div class="mt-4 flex items-start gap-2.5 rounded-xl bg-rose-500/[0.06] px-4 py-3 text-xs leading-relaxed text-rose-300 ring-1 ring-rose-400/20">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                            <span>
                                Lampiran harus <span class="font-semibold text-rose-200">foto asli kerusakan</span> yang sesuai kendala Anda. Tiket dengan foto tidak jelas atau tidak sesuai berisiko <span class="font-semibold text-rose-200">ditolak oleh admin</span>, dan Anda wajib mengganti foto melalui tiket yang sama.
                            </span>
                        </div>
                        <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-between border-t border-white/[0.06] pt-6">
                        <a href="{{ route('user.tickets.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-white/[0.08] bg-white/[0.03] px-5 py-3 text-sm font-medium text-slate-300 transition-all duration-200 hover:bg-white/[0.06] hover:text-white hover:ring-1 hover:ring-white/[0.12]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Batal
                        </a>
                        <button type="submit"
                            class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500 hover:shadow-indigo-500/40 active:scale-[0.97]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Kirim Tiket
                        </button>
                    </div>
                    @endif

                </form>
            </div>

            @if(!$hasActiveTicket)
                <script>
                    function ticketForm() {
                        return {
                            assets: @json($assetPayload),
                            spareParts: @json($sparePartsPayload),
                            selectedAssetId: @json(old('user_asset_id', $assets->count() === 1 ? $assets->first()->id : null)),
                            damagedSparePartId: @json(old('damaged_spare_part_id')),
                            subject: '',

                            get selectedAsset() {
                                return this.assets.find(asset => String(asset.id) === String(this.selectedAssetId));
                            },

                            get needsSparePart() {
                                return Boolean(this.selectedAsset
                                    && this.selectedAsset.category_name === 'Hardware'
                                    && this.selectedAsset.sub_item_name === 'Laptop');
                            },

                            get availableSpareParts() {
                                if (! this.needsSparePart) {
                                    return [];
                                }

                                return this.spareParts.filter(part =>
                                    String(part.sub_item_id) === String(this.selectedAsset.sub_item_id));
                            },

                            init() {
                                this.syncAssetSubject();
                            },

                            syncAssetSubject() {
                                if (! this.selectedAsset) {
                                    this.subject = '';
                                    return;
                                }

                                const asset = this.selectedAsset;
                                this.subject = asset.name
                                    + (asset.identifier ? ' [' + asset.identifier + ']' : '')
                                    + (asset.location_name ? ' - ' + asset.location_name : '');
                            }
                        }
                    }
                </script>
            @endif
            @endif
        </div>
    </div>
</x-app-layout>