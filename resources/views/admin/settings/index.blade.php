<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-400/20 bg-emerald-500/[0.08] px-4 py-3 text-sm text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-8" data-aos="fade-down">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">
                    Otomasi Tiket
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Pengaturan Timeout</h1>
                <p class="mt-2 text-sm text-white/40">
                    Atur batas waktu teknisi memberi balasan sejak tiket ditugaskan.
                </p>
            </div>

            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up">
                <div class="p-6 sm:p-8">
                    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="assignment_timeout_minutes" value="Batas waktu respons (menit)" />
                            <x-text-input id="assignment_timeout_minutes"
                                          name="assignment_timeout_minutes"
                                          type="number"
                                          min="1"
                                          max="10080"
                                          class="mt-1.5"
                                          :value="old('assignment_timeout_minutes', $timeoutMinutes)"
                                          required />
                            <x-input-error :messages="$errors->get('assignment_timeout_minutes')" class="mt-2" />
                            <p class="mt-2 text-xs leading-relaxed text-slate-400">
                                Timer mulai berjalan saat admin menugaskan tiket. Jika teknisi tidak membalas atau
                                tidak menekan tombol Mulai Pengerjaan dalam batas ini, tiket akan kembali ke admin
                                dan teknisi menjadi Ready kembali.
                            </p>
                        </div>

                        <div class="flex items-center justify-end border-t border-white/[0.06] pt-6">
                            <button type="submit"
                                    class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500 active:scale-[0.97]">
                                Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
