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

        <style>
            .floating-label {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#0b1120]">

        {{-- Animated blob background --}}
        <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
            <div class="animate-blob-1 absolute -top-40 -left-40 h-[700px] w-[700px] rounded-full bg-indigo-600/[0.18] blur-[160px]"></div>
            <div class="animate-blob-2 absolute top-1/3 -right-32 h-[600px] w-[600px] rounded-full bg-violet-600/[0.14] blur-[150px]"></div>
            <div class="animate-blob-3 absolute -bottom-40 left-1/3 h-[500px] w-[500px] rounded-full bg-cyan-500/[0.09] blur-[130px]"></div>
        </div>

        {{-- Subtle grid pattern --}}
        <div class="theme-grid pointer-events-none fixed inset-0 z-0 opacity-[0.02]"
             style="background-image: linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 64px 64px;"></div>

        <div class="fixed right-4 top-4 z-50"><x-theme-toggle /></div>

        <div class="relative z-10 min-h-screen grid lg:grid-cols-2">

            {{-- Left panel: brand & hero --}}
            <div class="relative hidden lg:flex flex-col justify-between overflow-hidden p-12 text-white">

                <div class="pointer-events-none absolute inset-0 opacity-[0.018]"
                     style="background-image: url(&quot;data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E&quot;); background-size: 256px 256px;"></div>

                <div class="pointer-events-none absolute inset-0 opacity-[0.025]"
                     style="background-image: linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 64px 64px;"></div>

                <a href="/" class="relative flex items-center gap-3 animate-fade-up">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/[0.08] backdrop-blur-sm ring-1 ring-white/[0.08]">
                        <x-application-logo class="h-6 w-6 fill-white" />
                    </div>
                    <span class="text-xl font-bold tracking-tight">{{ config('app.name', 'Helpdesk') }}</span>
                </a>

                <div class="relative max-w-md">
                    <div class="mb-6 inline-flex items-center gap-2 rounded-full bg-white/[0.06] px-4 py-1.5 text-xs font-medium text-white/70 ring-1 ring-white/[0.08] backdrop-blur-sm animate-fade-up-delay-1">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-emerald-400 opacity-60"></span>
                            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_rgba(52,211,153,0.6)]"></span>
                        </span>
                        Trusted oleh 2.400+ tim support
                    </div>

                    <h1 class="text-[2.6rem] font-extrabold leading-[1.08] tracking-tight animate-fade-up-delay-2">
                        Kelola tiket bantuan
                        <span class="text-gradient">tanpa ribet.</span>
                    </h1>
                    <p class="mt-4 text-[15px] leading-relaxed text-white/50 animate-fade-up-delay-3">
                        Lapor kendala, pantau status pengerjaan, dan dapatkan solusi dari tim teknisi kami — semuanya dalam satu tempat.
                    </p>

                    <ul class="mt-8 space-y-3 animate-fade-up-delay-4">
                        @php
                            $features = [
                                'Lacak status tiket secara real-time',
                                'Komunikasi langsung dengan admin & teknisi',
                            ];
                        @endphp
                        @foreach ($features as $feature)
                            <li class="flex items-center gap-3 text-sm text-white/60 transition-colors duration-200 hover:text-white/80">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-indigo-500/[0.12] ring-1 ring-indigo-400/[0.15]">
                                    <svg class="h-3.5 w-3.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-10 flex items-center gap-8 border-t border-white/[0.06] pt-8 animate-fade-up-delay-5">
                        <div>
                            <div class="text-2xl font-bold tracking-tight text-white">99.9%</div>
                            <div class="mt-0.5 text-xs text-white/40">Uptime</div>
                        </div>
                        <div class="h-8 w-px bg-white/[0.08]"></div>
                        <div>
                            <div class="text-2xl font-bold tracking-tight text-white">&lt; 2 jam</div>
                            <div class="mt-0.5 text-xs text-white/40">Rata-rata respons</div>
                        </div>
                        <div class="h-8 w-px bg-white/[0.08]"></div>
                        <div>
                            <div class="text-2xl font-bold tracking-tight text-white">4.9&#9733;</div>
                            <div class="mt-0.5 text-xs text-white/40">Kepuasan user</div>
                        </div>
                    </div>

                    <p class="mt-4 text-xs text-white/40">2.400+ tim support sudah bergabung</p>
                </div>

                <div class="relative flex items-center justify-between animate-fade-up-delay-6">
                    <p class="text-xs text-white/30">
                        &copy; {{ date('Y') }} {{ config('app.name', 'Helpdesk') }}. All rights reserved.
                    </p>
                    <div class="flex items-center gap-4">
                        <a href="#" class="text-xs text-white/25 transition-colors duration-200 hover:text-white/50">Kebijakan Privasi</a>
                        <a href="#" class="text-xs text-white/25 transition-colors duration-200 hover:text-white/50">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>

            {{-- Right panel: form --}}
            <div class="relative flex min-h-screen flex-col justify-center px-6 py-12 sm:px-12">

                <div class="pointer-events-none absolute inset-0 overflow-hidden">
                    <div class="animate-blob-2 absolute -top-40 right-0 h-[500px] w-[500px] rounded-full bg-indigo-500/[0.08] blur-[120px]"></div>
                    <div class="animate-blob-3 absolute bottom-0 left-1/2 h-[400px] w-[400px] -translate-x-1/2 rounded-full bg-violet-500/[0.06] blur-[100px]"></div>
                </div>

                <div class="relative mx-auto w-full max-w-md">

                    <div class="mb-8 flex items-center gap-2.5 lg:hidden animate-fade-up">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-500/20">
                            <x-application-logo class="h-5 w-5 fill-white" />
                        </div>
                        <span class="text-lg font-bold tracking-tight text-white">{{ config('app.name', 'HelpDesk') }}</span>
                    </div>

                    <div class="card-lift group relative overflow-hidden rounded-3xl bg-white/[0.04] p-8 ring-1 ring-white/[0.08] backdrop-blur-xl transition-all duration-300 sm:p-10 animate-fade-up-delay-2"
                         style="box-shadow: 0 1px 2px rgba(0,0,0,0.2), 0 4px 16px rgba(0,0,0,0.15), 0 16px 48px rgba(0,0,0,0.1);">
                        <div class="absolute inset-x-0 top-0 h-[1px] bg-gradient-to-r from-transparent via-indigo-400/30 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                        {{ $slot }}
                    </div>

                    <div class="mt-8 flex items-center justify-center gap-4 animate-fade-up-delay-2 lg:hidden">
                        <a href="#" class="text-[11px] text-white/20 transition-colors duration-200 hover:text-white/40">Kebijakan Privasi</a>
                        <span class="text-white/10">&middot;</span>
                        <a href="#" class="text-[11px] text-white/20 transition-colors duration-200 hover:text-white/40">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
