@extends('layouts.public')

@section('title', 'Rental Mobil Malang — Studi Kasus & Edukasi Otomotif')

@section('content')
    <!-- 1. HERO SECTION (Full-Width Studio Putih-Biru Sangat Lembut Persis Referensi) -->
    <section class="relative w-full overflow-hidden bg-gradient-to-tr from-white via-[#FAFDFE] to-[#EAF2FC] border-b border-slate-200/70">
        <!-- Cahaya Studio Full-Width Halus Tanpa Kotak Terpotong -->
        <div class="pointer-events-none select-none absolute inset-0" aria-hidden="true">
            <div class="absolute inset-y-0 left-0 w-[50%] bg-gradient-to-r from-white via-white/95 to-transparent"></div>
            <div class="absolute -top-24 right-[6%] w-[560px] h-[360px] rounded-full bg-sky-200/30 blur-3xl"></div>
            <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-white/95 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center">
                <!-- Kiri: Konten Hero (z-20, Ruang Aman, Tipografi Tegas) -->
                <div class="lg:col-span-6 relative z-20 space-y-5">
                    <div data-gsap="hero-item" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50/75 border border-blue-200/80 text-blue-700 text-[10.5px] font-bold tracking-wider uppercase shadow-2xs">
                        <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        PLATFORM EDUKASI &amp; STUDI KASUS OTOMOTIF TERBAIK
                    </div>

                    <h1 data-gsap="hero-item" class="text-[2rem] sm:text-[2.5rem] lg:text-[2.8rem] xl:text-[3rem] font-extrabold text-[#0F172A] tracking-tight leading-[1.1]">
                        Studi Kasus &amp; Analisis Mendalam Berbagai Model Mobil
                    </h1>

                    <p data-gsap="hero-item" class="text-sm sm:text-[15.5px] text-slate-600 leading-[1.65] max-w-[540px]">
                        Pelajari sejarah, tokoh pendiri, tahun berdiri pabrikan, spesifikasi teknis, transmisi matic/manual, performa, serta ulasan mendalam setiap model mobil legendaris.
                    </p>

                    <div data-gsap="hero-item" class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="#studi-kasus-populer" data-motion="btn"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-blue-600/25 transition">
                            Jelajahi Studi Kasus
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('case-studies.index') }}" data-motion="btn"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white hover:bg-slate-50 text-slate-800 font-semibold text-xs sm:text-sm border border-slate-300/90 shadow-2xs transition">
                            Lihat Daftar Mobil
                        </a>
                    </div>

                    <!-- 3 Pill Centang Biru di Bawah Tombol -->
                    <div data-gsap="hero-item" class="flex flex-wrap items-center gap-2.5 pt-2">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-slate-200/90 shadow-2xs text-xs font-medium text-slate-600">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Sejarah &amp; Asal-Usul
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-slate-200/90 shadow-2xs text-xs font-medium text-slate-600">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Analisis Teknis &amp; Transmisi
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-slate-200/90 shadow-2xs text-xs font-medium text-slate-600">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Kelebihan &amp; Tantangan
                        </span>
                    </div>
                </div>

                <!-- Kanan: Mobil SUV Perak + Cincin Melingkar Tipis + 3 Callout Garis Penunjuk -->
                <div class="lg:col-span-6 relative z-10" data-gsap="hero-media">
                    <div class="relative mx-auto w-full max-w-[650px] aspect-[16/10] flex items-center justify-center">
                        <!-- Cincin Garis Melingkar Tipis Ganda di Bawah Mobil -->
                        <svg class="pointer-events-none select-none absolute inset-0 z-0 w-full h-full" viewBox="0 0 650 406" fill="none" aria-hidden="true">
                            <defs>
                                <filter id="heroRingGlow" x="-15%" y="-30%" width="130%" height="160%">
                                    <feGaussianBlur stdDeviation="3.5" result="blur"/>
                                    <feMerge>
                                        <feMergeNode in="blur"/>
                                        <feMergeNode in="SourceGraphic"/>
                                    </feMerge>
                                </filter>
                            </defs>
                            <ellipse cx="360" cy="312" rx="268" ry="64" stroke="#BAE6FD" stroke-width="1.6" filter="url(#heroRingGlow)" opacity="0.9"/>
                            <ellipse cx="360" cy="312" rx="228" ry="50" stroke="#DBEAFE" stroke-width="1.2" opacity="0.95"/>
                        </svg>

                        <!-- Foto SUV Perak Studio Terang (Utuh & Menyatu Tanpa Batas Kotak) -->
                        <img src="{{ asset('images/cars/mobil.jpeg') }}"
                             alt="Model Mobil Studi Kasus Rental Mobil Malang"
                             fetchpriority="high"
                             decoding="async"
                             onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='/images/cars/innova-zenix.jpg';}else{this.onerror=null;this.src='/images/fallback-car.svg';}"
                             class="relative z-10 w-full h-full object-cover object-[86%_56%] brightness-[1.16] contrast-[1.09] mix-blend-multiply select-none"
                             style="-webkit-mask-image: linear-gradient(to right, transparent 0%, #000 18%, #000 94%, transparent 100%), linear-gradient(to bottom, transparent 0%, #000 10%, #000 90%, transparent 100%); -webkit-mask-composite: source-in; mask-image: linear-gradient(to right, transparent 0%, #000 18%, #000 94%, transparent 100%), linear-gradient(to bottom, transparent 0%, #000 10%, #000 90%, transparent 100%); mask-composite: intersect;">

                        <!-- Garis Penunjuk Tipis ke Bodi Mobil (Desktop & Tablet) -->
                        <svg class="hidden sm:block pointer-events-none absolute inset-0 z-20 w-full h-full" viewBox="0 0 650 406" fill="none" aria-hidden="true">
                            <!-- Garis untuk AWD (Atas Kiri) -->
                            <path d="M230 56 L272 56 L312 108" stroke="#CBD5E1" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="314" cy="111" r="3.2" fill="#64748B" stroke="#FFFFFF" stroke-width="1.6"/>

                            <!-- Garis untuk Luxury SUV (Kiri / Depan Kap) -->
                            <path d="M138 152 L184 152 L226 192" stroke="#CBD5E1" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="228" cy="194" r="3.2" fill="#64748B" stroke="#FFFFFF" stroke-width="1.6"/>

                            <!-- Garis untuk Turbo Engine (Kanan Atas) -->
                            <path d="M506 46 L460 46 L422 92" stroke="#CBD5E1" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="420" cy="95" r="3.2" fill="#64748B" stroke="#FFFFFF" stroke-width="1.6"/>
                        </svg>

                        <!-- Badge Callout 1: AWD -->
                        <div class="hidden sm:inline-flex items-center absolute top-[9%] left-[25%] z-20 px-3.5 py-1.5 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200/90 shadow-xs text-xs font-semibold text-slate-700 select-none">
                            AWD
                        </div>

                        <!-- Badge Callout 2: Luxury SUV -->
                        <div class="hidden sm:inline-flex items-center absolute top-[33%] left-[3%] z-20 px-3.5 py-1.5 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200/90 shadow-xs text-xs font-semibold text-slate-700 select-none">
                            Luxury SUV
                        </div>

                        <!-- Badge Callout 3: Turbo Engine -->
                        <div class="hidden sm:inline-flex items-center absolute top-[6%] right-[2%] z-20 px-3.5 py-1.5 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200/90 shadow-xs text-xs font-semibold text-slate-700 select-none">
                            Turbo Engine
                        </div>
                    </div>

                    <!-- Badge Callout Ringkas untuk Layar Mobile -->
                    <div class="flex sm:hidden flex-wrap items-center justify-center gap-2 mt-3">
                        <span class="px-3 py-1 rounded-xl bg-white border border-slate-200/90 shadow-2xs text-xs font-semibold text-slate-700">Luxury SUV</span>
                        <span class="px-3 py-1 rounded-xl bg-white border border-slate-200/90 shadow-2xs text-xs font-semibold text-slate-700">AWD</span>
                        <span class="px-3 py-1 rounded-xl bg-white border border-slate-200/90 shadow-2xs text-xs font-semibold text-slate-700">Turbo Engine</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. SECTION STUDI KASUS MOBIL POPULER & TARIF SEWA -->
    <section id="studi-kasus-populer" class="bg-[#F8FAFC] border-b border-slate-200/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Baris Header & Toggle Paket -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-6">
                <div class="max-w-2xl">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-600">STUDI KASUS PILIHAN &amp; TARIF SEWA</span>
                    <h2 class="text-2xl sm:text-[1.85rem] font-extrabold text-slate-900 tracking-tight mt-1">Studi Kasus Mobil Populer</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        Analisis mendalam sejarah, spesifikasi, transmisi, dan hasil uji performa mobil pilihan &mdash; lengkap dengan paket harga sewa harian maupun mingguan.
                    </p>
                </div>

                <div class="flex flex-col items-start lg:items-end gap-3 shrink-0">
                    <a href="#layanan-transparansi" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-700 transition">
                        <span>Lihat Semua Paket Layanan</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <!-- Toggle Paket Sewa -->
                    <div class="inline-flex flex-wrap items-center gap-1.5 p-1.5 rounded-xl bg-white border border-slate-200/90 shadow-2xs" id="package-toggle-bar">
                        <button type="button" data-package="self_drive"
                                class="pkg-toggle-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white shadow-xs transition cursor-pointer whitespace-nowrap">
                            Lepas Kunci
                        </button>
                        <button type="button" data-package="driver_bbm"
                                class="pkg-toggle-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-blue-600 transition cursor-pointer whitespace-nowrap">
                            + Driver &amp; BBM
                        </button>
                        <button type="button" data-package="weekly"
                                class="pkg-toggle-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-blue-600 transition cursor-pointer whitespace-nowrap">
                            Paket Mingguan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Baris Filter Kategori & Info Tarif Aktif -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <div class="flex flex-wrap items-center gap-2" id="segment-filter-bar">
                    @foreach($segments as $seg)
                        <button type="button"
                                data-segment="{{ $seg }}"
                                class="segment-btn px-4 py-1.5 rounded-full text-xs font-semibold border transition cursor-pointer whitespace-nowrap {{ $activeSegment === $seg ? 'bg-blue-600 text-white border-blue-600 shadow-xs' : 'bg-white text-slate-600 border-slate-200/90 hover:border-blue-300 hover:text-blue-600' }}">
                            {{ $seg === 'Semua' ? 'SEMUA' : $seg }}
                        </button>
                    @endforeach
                </div>

                <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-blue-50/75 border border-blue-100 text-xs text-slate-600 leading-snug">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span id="active-rate-info">Menampilkan tarif <strong class="text-slate-800">Lepas Kunci / 24 Jam</strong> area Malang Raya.</span>
                </div>
            </div>

            <!-- Grid 3 Kartu Studi Kasus & Tarif Sewa -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="case-studies-grid" data-gsap-stagger>
                @forelse($caseStudies as $cs)
                    @php
                        $rp = $cs->rental_profile;
                        $unitPayload = [
                            'id' => $cs->id,
                            'name' => $cs->name,
                            'slug' => $cs->slug,
                            'brand' => $cs->brand ?: $cs->founder,
                            'segment' => $cs->segment,
                            'transmission' => $cs->transmission,
                            'capacity' => $cs->capacity,
                            'founded_year' => $cs->founded_year,
                            'summary' => $cs->summary,
                            'image_url' => $cs->image_url,
                            'detail_url' => route('case-studies.show', $cs->slug),
                            'fuel_badge' => $rp['fuel_badge'],
                            'fuel_short' => $rp['fuel_short'],
                            'city_score' => $rp['city_score'],
                            'hill_score' => $rp['hill_score'],
                            'best_route' => $rp['best_route'],
                            'price_self_drive' => $rp['price_self_drive'],
                            'price_driver_bbm' => $rp['price_driver_bbm'],
                            'price_weekly_day' => $rp['price_weekly_day'],
                            'suspension_note' => $rp['suspension_note'],
                            'pros' => $rp['pros'],
                            'cons' => $rp['cons'],
                            'rating_display' => $rp['rating_display'],
                            'rent_count_label' => $rp['rent_count_label'],
                        ];
                    @endphp
                    <article data-segment="{{ $cs->segment }}"
                             data-unit='@json($unitPayload)'
                             class="case-study-card bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md hover:-translate-y-0.5 hover:border-blue-200/90 transition-all duration-200 flex flex-col">
                        <!-- Area Foto Bersih Berlatar Putih + Baris Atas Badge BBM & Bandingkan -->
                        <div class="bg-white border-b border-slate-100 p-4 pb-3">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50/70 border border-blue-100/80 text-[10px] font-bold text-blue-700">
                                    {{ $rp['fuel_badge'] }}
                                </span>
                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200/90 text-[10px] font-semibold text-slate-600 hover:border-blue-300 cursor-pointer shadow-2xs select-none">
                                    <input type="checkbox" class="compare-checkbox w-3 h-3 rounded border-slate-300 text-blue-600 focus:ring-blue-500" value="{{ $cs->id }}">
                                    <span>Bandingkan</span>
                                </label>
                            </div>

                            <button type="button" class="btn-open-study flex items-center justify-center w-full h-44 sm:h-48 rounded-xl bg-white overflow-hidden cursor-pointer">
                                <img src="{{ $cs->image_url }}"
                                     alt="{{ $cs->name }}"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                                     class="w-full h-full object-contain hover:scale-103 transition duration-500">
                            </button>
                        </div>

                        <div class="p-5 flex-1 flex flex-col">
                            <!-- Nama Model & Pabrikan -->
                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight leading-snug">
                                <a href="{{ route('case-studies.show', $cs->slug) }}" class="hover:text-blue-600 transition">
                                    {{ $cs->name }}
                                </a>
                            </h3>

                            <p class="text-[11px] text-slate-500 mt-1 mb-2.5">
                                Pabrikan: <span class="font-semibold text-slate-700">{{ $cs->brand ?: $cs->founder }}</span> &bull; Tahun: <span class="font-semibold text-slate-700">{{ $cs->founded_year }}</span>
                            </p>

                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-2 flex-1">
                                {{ $cs->summary }}
                            </p>

                            <!-- Kotak Harga Sewa + Kapasitas -->
                            <div class="mt-4 rounded-xl bg-slate-50/80 border border-slate-200/70 px-3.5 py-2.5 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="card-price-label block text-[10px] font-semibold text-slate-500">Lepas Kunci / 24 Jam</span>
                                    <div class="flex items-baseline gap-1 mt-0.5">
                                        <span class="card-price-value text-base font-extrabold text-blue-600">
                                            Rp {{ number_format($rp['price_self_drive'], 0, ',', '.') }}
                                        </span>
                                        <span class="text-[11px] text-slate-500">/hari</span>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-[10px] font-bold shrink-0">
                                    {{ $cs->capacity }}
                                </span>
                            </div>

                            <!-- 2 Tombol Aksi: Studi Kasus & Sewa Unit -->
                            <div class="grid grid-cols-2 gap-2.5 mt-3.5">
                                <button type="button"
                                        class="btn-open-study py-2 px-3 rounded-xl border border-slate-200/90 hover:border-blue-300 hover:bg-blue-50/50 text-xs font-semibold text-slate-700 hover:text-blue-700 transition cursor-pointer">
                                    Studi Kasus
                                </button>
                                <button type="button"
                                        class="btn-open-booking py-2 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-xs font-semibold text-white shadow-xs transition cursor-pointer">
                                    Sewa Unit
                                </button>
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

    <!-- 2.5 SECTION LAYANAN & STANDAR TRANSPARANSI (TEPAT DI ATAS BERITA) -->
    <section id="layanan-transparansi" class="bg-white border-b border-slate-200/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10" data-gsap="reveal-section">
                <span class="inline-block px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-[10px] font-bold uppercase tracking-widest text-blue-700">
                    LAYANAN &amp; STANDAR TRANSPARANSI
                </span>
                <h2 class="text-2xl sm:text-[1.85rem] font-extrabold text-slate-900 tracking-tight mt-2.5">
                    Standar Baru Sewa Mobil Berbasis Data
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                    Kami menggabungkan keterbukaan data studi kasus kendaraan dengan kemudahan layanan rental profesional di Malang Raya.
                </p>
            </div>

            <!-- 3 Kartu Keunggulan Utama -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6" data-gsap-stagger>
                <div class="rounded-2xl bg-slate-50/70 border border-slate-200/80 p-6 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Audit Teknis &amp; Servis Berkala</h3>
                    <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                        Setiap unit memiliki catatan studi kasus aktual &mdash; mulai dari konsumsi BBM riil, kondisi suspensi, hingga kalibrasi pengereman sebelum diserahkan kepada penyewa.
                    </p>
                </div>

                <!-- Highlight Biru -->
                <div class="rounded-2xl bg-blue-600 text-white p-6 space-y-3 shadow-md shadow-blue-600/20">
                    <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/25 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-base font-extrabold text-white">Lepas Kunci &amp; Driver Lokal Malang</h3>
                    <p class="text-xs sm:text-[13px] text-blue-100 leading-relaxed">
                        Bebas memilih paket Lepas Kunci 24 Jam untuk fleksibilitas penuh, atau paket All-In Driver Lokal yang menguasai rute wisata Batu, Bromo, dan pantai selatan.
                    </p>
                </div>

                <div class="rounded-2xl bg-slate-50/70 border border-slate-200/80 p-6 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Tarif Transparan &amp; Antar-Jemput</h3>
                    <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                        Tanpa biaya tersembunyi. Gratis pengantaran unit ke Stasiun Malang Kota Baru maupun hotel dalam kota, serta dukungan layanan Bandara Abdulrachman Saleh.
                    </p>
                </div>
            </div>

            <!-- 3 Kartu Paket Layanan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-gsap-stagger>
                <!-- Paket 01 -->
                <div class="rounded-2xl bg-white border border-slate-200/90 p-6 shadow-xs flex flex-col">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold">Paket 01</span>
                        <span class="text-[11px] font-medium text-slate-400">24 Jam Penuh</span>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Sewa Lepas Kunci</h3>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Ideal untuk penyewa yang ingin berkendara mandiri.</p>
                    <ul class="space-y-2 text-xs text-slate-600 flex-1 mb-5">
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&#10003;</span> Wajib memiliki e-KTP &amp; SIM A aktif</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&#10003;</span> Area penggunaan Malang Raya &amp; Batu</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&#10003;</span> Gratis antar-jemput Stasiun Kota Baru</li>
                    </ul>
                    <button type="button" data-select-package="self_drive"
                            class="btn-jump-package w-full py-2.5 px-4 rounded-xl border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-300 text-xs font-bold text-blue-600 transition cursor-pointer">
                        Tampilkan Tarif Lepas Kunci
                    </button>
                </div>

                <!-- Paket 02 (Populer) -->
                <div class="rounded-2xl bg-white border-2 border-blue-600 p-6 shadow-sm flex flex-col">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-md bg-blue-600 text-white text-[10px] font-bold">Paket 02 &bull; Populer</span>
                        <span class="text-[11px] font-semibold text-blue-600">12 Jam / Hari</span>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Dengan Driver + BBM</h3>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Terima beres tanpa repot menyetir atau isi bensin.</p>
                    <ul class="space-y-2 text-xs text-slate-600 flex-1 mb-5">
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&#10003;</span> Termasuk Unit + Jasa Driver + BBM</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&#10003;</span> Tanpa syarat deposit / jaminan dokumen</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&#10003;</span> Rekomendasi kuliner &amp; wisata Batu-Malang</li>
                    </ul>
                    <button type="button" data-select-package="driver_bbm"
                            class="btn-jump-package w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-xs font-bold text-white shadow-xs transition cursor-pointer">
                        Tampilkan Tarif Driver + BBM
                    </button>
                </div>

                <!-- Paket 03 -->
                <div class="rounded-2xl bg-white border border-slate-200/90 p-6 shadow-xs flex flex-col">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold">Paket 03</span>
                        <span class="text-[11px] font-bold text-emerald-600">Hemat hingga 15%</span>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Paket Mingguan / Dinas</h3>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Solusi hemat untuk kunjungan kerja &amp; liburan panjang.</p>
                    <ul class="space-y-2 text-xs text-slate-600 flex-1 mb-5">
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&#10003;</span> Durasi sewa 7 hari penuh lebih ekonomis</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&#10003;</span> Prioritas unit tahun terbaru &amp; hybrid</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&#10003;</span> Tersedia kwitansi / invoice resmi kantor</li>
                    </ul>
                    <button type="button" data-select-package="weekly"
                            class="btn-jump-package w-full py-2.5 px-4 rounded-xl border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-300 text-xs font-bold text-blue-600 transition cursor-pointer">
                        Tampilkan Tarif Mingguan
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- 2.6 SECTION CARA PESAN DALAM 3 LANGKAH SIMPEL -->
    <section id="cara-pesan" class="bg-slate-50/70 border-b border-slate-200/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-11" data-gsap="reveal-section">
                <span class="inline-block px-3.5 py-1 rounded-full bg-blue-50 border border-blue-100 text-[10px] font-bold uppercase tracking-widest text-blue-700">
                    PROSES MUDAH &amp; CEPAT
                </span>
                <h2 class="text-2xl sm:text-[1.9rem] font-extrabold text-slate-900 tracking-tight mt-2.5">
                    Cara Pesan dalam <span class="text-blue-600">3 Langkah Simpel</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                    Tidak perlu proses rumit. Pilih unit berbasis data studi kasus dan unit langsung kami siapkan di lokasi Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto" data-gsap-stagger>
                <!-- Langkah 01 -->
                <div class="relative bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:border-blue-200/90 hover:shadow-sm transition overflow-hidden">
                    <span class="pointer-events-none select-none absolute top-4 right-5 text-4xl font-black text-slate-100 leading-none tracking-tight">01</span>
                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-xs mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 mb-2">Pilih Unit &amp; Cek Studi Kasus</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Telusuri 6 armada unggulan, bandingkan konsumsi BBM, skor tanjakan, serta baca catatan uji rute Malang-Batu sesuai kebutuhan perjalanan.
                    </p>
                </div>

                <!-- Langkah 02 -->
                <div class="relative bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:border-blue-200/90 hover:shadow-sm transition overflow-hidden">
                    <span class="pointer-events-none select-none absolute top-4 right-5 text-4xl font-black text-slate-100 leading-none tracking-tight">02</span>
                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-xs mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 mb-2">Hitung Estimasi &amp; Atur Jadwal</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Gunakan kalkulator sewa interaktif untuk memilih paket (Lepas Kunci, Driver + BBM, atau Mingguan), durasi hari, dan titik serah terima.
                    </p>
                </div>

                <!-- Langkah 03 -->
                <div class="relative bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:border-blue-200/90 hover:shadow-sm transition overflow-hidden">
                    <span class="pointer-events-none select-none absolute top-4 right-5 text-4xl font-black text-slate-100 leading-none tracking-tight">03</span>
                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-xs mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 mb-2">Konfirmasi WhatsApp &amp; Unit Diantar</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Kirim format pesanan otomatis ke Admin WhatsApp (0838-6612-3474). Unit bersih dan terawat siap diantar ke Stasiun, Bandara, atau hotel.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 2.7 SECTION REKOMENDASI RUTE & ESTIMASI WISATA MALANG (INTERACTIVE TRIP PLANNER) -->
    @php
        $firstCs = $caseStudies->first();
        $mpvCs = $caseStudies->first(fn ($c) => str_contains(strtolower((string) $c->segment), 'mpv') || str_contains(strtolower((string) $c->name), 'avanza')) ?? $firstCs;
        $suvCs = $caseStudies->first(fn ($c) => str_contains(strtolower((string) $c->segment), 'suv') || str_contains(strtolower((string) $c->name), 'pajero') || str_contains(strtolower((string) $c->name), 'fortuner')) ?? $firstCs;
        $cityCs = $caseStudies->first(fn ($c) => str_contains(strtolower((string) $c->segment), 'city') || str_contains(strtolower((string) $c->name), 'brio') || str_contains(strtolower((string) $c->name), 'agya')) ?? $firstCs;

        $tripRoutes = [
            [
                'key' => 'batu',
                'tab' => 'Kota Batu / Selecta',
                'terrain_badge' => 'MEDAN RINGAN • 88/100',
                'route_badge' => 'RUTE KELUARGA POPULER',
                'title' => 'Kota Batu & Wisata Selecta',
                'description' => 'Kombinasi transmisi Dual Mode CVT yang halus dan kabin lega membuat perjalanan menuju Jatim Park, Museum Angkut, dan Selecta terasa sangat nyaman.',
                'spots' => ['Jatim Park 2 & 3', 'Museum Angkut', 'Taman Selecta', 'Alun-Alun Batu'],
                'distance' => '± 55 km PP',
                'fuel' => '± 3,5 Liter',
                'unit_id' => $mpvCs?->id,
                'unit_name' => $mpvCs?->name ?? 'Toyota Avanza 2026',
                'price_day' => $mpvCs ? $mpvCs->rental_profile['price_self_drive'] : 350000,
                'detail_url' => $mpvCs ? route('case-studies.show', $mpvCs->slug) : route('case-studies.index'),
            ],
            [
                'key' => 'bromo',
                'tab' => 'Bromo via Tumpang',
                'terrain_badge' => 'MEDAN TANJAKAN • 94/100',
                'route_badge' => 'RUTE PEGUNUNGAN & TANJAKAN',
                'title' => 'Wisata Gunung Bromo via Tumpang',
                'description' => 'Jalur menanjak Gubugklakah hingga rest area Tumpang membutuhkan torsi bawah yang kuat, suspensi stabil, dan ground clearance tinggi agar tetap nyaman bermuatan penuh.',
                'spots' => ['Rest Area Tumpang', 'Coban Pelangi', 'Jemplang Bromo', 'Bukit Teletubbies'],
                'distance' => '± 115 km PP',
                'fuel' => '± 9,5 Liter',
                'unit_id' => $suvCs?->id,
                'unit_name' => $suvCs?->name ?? 'Mitsubishi Pajero Sport',
                'price_day' => $suvCs ? $suvCs->rental_profile['price_self_drive'] : 750000,
                'detail_url' => $suvCs ? route('case-studies.show', $suvCs->slug) : route('case-studies.index'),
            ],
            [
                'key' => 'pantai',
                'tab' => 'Pantai Malang Selatan',
                'terrain_badge' => 'MEDAN BERKELOK • 90/100',
                'route_badge' => 'RUTE PESISIR & JALUR LINTAS SELATAN',
                'title' => 'Pantai Malang Selatan (JLS)',
                'description' => 'Perjalanan panjang menuju pesisir selatan melalui jalur berkelok dan naik-turun memerlukan AC kabin merata, kursi ergonomis, serta konsumsi bahan bakar yang efisien.',
                'spots' => ['Pantai Balekambang', 'Pantai Tiga Warna', 'Pantai Teluk Asmara', 'Jalur Lintas Selatan'],
                'distance' => '± 140 km PP',
                'fuel' => '± 9,0 Liter',
                'unit_id' => $mpvCs?->id,
                'unit_name' => $mpvCs?->name ?? 'Toyota Avanza 2026',
                'price_day' => $mpvCs ? $mpvCs->rental_profile['price_self_drive'] : 350000,
                'detail_url' => $mpvCs ? route('case-studies.show', $mpvCs->slug) : route('case-studies.index'),
            ],
            [
                'key' => 'kota',
                'tab' => 'Malang Kota & Kampus',
                'terrain_badge' => 'MEDAN PERKOTAAN • 95/100',
                'route_badge' => 'RUTE DINAS & KULINER KOTA',
                'title' => 'Malang Kota, Kuliner & Area Kampus',
                'description' => 'Dimensi bodi kompak dengan radius putar ringkas memudahkan manuver di jalanan padat, area parkir kafe, hingga kunjungan bisnis sekitar Kota Malang.',
                'spots' => ['Kayutangan Heritage', 'Stasiun Kota Baru', 'Area UB & Suhat', 'Ijen Boulevard'],
                'distance' => '± 35 km PP',
                'fuel' => '± 2,2 Liter',
                'unit_id' => $cityCs?->id,
                'unit_name' => $cityCs?->name ?? 'Honda Brio',
                'price_day' => $cityCs ? $cityCs->rental_profile['price_self_drive'] : 275000,
                'detail_url' => $cityCs ? route('case-studies.show', $cityCs->slug) : route('case-studies.index'),
            ],
        ];
        $activeTrip = $tripRoutes[0];
    @endphp
    <section id="trip-planner" class="bg-white border-b border-slate-200/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8" data-gsap="reveal-section">
                <div class="max-w-xl">
                    <span class="inline-block px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-[10px] font-bold uppercase tracking-widest text-blue-700">
                        INTERACTIVE TRIP PLANNER
                    </span>
                    <h2 class="text-2xl sm:text-[1.85rem] font-extrabold text-slate-900 tracking-tight mt-2.5 leading-snug">
                        Rekomendasi Rute &amp; <span class="text-blue-600">Estimasi Wisata Malang</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        Pilih destinasi wisata populer Anda untuk melihat rekomendasi armada terbaik, estimasi jarak PP, konsumsi BBM, dan biaya sewa 1 hari.
                    </p>
                </div>

                <!-- Tombol Pill Rute Interaktif -->
                <div class="inline-flex flex-wrap items-center gap-1.5 p-1.5 rounded-2xl bg-slate-50 border border-slate-200/90 shadow-2xs" id="trip-route-tabs">
                    @foreach($tripRoutes as $idx => $routeItem)
                        <button type="button"
                                data-trip-key="{{ $routeItem['key'] }}"
                                class="trip-route-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap {{ $idx === 0 ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:text-blue-600 hover:bg-white' }}">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $routeItem['tab'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Kartu Detail Rute -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12"
                 id="trip-planner-card"
                 data-routes='@json($tripRoutes)'>
                <!-- Kolom Kiri: Ilustrasi Mobil & Rekomendasi Armada -->
                <div class="lg:col-span-5 bg-gradient-to-br from-[#F0F7FF] via-[#F7FBFF] to-[#E6F1FF] p-6 sm:p-7 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-200/70">
                    <div class="flex items-center justify-between gap-2">
                        <span id="trip-terrain-badge" class="px-2.5 py-1 rounded-lg bg-white/90 border border-blue-100 text-[10px] font-bold text-blue-700 uppercase tracking-wide shadow-2xs">
                            {{ $activeTrip['terrain_badge'] }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-200/80 text-[10px] font-bold text-emerald-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Tersedia Hari Ini
                        </span>
                    </div>

                    <!-- Ilustrasi Mobil Biru/Abu Bersih -->
                    <div class="my-8 flex items-center justify-center">
                        <svg class="w-56 sm:w-64 h-auto drop-shadow-sm" viewBox="0 0 320 130" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <ellipse cx="160" cy="112" rx="112" ry="10" fill="#CBD5E1" fill-opacity="0.55"/>
                            <path d="M46 86 C46 72 56 64 78 60 L114 34 C122 28 134 25 148 25 L228 25 C242 25 253 31 261 42 L276 62 C284 65 289 72 289 81 L289 92 C289 97 285 101 280 101 L54 101 C49 101 46 97 46 92 Z" fill="#475569"/>
                            <path d="M52 84 C52 74 60 67 80 63 L116 37 C124 31 134 29 147 29 L226 29 C238 29 248 34 256 44 L270 63 L52 63 Z" fill="#64748B" fill-opacity="0.35"/>
                            <path d="M120 39 L172 39 L172 60 L94 60 Z" fill="#E2E8F0"/>
                            <path d="M182 39 L232 39 C239 39 245 43 249 49 L257 60 L182 60 Z" fill="#E2E8F0"/>
                            <rect x="48" y="71" width="14" height="7" rx="3" fill="#93C5FD"/>
                            <rect x="275" y="70" width="12" height="7" rx="3" fill="#FCA5A5"/>
                            <circle cx="98" cy="100" r="19" fill="#0F172A"/>
                            <circle cx="98" cy="100" r="10" fill="#CBD5E1"/>
                            <circle cx="98" cy="100" r="4" fill="#475569"/>
                            <circle cx="238" cy="100" r="19" fill="#0F172A"/>
                            <circle cx="238" cy="100" r="10" fill="#CBD5E1"/>
                            <circle cx="238" cy="100" r="4" fill="#475569"/>
                        </svg>
                    </div>

                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-500">REKOMENDASI ARMADA TERBAIK</span>
                        <p id="trip-unit-name" class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                            {{ $activeTrip['unit_name'] }}
                        </p>
                    </div>
                </div>

                <!-- Kolom Kanan: Detail Rute, Destinasi, 3 Kotak Estimasi & Tombol Aksi -->
                <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
                    <div>
                        <span id="trip-route-badge" class="inline-block text-[10px] font-bold uppercase tracking-widest text-blue-600 mb-1.5">
                            {{ $activeTrip['route_badge'] }}
                        </span>
                        <h3 id="trip-route-title" class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                            {{ $activeTrip['title'] }}
                        </h3>
                        <p id="trip-route-desc" class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-2">
                            {{ $activeTrip['description'] }}
                        </p>

                        <!-- Pill Destinasi -->
                        <div id="trip-route-spots" class="flex flex-wrap items-center gap-2 mt-4">
                            @foreach($activeTrip['spots'] as $spot)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50/75 border border-blue-100 text-[11px] font-semibold text-blue-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    {{ $spot }}
                                </span>
                            @endforeach
                        </div>

                        <!-- 3 Kotak Estimasi -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 my-6">
                            <div class="rounded-xl bg-slate-50/80 border border-slate-200/80 p-3.5">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">ESTIMASI JARAK PP</span>
                                <span id="trip-est-distance" class="block text-sm sm:text-base font-extrabold text-slate-900 mt-1">{{ $activeTrip['distance'] }}</span>
                            </div>
                            <div class="rounded-xl bg-slate-50/80 border border-slate-200/80 p-3.5">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">ESTIMASI BBM</span>
                                <span id="trip-est-fuel" class="block text-sm sm:text-base font-extrabold text-slate-900 mt-1">{{ $activeTrip['fuel'] }}</span>
                            </div>
                            <div class="rounded-xl bg-blue-50/60 border border-blue-100 p-3.5">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-blue-600/80">ESTIMASI SEWA 1 HARI</span>
                                <span id="trip-est-price" class="block text-sm sm:text-base font-extrabold text-blue-600 mt-1">Rp {{ number_format($activeTrip['price_day'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-slate-100">
                        <button type="button" id="trip-btn-rent"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Sewa Sekarang</span>
                        </button>
                        <button type="button" id="trip-btn-study"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/90 text-slate-700 hover:text-blue-600 text-xs sm:text-sm font-bold transition cursor-pointer">
                            <span>Lihat Studi Kasus</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. SECTION BERITA OTOMOTIF & WISATA MALANG (LAYOUT ASIMETRIS 2 KOLOM) -->
    <section class="bg-slate-50/90 border-b border-slate-200/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-9">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-[10px] font-bold uppercase tracking-widest text-blue-700">
                        WARTA TERKINI &amp; INFO RUTE
                    </span>
                    <h2 class="text-2xl sm:text-[1.85rem] font-extrabold text-slate-900 tracking-tight mt-2">
                        Berita Otomotif &amp; <span class="text-blue-600">Wisata Malang</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-2xl">
                        Informasi terkini mengenai industri otomotif, kondisi rute wisata Malang Raya, rilis model baru, dan perkembangan teknologi kendaraan.
                    </p>
                </div>

                <div class="flex items-center gap-3 self-start md:self-end shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200/90 shadow-2xs text-[11px] font-semibold text-slate-600">
                        <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                        Diperbarui {{ now()->translatedFormat('F Y') }}
                    </span>
                    <a href="{{ route('news.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition">
                        Semua Berita &rarr;
                    </a>
                </div>
            </div>

            @php
                $featuredNews = $latestNews->first();
                $sideNews = $latestNews->slice(1, 3)->values();
            @endphp

            @if($featuredNews)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                    <!-- Kolom Kiri: 1 Kartu Berita Utama Besar dengan Foto Asli Jelas & Judul di Area Putih -->
                    <article class="{{ $sideNews->isNotEmpty() ? 'lg:col-span-6' : 'lg:col-span-12' }} group bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-blue-200/90 transition-all duration-200 overflow-hidden flex flex-col">
                        <a href="{{ route('news.show', $featuredNews->slug) }}"
                           class="relative block h-56 sm:h-64 bg-gradient-to-br from-blue-600 via-blue-700 to-sky-600 overflow-hidden">
                            @if($featuredNews->featured_image)
                                <img src="{{ $featuredNews->image_url }}"
                                     alt="{{ $featuredNews->title }}"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.style.display='none';"
                                     class="w-full h-full object-cover group-hover:scale-103 transition duration-500">
                                <div class="pointer-events-none absolute inset-x-0 top-0 h-20 bg-gradient-to-b from-slate-900/45 to-transparent"></div>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-white/25">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                            @endif

                            <div class="absolute top-4 inset-x-4 z-10 flex flex-wrap items-center justify-between gap-2">
                                <span class="px-3 py-1 rounded-full bg-blue-600/95 text-[10px] font-bold uppercase tracking-wider text-white shadow-xs">
                                    {{ $featuredNews->category?->name ?? 'Berita Utama' }}
                                </span>
                                <time datetime="{{ optional($featuredNews->published_at ?? $featuredNews->created_at)->toDateString() }}"
                                      class="px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-xs text-[11px] font-semibold text-slate-700 shadow-xs">
                                    {{ optional($featuredNews->published_at ?? $featuredNews->created_at)->translatedFormat('d F Y') }}
                                </time>
                            </div>
                        </a>

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg sm:text-[1.35rem] font-extrabold text-slate-900 leading-snug tracking-tight mb-2.5">
                                    <a href="{{ route('news.show', $featuredNews->slug) }}" class="hover:text-blue-600 transition">
                                        {{ $featuredNews->title }}
                                    </a>
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">
                                    {{ $featuredNews->excerpt }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                <div class="text-xs text-slate-500">
                                    <span class="font-bold text-slate-800">{{ $featuredNews->author_name ?: 'Tim Redaksi Rental Mobil Malang' }}</span>
                                    <span class="mx-1.5 text-slate-300">&bull;</span>
                                    <span>{{ $featuredNews->read_time ?: 4 }} menit baca</span>
                                </div>
                                <a href="{{ route('news.show', $featuredNews->slug) }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-xs transition">
                                    <span>Baca Selengkapnya</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>

                    <!-- Kolom Kanan: 3 Kartu Berita Ringkas Bertumpuk dengan Thumbnail Asli -->
                    @if($sideNews->isNotEmpty())
                        <div class="lg:col-span-6 flex flex-col gap-4 justify-between">
                            @foreach($sideNews as $newsItem)
                                <article class="group flex-1 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:border-blue-200/90 hover:shadow-sm transition-all duration-200 p-4 sm:p-5 flex items-start gap-4">
                                    <!-- Thumbnail Gambar Asli Berita (Fallback Gradien Biru Bersih) -->
                                    <a href="{{ route('news.show', $newsItem->slug) }}"
                                       class="w-24 h-24 sm:w-28 sm:h-24 shrink-0 rounded-xl overflow-hidden bg-gradient-to-br from-blue-600 to-sky-500 border border-slate-200/70 flex items-center justify-center">
                                        @if($newsItem->featured_image)
                                            <img src="{{ $newsItem->image_url }}"
                                                 alt="{{ $newsItem->title }}"
                                                 loading="lazy"
                                                 decoding="async"
                                                 onerror="this.style.display='none';"
                                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                        @else
                                            <svg class="w-7 h-7 text-white/40" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                        @endif
                                    </a>

                                    <div class="min-w-0 flex-1 flex flex-col justify-between h-full">
                                        <div>
                                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold uppercase tracking-wide">
                                                    {{ $newsItem->category?->name ?? 'Berita Otomotif' }}
                                                </span>
                                                <time datetime="{{ optional($newsItem->published_at ?? $newsItem->created_at)->toDateString() }}"
                                                      class="text-[11px] text-slate-400 font-medium">
                                                    {{ optional($newsItem->published_at ?? $newsItem->created_at)->translatedFormat('d M Y') }}
                                                </time>
                                            </div>

                                            <h3 class="text-sm sm:text-[15px] font-extrabold text-slate-900 leading-snug">
                                                <a href="{{ route('news.show', $newsItem->slug) }}" class="group-hover:text-blue-600 transition line-clamp-2">
                                                    {{ $newsItem->title }}
                                                </a>
                                            </h3>

                                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-2 mt-1">
                                                {{ $newsItem->excerpt }}
                                            </p>
                                        </div>

                                        <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px]">
                                            <span class="text-slate-400 font-medium">{{ $newsItem->read_time ?: 4 }} menit baca</span>
                                            <a href="{{ route('news.show', $newsItem->slug) }}"
                                               class="inline-flex items-center gap-1 font-bold text-blue-600 hover:text-blue-700 transition">
                                                <span>Baca Berita</span>
                                                <span aria-hidden="true">&rsaquo;</span>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-white rounded-2xl border border-dashed border-slate-300/90 py-12 px-6 text-center shadow-xs">
                    <div class="w-11 h-11 mx-auto rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-800">Belum Ada Berita Terbaru</p>
                    <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">Berita otomotif dan info rute Malang terbaru akan segera ditampilkan di sini setelah dipublikasikan.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- 4. SECTION ARTIKEL & PANDUAN PERJALANAN -->
    <section class="bg-white border-b border-slate-200/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-[10px] font-bold uppercase tracking-widest text-blue-700">
                        EDUKASI &amp; JURNAL BERKENDARA
                    </span>
                    <h2 class="text-2xl sm:text-[1.85rem] font-extrabold text-slate-900 tracking-tight mt-2">
                        Artikel &amp; <span class="text-blue-600">Panduan Perjalanan</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-2xl">
                        Panduan berkendara, perawatan mobil, persiapan rute pegunungan, dan rekomendasi armada terbaik untuk Anda.
                    </p>
                </div>

                <a href="#studi-kasus-populer" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0 transition">
                    Cek Ketersediaan Armada &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-gsap-stagger>
                @forelse($latestArticles as $article)
                    @php
                        $guideNumber = str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT);
                    @endphp
                    <article class="group bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden hover:border-blue-200/90 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col">
                        <!-- Area Banner Gambar Asli Artikel + Badge Topik, Waktu Baca & Nomor Samar ("01", "02", "03") -->
                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="relative block h-44 bg-gradient-to-br from-blue-600 via-blue-700 to-sky-600 border-b border-slate-100 overflow-hidden">
                            @if($article->featured_image)
                                <img src="{{ $article->image_url }}"
                                     alt="{{ $article->title }}"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.style.display='none';"
                                     class="w-full h-full object-cover group-hover:scale-103 transition duration-500">
                                <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-slate-900/40 via-transparent to-slate-900/45"></div>
                            @endif

                            <span class="pointer-events-none select-none absolute right-4 bottom-1 z-10 text-5xl font-black leading-none text-white/35 tracking-tighter">
                                {{ $guideNumber }}
                            </span>

                            <div class="absolute top-3.5 inset-x-4 z-10 flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded-full bg-white/95 text-[10px] font-bold text-blue-700 shadow-xs truncate max-w-[65%]">
                                    {{ $article->category?->name ?? 'Panduan Otomotif' }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-slate-900/65 backdrop-blur-xs text-[10px] font-semibold text-white shrink-0">
                                    {{ $article->read_time ?: 5 }} mnt baca
                                </span>
                            </div>
                        </a>

                        <!-- Ikon Kecil di Bawah Banner -->
                        <div class="-mt-5 ml-5 relative z-10 w-10 h-10 rounded-xl bg-blue-600 text-white shadow-sm ring-4 ring-white flex items-center justify-center">
                            @if($loop->iteration === 1)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            @elseif($loop->iteration === 2)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            @endif
                        </div>

                        <div class="p-5 pt-3 flex-1 flex flex-col">
                            <div class="text-[11px] text-slate-400 font-medium mb-2 flex items-center gap-1.5">
                                <time datetime="{{ optional($article->published_at ?? $article->created_at)->toDateString() }}">
                                    {{ optional($article->published_at ?? $article->created_at)->translatedFormat('d M Y') }}
                                </time>
                                <span>&bull;</span>
                                <span class="truncate">{{ $article->category?->name ?? 'Edukasi' }}</span>
                            </div>

                            <h3 class="text-sm sm:text-[15px] font-extrabold text-slate-900 leading-snug mb-2">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-blue-600 transition line-clamp-2">
                                    {{ $article->title }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3 flex-1">
                                {{ $article->excerpt }}
                            </p>

                            <div class="mt-5 pt-3.5 border-t border-slate-100">
                                <a href="{{ route('articles.show', $article->slug) }}"
                                   class="block w-full text-center py-2.5 px-4 rounded-xl border border-slate-200/90 bg-slate-50 hover:bg-blue-600 hover:border-blue-600 hover:text-white text-xs font-bold text-slate-700 transition">
                                    Baca Panduan Lengkap
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-slate-50/70 rounded-2xl border border-dashed border-slate-300/90 py-12 px-6 text-center">
                        <div class="w-11 h-11 mx-auto rounded-full bg-white border border-slate-200 text-slate-400 flex items-center justify-center mb-3 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Belum Ada Artikel &amp; Panduan</p>
                        <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">Artikel panduan berkendara dan tips perawatan mobil akan tampil di sini setelah diterbitkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4.5 SECTION FAQ SEPUTAR SEWA MOBIL MALANG -->
    @php
        $faqItems = [
            [
                'q' => 'Apa saja syarat sewa mobil lepas kunci di Rental Mobil Malang?',
                'a' => 'Penyewa wajib memiliki e-KTP dan SIM A aktif yang masih berlaku. Untuk kemudahan verifikasi, kirimkan foto dokumen minimal 12 jam sebelum jadwal serah terima unit.',
            ],
            [
                'q' => 'Bagaimana ketentuan overtime jika pengembalian melebihi durasi sewa?',
                'a' => 'Biaya overtime dikenakan sebesar 10% dari tarif sewa harian per jam keterlambatan. Apabila keterlambatan melebihi 5 jam, maka akan dihitung sebagai perpanjangan 1 hari penuh.',
            ],
            [
                'q' => 'Bagaimana kebijakan BBM untuk paket Lepas Kunci vs Dengan Driver?',
                'a' => 'Untuk paket Lepas Kunci, unit diserahkan dan dikembalikan dengan posisi indikator BBM yang sama (system bar-to-bar). Untuk paket Dengan Driver + BBM, bahan bakar rute wisata Malang Raya & Batu sudah termasuk.',
            ],
            [
                'q' => 'Apakah melayani antar-jemput Bandara Abdulrachman Saleh, Stasiun Malang Kota Baru, atau Juanda?',
                'a' => 'Ya. Pengantaran ke Stasiun Malang Kota Baru dan hotel area dalam kota Malang GRATIS. Untuk Bandara Abdulrachman Saleh dikenakan biaya antar Rp 50.000, dan untuk Bandara Juanda Surabaya Rp 100.000.',
            ],
            [
                'q' => 'Bagaimana aturan pembatalan atau perubahan jadwal (reschedule)?',
                'a' => 'Perubahan jadwal (reschedule) dapat dilakukan gratis maksimal H-1 sebelum waktu serah terima selama unit pengganti tersedia. Silakan hubungi Admin melalui WhatsApp di 0838-6612-3474.',
            ],
        ];
    @endphp
    <section id="faq-sewa-mobil" class="bg-slate-50/80 border-b border-slate-200/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10" data-gsap="reveal-section">
                <span class="inline-block px-3.5 py-1 rounded-full bg-blue-50 border border-blue-100 text-[10px] font-bold uppercase tracking-widest text-blue-700">
                    PERTANYAAN UMUM
                </span>
                <h2 class="text-2xl sm:text-[1.95rem] font-extrabold text-slate-900 tracking-tight mt-2.5">
                    FAQ Seputar <span class="text-blue-600">Sewa Mobil Malang</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                    Jawaban ringkas untuk pertanyaan yang paling sering diajukan sebelum melakukan reservasi.
                </p>
            </div>

            <div class="max-w-3xl mx-auto space-y-3.5" id="faq-accordion">
                @foreach($faqItems as $faq)
                    <div class="faq-item bg-white rounded-2xl border border-slate-200/85 shadow-2xs overflow-hidden transition hover:border-blue-200/80">
                        <button type="button"
                                aria-expanded="true"
                                class="faq-toggle w-full px-6 py-4.5 text-left flex items-center justify-between gap-4 cursor-pointer">
                            <span class="text-xs sm:text-sm font-bold text-slate-900 leading-snug">
                                {{ $faq['q'] }}
                            </span>
                            <svg class="faq-chevron w-4 h-4 text-blue-600 shrink-0 rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="faq-answer px-6 pb-5 pt-3 border-t border-slate-100 text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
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

    @include('partials.unit-booking-modal')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const WHATSAPP_NUMBER = '6283866123474';
    const buttons = document.querySelectorAll('.segment-btn');
    const pkgButtons = document.querySelectorAll('.pkg-toggle-btn');
    const cards = Array.from(document.querySelectorAll('.case-study-card'));
    const emptyMsg = document.getElementById('empty-segment-msg');
    const activeRateInfo = document.getElementById('active-rate-info');

    let activePackage = 'self_drive';
    let activeUnit = null;
    const comparedUnits = new Map();

    const packageMeta = {
        self_drive: {
            cardLabel: 'Lepas Kunci / 24 Jam',
            infoHtml: 'Menampilkan tarif <strong class="text-slate-800">Lepas Kunci / 24 Jam</strong> area Malang Raya.',
            waLabel: 'Lepas Kunci Harian (24 Jam)',
            priceKey: 'price_self_drive',
        },
        driver_bbm: {
            cardLabel: '+ Driver & BBM / 12 Jam',
            infoHtml: 'Menampilkan tarif <strong class="text-slate-800">Dengan Driver + BBM (12 Jam/Hari)</strong> area Malang Raya.',
            waLabel: 'Dengan Driver + BBM (12 Jam / Hari)',
            priceKey: 'price_driver_bbm',
        },
        weekly: {
            cardLabel: 'Paket Mingguan / Hari (Hemat 15%)',
            infoHtml: 'Menampilkan tarif <strong class="text-slate-800">Paket Mingguan / Dinas</strong> (hemat hingga 15% per hari).',
            waLabel: 'Paket Mingguan / Dinas (Hemat 15%)',
            priceKey: 'price_weekly_day',
        },
    };

    function formatRupiah(num) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
    }

    function getUnitFromCard(card) {
        try {
            return JSON.parse(card.dataset.unit || '{}');
        } catch (_) {
            return null;
        }
    }

    // 1. Toggle Paket Tarif
    function setActivePackage(pkgKey) {
        activePackage = packageMeta[pkgKey] ? pkgKey : 'self_drive';
        const meta = packageMeta[activePackage];

        pkgButtons.forEach((btn) => {
            const active = btn.dataset.package === activePackage;
            btn.classList.toggle('bg-blue-600', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('shadow-xs', active);
            btn.classList.toggle('text-slate-600', !active);
        });

        if (activeRateInfo) {
            activeRateInfo.innerHTML = meta.infoHtml;
        }

        cards.forEach((card) => {
            const unit = getUnitFromCard(card);
            if (!unit) return;
            const labelEl = card.querySelector('.card-price-label');
            const valEl = card.querySelector('.card-price-value');
            if (labelEl) labelEl.textContent = meta.cardLabel;
            if (valEl) valEl.textContent = formatRupiah(unit[meta.priceKey]);
        });
    }

    pkgButtons.forEach((btn) => {
        btn.addEventListener('click', () => setActivePackage(btn.dataset.package));
    });

    // Tombol "Tampilkan Tarif ..." di Section Layanan & Standar Transparansi
    document.querySelectorAll('.btn-jump-package').forEach((btn) => {
        btn.addEventListener('click', () => {
            setActivePackage(btn.dataset.selectPackage);
            const target = document.getElementById('studi-kasus-populer');
            if (target) {
                if (window.__lenis && typeof window.__lenis.scrollTo === 'function') {
                    window.__lenis.scrollTo(target, { offset: -72 });
                } else {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });

    // 2. Filter Kategori / Segmen
    function filterSegment(segment) {
        let visibleCount = 0;
        cards.forEach((card) => {
            const cardSeg = card.dataset.segment || '';
            const match = segment === 'Semua'
                || cardSeg === segment
                || (segment === 'SUV / Hybrid' && (cardSeg === 'EV / Hybrid' || cardSeg === 'SUV / Hybrid'));
            card.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });
        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', visibleCount > 0);
        }
        buttons.forEach((btn) => {
            const isActive = btn.dataset.segment === segment;
            btn.classList.toggle('bg-blue-600', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('border-blue-600', isActive);
            btn.classList.toggle('shadow-xs', isActive);
            btn.classList.toggle('bg-white', !isActive);
            btn.classList.toggle('text-slate-600', !isActive);
            btn.classList.toggle('border-slate-200/90', !isActive);
        });
    }

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => filterSegment(btn.dataset.segment));
    });

    const initialSegment = @json($activeSegment);
    if (initialSegment && initialSegment !== 'Semua') {
        filterSegment(initialSegment);
    }

    // 3. Modal Detail Unit & Kalkulator Sewa + Booking WhatsApp
    const modal = document.getElementById('unit-detail-modal');
    const closeModalBtn = document.getElementById('close-unit-modal');
    const tabBtns = document.querySelectorAll('.modal-tab-btn');
    const tabAnalysis = document.getElementById('modal-tab-analysis');
    const tabCalculator = document.getElementById('modal-tab-calculator');
    const goCalcBtn = document.getElementById('btn-go-calculator');

    const calcPackage = document.getElementById('calc-package');
    const calcDuration = document.getElementById('calc-duration');
    const calcDurationBadge = document.getElementById('calc-duration-badge');
    const calcStartDate = document.getElementById('calc-start-date');
    const calcLocation = document.getElementById('calc-location');
    const calcBabySeat = document.getElementById('calc-addon-babyseat');
    const calcOutZone = document.getElementById('calc-addon-outzone');
    const waBtn = document.getElementById('btn-booking-whatsapp');

    function switchModalTab(tabName) {
        const isCalc = tabName === 'calculator';
        tabAnalysis?.classList.toggle('hidden', isCalc);
        tabCalculator?.classList.toggle('hidden', !isCalc);

        tabBtns.forEach((btn) => {
            const active = btn.dataset.modalTab === tabName;
            btn.classList.toggle('border-blue-600', active);
            btn.classList.toggle('text-blue-600', active);
            btn.classList.toggle('font-bold', active);
            btn.classList.toggle('border-transparent', !active);
            btn.classList.toggle('text-slate-500', !active);
            btn.classList.toggle('font-semibold', !active);
        });

        if (isCalc) updateCalculator();
    }

    function updateCalculator() {
        if (!activeUnit) return;

        const pkgKey = calcPackage?.value || activePackage || 'self_drive';
        const meta = packageMeta[pkgKey] || packageMeta.self_drive;
        const days = Math.max(1, Math.min(14, parseInt(calcDuration?.value || '1', 10) || 1));

        if (calcDurationBadge) {
            calcDurationBadge.textContent = `${days} Hari`;
        }

        const unitRate = Number(activeUnit[meta.priceKey] || activeUnit.price_self_drive || 350000);
        const baseSubtotal = unitRate * days;

        const selectedLocOption = calcLocation?.options[calcLocation.selectedIndex];
        const locationLabel = selectedLocOption?.value || 'Stasiun Kota Baru Malang';
        const locationFee = Number(selectedLocOption?.dataset?.fee || 0);

        let addonsTotal = 0;
        const selectedAddons = [];
        if (calcBabySeat?.checked) {
            addonsTotal += 35000 * days;
            selectedAddons.push(`Child / Baby Seat (${days} hari)`);
        }
        if (calcOutZone?.checked) {
            addonsTotal += 100000;
            selectedAddons.push('Antar-Jemput Luar Zona (Surabaya / Juanda)');
        }

        const grandTotal = baseSubtotal + locationFee + addonsTotal;

        const baseLabelEl = document.getElementById('calc-summary-base-label');
        const baseEl = document.getElementById('calc-summary-base');
        const locEl = document.getElementById('calc-summary-location');
        const addonEl = document.getElementById('calc-summary-addons');
        const totalEl = document.getElementById('calc-summary-total');

        if (baseLabelEl) baseLabelEl.textContent = `Sewa armada (${days} hari)`;
        if (baseEl) baseEl.textContent = formatRupiah(baseSubtotal);
        if (locEl) locEl.textContent = formatRupiah(locationFee);
        if (addonEl) addonEl.textContent = formatRupiah(addonsTotal);
        if (totalEl) totalEl.textContent = formatRupiah(grandTotal);

        const dateVal = calcStartDate?.value || '-';
        const addonsText = selectedAddons.length > 0 ? selectedAddons.join(', ') : 'Tidak ada';

        const waLines = [
            'Halo Admin Rental Mobil Malang, saya ingin konfirmasi ketersediaan & booking unit:',
            '',
            `• Model Mobil: ${activeUnit.name}`,
            `• Paket Layanan: ${meta.waLabel}`,
            `• Durasi Sewa: ${days} Hari`,
            `• Tanggal Mulai: ${dateVal}`,
            `• Lokasi Serah Terima: ${locationLabel}`,
            `• Layanan Tambahan: ${addonsText}`,
            `• Total Estimasi: ${formatRupiah(grandTotal)}`,
            '',
            'Mohon informasi ketersediaan unit tersebut. Terima kasih.',
        ];

        if (waBtn) {
            waBtn.href = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(waLines.join('\n'))}`;
        }
    }

    function openUnitModal(unit, initialTab = 'analysis') {
        if (!unit || !modal) return;
        activeUnit = unit;

        document.getElementById('modal-unit-meta').textContent = `${(unit.segment || '').toUpperCase()} • Pabrikan: ${unit.brand || '-'} • Tahun: ${unit.founded_year || '-'}`;
        document.getElementById('modal-unit-title').textContent = unit.name || '';
        document.getElementById('modal-unit-rating').innerHTML = `&#9733; ${unit.rating_display || '4.8'} (${unit.rent_count_label || '120+ Sewa'})`;

        const imgEl = document.getElementById('modal-unit-image');
        if (imgEl) {
            imgEl.src = unit.image_url || '/images/fallback-car.svg';
            imgEl.alt = unit.name || 'Unit Mobil';
        }

        document.getElementById('modal-unit-spec-tag').textContent = `${(unit.segment || '').toUpperCase()} • ${(unit.transmission || '').toUpperCase()} • ${(unit.capacity || '').toUpperCase()}`;
        document.getElementById('modal-unit-summary').textContent = unit.summary || '';
        document.getElementById('modal-unit-fuel').textContent = unit.fuel_short || unit.fuel_badge || '15,8 km/L';
        document.getElementById('modal-unit-capacity').textContent = unit.capacity || '7 Penumpang';
        document.getElementById('modal-unit-route').textContent = unit.best_route || 'Malang & Batu';
        document.getElementById('modal-unit-suspension').textContent = unit.suspension_note || '';
        document.getElementById('modal-unit-start-price').textContent = formatRupiah(unit.price_self_drive);

        const fullLink = document.getElementById('modal-full-study-link');
        if (fullLink) fullLink.href = unit.detail_url || '#';

        const prosList = document.getElementById('modal-unit-pros');
        if (prosList) {
            prosList.innerHTML = (unit.pros || []).map((p) => (
                `<li class="flex items-start gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>${p}</span></li>`
            )).join('');
        }

        const consList = document.getElementById('modal-unit-cons');
        if (consList) {
            consList.innerHTML = (unit.cons || []).map((c) => (
                `<li class="flex items-start gap-2"><svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>${c}</span></li>`
            )).join('');
        }

        if (calcPackage) calcPackage.value = activePackage;
        if (calcDuration) calcDuration.value = activePackage === 'weekly' ? '7' : '1';
        if (calcBabySeat) calcBabySeat.checked = false;
        if (calcOutZone) calcOutZone.checked = false;

        switchModalTab(initialTab);
        updateCalculator();

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeUnitModal() {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    cards.forEach((card) => {
        const unit = getUnitFromCard(card);
        if (!unit) return;

        card.querySelectorAll('.btn-open-study').forEach((btn) => {
            btn.addEventListener('click', () => openUnitModal(unit, 'analysis'));
        });

        card.querySelectorAll('.btn-open-booking').forEach((btn) => {
            btn.addEventListener('click', () => openUnitModal(unit, 'calculator'));
        });
    });

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => switchModalTab(btn.dataset.modalTab));
    });

    goCalcBtn?.addEventListener('click', () => switchModalTab('calculator'));
    closeModalBtn?.addEventListener('click', closeUnitModal);
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeUnitModal();
    });

    document.querySelectorAll('.calc-day-preset').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (calcDuration) calcDuration.value = btn.dataset.presetDays;
            if (btn.dataset.presetDays === '7' && calcPackage) {
                calcPackage.value = 'weekly';
            }
            updateCalculator();
        });
    });

    [calcPackage, calcDuration, calcStartDate, calcLocation, calcBabySeat, calcOutZone].forEach((el) => {
        el?.addEventListener('input', updateCalculator);
        el?.addEventListener('change', updateCalculator);
    });

    // 4. Fitur Bandingkan Unit (Checkbox di Kanan Atas Kartu)
    const compareBar = document.getElementById('compare-floating-bar');
    const compareCountBadge = document.getElementById('compare-count-badge');
    const compareNamesText = document.getElementById('compare-names-text');
    const compareModal = document.getElementById('compare-units-modal');
    const compareModalBody = document.getElementById('compare-modal-body');

    function renderCompareBar() {
        const list = Array.from(comparedUnits.values());
        if (!compareBar) return;
        if (list.length === 0) {
            compareBar.classList.add('hidden');
            compareBar.classList.remove('flex');
            return;
        }
        compareBar.classList.remove('hidden');
        compareBar.classList.add('flex');
        if (compareCountBadge) compareCountBadge.textContent = String(list.length);
        if (compareNamesText) compareNamesText.textContent = list.map((u) => u.name).join(' vs ');
    }

    cards.forEach((card) => {
        const unit = getUnitFromCard(card);
        const cb = card.querySelector('.compare-checkbox');
        if (!unit || !cb) return;

        cb.addEventListener('change', () => {
            if (cb.checked) {
                if (comparedUnits.size >= 3) {
                    cb.checked = false;
                    return;
                }
                comparedUnits.set(String(unit.id), unit);
            } else {
                comparedUnits.delete(String(unit.id));
            }
            renderCompareBar();
        });
    });

    document.getElementById('btn-clear-compare')?.addEventListener('click', () => {
        comparedUnits.clear();
        document.querySelectorAll('.compare-checkbox').forEach((cb) => { cb.checked = false; });
        renderCompareBar();
    });

    document.getElementById('btn-open-compare-modal')?.addEventListener('click', () => {
        const list = Array.from(comparedUnits.values());
        if (!compareModal || !compareModalBody || list.length === 0) return;

        compareModalBody.innerHTML = `
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="py-2.5 pr-4 text-slate-500 font-bold w-40">Spesifikasi</th>
                        ${list.map((u) => `<th class="py-2.5 px-3 font-extrabold text-slate-900">${u.name}</th>`).join('')}
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr><td class="py-2.5 pr-4 text-slate-500 font-semibold">Segmen</td>${list.map((u) => `<td class="py-2.5 px-3">${u.segment}</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-500 font-semibold">Transmisi</td>${list.map((u) => `<td class="py-2.5 px-3">${u.transmission}</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-500 font-semibold">Kapasitas</td>${list.map((u) => `<td class="py-2.5 px-3">${u.capacity}</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-500 font-semibold">Konsumsi BBM</td>${list.map((u) => `<td class="py-2.5 px-3 font-semibold text-blue-600">${u.fuel_badge}</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-500 font-semibold">Rute Kota / Tanjakan</td>${list.map((u) => `<td class="py-2.5 px-3">${u.city_score}% / ${u.hill_score}%</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-500 font-semibold">Lepas Kunci / 24 Jam</td>${list.map((u) => `<td class="py-2.5 px-3 font-extrabold text-blue-600">${formatRupiah(u.price_self_drive)}</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-500 font-semibold">+ Driver &amp; BBM</td>${list.map((u) => `<td class="py-2.5 px-3 font-bold text-slate-800">${formatRupiah(u.price_driver_bbm)}</td>`).join('')}</tr>
                </tbody>
            </table>
        `;

        compareModal.classList.remove('hidden');
        compareModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    });

    function closeCompareModal() {
        if (!compareModal) return;
        compareModal.classList.add('hidden');
        compareModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    document.getElementById('close-compare-modal')?.addEventListener('click', closeCompareModal);
    compareModal?.addEventListener('click', (e) => {
        if (e.target === compareModal) closeCompareModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeUnitModal();
            closeCompareModal();
        }
    });

    // 5. Interactive Trip Planner (Rekomendasi Rute & Estimasi Wisata Malang)
    const tripCard = document.getElementById('trip-planner-card');
    const tripButtons = document.querySelectorAll('.trip-route-btn');
    if (tripCard && tripButtons.length > 0) {
        let tripRoutes = [];
        try {
            tripRoutes = JSON.parse(tripCard.dataset.routes || '[]');
        } catch (_) {
            tripRoutes = [];
        }

        let currentTrip = tripRoutes[0] || null;

        function findUnitPayloadById(unitId) {
            if (!unitId) return cards[0] ? getUnitFromCard(cards[0]) : null;
            const matchCard = cards.find((c) => {
                const u = getUnitFromCard(c);
                return u && String(u.id) === String(unitId);
            });
            return matchCard ? getUnitFromCard(matchCard) : (cards[0] ? getUnitFromCard(cards[0]) : null);
        }

        function renderTripRoute(routeKey) {
            const route = tripRoutes.find((r) => r.key === routeKey);
            if (!route) return;
            currentTrip = route;

            tripButtons.forEach((btn) => {
                const active = btn.dataset.tripKey === routeKey;
                btn.classList.toggle('bg-blue-600', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('shadow-xs', active);
                btn.classList.toggle('text-slate-600', !active);
                btn.classList.toggle('hover:text-blue-600', !active);
                btn.classList.toggle('hover:bg-white', !active);
            });

            const setTxt = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val;
            };

            setTxt('trip-terrain-badge', route.terrain_badge);
            setTxt('trip-unit-name', route.unit_name);
            setTxt('trip-route-badge', route.route_badge);
            setTxt('trip-route-title', route.title);
            setTxt('trip-route-desc', route.description);
            setTxt('trip-est-distance', route.distance);
            setTxt('trip-est-fuel', route.fuel);
            setTxt('trip-est-price', formatRupiah(route.price_day));

            const spotsEl = document.getElementById('trip-route-spots');
            if (spotsEl && Array.isArray(route.spots)) {
                spotsEl.innerHTML = route.spots
                    .map((spot) => `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50/75 border border-blue-100 text-[11px] font-semibold text-blue-700"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>${spot}</span>`)
                    .join('');
            }
        }

        tripButtons.forEach((btn) => {
            btn.addEventListener('click', () => renderTripRoute(btn.dataset.tripKey));
        });

        document.getElementById('trip-btn-rent')?.addEventListener('click', () => {
            const unit = findUnitPayloadById(currentTrip?.unit_id);
            if (unit) {
                openUnitModal(unit, 'calculator');
            } else {
                window.open(`https://wa.me/${WHATSAPP_NUMBER}`, '_blank', 'noopener');
            }
        });

        document.getElementById('trip-btn-study')?.addEventListener('click', () => {
            const unit = findUnitPayloadById(currentTrip?.unit_id);
            if (unit) {
                openUnitModal(unit, 'analysis');
            } else if (currentTrip?.detail_url) {
                window.location.href = currentTrip.detail_url;
            }
        });
    }

    // 6. FAQ Accordion Toggle
    document.querySelectorAll('#faq-accordion .faq-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            const answer = item?.querySelector('.faq-answer');
            const chevron = btn.querySelector('.faq-chevron');
            if (!answer) return;

            const isOpen = !answer.classList.contains('hidden');
            answer.classList.toggle('hidden', isOpen);
            btn.setAttribute('aria-expanded', String(!isOpen));
            chevron?.classList.toggle('rotate-180', !isOpen);
        });
    });
});
</script>
@endpush
