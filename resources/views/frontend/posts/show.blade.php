@extends('layouts.public')

@section('title', $post->title . ' — Rental Mobil Malang')

@section('content')
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Breadcrumb -->
        <nav class="text-xs sm:text-sm text-slate-500 mb-5 flex items-center flex-wrap gap-2">
            <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a>
            <span>/</span>
            <a href="{{ $post->type === 'news' ? route('news.index') : route('articles.index') }}" class="hover:text-blue-600">
                {{ $post->type === 'news' ? 'Berita' : 'Artikel' }}
            </a>
            <span>/</span>
            <span class="text-slate-900 font-semibold truncate">{{ Str::limit($post->title, 50) }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-2 mb-4">
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $post->type === 'news' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                {{ $post->type_label }}
            </span>
            @if($post->category)
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                    {{ $post->category->name }}
                </span>
            @endif
        </div>

        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
            {{ $post->title }}
        </h1>

        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-4 pb-6 border-b border-slate-200 text-xs sm:text-sm text-slate-500">
            <span>Oleh <strong class="text-slate-800">{{ $post->author_name }}</strong></span>
            <span>&bull;</span>
            <time>{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d F Y') }}</time>
            <span>&bull;</span>
            <span>{{ $post->read_time }} menit baca</span>
            <span>&bull;</span>
            <span>{{ number_format($post->views_count, 0, ',', '.') }} kali dibaca</span>
        </div>

        <div class="my-7 rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" fetchpriority="high" decoding="async" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full max-h-[460px] object-cover">
        </div>

        <div class="bg-blue-50/60 border-l-4 border-blue-600 rounded-r-xl p-5 mb-8 text-slate-700 text-base font-medium leading-relaxed">
            {{ $post->excerpt }}
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 editorial-content">
            {!! $post->content !!}
        </div>

        @if($post->tags->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2 mt-6">
                <span class="text-xs font-bold text-slate-500 uppercase">Tags:</span>
                @foreach($post->tags as $tag)
                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">#{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif

        <div class="mt-10 pt-8 border-t border-slate-200 flex items-center justify-between flex-wrap gap-3">
            <a href="{{ $post->type === 'news' ? route('news.index') : route('articles.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-semibold transition">
                &larr; Kembali ke Daftar {{ $post->type === 'news' ? 'Berita' : 'Artikel' }}
            </a>
            <a href="{{ route('home') }}#hubungi-kami"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                Diskusikan Topik Ini &rarr;
            </a>
        </div>

        @if($related->isNotEmpty())
            <div class="mt-14">
                <h2 class="text-xl font-extrabold text-slate-900 mb-5">{{ $post->type === 'news' ? 'Berita Lainnya' : 'Artikel & Tips Lainnya' }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach($related as $rel)
                        @php $relUrl = $rel->type === 'news' ? route('news.show', $rel->slug) : route('articles.show', $rel->slug); @endphp
                        <a href="{{ $relUrl }}" class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-blue-300 transition group">
                            <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                                <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-cover">
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 line-clamp-2">{{ $rel->title }}</h3>
                                <p class="text-xs text-slate-500 mt-2">{{ optional($rel->published_at ?? $rel->created_at)->translatedFormat('d M Y') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection
