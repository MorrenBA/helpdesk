<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <a href="{{ route('admin.technicians.index') }}" class="mb-6 inline-flex items-center gap-2 rounded-xl bg-white/[0.04] px-4 py-2 text-sm text-slate-400 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.06] hover:text-indigo-300 hover:ring-indigo-400/30" data-aos="fade-down">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>

            <div class="mb-6" data-aos="fade-down">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">Edit Akun</div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Edit Teknisi</h1>
                <p class="mt-2 text-sm text-white/40">Perbarui data akun teknisi {{ $technician->name }}.</p>
            </div>

            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up">
                <div class="p-6 sm:p-8">
                    <form method="POST" action="{{ route('admin.technicians.update', $technician) }}" class="space-y-6" x-data="{ showPassword: false }">
                        @csrf @method('PUT')
                        <div>
                            <x-input-label for="name" value="Nama Lengkap" />
                            <x-text-input id="name" name="name" type="text" class="mt-1.5" :value="old('name', $technician->name)" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="email" value="Alamat Email Resmi" />
                            <x-text-input id="email" name="email" type="email" class="mt-1.5" :value="old('email', $technician->email)" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password" value="Kata Sandi Baru (opsional)" />
                            <div class="relative mt-1.5">
                                <input id="password" name="password" type="password" x-bind:type="showPassword ? 'text' : 'password'"
                                       class="glass-input w-full !pr-11" placeholder="Kosongkan jika tidak mengganti kata sandi" />
                                <button type="button" @click="showPassword = !showPassword"
                                        class="absolute inset-y-0 right-1 flex items-center rounded-lg p-2 text-slate-400 transition-colors duration-150 hover:text-indigo-300" title="Tampilkan/sembunyikan">
                                    <svg x-show="!showPassword" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-white/[0.06] bg-white/[0.02] px-5 py-4">
                            <div>
                                <p class="text-sm font-semibold text-slate-200">Semua teknisi dapat login</p>
                                <p class="mt-0.5 text-xs text-slate-500">Nonaktifkan jika teknisi tidak lagi bertugas.</p>
                            </div>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="hidden" name="is_active" value="0" />
                                <input type="checkbox" name="is_active" value="1" class="peer sr-only" @checked(old('is_active', $technician->is_active)) />
                                <div class="peer h-6 w-11 rounded-full bg-white/[0.08] ring-1 ring-white/[0.12] transition-colors duration-200 peer-checked:bg-emerald-500/80 peer-checked:ring-emerald-400/40 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-all after:duration-200 peer-checked:after:translate-x-5"></div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between border-t border-white/[0.06] pt-6">
                            <a href="{{ route('admin.technicians.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/[0.08] bg-white/[0.03] px-5 py-2.5 text-sm font-medium text-slate-300 transition-all duration-200 hover:bg-white/[0.06] hover:text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Batal
                            </a>
                            <button type="submit" class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500 active:scale-[0.97]">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>