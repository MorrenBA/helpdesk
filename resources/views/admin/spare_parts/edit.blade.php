<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <a href="{{ route('admin.spare-parts.index') }}" class="mb-6 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2 text-sm text-slate-400 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.06] hover:text-indigo-300 hover:ring-indigo-400/30" data-aos="fade-down">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>

            <div class="mb-8" data-aos="fade-down">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">Edit</div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Edit Spare Part</h1>
                <p class="mt-2 text-sm text-slate-500">Sub kategori: {{ $sparePart->subItem?->name ?? '-' }}</p>
            </div>

            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up">
                <div class="p-6 sm:p-8">
                    <form method="POST" action="{{ route('admin.spare-parts.update', $sparePart) }}" class="space-y-6">
                        @csrf @method('PUT')
                        <div>
                            <x-input-label for="name" value="Nama Spare Part" />
                            <x-text-input id="name" name="name" type="text" class="mt-1.5" :value="old('name', $sparePart->name)" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="stock" value="Stok" />
                            <x-text-input id="stock" name="stock" type="number" min="0" max="100000" class="mt-1.5" :value="old('stock', $sparePart->stock)" required />
                            <p class="mt-1.5 text-xs text-slate-500">Stok bisa disesuaikan manual di sini. Pengurangan otomatis terjadi saat admin menyetujui permintaan.</p>
                            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                        </div>
                        <label class="flex items-center gap-3 rounded-xl bg-white/[0.03] px-4 py-3 ring-1 ring-white/[0.06]">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $sparePart->is_active)) class="h-4 w-4 rounded border-white/20 bg-white/5 text-indigo-500 focus:ring-indigo-400">
                            <span class="text-sm text-slate-300">Aktif digunakan</span>
                        </label>
                        <div class="flex items-center justify-between border-t border-white/[0.06] pt-6">
                            <a href="{{ route('admin.spare-parts.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/[0.08] bg-white/[0.03] px-5 py-2.5 text-sm font-medium text-slate-300 transition-all duration-200 hover:bg-white/[0.06] hover:text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Batal
                            </a>
                            <button type="submit" class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500 active:scale-[0.97]">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
