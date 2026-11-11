<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-400/20 bg-emerald-500/[0.08] px-5 py-3.5 text-sm font-medium text-emerald-300 shadow-sm backdrop-blur-xl">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 ring-1 ring-emerald-400/30">
                        <svg class="h-3 w-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-rose-400/20 bg-rose-500/[0.08] px-5 py-3.5 text-sm font-medium text-rose-300 shadow-sm backdrop-blur-xl">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-500/20 ring-1 ring-rose-400/30">
                        <svg class="h-3 w-3 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </span>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8" data-aos="fade-down">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">Admin Panel</div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Manajemen Teknisi</h1>
                    <p class="mt-2 text-sm text-white/40">Kelola seluruh akun teknisi, buat akun baru, atau nonaktifkan</p>
                </div>
                <a href="{{ route('admin.technicians.create') }}" class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Teknisi Baru
                </a>
            </div>

            {{-- Table --}}
            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-white/[0.06]">
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Teknisi</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Status</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Tiket Aktif</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Akun</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.04]">
                            @forelse($technicians as $technician)
                            <tr class="group transition-colors duration-150 hover:bg-white/[0.03]">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-bold text-white ring-1 ring-indigo-400/20">
                                            {{ strtoupper(substr($technician->name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-slate-200">{{ $technician->name }}</p>
                                            <p class="truncate text-xs text-slate-500">{{ $technician->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold ring-1 {{ $technician->technician_status === 'ready' ? 'bg-emerald-500/[0.08] text-emerald-300 ring-emerald-400/20' : 'bg-blue-500/[0.08] text-blue-300 ring-blue-400/20' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $technician->technician_status === 'ready' ? 'bg-emerald-400' : 'bg-blue-400' }}"></span>
                                        {{ $technician->technician_status === 'ready' ? 'Siap' : 'Sibuk' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-lg bg-white/[0.04] px-2.5 py-1 text-xs font-semibold text-slate-300 ring-1 ring-white/[0.08]">{{ $technician->active_tickets_count }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold ring-1 {{ $technician->is_active ? 'bg-emerald-500/[0.08] text-emerald-300 ring-emerald-400/20' : 'bg-slate-500/[0.1] text-slate-400 ring-slate-400/20' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $technician->is_active ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                                        {{ $technician->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.technicians.edit', $technician) }}" class="inline-flex items-center rounded-lg bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-indigo-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-indigo-500/[0.12] hover:text-indigo-200 hover:ring-indigo-400/30">
                                            Edit
                                        </a>
                                        @if($technician->is_active)
                                            <form method="POST" action="{{ route('admin.technicians.toggle-active', $technician) }}" onsubmit="return confirm('Nonaktifkan akun teknisi {{ addslashes($technician->name) }}? Teknisi tidak dapat login kembali.')">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-lg bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-rose-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-rose-500/[0.12] hover:text-rose-200 hover:ring-rose-400/30">
                                                    Nonaktifkan
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.technicians.toggle-active', $technician) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-lg bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-emerald-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-emerald-500/[0.12] hover:text-emerald-200 hover:ring-emerald-400/30">
                                                    Aktifkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-5 py-16 text-center">
                                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08]">
                                        <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-slate-300">Belum ada akun teknisi</p>
                                    <p class="mt-1 text-xs text-slate-500">Buat akun teknisi pertama agar tiket bisa ditugaskan.</p>
                                    <a href="{{ route('admin.technicians.create') }}" class="btn-glow mt-5 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        Tambah Teknisi Pertama
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($technicians->hasPages())
                <div class="pagination-dark mt-6">{{ $technicians->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>