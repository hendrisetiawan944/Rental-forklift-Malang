@extends('layouts.admin')

@section('title', 'Studi Kasus Mobil')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="font-medium text-amber-400 hover:text-amber-400">Dashboard</a>
    <span class="mx-1 text-slate-400">/</span>
    <span class="font-semibold text-slate-200">Studi Kasus Mobil</span>
@endsection

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Manajemen Studi Kasus Mobil</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Kelola profil lengkap studi kasus kendaraan, sejarah pabrikan, spesifikasi teknis, dan hasil analisis.</p>
        </div>
        <a href="{{ route('admin.case-studies.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-xs transition self-start md:self-center">
            + Tambah Studi Kasus Baru
        </a>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('admin.case-studies.index') }}"
          class="bg-[#1E293B] rounded-2xl border border-slate-700/90 p-4 mb-5 grid grid-cols-1 md:grid-cols-12 gap-3 shadow-xs">
        <div class="md:col-span-5 relative">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama model, merk, atau pendiri..."
                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B]/70 focus:bg-[#1E293B] pl-9 pr-3 py-2 text-xs sm:text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
        </div>
        <div class="md:col-span-3">
            <select name="segment" class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2 text-xs sm:text-sm text-slate-200 focus:border-amber-500 outline-none">
                <option value="">Semua Segmen</option>
                @foreach($segments as $seg)
                    <option value="{{ $seg }}" {{ $activeSegment === $seg ? 'selected' : '' }}>{{ $seg }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <select name="status" class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2 text-xs sm:text-sm text-slate-200 focus:border-amber-500 outline-none">
                <option value="">Semua Status</option>
                <option value="published" {{ $activeStatus === 'published' ? 'selected' : '' }}>Terbit</option>
                <option value="draft" {{ $activeStatus === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
        </div>
        <div class="md:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold cursor-pointer">Terapkan</button>
            <a href="{{ route('admin.case-studies.index') }}" class="px-3 py-2 rounded-lg border border-slate-700 bg-[#1E293B] text-slate-300 hover:bg-[#1E293B] text-xs font-semibold flex items-center">Reset</a>
        </div>
    </form>

    <!-- Table -->
    <div class="bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-white">Daftar Studi Kasus</h2>
            <span class="text-xs text-slate-400">Menampilkan {{ $caseStudies->count() }} dari {{ $caseStudies->total() }} model</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#1E293B]/80 border-b border-slate-700/80 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-5">Model Mobil</th>
                        <th class="py-3 px-4">Segmen &amp; Transmisi</th>
                        <th class="py-3 px-4">Pabrikan</th>
                        <th class="py-3 px-4">Pembaca</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($caseStudies as $cs)
                        <tr class="hover:bg-[#1E293B]/70 transition">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ $cs->image_url }}" alt="{{ $cs->name }}" class="w-16 h-11 rounded-lg object-cover border border-slate-700 shrink-0">
                                    <div>
                                        <a href="{{ route('admin.case-studies.edit', $cs) }}" class="font-bold text-white hover:text-amber-400">{{ $cs->name }}</a>
                                        <p class="text-xs text-slate-400">{{ $cs->brand }} &bull; &#9733; {{ number_format($cs->rating, 1) }}
                                            @if($cs->is_featured)
                                                <span class="ml-1 text-amber-400 font-semibold">&bull; Unggulan</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-md bg-amber-950 text-amber-400 border border-amber-700/60 text-xs font-semibold">{{ $cs->segment }}</span>
                                <p class="text-xs text-slate-400 mt-1">{{ $cs->transmission }} &bull; {{ $cs->capacity }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-300">
                                <p class="font-semibold text-[#F1F5F9]">{{ $cs->founder }}</p>
                                <p class="text-slate-400">Berdiri {{ $cs->founded_year }}</p>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-[#F1F5F9] text-xs sm:text-sm">
                                {{ number_format($cs->views_count, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $cs->status === 'published' ? 'bg-emerald-600 text-emerald-700 border border-emerald-500/70' : 'bg-amber-50 text-amber-700 border border-amber-200/70' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $cs->status === 'published' ? 'bg-emerald-6000' : 'bg-amber-500' }}"></span>
                                    {{ $cs->status === 'published' ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('case-studies.show', $cs->slug) }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded-lg border border-slate-700 bg-[#1E293B] text-xs font-semibold text-slate-300 hover:bg-[#1E293B] transition">
                                        Pratinjau
                                    </a>
                                    <a href="{{ route('admin.case-studies.edit', $cs) }}"
                                       class="px-2.5 py-1.5 rounded-lg border border-amber-700 bg-amber-950 text-xs font-semibold text-amber-400 hover:bg-amber-100 transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.case-studies.destroy', $cs) }}" onsubmit="return confirm('Yakin ingin menghapus studi kasus {{ addslashes($cs->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-red-200/70 bg-red-50 text-xs font-semibold text-red-600 hover:bg-red-100 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8">
                                <div class="rounded-xl border border-dashed border-slate-600/90 bg-[#1E293B]/70 py-10 px-6 text-center">
                                    <p class="text-sm font-bold text-[#F1F5F9]">Belum Ada Data Studi Kasus Mobil</p>
                                    <p class="text-xs text-slate-400 mt-1">Mulai tambahkan studi kasus mobil atau ubah filter pencarian Anda.</p>
                                    <a href="{{ route('admin.case-studies.create') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-xs transition">
                                        + Tambah Studi Kasus Baru
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($caseStudies->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-100">
                {{ $caseStudies->links() }}
            </div>
        @endif
    </div>
@endsection
