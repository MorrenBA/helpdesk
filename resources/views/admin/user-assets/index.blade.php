<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     x-transition:leave="transition ease-in duration-300"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-400/20 bg-emerald-500/[0.08] px-5 py-3.5 text-sm font-medium text-emerald-300 ring-1 ring-emerald-400/10 backdrop-blur-xl">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between" data-aos="fade-down">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">Admin Panel</div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Aset Pengguna</h1>
                    <p class="mt-2 text-sm text-white/40">Daftarkan perangkat, software, jaringan, atau akun milik user agar tiket langsung terisi.</p>
                </div>
                <a href="{{ route('admin.user-assets.create') }}" class="btn-glow btn-shine btn-scale inline-flex shrink-0 items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Daftarkan Aset
                </a>
            </div>

            <div class="glass-card mb-6 rounded-2xl p-4 sm:p-5" data-aos="fade-up">
                <form method="GET" action="{{ route('admin.user-assets.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
                        <input type="text" name="search" value="{{ $search }}"
                               placeholder="Cari user, nama aset, atau serial/lisensi..."
                               class="glass-input w-full !pl-10" />
                    </div>
                    <button type="submit" class="btn-glow inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500">
                        Cari
                    </button>
                </form>
            </div>

            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-white/[0.06]">
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Aset</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Pemilik</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Tipe</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Lokasi</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Status</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.04]">
                            @forelse($assets as $asset)
                                <tr class="group transition-colors duration-150 hover:bg-white/[0.03]">
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-slate-200">{{ $asset->name }}</p>
                                        @if($asset->identifier)
                                            <p class="mt-0.5 max-w-[260px] truncate font-mono text-[11px] text-slate-500">{{ $asset->identifier }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="text-slate-300">{{ $asset->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $asset->user->email }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-slate-400">{{ $asset->typeLabel() }}</td>
                                    <td class="px-5 py-4 text-slate-400">{{ $asset->location->name ?? '-' }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold ring-1 {{ $asset->is_active ? 'bg-emerald-500/[0.08] text-emerald-300 ring-emerald-400/20' : 'bg-slate-500/[0.1] text-slate-400 ring-slate-400/20' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $asset->is_active ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                                            {{ $asset->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.user-assets.edit', $asset) }}" class="inline-flex items-center rounded-lg bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-indigo-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-indigo-500/[0.12] hover:text-indigo-200 hover:ring-indigo-400/30">Edit</a>
                                            @if($asset->is_active)
                                                <form method="POST" action="{{ route('admin.user-assets.destroy', $asset) }}" onsubmit="return confirm('Nonaktifkan aset {{ addslashes($asset->name) }}?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center rounded-lg bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-rose-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-rose-500/[0.12] hover:text-rose-200 hover:ring-rose-400/30">Nonaktifkan</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-16 text-center">
                                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08]">
                                            <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17.25h6m-9 3h12a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0018 4.5H6a2.25 2.25 0 00-2.25 2.25v11.25A2.25 2.25 0 006 20.25z"/></svg>
                                        </div>
                                        <p class="text-sm font-medium text-slate-300">Belum ada aset terdaftar</p>
                                        <p class="mt-1 text-xs text-slate-500">Daftarkan aset agar user tidak perlu memilih kategori saat lapor tiket.</p>
                                        <a href="{{ route('admin.user-assets.create') }}" class="btn-glow mt-5 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500">
                                            Daftarkan Aset Pertama
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($assets->hasPages())
                <div class="pagination-dark mt-6">{{ $assets->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
