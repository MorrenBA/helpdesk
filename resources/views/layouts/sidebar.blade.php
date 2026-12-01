@auth
@php
    $role = Auth::user()->role;

    $actionCount = 0;
    if ($role === 'admin') {
        $actionCount = \App\Models\Ticket::where(function ($q) {
            $q->where('status', 'pending')->orWhere('waiting_approval', true);
        })->count();
        $actionCount += \App\Models\SparePartRequest::where('status', \App\Models\SparePartRequest::STATUS_PENDING)->count();
    }

    $iconTicket = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/></svg>';
    $iconDashboard = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>';
    $iconCategory = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>';
    $iconSubItem = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>';
    $iconBrand = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/></svg>';
    $iconLocation = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>';
    $iconTechnician = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>';
    $iconAsset = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25h6m-9 3h12a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0018 4.5H6a2.25 2.25 0 00-2.25 2.25v11.25A2.25 2.25 0 006 20.25z"/></svg>';
    $iconSparePart = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17A5.25 5.25 0 105.83 9.58l8.49 8.49a2.25 2.25 0 003.182-3.182l-6.081-6.081a1.5 1.5 0 012.121-2.121l6.081 6.081a5.25 5.25 0 01-7.425 7.425L3.71 11.7a1.5 1.5 0 012.121-2.121l5.589 5.59z"/></svg>';

    $iconSettings = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25a3.75 3.75 0 100 7.5 3.75 3.75 0 000-7.5zM19.5 12c0-.38-.04-.77-.11-1.15l1.5-1.17-1.5-2.6-1.78.7a7.5 7.5 0 00-1.99-1.15L15.3 4.5h-3l-.44 1.88a7.5 7.5 0 00-1.99 1.15l-1.78-.7-1.5 2.6 1.5 1.17a7.5 7.5 0 000 2.3l-1.5 1.17 1.5 2.6 1.78-.7a7.5 7.5 0 001.99 1.15l.44 1.88h3l.44-1.88a7.5 7.5 0 001.99-1.15l1.78.7 1.5-2.6-1.5-1.17c.07-.38.11-.77.11-1.15z"/></svg>';

    $ticketsLink = $role === 'technician'
        ? ['label' => 'Daftar Tugas', 'route' => 'technician.tickets.index', 'active' => 'technician.tickets.*', 'icon' => $iconTicket]
        : ['label' => 'Tiket Saya', 'route' => 'user.tickets.index', 'active' => 'user.tickets.*', 'icon' => $iconTicket];

    $navGroups = [
        [
            'title' => 'Utama',
            'links' => [
                ...($role === 'admin' ? [['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => $iconDashboard]] : []),
                ...($role === 'admin' ? [['label' => 'Semua Tiket', 'route' => 'admin.tickets.index', 'active' => 'admin.tickets.*', 'count' => $actionCount, 'icon' => $iconTicket]] : [$ticketsLink]),
            ],
        ],
        ...($role === 'admin' ? [[
            'title' => 'Kelola Data',
            'links' => [
                ['label' => 'Kategori', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'icon' => $iconCategory],
                ['label' => 'Sub Kategori', 'route' => 'admin.sub-items.index', 'active' => 'admin.sub-items.*', 'icon' => $iconSubItem],
                ['label' => 'Merek', 'route' => 'admin.brands.index', 'active' => 'admin.brands.*', 'icon' => $iconBrand],
                ['label' => 'Lokasi', 'route' => 'admin.locations.index', 'active' => 'admin.locations.*', 'icon' => $iconLocation],
                ['label' => 'Aset User', 'route' => 'admin.user-assets.index', 'active' => 'admin.user-assets.*', 'icon' => $iconAsset],
                ['label' => 'Spare Part', 'route' => 'admin.spare-parts.index', 'active' => 'admin.spare-parts.*', 'icon' => $iconSparePart],
                ['label' => 'Teknisi', 'route' => 'admin.technicians.index', 'active' => 'admin.technicians.*', 'icon' => $iconTechnician],
                ['label' => 'Pengaturan', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'icon' => $iconSettings],
            ],
        ]] : []),
    ];
@endphp

<aside class="sidebar fixed inset-y-0 left-0 z-40 flex flex-col border-r border-white/[0.06] bg-[#0d1526]/95 backdrop-blur-xl lg:translate-x-0"
       :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full', collapsed ? 'sidebar-collapsed' : '']">

    {{-- Brand --}}
    <div class="flex h-16 shrink-0 items-center border-b border-white/[0.06] px-4">
        <a href="{{ route('dashboard') }}" class="group flex items-center gap-3" :class="collapsed ? 'lg:hidden' : ''">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-transform duration-200 group-hover:scale-105">
                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </span>
            <span class="truncate text-base font-bold text-white" :class="collapsed ? 'lg:hidden' : ''">{{ config('app.name', 'Helpdesk') }}</span>
        </a>

        <div class="ml-auto flex items-center gap-1.5">
            {{-- Toggle collapse/expand (desktop) --}}
            <button @click="collapsed = ! collapsed"
                    class="hidden items-center justify-center rounded-xl p-2 text-slate-400 transition-colors duration-150 hover:bg-white/[0.06] hover:text-white focus:outline-none lg:inline-flex"
                    :title="collapsed ? 'Perluas menu' : 'Ciutkan menu'"
                    aria-label="Toggle sidebar">
                <svg class="h-5 w-5 transition-transform duration-200" :class="collapsed && 'rotate-90'" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Close (mobile) --}}
            <button @click="sidebarOpen = false"
                    class="rounded-lg p-1.5 text-slate-400 transition-colors duration-150 hover:bg-white/[0.06] hover:text-white focus:outline-none lg:hidden">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
        @foreach($navGroups as $group)
            <div>
                <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-widest text-slate-500" :class="collapsed ? 'lg:hidden' : ''">{{ $group['title'] }}</p>
                <div class="space-y-1">
                    @foreach($group['links'] as $link)
                        @php($isActive = request()->routeIs($link['active']))
                        <a href="{{ route($link['route']) }}"
                           @if(($link['count'] ?? 0) > 0) title="{{ $link['count'] }} tiket perlu tindakan" @endif
                           class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200
                                  {{ $isActive
                                      ? 'bg-gradient-to-r from-indigo-600/90 to-violet-600/90 text-white shadow-md shadow-indigo-500/20 ring-1 ring-indigo-400/30'
                                      : 'text-slate-400 hover:bg-white/[0.06] hover:text-white' }}"
                           :class="collapsed ? 'lg:justify-center' : ''">
                            {!! $link['icon'] !!}
                            <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">{{ $link['label'] }}</span>
                            @if(($link['count'] ?? 0) > 0)
                                <span class="ml-auto inline-flex h-5 min-w-[1.25rem] shrink-0 items-center justify-center rounded-full bg-amber-500/20 px-1.5 text-[10px] font-bold text-amber-300 ring-1 ring-amber-400/30"
                                      :class="collapsed ? 'lg:absolute lg:right-1.5 lg:top-1.5 lg:h-2.5 lg:min-w-0 lg:w-2.5 lg:overflow-hidden lg:bg-amber-400 lg:p-0 lg:text-[0px] lg:ring-0' : ''">
                                    {{ $link['count'] }}
                                </span>
                            @endif
                            @if($isActive)
                                <span class="absolute left-0 top-1/2 h-5 w-1 -translate-y-1/2 rounded-r-full bg-indigo-400"></span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    {{-- User card --}}
    <div class="shrink-0 border-t border-white/[0.06] p-3">
        <div class="flex items-center gap-3 rounded-xl bg-white/[0.03] p-3 ring-1 ring-white/[0.06]" :class="collapsed ? 'lg:justify-center' : ''">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-bold text-white ring-1 ring-indigo-400/20">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </span>
            <div class="min-w-0 flex-1" :class="collapsed ? 'lg:hidden' : ''">
                <p class="truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                <p class="truncate text-xs text-slate-400 capitalize">{{ Auth::user()->role }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" :class="collapsed ? 'lg:hidden' : ''">
                @csrf
                <button type="submit" title="Logout"
                        class="rounded-lg p-1.5 text-slate-500 transition-colors duration-200 hover:bg-rose-500/[0.12] hover:text-rose-300">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
@endauth