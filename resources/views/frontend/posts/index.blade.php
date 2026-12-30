@extends('layouts.public')

@section('title', $heading . ' — Rental Forklift dan Crane Malang')

@section('content')
    <section class="bg-[#1E293B] border-b border-slate-700 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs sm:text-sm text-slate-400 mb-3">
                <a href="{{ route('home') }}" class="hover:text-amber-400">Beranda</a> / <span class="text-white font-semibold">{{ $type === 'news' ? 'Berita' : 'Artikel' }}</span>
            </nav>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">{{ $heading }}</h1>
                    <p class="text-sm sm:text-base text-slate-300 mt-2 max-w-2xl">{{ $subheading }}</p>
                </div>
                <form method="GET" action="{{ $type === 'news' ? route('news.index') : route('articles.index') }}" class="flex items-center gap-2 w-full md:w-auto">
                    @if($activeCategory)
                        <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                    @endif
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul {{ $type === 'news' ? 'berita' : 'artikel' }}..."
                           class="w-full md:w-72 rounded-xl border border-slate-600 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold cursor-pointer">
                        Cari
                    </button>
                </form>
            </div>

            <div class="flex flex-wrap items-center gap-2 mt-6">
                <a href="{{ $type === 'news' ? route('news.index') : route('articles.index') }}"
                   class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-semibold border transition {{ $activeCategory === '' ? 'bg-amber-500 text-white border-amber-600' : 'bg-[#1E293B] text-slate-200 border-slate-700 hover:border-amber-300' }}">
                    Semua Kategori
                </a>
                @foreach($categories as $cat)
                    <a href="{{ ($type === 'news' ? route('news.index') : route('articles.index')) . '?kategori=' . $cat->slug }}"
                       class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-semibold border transition {{ $activeCategory === $cat->slug ? 'bg-amber-500 text-white border-amber-600' : 'bg-[#1E293B] text-slate-200 border-slate-700 hover:border-amber-300' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($posts as $post)
                @php $postRoute = $post->type === 'news' ? route('news.show', $post->slug) : route('articles.show', $post->slug); @endphp
                <article class="bg-[#1E293B] rounded-2xl border border-slate-700/80 overflow-hidden shadow-xs hover:shadow-md hover:-translate-y-0.5 hover:border-amber-700/90 transition-all duration-200 flex flex-col">
                    <a href="{{ $postRoute }}" class="block aspect-[16/10] bg-slate-700 overflow-hidden">
                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-cover">
                    </a>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between text-xs text-slate-400 mb-2.5">
                            <span class="px-2.5 py-0.5 rounded-full {{ $post->type === 'news' ? 'bg-amber-950 text-amber-400' : 'bg-emerald-700 text-white' }} font-semibold">
                                {{ $post->category?->name ?? $post->short_type_label }}
                            </span>
                            <span>{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }}</span>
                        </div>
                        <h2 class="text-lg font-bold text-white leading-snug mb-2">
                            <a href="{{ $postRoute }}" class="hover:text-amber-400 transition">{{ $post->title }}</a>
                        </h2>
                        <p class="text-sm text-slate-300 leading-relaxed line-clamp-3 flex-1">{{ $post->excerpt }}</p>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                            <span>{{ $post->read_time }} menit baca</span>
                            <a href="{{ $postRoute }}" class="text-sm font-semibold text-amber-400 hover:text-amber-400">Baca &rarr;</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-[#1E293B] rounded-2xl border border-dashed border-slate-600/90 py-14 px-6 text-center shadow-xs">
                    <div class="w-12 h-12 mx-auto rounded-full bg-slate-700 text-slate-400 flex items-center justify-center mb-3.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-[#F1F5F9]">Belum Ada {{ $type === 'news' ? 'Berita' : 'Artikel' }} Ditemukan</p>
                    <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Konten yang Anda cari belum tersedia atau tidak cocok dengan filter kategori saat ini.</p>
                    @if($search || $activeCategory)
                        <a href="{{ $type === 'news' ? route('news.index') : route('articles.index') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-[#1E293B] text-xs font-semibold text-amber-400 transition">
                            Reset Filter
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
