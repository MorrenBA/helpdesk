<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            {{-- Profile Summary Header --}}
            <div class="relative overflow-hidden bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 rounded-3xl px-6 sm:px-10 py-8 mb-8 shadow-xl shadow-blue-900/10" data-aos="fade-down">
                <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute -bottom-24 -left-10 w-72 h-72 rounded-full bg-violet-400/20 blur-3xl"></div>

                <div class="relative flex items-center gap-5">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/10 backdrop-blur border border-white/20 flex items-center justify-center text-3xl sm:text-4xl font-bold text-white shadow-lg shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-white">{{ Auth::user()->name }}</h1>
                        <p class="text-blue-100 text-sm mt-0.5 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ Auth::user()->email }}
                        </p>
                        <span class="inline-flex items-center gap-1.5 mt-2.5 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-semibold text-white capitalize">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Left: Profile Info --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-semibold text-gray-800">Informasi Profil</h2>
                            <p class="text-xs text-gray-400 mt-0.5">Perbarui informasi akun dan alamat email Anda.</p>
                        </div>
                        <div class="p-6 sm:p-8">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-semibold text-gray-800">Perbarui Kata Sandi</h2>
                            <p class="text-xs text-gray-400 mt-0.5">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>
                        </div>
                        <div class="p-6 sm:p-8">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>

                {{-- Right: Danger Zone --}}
                <div class="space-y-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="px-6 py-5 border-b border-red-100 bg-red-50/50">
                            <h2 class="text-lg font-semibold text-red-700">Zona Berbahaya</h2>
                            <p class="text-xs text-red-500/70 mt-0.5">Hapus akun secara permanen dari sistem.</p>
                        </div>
                        <div class="p-6 sm:p-8">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>