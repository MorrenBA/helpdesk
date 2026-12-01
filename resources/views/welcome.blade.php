<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $themePreference = Auth::check() ? Auth::user()->theme : null;
        @endphp
        <script>
            (() => {
                const server = @json($themePreference);
                window.themeHasServerPreference = Boolean(server);
                const stored = localStorage.getItem('helpdesk-theme');
                const system = window.matchMedia('(prefers-color-scheme: dark)').matches
                    ? 'dark'
                    : 'light';
                document.documentElement.classList.toggle(
                    'dark',
                    (server || stored || system) === 'dark'
                );
            })();
        </script>

        <title>{{ config('app.name', 'Helpdesk') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#0b1120] text-white font-sans antialiased overflow-x-hidden">

        {{-- Animated blob background --}}
        <div class="pointer-events-none fixed inset-0 z-0">
            <div class="animate-blob-1 absolute -top-40 -left-40 h-[800px] w-[800px] rounded-full bg-indigo-600/[0.14] blur-[180px]"></div>
            <div class="animate-blob-2 absolute top-1/3 -right-40 h-[700px] w-[700px] rounded-full bg-violet-600/[0.11] blur-[160px]"></div>
            <div class="animate-blob-3 absolute -bottom-40 left-1/4 h-[600px] w-[600px] rounded-full bg-cyan-500/[0.07] blur-[140px]"></div>
        </div>

        {{-- Subtle grid pattern --}}
        <div class="theme-grid pointer-events-none fixed inset-0 z-0 opacity-[0.02]"
             style="background-image: linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 64px 64px;"></div>

        {{-- Navbar --}}
        <nav class="relative z-20 border-b border-white/[0.06] bg-[#0b1120]/60 backdrop-blur-xl">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                <a href="/" class="flex items-center gap-3 animate-fade-up">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/[0.08] ring-1 ring-white/[0.08]">
                        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
                            <x-application-logo class="h-5 w-5 fill-white" />
                        @else
                            <svg class="h-5 w-5 text-indigo-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                        @endif
                    </div>
                    <span class="text-lg font-bold tracking-tight">{{ config('app.name', 'Helpdesk') }}</span>
                </a>

                <div class="hidden items-center gap-8 md:flex">
                    <a href="#fitur" class="text-sm text-white/50 transition-colors duration-200 hover:text-white/80">Fitur</a>
                    <a href="#statistik" class="text-sm text-white/50 transition-colors duration-200 hover:text-white/80">Statistik</a>
                    <a href="#testimoni" class="text-sm text-white/50 transition-colors duration-200 hover:text-white/80">Testimoni</a>
                </div>

                <div class="flex items-center gap-3">
                    <x-theme-toggle />

                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="rounded-lg px-4 py-2 text-sm font-medium text-white/70 transition-colors duration-200 hover:text-white">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-sm font-medium text-white/70 transition-colors duration-200 hover:text-white">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-glow btn-shine btn-scale rounded-lg bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2 text-sm font-semibold text-white hover:from-indigo-500 hover:to-violet-500">
                                    Daftar Gratis
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        {{-- Hero --}}
        <section class="relative z-10 mx-auto max-w-6xl px-6 pt-24 pb-20 text-center lg:pt-36 lg:pb-32">
            <div class="mb-6 inline-flex items-center gap-2 rounded-full bg-white/[0.06] px-4 py-1.5 text-xs font-medium text-white/70 ring-1 ring-white/[0.08] backdrop-blur-sm animate-fade-up">
                <span class="relative flex h-1.5 w-1.5">
                    <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-emerald-400 opacity-60"></span>
                    <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_rgba(52,211,153,0.6)]"></span>
                </span>
                Trusted oleh 2.400+ tim support
            </div>

            <h1 class="mx-auto max-w-4xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl animate-fade-up-delay-1">
                Kelola tiket bantuan
                <span class="text-gradient">tanpa ribet.</span>
            </h1>

            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-white/45 animate-fade-up-delay-2">
                Lapor kendala, pantau status pengerjaan, dan dapatkan solusi dari tim teknisi kami — semuanya dalam satu platform modern.
            </p>

            <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row animate-fade-up-delay-3">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-8 py-3.5 text-sm font-semibold text-white hover:from-indigo-500 hover:to-violet-500">
                        Mulai Gratis
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                    </a>
                @endif
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn-scale inline-flex items-center gap-2 rounded-xl border border-white/[0.1] bg-white/[0.03] px-8 py-3.5 text-sm font-medium text-white/70 backdrop-blur-sm transition-all duration-200 hover:bg-white/[0.06] hover:text-white">
                        Masuk ke Akun
                    </a>
                @endif
            </div>

            <div class="mt-12 flex items-center justify-center gap-6 text-sm text-white/30 animate-fade-up-delay-4">
                <span class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    Gratis selamanya
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    Tanpa kartu kredit
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    Setup 2 menit
                </span>
            </div>
        </section>

        {{-- Features --}}
        <section id="fitur" class="relative z-10 mx-auto max-w-6xl px-6 py-20">
            <div class="mb-14 text-center">
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl animate-fade-up">
                    Semua yang Anda butuhkan,
                    <span class="text-gradient">satu tempat.</span>
                </h2>
                <p class="mt-3 text-white/40 animate-fade-up-delay-1">Fitur lengkap untuk mengelola bantuan teknis tim Anda.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $features = [
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />', 'title' => 'Manajemen Tiket', 'desc' => 'Buat, ubah, dan lacak tiket bantuan dengan status real-time dan notifikasi otomatis.'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />', 'title' => 'Komunikasi Langsung', 'desc' => 'Chat real-time antara user, admin, dan teknisi tanpa perlu email atau telepon.'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />', 'title' => 'SLA Monitoring', 'desc' => 'Pantau waktu respons dan penyelesaian tiket sesuai standar layanan yang ditetapkan.'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />', 'title' => 'Analytics & Report', 'desc' => 'Dashboard analitik lengkap untuk insight performa tim dan kepuasan pelanggan.'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />', 'title' => 'Multi-Role', 'desc' => 'Akses berbeda untuk user, admin, dan teknisi dengan permission yang tepat sasaran.'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />', 'title' => 'Keamanan Terjamin', 'desc' => 'Enkripsi SSL 256-bit, autentikasi solid, dan data tersimpan aman di server lokal.'],
                    ];
                @endphp

                @foreach ($features as $index => $feature)
                    <div class="card-lift group relative overflow-hidden rounded-2xl border border-white/[0.06] bg-white/[0.03] p-6 backdrop-blur-sm transition-all duration-300 hover:border-white/[0.12] hover:bg-white/[0.05] animate-fade-up-delay-{{ $index + 1 }}">
                        <div class="absolute inset-x-0 top-0 h-[1px] bg-gradient-to-r from-transparent via-indigo-400/20 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-500/[0.12] ring-1 ring-indigo-400/[0.15] transition-all duration-300 group-hover:bg-indigo-500/[0.18] group-hover:ring-indigo-400/[0.25]">
                            <svg class="h-5 w-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">{!! $feature['icon'] !!}</svg>
                        </div>
                        <h3 class="mb-1.5 text-[15px] font-semibold text-white/90">{{ $feature['title'] }}</h3>
                        <p class="text-sm leading-relaxed text-white/40">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Stats --}}
        <section id="statistik" class="relative z-10 mx-auto max-w-6xl px-6 py-20">
            <div class="card-lift rounded-3xl border border-white/[0.06] bg-white/[0.03] p-10 backdrop-blur-sm sm:p-14 animate-fade-up">
                <div class="grid grid-cols-2 gap-8 lg:grid-cols-4">
                    <div class="text-center">
                        <div class="text-3xl font-extrabold tracking-tight sm:text-4xl">2.400+</div>
                        <div class="mt-1 text-sm text-white/40">Tim Support</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-extrabold tracking-tight sm:text-4xl">99.9%</div>
                        <div class="mt-1 text-sm text-white/40">Uptime</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-extrabold tracking-tight sm:text-4xl">&lt; 2 jam</div>
                        <div class="mt-1 text-sm text-white/40">Rata-rata respons</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-extrabold tracking-tight sm:text-4xl">4.9&#9733;</div>
                        <div class="mt-1 text-sm text-white/40">Kepuasan user</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Testimonials --}}
        <section id="testimoni" class="relative z-10 mx-auto max-w-6xl px-6 py-20">
            <div class="mb-14 text-center">
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl animate-fade-up">
                    Dipercaya oleh
                    <span class="text-gradient">banyak tim.</span>
                </h2>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $testimonials = [
                        ['name' => 'Andi Prasetyo', 'role' => 'IT Manager, TechCorp', 'quote' => 'Migrasi dari spreadsheet ke Helpdesk ini adalah keputusan terbaik kami. Respons tim jauh lebih cepat dan terukur.'],
                        ['name' => 'Rina Wulandari', 'role' => 'Head of Support, FinScale', 'quote' => 'Fitur real-time tracking nya luar biasa. Klien kami bisa pantau status tiket sendiri tanpa harus follow up berkali-kali.'],
                        ['name' => 'Dimas Anggara', 'role' => 'CTO, StartupHub', 'quote' => 'Setup-nya cepat, UI-nya modern, dan support-nya responsif. Semua yang dibutuhkan startup yang ingin scale cepat.'],
                    ];
                @endphp

                @foreach ($testimonials as $index => $t)
                    <div class="card-lift rounded-2xl border border-white/[0.06] bg-white/[0.03] p-6 backdrop-blur-sm transition-all duration-300 hover:border-white/[0.12] hover:bg-white/[0.05] animate-fade-up-delay-{{ $index + 1 }}">
                        <div class="mb-4 flex gap-1 text-amber-400">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                            @endfor
                        </div>
                        <p class="mb-5 text-sm leading-relaxed text-white/50">"{{ $t['quote'] }}"</p>
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-500 text-xs font-bold text-white">
                                {{ substr($t['name'], 0, 1) }}
                            </div>
                            <div>
                                <div class="text-sm font-medium text-white/80">{{ $t['name'] }}</div>
                                <div class="text-xs text-white/35">{{ $t['role'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- CTA --}}
        <section class="relative z-10 mx-auto max-w-6xl px-6 py-20">
            <div class="card-lift relative overflow-hidden rounded-3xl border border-white/[0.08] bg-gradient-to-br from-indigo-600/20 via-violet-600/10 to-cyan-600/10 p-12 text-center backdrop-blur-sm sm:p-16 animate-fade-up">
                <div class="pointer-events-none absolute -top-20 -right-20 h-[300px] w-[300px] rounded-full bg-indigo-500/[0.15] blur-[100px]"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-20 h-[250px] w-[250px] rounded-full bg-violet-500/[0.12] blur-[80px]"></div>

                <div class="relative">
                    <h2 class="mx-auto max-w-2xl text-3xl font-extrabold tracking-tight sm:text-4xl">
                        Siap tingkatkan
                        <span class="text-gradient">produktivitas tim?</span>
                    </h2>
                    <p class="mx-auto mt-4 max-w-lg text-white/40">
                        Bergabung dengan 2.400+ tim support yang sudah merasakan kemudahan Helpdesk.
                    </p>
                    <div class="mt-8 flex flex-col items-center justify-center gap-4 sm:flex-row">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-white px-8 py-3.5 text-sm font-semibold text-[#0b1120] hover:bg-white/90">
                                Daftar Gratis Sekarang
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="relative z-10 border-t border-white/[0.06]">
            <div class="mx-auto max-w-6xl px-6 py-10">
                <div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
                    <div class="flex items-center gap-2">
                        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
                            <x-application-logo class="h-5 w-5 fill-white/40" />
                        @else
                            <svg class="h-5 w-5 text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                        @endif
                        <span class="text-sm text-white/30">{{ config('app.name', 'Helpdesk') }}</span>
                    </div>

                    <div class="flex items-center gap-6">
                        <a href="#" class="text-xs text-white/25 transition-colors duration-200 hover:text-white/50">Kebijakan Privasi</a>
                        <a href="#" class="text-xs text-white/25 transition-colors duration-200 hover:text-white/50">Syarat & Ketentuan</a>
                        <a href="#" class="text-xs text-white/25 transition-colors duration-200 hover:text-white/50">Kontak</a>
                    </div>

                    <p class="text-xs text-white/20">&copy; {{ date('Y') }} {{ config('app.name', 'Helpdesk') }}. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
