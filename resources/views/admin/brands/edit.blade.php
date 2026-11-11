<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <a href="{{ route('admin.brands.index') }}" class="mb-6 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2 text-sm text-slate-400 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.06] hover:text-indigo-300 hover:ring-indigo-400/30" data-aos="fade-down">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>

            <div class="mb-8" data-aos="fade-down">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">Edit</div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Edit Merek</h1>
            </div>

            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up">
                <div class="p-6 sm:p-8">
                    <form method="POST" action="{{ route('admin.brands.update', $brand) }}" class="space-y-6">
                        @csrf @method('PUT')
                        <div>
                            <x-input-label for="sub_item_id" value="Sub Kategori" />
                            <select id="sub_item_id" name="sub_item_id" class="glass-select mt-1.5" required>
                                <option value="" class="bg-[#0d1526]">-- Pilih Sub Kategori --</option>
                                @foreach($subItems as $subItem)
                                    <option value="{{ $subItem->id }}" @selected(old('sub_item_id', $brand->sub_item_id) == $subItem->id) class="bg-[#0d1526]">{{ $subItem->name }} ({{ $subItem->category->name }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('sub_item_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="name" value="Nama Merek" />
                            <x-text-input id="name" name="name" type="text" class="mt-1.5" :value="old('name', $brand->name)" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div class="flex items-center justify-between border-t border-white/[0.06] pt-6">
                            <a href="{{ route('admin.brands.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/[0.08] bg-white/[0.03] px-5 py-2.5 text-sm font-medium text-slate-300 transition-all duration-200 hover:bg-white/[0.06] hover:text-white">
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