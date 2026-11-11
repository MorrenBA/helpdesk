<x-guest-layout>
    {{-- Header --}}
    <div class="mb-8 animate-fade-up">
        <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-xs font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">
            Reset password
        </div>
        <h2 class="text-2xl font-bold tracking-tight text-gradient">Lupa password?</h2>
        <p class="mt-1.5 text-sm text-white/40">Masukkan email Anda dan kami akan mengirimkan tautan untuk reset password.</p>
    </div>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5 animate-fade-up-delay-1">
        @csrf

        {{-- Email --}}
        <div>
            <div class="relative">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       autofocus autocomplete="username" placeholder=" "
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

        {{-- Submit --}}
        <button type="submit"
                class="btn-glow btn-shine btn-scale relative w-full rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-3 text-sm font-semibold tracking-wide text-white transition-all duration-200 ease-out hover:from-indigo-500 hover:to-violet-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/50 focus-visible:ring-offset-2 active:scale-[0.97]">
            Kirim Tautan Reset
        </button>
    </form>

    {{-- Back to login --}}
    <div class="mt-8 animate-fade-up-delay-2">
        <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 rounded-xl border border-white/[0.06] bg-white/[0.03] px-4 py-2.5 text-sm font-medium text-white/50 backdrop-blur-sm transition-all duration-200 hover:border-white/[0.12] hover:bg-white/[0.06] hover:text-white/70">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke login
        </a>
    </div>
</x-guest-layout>
