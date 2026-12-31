@extends('layouts.admin')

@section('title', 'Daftar Berita & Artikel')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="font-medium text-amber-600 hover:text-amber-700">Dashboard</a>
    <span class="mx-1 text-stone-500">/</span>
    <span class="font-medium text-amber-600">Manajemen Konten</span>
    <span class="mx-1 text-stone-500">/</span>
    <span class="font-semibold text-stone-700">Daftar Berita &amp; Artikel</span>
@endsection

@section('content')
    <!-- Header Baris Judul + Tombol Aksi -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-2xl font-extrabold text-[#1C1917] tracking-tight">Daftar Berita &amp; Artikel</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                Kelola seluruh publikasi berita alat berat dan artikel panduan operasional di website Rental Forklift dan Crane Malang.
            </p>
        </div>

        <div class="flex items-center gap-2 self-start md:self-center">
            <a href="{{ route('admin.posts.create', ['type' => 'article']) }}"
               class="px-3.5 py-2 rounded-lg border border-stone-200 bg-white hover:bg-stone-50 text-xs font-semibold text-stone-700 transition">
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
          class="bg-white rounded-2xl border border-stone-200/90 p-4 mb-5 grid grid-cols-1 md:grid-cols-12 gap-3 shadow-xs">
        <div class="md:col-span-4 relative">
            <svg class="w-4 h-4 text-stone-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau ringkasan konten..."
                   class="w-full rounded-lg border border-stone-200 bg-stone-50/80 focus:bg-white pl-9 pr-3 py-2 text-xs sm:text-sm text-[#1C1917] focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
        </div>
        <div class="md:col-span-2">
            <select name="type" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs sm:text-sm text-stone-700 focus:border-amber-500 outline-none">
                <option value="">Semua Tipe</option>
                <option value="news" {{ $activeType === 'news' ? 'selected' : '' }}>Berita</option>
                <option value="article" {{ $activeType === 'article' ? 'selected' : '' }}>Artikel / Tips</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <select name="status" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs sm:text-sm text-stone-700 focus:border-amber-500 outline-none">
                <option value="">Semua Status</option>
                <option value="published" {{ $activeStatus === 'published' ? 'selected' : '' }}>Terbit</option>
                <option value="draft" {{ $activeStatus === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <select name="category_id" class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs sm:text-sm text-stone-700 focus:border-amber-500 outline-none">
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
            <a href="{{ route('admin.posts.index') }}" class="px-3 py-2 rounded-lg border border-stone-200 bg-white text-stone-600 hover:bg-stone-50 text-xs font-semibold flex items-center">
                Reset
            </a>
        </div>
    </form>

    <!-- Tabel Konten -->
    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 border-b border-stone-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#1C1917]">Semua Konten Publikasi</h2>
            <span class="text-xs text-stone-500">Menampilkan {{ $posts->count() }} dari {{ $posts->total() }} konten</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/90 border-b border-stone-200/80 text-[11px] font-bold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-5">Judul &amp; Ringkasan</th>
                        <th class="py-3 px-4">Tipe</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Tanggal &amp; Pembaca</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-sm">
                    @forelse($posts as $post)
                        @php $previewUrl = $post->type === 'news' ? route('news.show', $post->slug) : route('articles.show', $post->slug); @endphp
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="py-3.5 px-5 max-w-md">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-16 h-11 rounded-lg object-cover border border-stone-200 shrink-0">
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="font-bold text-[#1C1917] hover:text-amber-700 text-sm line-clamp-1">
                                            {{ $post->title }}
                                        </a>
                                        <p class="text-xs text-stone-500 line-clamp-1 mt-0.5">{{ $post->excerpt }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold {{ $post->type === 'news' ? 'bg-amber-50 text-amber-600 border border-amber-200' : 'bg-stone-100 text-stone-700 border border-stone-200/75' }}">
                                    {{ $post->short_type_label }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-stone-600 whitespace-nowrap">
                                {{ $post->category?->name ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-stone-600 whitespace-nowrap">
                                <p class="font-semibold text-[#1C1917]">{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }}</p>
                                <p class="text-stone-500">{{ number_format($post->views_count, 0, ',', '.') }} pembaca</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $post->status === 'published' ? 'bg-amber-500 text-[#1C1917] border border-amber-400/80' : 'bg-stone-100 text-stone-700 border border-stone-300' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $post->status === 'published' ? 'bg-[#1C1917]' : 'bg-amber-400' }}"></span>
                                    {{ $post->status === 'published' ? 'Terbit' : 'Draft' }}
                                </span>
                                @if($post->show_on_home)
                                    <span class="block text-[11px] text-amber-600 font-medium mt-1">Tampil di Beranda</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ $previewUrl }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded-lg border border-stone-200 bg-white text-xs font-semibold text-stone-600 hover:bg-stone-50 transition">
                                        Pratinjau
                                    </a>
                                    <a href="{{ route('admin.posts.edit', $post) }}"
                                       class="px-2.5 py-1.5 rounded-lg border border-amber-300 bg-amber-50 text-xs font-semibold text-amber-600 hover:bg-amber-100 transition">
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
                                <div class="rounded-xl border border-dashed border-stone-300 bg-stone-50/80 py-10 px-6 text-center">
                                    <p class="text-sm font-bold text-[#1C1917]">Belum Ada Berita atau Artikel</p>
                                    <p class="text-xs text-stone-500 mt-1">Tambahkan konten baru atau reset filter untuk melihat seluruh publikasi.</p>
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
            <div class="px-5 py-3.5 border-t border-stone-100">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
@endsection
