@extends('layouts.public')

@section('title', 'Rental Mobil Malang — Studi Kasus & Edukasi Otomotif')

@section('content')
    <!-- 1. HERO SECTION -->
    <section class="relative overflow-hidden bg-gradient-to-r from-white via-[#F7F9FC] to-[#EEF2F7] border-b border-slate-200/80">
        <!-- Aksen Studio Halus: Grid Titik Samar di Sisi Kanan & Cahaya Lantai Studio -->
        <div class="pointer-events-none select-none absolute inset-0" aria-hidden="true">
            <div class="absolute inset-y-0 right-0 w-[48%] opacity-30"
                 style="background-image: radial-gradient(rgba(148, 163, 184, 0.45) 1px, transparent 1px); background-size: 14px 14px;"></div>
            <div class="absolute inset-y-0 left-0 w-[55%] bg-gradient-to-r from-white via-white/90 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-5 lg:px-6 py-10 lg:py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-0 items-center">
                <!-- Kiri: Konten Hero -->
                <div class="lg:col-span-5 xl:col-span-5 space-y-5">
                    <div data-gsap="hero-item" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-50/90 border border-blue-200/80 text-blue-700 text-[10px] font-bold tracking-wider uppercase shadow-2xs">
                        <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        PLATFORM EDUKASI &amp; STUDI KASUS OTOMOTIF TERBAIK
                    </div>

                    <h1 data-gsap="hero-item" class="text-3xl sm:text-4xl lg:text-[2.55rem] xl:text-[2.75rem] font-extrabold text-slate-900 tracking-tight leading-[1.12]">
                        Studi Kasus &amp; Analisis Mendalam Berbagai Model Mobil
                    </h1>

                    <p data-gsap="hero-item" class="text-sm sm:text-[15px] text-slate-600 leading-relaxed max-w-lg">
                        Pelajari sejarah, tokoh pendiri, tahun berdiri pabrikan, spesifikasi teknis, transmisi matic/manual, performa, serta ulasan mendalam setiap model mobil legendaris.
                    </p>

                    <div data-gsap="hero-item" class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="#studi-kasus-populer" data-motion="btn"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-blue-600/20 transition">
                            Jelajahi Studi Kasus
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('case-studies.index') }}" data-motion="btn"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-800 font-semibold text-xs sm:text-sm border border-slate-300/90 shadow-2xs transition">
                            Lihat Daftar Mobil
                        </a>
                    </div>

                    <!-- 3 Poin Centang Berbentuk Pill Halus -->
                    <div data-gsap="hero-item" class="flex flex-wrap items-center gap-2 pt-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/95 border border-slate-200/90 shadow-2xs text-[11px] font-medium text-slate-600">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Sejarah &amp; Asal-Usul
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/95 border border-slate-200/90 shadow-2xs text-[11px] font-medium text-slate-600">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Analisis Teknis &amp; Transmisi
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/95 border border-slate-200/90 shadow-2xs text-[11px] font-medium text-slate-600">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Kelebihan &amp; Tantangan
                        </span>
                    </div>
                </div>

                <!-- Kanan: Panggung Studio SUV Perak + 3 Callout Garis Penunjuk + Cincin Cahaya Halus -->
                <div class="lg:col-span-7 xl:col-span-7 relative" data-gsap="hero-media">
                    <div class="relative mx-auto w-full max-w-[660px] aspect-[16/10] flex items-center justify-center lg:-ml-[30%] lg:mr-[-1.5rem] lg:w-[133%] lg:max-w-none lg:aspect-auto lg:h-[37vw] lg:max-h-[500px]">
                        <!-- Aksen Cincin Cahaya Lantai Studio Halus -->
                        <div class="pointer-events-none select-none absolute inset-x-4 bottom-[10%] h-[30%] rounded-[100%] border border-sky-300/55 shadow-[0_0_24px_rgba(56,189,248,0.22)]" aria-hidden="true"></div>
                        <div class="pointer-events-none select-none absolute inset-x-10 bottom-[13%] h-[23%] rounded-[100%] border border-blue-200/60" aria-hidden="true"></div>

                        <!-- Foto SUV Perak Studio Terang -->
                        <img src="{{ asset('images/cars/mobil.jpeg') }}"
                             alt="Model Mobil Studi Kasus Rental Mobil Malang"
                             fetchpriority="high"
                             decoding="async"
                             onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='/images/cars/innova-zenix.jpg';}else{this.onerror=null;this.src='/images/fallback-car.svg';}"
                             class="absolute inset-0 z-10 w-full h-full object-contain object-center brightness-[1.13] contrast-[1.08] mix-blend-multiply select-none lg:object-cover"
                             style="-webkit-mask-image: linear-gradient(to bottom, transparent 0%, #000 12%, #000 88%, transparent 100%); mask-image: linear-gradient(to bottom, transparent 0%, #000 12%, #000 88%, transparent 100%);">

                        <div class="pointer-events-none absolute inset-0 z-10"
                             style="background: linear-gradient(to right, #F8FAFC 0%, rgba(248, 250, 252, 0.86) 12%, transparent 38%);"
                             aria-hidden="true"></div>

                        <!-- Garis Penunjuk Callout SVG (Desktop & Tablet) -->
                        <svg class="hidden sm:block pointer-events-none absolute inset-0 z-20 w-full h-full" viewBox="0 0 660 412" fill="none" aria-hidden="true">
                            <!-- Garis untuk AWD -->
                            <path d="M235 66 L268 66 L296 96" stroke="#CBD5E1" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="298" cy="98" r="3" fill="#64748B" stroke="#FFFFFF" stroke-width="1.5"/>

                            <!-- Garis untuk Luxury SUV -->
                            <path d="M330 148 L368 148 L396 176" stroke="#CBD5E1" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="398" cy="178" r="3" fill="#64748B" stroke="#FFFFFF" stroke-width="1.5"/>

                            <!-- Garis untuk Turbo Engine -->
                            <path d="M518 62 L486 62 L456 92" stroke="#CBD5E1" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="454" cy="94" r="3" fill="#64748B" stroke="#FFFFFF" stroke-width="1.5"/>
                        </svg>

                        <!-- Label Callout 1: AWD -->
                        <div class="hidden sm:inline-flex items-center absolute top-[11%] left-[27%] z-20 px-3 py-1 rounded-lg bg-white/95 backdrop-blur-xs border border-slate-200/90 shadow-xs text-[11px] font-semibold text-slate-700 select-none">
                            AWD
                        </div>

                        <!-- Label Callout 2: Luxury SUV -->
                        <div class="hidden sm:inline-flex items-center absolute top-[31%] left-[34%] z-20 px-3 py-1 rounded-lg bg-white/95 backdrop-blur-xs border border-slate-200/90 shadow-xs text-[11px] font-semibold text-slate-700 select-none">
                            Luxury SUV
                        </div>

                        <!-- Label Callout 3: Turbo Engine -->
                        <div class="hidden sm:inline-flex items-center absolute top-[10%] right-[5%] z-20 px-3 py-1 rounded-lg bg-white/95 backdrop-blur-xs border border-slate-200/90 shadow-xs text-[11px] font-semibold text-slate-700 select-none">
                            Turbo Engine
                        </div>
                    </div>

                    <!-- Label Callout Ringkas untuk Layar Mobile -->
                    <div class="flex sm:hidden flex-wrap items-center justify-center gap-2 mt-2">
                        <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200/90 shadow-2xs text-[11px] font-semibold text-slate-700">Luxury SUV</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200/90 shadow-2xs text-[11px] font-semibold text-slate-700">AWD</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200/90 shadow-2xs text-[11px] font-semibold text-slate-700">Turbo Engine</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. SECTION STUDI KASUS MOBIL POPULER -->
    <section id="studi-kasus-populer" class="bg-slate-50/90 border-b border-slate-200/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-600">Studi Kasus Pilihan</span>
                    <h2 class="text-2xl sm:text-[1.75rem] font-extrabold text-slate-900 tracking-tight mt-1">Studi Kasus Mobil Populer</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-2xl">
                        Analisis mendalam sejarah, spesifikasi, transmisi, dan hasil uji performa mobil pilihan
                    </p>
                </div>
                <a href="{{ route('case-studies.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">
                    Lihat Semua Studi Kasus &rarr;
                </a>
            </div>

            <!-- Filter Kategori / Segmen -->
            <div class="flex flex-wrap items-center gap-2 mb-8" id="segment-filter-bar">
                @foreach($segments as $seg)
                    <button type="button"
                            data-segment="{{ $seg }}"
                            class="segment-btn px-3.5 py-1.5 rounded-full text-xs font-semibold border transition cursor-pointer {{ $activeSegment === $seg ? 'bg-blue-600 text-white border-blue-600 shadow-xs' : 'bg-white text-slate-600 border-slate-200/90 hover:border-blue-300 hover:text-blue-600' }}">
                        {{ $seg }}
                    </button>
                @endforeach
            </div>

            <!-- Grid 3 Kartu Studi Kasus -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="case-studies-grid" data-gsap-stagger>
                @forelse($caseStudies as $cs)
                    <article data-segment="{{ $cs->segment }}"
                             class="case-study-card bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md hover:-translate-y-0.5 hover:border-blue-200/90 transition-all duration-200 flex flex-col">
                        <a href="{{ route('case-studies.show', $cs->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden border-b border-slate-100">
                            <img src="{{ $cs->image_url }}"
                                 alt="{{ $cs->name }}"
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                                 class="w-full h-full object-cover hover:scale-102 transition duration-500">
                        </a>

                        <div class="p-5 flex-1 flex flex-col">
                            <!-- Tag Segmen / Transmisi / Kapasitas -->
                            <div class="mb-2.5">
                                <span class="inline-block px-2.5 py-1 rounded-md bg-blue-50/90 border border-blue-100 text-blue-700 text-[10px] font-bold uppercase tracking-wide">
                                    {{ $cs->segment }} &bull; {{ $cs->transmission }} &bull; {{ $cs->capacity }}
                                </span>
                            </div>

                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight leading-snug">
                                <a href="{{ route('case-studies.show', $cs->slug) }}" class="hover:text-blue-600 transition">
                                    {{ $cs->name }}
                                </a>
                            </h3>

                            <p class="text-[11px] sm:text-xs text-slate-500 mt-1 mb-3">
                                Pendiri: <span class="font-semibold text-slate-700">{{ $cs->founder }}</span> &bull; Berdiri: <span class="font-semibold text-slate-700">{{ $cs->founded_year }}</span>
                            </p>

                            <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed line-clamp-3 flex-1">
                                {{ $cs->summary }}
                            </p>

                            <div class="mt-4 pt-3.5 border-t border-slate-100">
                                <a href="{{ route('case-studies.show', $cs->slug) }}"
                                   class="block w-full text-center py-2 rounded-lg border border-slate-200/90 hover:border-blue-300 hover:bg-blue-50/60 text-xs font-semibold text-blue-600 transition">
                                    Lihat Studi Kasus <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-dashed border-slate-300/90 py-12 px-6 text-center shadow-xs">
                        <div class="w-11 h-11 mx-auto rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Belum Ada Studi Kasus Mobil</p>
                        <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">Data studi kasus mobil yang dipublikasikan akan tampil secara otomatis di bagian ini.</p>
                    </div>
                @endforelse
            </div>

            <div id="empty-segment-msg" class="hidden bg-white rounded-2xl border border-dashed border-slate-300/90 py-12 px-6 text-center shadow-xs mt-4">
                <div class="w-11 h-11 mx-auto rounded-full bg-blue-50 text-blue-500 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <p class="text-sm font-bold text-slate-800">Belum Ada Studi Kasus untuk Segmen Ini</p>
                <p class="text-xs text-slate-500 mt-1">Silakan pilih kategori segmen lain untuk melihat model mobil yang tersedia.</p>
            </div>
        </div>
    </section>

    <!-- 3. SECTION BERITA TERBARU -->
    <section class="bg-white border-b border-slate-200/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-8">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-600">Kabar Otomotif</span>
                    <h2 class="text-2xl sm:text-[1.75rem] font-extrabold text-slate-900 tracking-tight mt-1">Berita Terbaru</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1.5">
                        Informasi terkini mengenai industri otomotif, rilis model baru, dan perkembangan teknologi
                    </p>
                </div>
                <a href="{{ route('news.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">
                    Lihat Semua Berita &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-gsap-stagger>
                @forelse($latestNews as $news)
                    <article class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden hover:border-blue-200/90 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col">
                        <a href="{{ route('news.show', $news->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden border-b border-slate-100">
                            <img src="{{ $news->image_url }}" alt="{{ $news->title }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-cover hover:scale-102 transition duration-500">
                        </a>
                        <div class="p-5 flex-1 flex flex-col">
                            <time datetime="{{ optional($news->published_at)->toDateString() }}" class="inline-flex items-center gap-1.5 text-[11px] text-slate-400 font-medium mb-2">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ optional($news->published_at ?? $news->created_at)->translatedFormat('d M Y') }}
                            </time>
                            <h3 class="text-sm sm:text-[15px] font-bold text-slate-900 leading-snug mb-2">
                                <a href="{{ route('news.show', $news->slug) }}" class="hover:text-blue-600 transition">
                                    {{ $news->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-2 flex-1">
                                {{ $news->excerpt }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-slate-50/70 rounded-2xl border border-dashed border-slate-300/90 py-12 px-6 text-center">
                        <div class="w-11 h-11 mx-auto rounded-full bg-white border border-slate-200 text-slate-400 flex items-center justify-center mb-3 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Belum Ada Berita Terbaru</p>
                        <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">Berita otomotif terbaru akan segera ditampilkan di sini setelah dipublikasikan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. SECTION ARTIKEL & TIPS OTOMOTIF -->
    <section class="bg-slate-50/90 border-b border-slate-200/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-8">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-600">Edukasi &amp; Panduan</span>
                    <h2 class="text-2xl sm:text-[1.75rem] font-extrabold text-slate-900 tracking-tight mt-1">Artikel &amp; Tips Otomotif</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1.5">
                        Panduan berkendara, perawatan mobil, dan rekomendasi mendalam untuk Anda
                    </p>
                </div>
                <a href="{{ route('articles.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">
                    Lihat Semua Artikel &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-gsap-stagger>
                @forelse($latestArticles as $article)
                    <article class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden hover:border-blue-200/90 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col">
                        <a href="{{ route('articles.show', $article->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden border-b border-slate-100">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-cover hover:scale-102 transition duration-500">
                        </a>
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="text-sm sm:text-[15px] font-bold text-slate-900 leading-snug mb-2">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-blue-600 transition">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3 flex-1">
                                {{ $article->excerpt }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-dashed border-slate-300/90 py-12 px-6 text-center shadow-xs">
                        <div class="w-11 h-11 mx-auto rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Belum Ada Artikel &amp; Tips</p>
                        <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">Artikel panduan berkendara dan tips perawatan mobil akan tampil di sini setelah diterbitkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 5. SECTION HUBUNGI KAMI -->
    <section id="hubungi-kami" class="bg-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto" data-gsap="reveal-section">
                <div class="mb-7 text-center">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-600">Diskusi &amp; Konsultasi</span>
                    <h2 class="text-2xl sm:text-[1.75rem] font-extrabold text-slate-900 tracking-tight mt-1">Hubungi Kami</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1.5">
                        Punya pertanyaan seputar studi kasus mobil atau edukasi otomotif? Kirimkan pesan Anda di bawah ini.
                    </p>
                </div>

                <!-- Formulir Pertanyaan -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                    <div class="pb-4 mb-5 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Formulir Pertanyaan</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Isi data berikut agar tim edukasi kami dapat menghubungi Anda.</p>
                        </div>
                        <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-[11px] font-semibold">
                            Respon Cepat
                        </span>
                    </div>

                    @if(session('contact_success'))
                        <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-xs sm:text-sm text-emerald-800 font-medium flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('contact_success') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-xs text-red-700">
                            <ul class="list-disc pl-4 space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                        @csrf
                        @if(request('topik'))
                            <input type="hidden" name="subject" value="{{ request('topik') }}">
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="full_name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                                <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required
                                       placeholder="Contoh: Budi Santoso"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-150">
                            </div>

                            <div>
                                <label for="whatsapp" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp</label>
                                <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required
                                       placeholder="Contoh: 0812-3456-7890"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-150">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-bold text-slate-700 mb-1.5">Pesan Anda</label>
                            <textarea id="message" name="message" rows="4" required
                                      placeholder="Tuliskan pertanyaan Anda seputar studi kasus mobil, spesifikasi teknis, atau saran topik..."
                                      class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 leading-relaxed focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-150">{{ old('message', request('topik') ? 'Halo tim Rental Mobil Malang, saya ingin berdiskusi mengenai ' . request('topik') . '.' : '') }}</textarea>
                        </div>

                        <div class="pt-1">
                            <button type="submit" data-loading-text="Mengirim pesan..."
                                    class="w-full inline-flex items-center justify-center gap-2 py-3 px-6 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                                Kirim Pesan <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.segment-btn');
    const cards = document.querySelectorAll('.case-study-card');
    const emptyMsg = document.getElementById('empty-segment-msg');

    function filterSegment(segment) {
        let visibleCount = 0;
        cards.forEach(card => {
            const match = segment === 'Semua' || card.dataset.segment === segment;
            card.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });
        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', visibleCount > 0);
        }
        buttons.forEach(btn => {
            const isActive = btn.dataset.segment === segment;
            btn.classList.toggle('bg-blue-600', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('border-blue-600', isActive);
            btn.classList.toggle('shadow-xs', isActive);
            btn.classList.toggle('bg-white', !isActive);
            btn.classList.toggle('text-slate-600', !isActive);
            btn.classList.toggle('border-slate-200', !isActive);
        });
    }

    buttons.forEach(btn => {
        btn.addEventListener('click', () => filterSegment(btn.dataset.segment));
    });

    const initialSegment = @json($activeSegment);
    if (initialSegment && initialSegment !== 'Semua') {
        filterSegment(initialSegment);
    }
});
</script>
@endpush
