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

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Animations -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#0b1120]">
        <!-- AOS JS -->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                AOS.init({
                    duration: 800,
                    easing: 'slide',
                    once: true
                });
            });
        </script>

        <!-- Alpine.js -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        @php($isAdmin = Auth::check() && Auth::user()->role === 'admin')

        {{-- Animated blob background --}}
        <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
            <div class="animate-blob-1 absolute -top-40 -left-40 h-[700px] w-[700px] rounded-full bg-indigo-600/[0.16] blur-[160px]"></div>
            <div class="animate-blob-2 absolute -bottom-32 -right-32 h-[600px] w-[600px] rounded-full bg-violet-600/[0.12] blur-[150px]"></div>
            <div class="animate-blob-3 absolute top-1/2 left-1/3 h-[500px] w-[500px] rounded-full bg-cyan-500/[0.07] blur-[130px]"></div>
        </div>

        {{-- Subtle grid pattern --}}
        <div class="theme-grid pointer-events-none fixed inset-0 z-0 opacity-[0.02]"
             style="background-image: linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 64px 64px;"></div>

        <div class="relative z-10 min-h-screen" x-data="{ sidebarOpen: false, collapsed: false, isAdmin: {{ $isAdmin ? 'true' : 'false' }} }">
            @include('layouts.navigation')

            @if($isAdmin)
                @include('layouts.sidebar')
            @endif

            <div class="min-h-[calc(100vh-4rem)] transition-all duration-300" :class="isAdmin && (collapsed ? 'lg:pl-20' : 'lg:pl-64')">
                <!-- Page Heading -->
                @isset($header)
                    <header class="border-b border-white/[0.06] bg-white/[0.02] backdrop-blur-xl">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>
            </div>

            @if($isAdmin)
                {{-- Mobile backdrop --}}
                <div x-show="sidebarOpen"
                     @click="sidebarOpen = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm lg:hidden"
                     style="display: none;"></div>
            @endif
        </div>
    </body>
</html>