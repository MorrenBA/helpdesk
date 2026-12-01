<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <a href="{{ route('admin.user-assets.index') }}" class="mb-6 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2 text-sm text-slate-400 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.06] hover:text-indigo-300 hover:ring-indigo-400/30" data-aos="fade-down">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke daftar aset
            </a>

            <div class="mb-6" data-aos="fade-down">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">{{ $asset ? 'Edit Aset' : 'Pendaftaran Baru' }}</div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">{{ $asset ? 'Edit Aset Pengguna' : 'Daftarkan Aset Pengguna' }}</h1>
                <p class="mt-2 text-sm text-white/40">Aset yang aktif akan otomatis tersedia saat pengguna membuat tiket.</p>
            </div>

            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up">
                <div class="p-6 sm:p-8">
                    <form method="POST"
                          action="{{ $asset ? route('admin.user-assets.update', $asset) : route('admin.user-assets.store') }}"
                          class="space-y-6"
                          x-data="assetForm()"
                          x-init="init()">
                        @csrf
                        @if($asset) @method('PUT') @endif

                        <div>
                            <x-input-label for="user_id" value="Pemilik Aset" />
                            <select id="user_id" name="user_id" class="glass-select mt-1.5" required>
                                <option value="">-- Pilih Pengguna --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" @selected(old('user_id', $asset?->user_id) == $user->id)>{{ $user->name }} — {{ $user->email }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="type" value="Tipe Aset" />
                                <select id="type" name="type" class="glass-select mt-1.5" x-model="type"
                                        @change="type = $event.target.value" required>
                                    @foreach(\App\Models\UserAsset::TYPE_LABELS as $value => $label)
                                        <option value="{{ $value }}" @selected(old('type', $asset?->type ?? \App\Models\UserAsset::TYPE_HARDWARE) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('type')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="identifier" value="Identitas Aset" />
                                <x-text-input id="identifier" name="identifier" type="text" class="mt-1.5"
                                              :value="old('identifier', $asset?->identifier)"
                                              x-bind:placeholder="identifierLabel" />
                                <p class="mt-1.5 text-xs text-slate-500" x-text="'Contoh: ' + identifierExample"></p>
                                <x-input-error :messages="$errors->get('identifier')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="name" value="Nama Aset" />
                            <x-text-input id="name" name="name" type="text" class="mt-1.5"
                                          :value="old('name', $asset?->name)"
                                           placeholder="contoh: Laptop ThinkPad X270 / Web Internal" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="category_id" value="Kategori" />
                                <select id="category_id" name="category_id" class="glass-select mt-1.5"
                                        x-model="selectedCategory" @change="onCategoryChange">
                                    <option value="">-- Tidak ditentukan --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id', $asset?->category_id) == $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="sub_item_id" value="Sub Kategori" />
                                <select id="sub_item_id" name="sub_item_id" class="glass-select mt-1.5"
                                        :disabled="!selectedCategory">
                                    <option value="" x-text="selectedCategory ? '-- Pilih Sub Kategori --' : '-- Pilih Kategori Dulu --'"></option>
                                    <template x-for="item in subItems" :key="item.id">
                                        <option :value="item.id" x-text="item.name"></option>
                                    </template>
                                </select>
                                <x-input-error :messages="$errors->get('sub_item_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="brand_id" value="Merek / Versi" />
                                <select id="brand_id" name="brand_id" class="glass-select mt-1.5"
                                        :disabled="!subItems.length">
                                    <option value="" x-text="subItems.length ? '-- Pilih Merek / Versi --' : '-- Pilih Sub Kategori Dulu --'"></option>
                                    <template x-for="item in brands" :key="item.id">
                                        <option :value="item.id" x-text="item.name"></option>
                                    </template>
                                </select>
                                <x-input-error :messages="$errors->get('brand_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="location_id" value="Lokasi Default" />
                                <select id="location_id" name="location_id" class="glass-select mt-1.5">
                                    <option value="">-- Tidak ditentukan --</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" @selected(old('location_id', $asset?->location_id) == $location->id)>{{ $location->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('location_id')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="notes" value="Catatan Internal" />
                            <textarea id="notes" name="notes" rows="3" class="glass-input mt-1.5 resize-none"
                                      placeholder="Contoh: aset dibagikan ke user sejak 2026-01-15">{{ old('notes', $asset?->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <label class="flex cursor-pointer items-center gap-3 rounded-xl bg-white/[0.03] px-4 py-3 ring-1 ring-white/[0.06]">
                            <input type="checkbox" name="is_active" value="1"
                                   @checked(old('is_active', $asset ? $asset->is_active : true))
                                   class="h-4 w-4 rounded border-white/20 bg-white/5 text-indigo-500 focus:ring-indigo-400" />
                            <span class="text-sm text-slate-300">Aset aktif (bisa dipilih saat membuat tiket)</span>
                        </label>

                        <div class="flex items-center justify-between border-t border-white/[0.06] pt-6">
                            <a href="{{ route('admin.user-assets.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/[0.08] bg-white/[0.03] px-5 py-2.5 text-sm font-medium text-slate-300 transition-all duration-200 hover:bg-white/[0.06] hover:text-white">
                                Batal
                            </a>
                            <button type="submit" class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500 active:scale-[0.97]">
                                {{ $asset ? 'Simpan Perubahan' : 'Daftarkan Aset' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function assetForm() {
            return {
                type: @json(old('type', $asset?->type ?? \App\Models\UserAsset::TYPE_HARDWARE)),
                selectedCategory: @json(old('category_id', $asset?->category_id)),
                subItems: [],
                brands: [],

                get identifierLabel() {
                    return {
                        hardware: 'Nomor Serial',
                        software: 'Lisensi / Versi',
                    }[this.type] ?? 'Identitas Aset';
                },

                get identifierExample() {
                    return {
                        hardware: 'PF-3XYZ98 / 5CGX1234',
                        software: 'WEB-INTERNAL-001',
                    }[this.type] ?? '';
                },

                async init() {
                    const subItemId = @json(old('sub_item_id', $asset?->sub_item_id));
                    const brandId = @json(old('brand_id', $asset?->brand_id));

                    if (this.selectedCategory) {
                        await this.loadSubItems(this.selectedCategory);
                    }
                    if (subItemId) {
                        document.getElementById('sub_item_id').value = subItemId;
                        await this.loadBrands(subItemId);
                    }
                    if (brandId) {
                        document.getElementById('brand_id').value = brandId;
                    }
                },

                onCategoryChange() {
                    this.subItems = [];
                    this.brands = [];
                    document.getElementById('sub_item_id').value = '';
                    document.getElementById('brand_id').value = '';

                    if (this.selectedCategory) {
                        this.loadSubItems(this.selectedCategory);
                    }
                },

                async loadSubItems(categoryId) {
                    const res = await fetch(`{{ route('admin.user-assets.sub-items') }}?category_id=${categoryId}`);
                    this.subItems = await res.json();

                    const subItemId = document.getElementById('sub_item_id').value;
                    if (subItemId) {
                        await this.loadBrands(subItemId);
                    }
                },

                async loadBrands(subItemId) {
                    const res = await fetch(`{{ route('admin.user-assets.brands') }}?sub_item_id=${subItemId}`);
                    this.brands = await res.json();
                },
            };
        }
    </script>
</x-app-layout>
