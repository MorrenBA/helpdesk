<x-guest-layout>
    {{-- Header --}}
    <div class="mb-8 animate-fade-up">
        <h2 class="text-2xl font-bold tracking-tight text-gradient">Buat akun baru</h2>
        <p class="mt-1.5 text-sm text-white/40">Daftar sebagai user untuk mengakses helpdesk.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5 animate-fade-up-delay-1">
        @csrf

        {{-- Name --}}
        <div>
            <div class="relative">
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       autofocus autocomplete="name" placeholder=" "
                       class="peer block w-full rounded-xl border bg-white/[0.04] px-4 pb-2.5 pt-5 text-sm text-white placeholder-transparent outline-none transition-all duration-200 focus:ring-2 @error('name') border-red-500/50 focus:border-red-500 focus:ring-red-500/20 @else border-white/10 focus:border-indigo-500/50 focus:ring-indigo-500/20 @enderror" />
                <label for="name"
                       class="pointer-events-none absolute left-4 -top-0.5 z-10 bg-[#0b1120] px-1 text-[11px] font-medium text-indigo-400 transition-all duration-200 ease-out
                              peer-placeholder-shown:top-3 peer-placeholder-shown:text-sm peer-placeholder-shown:font-normal peer-placeholder-shown:bg-transparent peer-placeholder-shown:text-white/40
                              peer-focus:-top-0.5 peer-focus:text-[11px] peer-focus:font-medium peer-focus:bg-[#0b1120] peer-focus:text-indigo-400">
                    Nama Lengkap
                </label>
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        {{-- Email --}}
        <div>
            <div class="relative">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       autocomplete="username" placeholder=" "
                       class="peer block w-full rounded-xl border bg-white/[0.04] px-4 pb-2.5 pt-5 text-sm text-white placeholder-transparent outline-none transition-all duration-200 focus:ring-2 @error('email') border-red-500/50 focus:border-red-500 focus:ring-red-500/20 @else border-white/10 focus:border-indigo-500/50 focus:ring-indigo-500/20 @enderror" />
                <label for="email"
                       class="pointer-events-none absolute left-4 -top-0.5 z-10 bg-[#0b1120] px-1 text-[11px] font-medium text-indigo-400 transition-all duration-200 ease-out
                              peer-placeholder-shown:top-3 peer-placeholder-shown:text-sm peer-placeholder-shown:font-normal peer-placeholder-shown:bg-transparent peer-placeholder-shown:text-white/40
                              peer-focus:-top-0.5 peer-focus:text-[11px] peer-focus:font-medium peer-focus:bg-[#0b1120] peer-focus:text-indigo-400">
                    Email
                </label>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        {{-- Password --}}
        <div>
            <div class="relative">
                <input id="password" type="password" name="password" required
                       autocomplete="new-password" placeholder=" "
                       class="peer block w-full rounded-xl border bg-white/[0.04] px-4 pb-2.5 pt-5 pr-12 text-sm text-white placeholder-transparent outline-none transition-all duration-200 focus:ring-2 @error('password') border-red-500/50 focus:border-red-500 focus:ring-red-500/20 @else border-white/10 focus:border-indigo-500/50 focus:ring-indigo-500/20 @enderror" />
                <label for="password"
                       class="pointer-events-none absolute left-4 -top-0.5 z-10 bg-[#0b1120] px-1 text-[11px] font-medium text-indigo-400 transition-all duration-200 ease-out
                              peer-placeholder-shown:top-3 peer-placeholder-shown:text-sm peer-placeholder-shown:font-normal peer-placeholder-shown:bg-transparent peer-placeholder-shown:text-white/40
                              peer-focus:-top-0.5 peer-focus:text-[11px] peer-focus:font-medium peer-focus:bg-[#0b1120] peer-focus:text-indigo-400">
                    Password
                </label>
                <button type="button" id="toggle-password"
                        class="absolute right-3 top-1/2 -translate-y-1/2 rounded-md p-1 text-white/30 transition-colors duration-200 hover:text-white/60 focus:outline-none"
                        tabindex="-1" aria-label="Toggle password visibility">
                    <svg id="eye-open" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg id="eye-closed" class="hidden h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        {{-- Password Confirmation --}}
        <div>
            <div class="relative">
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       autocomplete="new-password" placeholder=" "
                       class="peer block w-full rounded-xl border bg-white/[0.04] px-4 pb-2.5 pt-5 pr-12 text-sm text-white placeholder-transparent outline-none transition-all duration-200 focus:ring-2 @error('password_confirmation') border-red-500/50 focus:border-red-500 focus:ring-red-500/20 @else border-white/10 focus:border-indigo-500/50 focus:ring-indigo-500/20 @enderror" />
                <label for="password_confirmation"
                       class="pointer-events-none absolute left-4 -top-0.5 z-10 bg-[#0b1120] px-1 text-[11px] font-medium text-indigo-400 transition-all duration-200 ease-out
                              peer-placeholder-shown:top-3 peer-placeholder-shown:text-sm peer-placeholder-shown:font-normal peer-placeholder-shown:bg-transparent peer-placeholder-shown:text-white/40
                              peer-focus:-top-0.5 peer-focus:text-[11px] peer-focus:font-medium peer-focus:bg-[#0b1120] peer-focus:text-indigo-400">
                    Konfirmasi Password
                </label>
                <button type="button" id="toggle-password-confirm"
                        class="absolute right-3 top-1/2 -translate-y-1/2 rounded-md p-1 text-white/30 transition-colors duration-200 hover:text-white/60 focus:outline-none"
                        tabindex="-1" aria-label="Toggle confirm password visibility">
                    <svg id="eye-open-confirm" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg id="eye-closed-confirm" class="hidden h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        {{-- Terms --}}
        <p class="text-[12px] leading-relaxed text-white/30">
            Dengan mendaftar, Anda menyetujui
            <a href="#" class="text-indigo-400/70 transition-colors duration-200 hover:text-indigo-400">Syarat & Ketentuan</a>
            dan
            <a href="#" class="text-indigo-400/70 transition-colors duration-200 hover:text-indigo-400">Kebijakan Privasi</a>
            kami.
        </p>

        {{-- Submit --}}
        <button type="submit"
                class="btn-glow btn-shine btn-scale relative w-full rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-3 text-sm font-semibold tracking-wide text-white transition-all duration-200 ease-out hover:from-indigo-500 hover:to-violet-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/50 focus-visible:ring-offset-2 active:scale-[0.97]">
            Daftar Sekarang
        </button>
    </form>

    {{-- Divider "atau" --}}
    <div class="relative my-8 animate-fade-up-delay-2">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-white/[0.06]"></div>
        </div>
        <div class="relative flex justify-center">
            <span class="flex items-center gap-2 bg-[#0b1120]/80 px-4">
                <span class="h-px w-8 bg-gradient-to-r from-transparent to-white/10"></span>
                <span class="text-[11px] font-medium uppercase tracking-widest text-white/25">atau</span>
                <span class="h-px w-8 bg-gradient-to-l from-transparent to-white/10"></span>
            </span>
        </div>
    </div>

    {{-- SSO button --}}
    <button type="button" disabled
            class="social-btn flex w-full items-center justify-center gap-2.5 rounded-xl bg-white/[0.03] px-4 py-2.5 text-sm font-medium text-white/50 backdrop-blur-sm transition-all duration-250 ease-out hover:text-white/70 disabled:cursor-not-allowed disabled:opacity-40 animate-fade-up-delay-3">
        <svg class="h-4 w-4" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
        Google
    </button>

    <p class="mt-8 text-center text-sm text-white/40 animate-fade-up-delay-4">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="ml-1 font-semibold text-indigo-400 transition-colors duration-200 hover:text-indigo-300">Masuk di sini</a>
    </p>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function setupToggle(btnId, inputId, openId, closedId) {
                var btn = document.getElementById(btnId);
                var input = document.getElementById(inputId);
                var eyeOpen = document.getElementById(openId);
                var eyeClosed = document.getElementById(closedId);

                if (btn && input) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (input.type === 'password') {
                            input.type = 'text';
                            eyeOpen.classList.add('hidden');
                            eyeClosed.classList.remove('hidden');
                        } else {
                            input.type = 'password';
                            eyeClosed.classList.add('hidden');
                            eyeOpen.classList.remove('hidden');
                        }
                    });
                }
            }

            setupToggle('toggle-password', 'password', 'eye-open', 'eye-closed');
            setupToggle('toggle-password-confirm', 'password_confirmation', 'eye-open-confirm', 'eye-closed-confirm');

            setTimeout(function() {
                document.querySelectorAll('input[placeholder=" "]').forEach(function(input) {
                    if (input.value) {
                        input.classList.add('has-value');
                    }
                });
            }, 100);
        });
    </script>
</x-guest-layout>
