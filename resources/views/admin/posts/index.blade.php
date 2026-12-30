@extends('layouts.admin')

@section('title', 'Daftar Berita & Artikel')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="font-medium text-amber-400 hover:text-amber-400">Dashboard</a>
    <span class="mx-1 text-slate-400">/</span>
    <span class="font-medium text-amber-400">Manajemen Konten</span>
    <span class="mx-1 text-slate-400">/</span>
    <span class="font-semibold text-slate-200">Daftar Berita &amp; Artikel</span>
@endsection

@section('content')
    <!-- Header Baris Judul + Tombol Aksi -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Daftar Berita &amp; Artikel</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-0.5">
                Kelola seluruh publikasi berita otomotif dan artikel tips edukasi di website Rental Forklift dan Crane Malang.
            </p>
        </div>

        <div class="flex items-center gap-2 self-start md:self-center">
            <a href="{{ route('admin.posts.create', ['type' => 'article']) }}"
               class="px-3.5 py-2 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-[#1E293B] text-xs font-semibold text-slate-200 transition">
                + Artikel / Tips
            </a>
            <a href="{{ route('admin.posts.create', ['type' => 'news']) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-xs transition">
                + Tambah Konten Baru
            </a>
        </div>
    </div>

    <!-- Filter Bar Bersih -->
    <form method="GET" action="{{ route('admin.posts.index') }}"
          class="bg-[#1E293B] rounded-2xl border border-slate-700/90 p-4 mb-5 grid grid-cols-1 md:grid-cols-12 gap-3 shadow-xs">
        <div class="md:col-span-4 relative">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau ringkasan konten..."
                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B]/70 focus:bg-[#1E293B] pl-9 pr-3 py-2 text-xs sm:text-sm text-[#F1F5F9] focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
        </div>
        <div class="md:col-span-2">
            <select name="type" class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2 text-xs sm:text-sm text-slate-200 focus:border-amber-500 outline-none">
                <option value="">Semua Tipe</option>
                <option value="news" {{ $activeType === 'news' ? 'selected' : '' }}>Berita</option>
                <option value="article" {{ $activeType === 'article' ? 'selected' : '' }}>Artikel / Tips</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <select name="status" class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2 text-xs sm:text-sm text-slate-200 focus:border-amber-500 outline-none">
                <option value="">Semua Status</option>
                <option value="published" {{ $activeStatus === 'published' ? 'selected' : '' }}>Terbit</option>
                <option value="draft" {{ $activeStatus === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <select name="category_id" class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2 text-xs sm:text-sm text-slate-200 focus:border-amber-500 outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) $activeCategory === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold transition cursor-pointer">
                Terapkan
            </button>
            <a href="{{ route('admin.posts.index') }}" class="px-3 py-2 rounded-lg border border-slate-700 bg-[#1E293B] text-slate-300 hover:bg-[#1E293B] text-xs font-semibold flex items-center">
                Reset
            </a>
        </div>
    </form>

    <!-- Tabel Konten -->
    <div class="bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-white">Semua Konten Publikasi</h2>
            <span class="text-xs text-slate-400">Menampilkan {{ $posts->count() }} dari {{ $posts->total() }} konten</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#1E293B]/80 border-b border-slate-700/80 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-5">Judul &amp; Ringkasan</th>
                        <th class="py-3 px-4">Tipe</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Tanggal &amp; Pembaca</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($posts as $post)
                        @php $previewUrl = $post->type === 'news' ? route('news.show', $post->slug) : route('articles.show', $post->slug); @endphp
                        <tr class="hover:bg-[#1E293B]/70 transition">
                            <td class="py-3.5 px-5 max-w-md">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-16 h-11 rounded-lg object-cover border border-slate-700 shrink-0">
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="font-bold text-white hover:text-amber-400 text-sm line-clamp-1">
                                            {{ $post->title }}
                                        </a>
                                        <p class="text-xs text-slate-400 line-clamp-1 mt-0.5">{{ $post->excerpt }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold {{ $post->type === 'news' ? 'bg-amber-950 text-amber-400 border border-amber-700/60' : 'bg-slate-700 text-slate-200 border border-slate-700/70' }}">
                                    {{ $post->short_type_label }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-300 whitespace-nowrap">
                                {{ $post->category?->name ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-300 whitespace-nowrap">
                                <p class="font-semibold text-[#F1F5F9]">{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }}</p>
                                <p class="text-slate-400">{{ number_format($post->views_count, 0, ',', '.') }} pembaca</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $post->status === 'published' ? 'bg-amber-500 text-[#090E1A] border border-amber-400/80' : 'bg-slate-700 text-slate-200 border border-slate-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $post->status === 'published' ? 'bg-[#090E1A]' : 'bg-amber-400' }}"></span>
                                    {{ $post->status === 'published' ? 'Terbit' : 'Draft' }}
                                </span>
                                @if($post->show_on_home)
                                    <span class="block text-[11px] text-amber-400 font-medium mt-1">Tampil di Beranda</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ $previewUrl }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded-lg border border-slate-700 bg-[#1E293B] text-xs font-semibold text-slate-300 hover:bg-[#1E293B] transition">
                                        Pratinjau
                                    </a>
                                    <a href="{{ route('admin.posts.edit', $post) }}"
                                       class="px-2.5 py-1.5 rounded-lg border border-amber-700 bg-amber-950 text-xs font-semibold text-amber-400 hover:bg-amber-100 transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Yakin ingin menghapus konten ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg border border-red-200/70 bg-red-50 text-xs font-semibold text-red-600 hover:bg-red-100 transition cursor-pointer">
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
                                    <p class="text-sm font-bold text-[#F1F5F9]">Belum Ada Berita atau Artikel</p>
                                    <p class="text-xs text-slate-400 mt-1">Tambahkan konten baru atau reset filter untuk melihat seluruh publikasi.</p>
                                    <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-xs transition">
                                        + Tambah Konten Baru
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($posts->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-100">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
@endsection
