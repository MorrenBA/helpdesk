<x-app-layout>
    <div class="relative min-h-screen py-8">
        <div class="px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-400/20 bg-emerald-500/[0.08] px-5 py-3.5 text-sm font-medium text-emerald-300 shadow-sm backdrop-blur-xl">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 ring-1 ring-emerald-400/30">
                        <svg class="h-3 w-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="mb-6 flex items-center gap-3 rounded-2xl border border-rose-400/20 bg-rose-500/[0.08] px-5 py-3.5 text-sm font-medium text-rose-300 backdrop-blur-xl">
                    {{ session('error') }}
                </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8" data-aos="fade-down">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-indigo-500/[0.12] px-3.5 py-1 text-[11px] font-semibold tracking-wide text-indigo-400 ring-1 ring-indigo-400/[0.2]">Admin Panel</div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gradient">Kelola Spare Part Laptop</h1>
                    <p class="mt-2 text-sm text-white/40">Stok berkurang otomatis saat permintaan teknisi disetujui.</p>
                </div>
                <a href="{{ route('admin.spare-parts.create') }}" class="btn-glow btn-shine btn-scale inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold tracking-wide text-white shadow-lg shadow-indigo-500/25 ring-1 ring-indigo-400/20 transition-all duration-200 hover:from-indigo-500 hover:to-violet-500">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Spare Part
                </a>
            </div>

            <div class="glass-card rounded-2xl overflow-hidden" data-aos="fade-up">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-white/[0.06]">
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Nama Spare Part</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Sub Kategori</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Stok</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Status</th>
                                <th class="px-5 py-4 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.04]">
                            @forelse($spareParts as $sparePart)
                                <tr class="group transition-colors duration-150 hover:bg-white/[0.03]">
                                    <td class="px-5 py-4 font-medium text-slate-200">{{ $sparePart->name }}</td>
                                    <td class="px-5 py-4 text-slate-400">{{ $sparePart->subItem?->name ?? '-' }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center rounded-lg bg-indigo-500/[0.1] px-2.5 py-1 text-xs font-semibold text-indigo-300 ring-1 ring-indigo-400/20">{{ $sparePart->stock }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide {{ $sparePart->is_active ? 'bg-emerald-500/[0.1] text-emerald-300 ring-1 ring-emerald-400/20' : 'bg-white/[0.05] text-slate-500 ring-1 ring-white/[0.08]' }}">{{ $sparePart->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.spare-parts.edit', $sparePart) }}" class="inline-flex items-center rounded-lg bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-indigo-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-indigo-500/[0.12] hover:text-indigo-200 hover:ring-indigo-400/30">Edit</a>
                                            <form method="POST" action="{{ route('admin.spare-parts.destroy', $sparePart) }}" onsubmit="return confirm('Yakin ingin menghapus spare part ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="inline-flex items-center rounded-lg bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-rose-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-rose-500/[0.12] hover:text-rose-200 hover:ring-rose-400/30">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-16 text-center">
                                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08]">
                                        <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-slate-300">Belum ada spare part</p>
                                    <p class="mt-1 text-xs text-slate-500">Tambahkan komponen laptop yang bisa diajukan teknisi.</p>
                                </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($spareParts->hasPages())<div class="pagination-dark mt-6">{{ $spareParts->links() }}</div>@endif
        </div>
    </div>
</x-app-layout>
