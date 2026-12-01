@php
    $route = request()->route() ? request()->route()->getName() : '';
    $title = match (true) {
        str_starts_with($route, 'admin.tickets') => 'Semua Tiket',
        str_starts_with($route, 'admin.categories') => 'Kategori',
        str_starts_with($route, 'admin.sub-items') => 'Sub Kategori',
        str_starts_with($route, 'admin.brands') => 'Merek',
        str_starts_with($route, 'admin.locations') => 'Lokasi',
        str_starts_with($route, 'admin.user-assets') => 'Aset User',
        str_starts_with($route, 'admin.settings') => 'Pengaturan',
        str_starts_with($route, 'technician.tickets') => 'Daftar Tugas',
        str_starts_with($route, 'user.tickets') => 'Tiket Saya',
        str_starts_with($route, 'profile') => 'Profil',
        default => 'Dashboard',
    };
    $crumb = match (Auth::user()->role) {
        'admin' => 'Admin',
        'technician' => 'Teknisi',
        default => 'Pengguna',
    };
    $homeRoute = match (Auth::user()->role) {
        'user' => route('user.tickets.index'),
        'technician' => route('technician.tickets.index'),
        default => route('dashboard'),
    };
@endphp

<nav class="sticky top-0 z-30 border-b border-white/[0.06] bg-[#0b1120]/70 backdrop-blur-xl">
    <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:pr-8"
         :class="isAdmin && (collapsed ? 'lg:pl-20' : 'lg:pl-64')">

        {{-- Left: toggles + brand --}}
        <div class="flex min-w-0 items-center gap-2">
            @if($isAdmin)
                <button @click="sidebarOpen = ! sidebarOpen"
                        class="inline-flex items-center justify-center rounded-xl p-2 text-slate-400 transition-colors duration-150 hover:bg-white/[0.06] hover:text-white focus:outline-none lg:hidden">
                    <svg class="h-6 w-6 transition-transform duration-200" :class="sidebarOpen && 'rotate-90'" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            @endif

            {{-- Brand (mobile only for admin; desktop brand lives in sidebar) --}}
            <a href="{{ $homeRoute }}" class="flex items-center gap-2 {{ $isAdmin ? 'lg:hidden' : '' }}">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </span>
                <span class="text-base font-bold text-white">{{ config('app.name', 'Helpdesk') }}</span>
            </a>
        </div>

        {{-- Center: breadcrumb / page title --}}
        <div class="hidden min-w-0 flex-1 items-center justify-center gap-2 md:flex">
            <div class="flex min-w-0 flex-col items-center">
                <p class="text-[11px] font-semibold uppercase tracking-widest text-slate-500">{{ $crumb }} <span class="text-slate-600">/</span> <span class="text-slate-400">{{ $title }}</span></p>
                <p class="truncate text-sm font-bold text-white">{{ $title }}</p>
            </div>
        </div>

        {{-- Right: theme + user dropdown --}}
        <div class="flex shrink-0 items-center gap-2">
            <x-theme-toggle />

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-white/80 transition-colors duration-150 hover:bg-white/[0.06] focus:outline-none">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-bold text-white ring-1 ring-indigo-400/20">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <div class="hidden text-left lg:block">
                            <div class="leading-tight text-white">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-slate-400 capitalize leading-tight">{{ Auth::user()->role }}</div>
                        </div>
                        <svg class="h-4 w-4 fill-current text-slate-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</nav>