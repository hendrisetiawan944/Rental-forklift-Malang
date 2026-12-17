@extends('layouts.public')

@section('title', $post->title . ' — Rental Mobil Malang')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
            <!-- Kolom Kiri: Konten Utama (~8 kolom pada desktop) -->
            <article class="lg:col-span-8 min-w-0">
                <!-- Breadcrumb -->
                <nav class="text-xs sm:text-sm text-slate-500 mb-5 flex items-center flex-wrap gap-2" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>
                    <span class="text-slate-300">/</span>
                    <a href="{{ $post->type === 'news' ? route('news.index') : route('articles.index') }}" class="hover:text-blue-600 transition">
                        {{ $post->type === 'news' ? 'Berita' : 'Artikel' }}
                    </a>
                    <span class="text-slate-300">/</span>
                    <span class="text-slate-900 font-semibold truncate">{{ Str::limit($post->title, 55) }}</span>
                </nav>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <header class="px-6 sm:px-8 pt-7 sm:pt-8 pb-6">
                        <!-- Badge Tipe & Kategori -->
                        <div class="flex flex-wrap items-center gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $post->type === 'news' ? 'bg-blue-50 text-blue-700 border border-blue-200/80' : 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' }}">
                                {{ $post->type_label }}
                            </span>
                            @if($post->category)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                    {{ $post->category->name }}
                                </span>
                            @endif
                        </div>

                        <!-- Judul Utama -->
                        <h1 class="text-2xl sm:text-3xl lg:text-[2.15rem] font-extrabold text-slate-900 tracking-tight leading-tight">
                            {{ $post->title }}
                        </h1>

                        <!-- Info Penulis, Tanggal, Waktu Baca, Jumlah Dibaca -->
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-4 text-xs sm:text-sm text-slate-500">
                            <span>Oleh <strong class="text-slate-800">{{ $post->author_name }}</strong></span>
                            <span class="text-slate-300">&bull;</span>
                            <time>{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d F Y') }}</time>
                            <span class="text-slate-300">&bull;</span>
                            <span>{{ $post->read_time }} menit baca</span>
                            <span class="text-slate-300">&bull;</span>
                            <span>{{ number_format($post->views_count, 0, ',', '.') }} kali dibaca</span>
                        </div>
                    </header>

                    <!-- Gambar Utama -->
                    <div class="mx-6 sm:mx-8 mb-7 rounded-2xl overflow-hidden border border-slate-200/80 bg-slate-100 shadow-xs">
                        <img src="{{ $post->image_url }}"
                             alt="{{ $post->title }}"
                             fetchpriority="high"
                             decoding="async"
                             onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                             class="w-full max-h-[460px] object-cover">
                    </div>

                    <div class="px-6 sm:px-8 pb-7">
                        <!-- Kotak Ringkasan (Excerpt) -->
                        @if($post->excerpt)
                            <div class="bg-blue-50/60 border-l-4 border-blue-600 rounded-r-xl p-5 mb-7 text-slate-700 text-sm sm:text-base font-medium leading-relaxed">
                                {{ $post->excerpt }}
                            </div>
                        @endif

                        <!-- Isi Konten Lengkap -->
                        <div class="editorial-content">
                            {!! $post->content !!}
                        </div>

                        <!-- Daftar Tag di Bagian Bawah Kotak Artikel -->
                        @if($post->tags->isNotEmpty())
                            <div class="mt-8 pt-6 border-t border-slate-200/80 flex flex-wrap items-center gap-2">
                                <span class="mr-1 text-xs font-bold text-slate-500 uppercase tracking-wide">Tags:</span>
                                @foreach($post->tags as $tag)
                                    <span class="px-3 py-1.5 rounded-full border border-blue-100 bg-blue-50/80 text-blue-700 text-xs font-semibold">#{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Navigasi Bawah -->
                <div class="mt-9 pt-7 border-t border-slate-200/80 flex items-center justify-between flex-wrap gap-3">
                    <a href="{{ $post->type === 'news' ? route('news.index') : route('articles.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-semibold transition">
                        &larr; Kembali ke Daftar {{ $post->type === 'news' ? 'Berita' : 'Artikel' }}
                    </a>
                    <a href="{{ route('home') }}#hubungi-kami"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-xs hover:shadow-sm transition">
                        Diskusikan Topik Ini &rarr;
                    </a>
                </div>
            </article>

            <!-- Kolom Kanan: Sidebar Konten Terkait (Sticky di Desktop, Turun Rapi di Mobile/Tablet) -->
            <aside class="lg:col-span-4 flex flex-col h-full bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6" aria-label="{{ $post->type === 'news' ? 'Berita Lainnya' : 'Artikel Lainnya' }}">
                <div class="pb-3.5 mb-5 border-b border-slate-200/80 shrink-0">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                        {{ $post->type === 'news' ? 'Berita Lainnya' : 'Artikel Lainnya' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Dalam kategori yang sama</p>
                </div>

                @if($related->isNotEmpty())
                    <div class="space-y-5 flex-1">
                        @foreach($related as $rel)
                            @php
                                $relUrl = $rel->type === 'news'
                                    ? route('news.show', $rel->slug)
                                    : route('articles.show', $rel->slug);
                            @endphp
                            <a href="{{ $relUrl }}" class="group flex items-start gap-3.5">
                                <div class="w-20 h-20 shrink-0 rounded-lg overflow-hidden bg-slate-100 border border-slate-200/70">
                                    <img src="{{ $rel->image_url }}"
                                         alt="{{ $rel->title }}"
                                         loading="lazy"
                                         decoding="async"
                                         onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                                         class="w-full h-full object-cover group-hover:scale-103 transition duration-300">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-[13px] sm:text-sm font-semibold text-blue-600 group-hover:text-blue-700 group-hover:underline leading-snug line-clamp-2">
                                        {{ $rel->title }}
                                    </h3>
                                    @if($rel->excerpt)
                                        <p class="text-xs text-slate-500 leading-relaxed line-clamp-3 mt-1">
                                            {{ $rel->excerpt }}
                                        </p>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-200/70">
                        <a href="{{ $post->type === 'news' ? route('news.index') : route('articles.index') }}"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline transition">
                            <span>Lihat semua {{ $post->type === 'news' ? 'berita' : 'artikel' }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                @else
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Belum ada {{ $post->type === 'news' ? 'berita' : 'artikel' }} lainnya saat ini.
                    </p>
                @endif
            </aside>
        </div>
    </div>
@endsection
