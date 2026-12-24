@extends('layouts.public')

@section('title', 'Rental Forklift Malang — Studi Kasus & Edukasi Otomotif')

@section('content')
    <!-- 1. HERO SECTION (Studio Terang Putih-Biru Lembut + Platform Melingkar Dua Toyota Innova Zenix Hybrid) -->
    <section class="relative w-full overflow-hidden bg-gradient-to-r from-white via-[#FAFDFE] to-[#EAF2FA] border-b border-slate-700/60">
        <!-- Pencahayaan Studio Halus Full-Width -->
        <div class="pointer-events-none select-none absolute inset-0 bg-[radial-gradient(ellipse_60%_75%_at_80%_48%,rgba(224,242,254,0.35),transparent_72%)]" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-12 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center">
                <!-- Kiri: Konten Hero -->
                <div class="lg:col-span-6 relative z-20 space-y-5">
                    <!-- Badge Atas -->
                    <div data-gsap="hero-item" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#090E1A]/95 border border-amber-700/80 text-[#1E3A8A] text-[10.5px] font-bold tracking-wider uppercase shadow-2xs">
                        <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        PLATFORM SEWA MOBIL &amp; EDUKASI OTOMOTIF TERBAIK DI MALANG
                    </div>

                    <!-- Judul Utama -->
                    <h1 data-gsap="hero-item" class="text-[2rem] sm:text-[2.5rem] lg:text-[2.85rem] xl:text-[3.05rem] font-extrabold text-[#0F172A] tracking-tight leading-[1.12]">
                        Sewa Mobil Malang Terbaik &amp; Edukasi Otomotif Terpercaya
                    </h1>

                    <!-- Deskripsi -->
                    <p data-gsap="hero-item" class="text-sm sm:text-[15px] text-slate-300 leading-[1.7] max-w-[555px]">
                        Solusi rental mobil terpercaya di Malang Raya dengan armada prima, pilihan lepas kunci atau driver lokal berpengalaman, serta jaminan kebersihan, performa, perawatan rutin, dan edukasi teknis transparan untuk kenyamanan perjalanan Anda ke Batu, Bromo, dan sekitarnya.
                    </p>

                    <!-- 2 Tombol CTA -->
                    <div data-gsap="hero-item" class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="#studi-kasus-populer" data-motion="btn"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#F59E0B] hover:bg-amber-600 text-white font-semibold text-xs sm:text-sm shadow-md shadow-amber-600/25 transition">
                            <span>Jelajahi Unit Mobil</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('case-studies.index') }}" data-motion="btn"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#1E293B] hover:bg-[#1E293B] text-[#F1F5F9] font-semibold text-xs sm:text-sm border border-slate-600/90 shadow-2xs transition">
                            <span>Lihat Daftar Mobil</span>
                        </a>
                    </div>

                    <!-- 4 Pill Fitur (Sejajar 1 Baris di Desktop) -->
                    <div data-gsap="hero-item" class="flex flex-wrap lg:flex-nowrap items-center gap-1.5 xl:gap-2 pt-2">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-[#1E293B] border border-slate-700/90 shadow-2xs text-[10.5px] xl:text-[11px] font-medium text-slate-200 whitespace-nowrap shrink-0">
                            <svg class="w-3 h-3 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Lepas Kunci &amp; Driver
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-[#1E293B] border border-slate-700/90 shadow-2xs text-[10.5px] xl:text-[11px] font-medium text-slate-200 whitespace-nowrap shrink-0">
                            <svg class="w-3 h-3 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Analisis Teknis Lengkap
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-[#1E293B] border border-slate-700/90 shadow-2xs text-[10.5px] xl:text-[11px] font-medium text-slate-200 whitespace-nowrap shrink-0">
                            <svg class="w-3 h-3 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            Unit Terawat &amp; Higienis
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-[#1E293B] border border-slate-700/90 shadow-2xs text-[10.5px] xl:text-[11px] font-medium text-slate-200 whitespace-nowrap shrink-0">
                            <svg class="w-3 h-3 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Bebas Khawatir 24/7
                        </span>
                    </div>
                </div>

                <!-- Kanan: Platform Melingkar Utuh + Dua Toyota Innova Zenix (Putih & Gelap) + 4 Callout Persis Referensi -->
                <div class="lg:col-span-6 relative" data-gsap="hero-media">
                    <div class="relative mx-auto w-full max-w-[720px] aspect-[16/9] flex items-center justify-center">
                        <img src="{{ asset('images/cars/hero-zenix-duo.jpg') }}?v=5"
                             alt="Dua Unit Toyota Innova Zenix Hybrid Putih dan Gelap di Atas Platform Melingkar — Luxury MPV Premium, Kabin Luas 7-Seater, Performa dan Efisiensi Tinggi"
                             fetchpriority="high"
                             decoding="async"
                             onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='/images/cars/innova-zenix.jpg';}else{this.onerror=null;this.src='/images/fallback-car.svg';}"
                             class="w-full h-full object-contain scale-[1.10] lg:scale-[1.15] brightness-[1.03] contrast-[1.03] mix-blend-multiply select-none"
                             style="-webkit-mask-image: radial-gradient(50% 50% at 50% 52%, #000 58%, rgba(0, 0, 0, 0.85) 75%, transparent 100%); mask-image: radial-gradient(50% 50% at 50% 52%, #000 58%, rgba(0, 0, 0, 0.85) 75%, transparent 100%);">
                        <ul class="sr-only">
                            <li>Toyota Innova Zenix (Hybrid)</li>
                            <li>Luxury MPV Premium</li>
                            <li>Kabin Luas 7-Seater</li>
                            <li>Performa &amp; Efisiensi Tinggi</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bar Pencarian Armada Interaktif -->
            <form id="fleet-search-form"
                  class="mt-10 lg:mt-12 bg-[#1E293B] rounded-2xl border border-slate-700/80 shadow-lg shadow-slate-900/5 p-2.5 sm:p-3 flex flex-col lg:flex-row lg:items-center gap-2.5"
                  role="search"
                  aria-label="Pencarian dan Filter Armada">
                <!-- 1. Input Pencarian Mobil -->
                <div class="relative flex-1 min-w-[200px]">
                    <svg class="w-4 h-4 text-amber-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="search"
                           id="fleet-search-input"
                           placeholder="Cari mobil (Avanza, XL7, Calya)..."
                           aria-label="Cari mobil"
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-700/90 bg-[#1E293B] text-xs sm:text-[13px] text-[#F1F5F9] placeholder-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                </div>

                <!-- 2. Dropdown Paket -->
                <div class="relative lg:w-[235px] shrink-0">
                    <svg class="w-4 h-4 text-amber-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <select id="fleet-package-select"
                            aria-label="Pilih paket sewa"
                            class="appearance-none w-full pl-10 pr-8 py-2.5 rounded-xl border border-amber-700/90 bg-amber-950/55 text-xs sm:text-[13px] font-bold text-amber-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none cursor-pointer transition">
                        <option value="self_drive">Paket: Lepas Kunci / 24 Jam</option>
                        <option value="driver_bbm">Paket: + Driver &amp; BBM</option>
                        <option value="weekly">Paket: Mingguan (7 Hari)</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-amber-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                <!-- 3. Dropdown Kategori Armada -->
                <div class="relative lg:w-[175px] shrink-0">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <select id="fleet-segment-select"
                            aria-label="Pilih kategori armada"
                            class="appearance-none w-full pl-10 pr-8 py-2.5 rounded-xl border border-slate-700/90 bg-[#1E293B] text-xs sm:text-[13px] font-semibold text-slate-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none cursor-pointer transition">
                        <option value="Semua">Semua Armada</option>
                        @foreach($segments as $seg)
                            @if($seg !== 'Semua')
                                <option value="{{ $seg }}">{{ $seg }}</option>
                            @endif
                        @endforeach
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                <!-- 4. Dropdown Transmisi -->
                <div class="relative lg:w-[192px] shrink-0">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l3-3m-9.364 5.364a9 9 0 1112.728 0M12 5v2"/>
                    </svg>
                    <select id="fleet-transmission-select"
                            aria-label="Pilih transmisi"
                            class="appearance-none w-full pl-10 pr-8 py-2.5 rounded-xl border border-slate-700/90 bg-[#1E293B] text-xs sm:text-[13px] font-semibold text-slate-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none cursor-pointer transition">
                        <option value="all">Semua Transmisi</option>
                        <option value="auto">Matic / CVT / AT</option>
                        <option value="manual">Manual (M/T)</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                <!-- 5. Tombol Cari Armada & 6. Tombol Reset -->
                <div class="flex items-center gap-2 shrink-0">
                    <button type="submit"
                            class="flex-1 lg:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#F59E0B] to-[#0EA5E9] hover:from-amber-600 hover:to-amber-600 text-white text-xs sm:text-[13px] font-bold shadow-md shadow-amber-600/20 transition cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Cari Armada</span>
                    </button>

                    <button type="button"
                            id="fleet-reset-btn"
                            title="Reset filter pencarian"
                            aria-label="Reset filter pencarian"
                            class="w-10 h-10 rounded-xl border border-slate-700/90 bg-[#1E293B] hover:bg-[#1E293B] hover:border-amber-300 text-slate-400 hover:text-amber-400 flex items-center justify-center shrink-0 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- 2. SECTION PILIHAN UNIT MOBIL POPULER & TARIF SEWA -->
    <section id="studi-kasus-populer" class="bg-[#1E293B] border-b border-slate-700/60 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <!-- Baris Header & Toggle Paket -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-6">
                <div class="max-w-2xl">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-400">PILIHAN ARMADA &amp; TARIF SEWA</span>
                    <h2 class="text-2xl sm:text-[1.85rem] font-extrabold text-white tracking-tight mt-1">Pilihan Unit Mobil Populer</h2>
                    <p class="text-xs sm:text-sm text-slate-400 mt-2 leading-relaxed">
                        Analisis mendalam sejarah, spesifikasi, transmisi, dan hasil uji performa unit mobil pilihan &mdash; lengkap dengan paket harga sewa harian maupun mingguan.
                    </p>
                </div>

                <div class="flex flex-col items-start lg:items-end gap-3 shrink-0">
                    <a href="#layanan-transparansi" class="inline-flex items-center gap-1 text-xs font-semibold text-amber-400 hover:text-amber-400 transition">
                        <span>Lihat Semua Paket Layanan</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <!-- Toggle Paket Sewa (Tanpa Kotak Border Keras) -->
                    <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-xl bg-slate-700/80" id="package-toggle-bar">
                        <button type="button" data-package="self_drive"
                                class="pkg-toggle-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-amber-500 text-white shadow-xs transition cursor-pointer whitespace-nowrap">
                            Lepas Kunci
                        </button>
                        <button type="button" data-package="driver_bbm"
                                class="pkg-toggle-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-300 hover:text-amber-400 transition cursor-pointer whitespace-nowrap">
                            + Driver &amp; BBM
                        </button>
                        <button type="button" data-package="weekly"
                                class="pkg-toggle-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-300 hover:text-amber-400 transition cursor-pointer whitespace-nowrap">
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
                                class="segment-btn px-4 py-1.5 rounded-full text-xs font-semibold border transition cursor-pointer whitespace-nowrap {{ $activeSegment === $seg ? 'bg-amber-500 text-white border-amber-600 shadow-xs' : 'bg-[#1E293B] text-slate-300 border-slate-700/90 hover:border-amber-300 hover:text-amber-400' }}">
                            {{ $seg === 'Semua' ? 'SEMUA' : $seg }}
                        </button>
                    @endforeach
                </div>

                <div class="inline-flex items-center gap-1.5 text-xs text-slate-400 leading-snug">
                    <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span id="active-rate-info">Menampilkan tarif <strong class="text-[#F1F5F9]">Lepas Kunci / 24 Jam</strong> area Malang Raya.</span>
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
                             class="case-study-card bg-[#1E293B] rounded-2xl border border-slate-700/75 overflow-hidden shadow-xs hover:shadow-md hover:-translate-y-0.5 hover:border-amber-700/80 transition-all duration-200 flex flex-col">
                        <!-- Area Foto Bersih Berlatar Putih + Badge 24 Jam / BBM & Rekomendasi -->
                        <div class="bg-[#1E293B] px-4 pt-4 pb-2">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="px-2.5 py-1 rounded-full bg-amber-950/80 text-[10.5px] font-bold text-amber-400">
                                    24 Jam / BBM
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#1E293B] text-[10.5px] font-semibold text-slate-300 select-none">
                                    <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                    <span>Rekomendasi</span>
                                </span>
                            </div>

                            <a href="{{ route('case-studies.show', $cs->slug) }}" class="flex items-center justify-center w-full h-44 sm:h-48 rounded-xl bg-[#1E293B] overflow-hidden">
                                <img src="{{ $cs->image_url }}"
                                     alt="{{ $cs->name }}"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                                     class="w-full h-full object-contain hover:scale-103 transition duration-500">
                            </a>
                        </div>

                        <div class="px-5 pb-5 pt-2 flex-1 flex flex-col">
                            <!-- Nama Model & Pabrikan -->
                            <h3 class="text-base sm:text-lg font-extrabold text-white tracking-tight leading-snug">
                                <a href="{{ route('case-studies.show', $cs->slug) }}" class="hover:text-amber-400 transition">
                                    {{ $cs->name }}
                                </a>
                            </h3>

                            <p class="text-[11px] text-slate-400 mt-1 mb-2.5">
                                Pabrikan: <span class="font-semibold text-slate-200">{{ $cs->brand ?: $cs->founder }}</span> &bull; Tahun: <span class="font-semibold text-slate-200">{{ $cs->founded_year }}</span>
                            </p>

                            <p class="text-xs text-slate-300 leading-relaxed line-clamp-2 flex-1">
                                {{ $cs->summary }}
                            </p>

                            <!-- Harga Sewa + Kapasitas (Bersih Tanpa Kotak Bersarang) -->
                            <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="card-price-label block text-[10px] font-semibold text-slate-400">Lepas Kunci / 24 Jam</span>
                                    <div class="flex items-baseline gap-1 mt-0.5">
                                        <span class="card-price-value text-base font-extrabold text-amber-400">
                                            Rp {{ number_format($rp['price_self_drive'], 0, ',', '.') }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">/hari</span>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-amber-950/80 text-amber-400 text-[10px] font-bold shrink-0">
                                    {{ $cs->capacity }}
                                </span>
                            </div>

                            <!-- 1 Tombol Aksi: Detail Unit -->
                            <div class="mt-3.5">
                                <a href="{{ route('case-studies.show', $cs->slug) }}"
                                   class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-xs font-bold text-white shadow-xs transition">
                                    <span>Detail Unit</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-[#1E293B] rounded-2xl border border-dashed border-slate-600/90 py-12 px-6 text-center shadow-xs">
                        <div class="w-11 h-11 mx-auto rounded-full bg-slate-700 text-slate-400 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <p class="text-sm font-bold text-[#F1F5F9]">Belum Ada Studi Kasus Mobil</p>
                        <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Data studi kasus mobil yang dipublikasikan akan tampil secara otomatis di bagian ini.</p>
                    </div>
                @endforelse
            </div>

            <div id="empty-segment-msg" class="hidden bg-[#1E293B] rounded-2xl border border-dashed border-slate-600/90 py-12 px-6 text-center shadow-xs mt-4">
                <div class="w-11 h-11 mx-auto rounded-full bg-amber-950 text-amber-400 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <p class="text-sm font-bold text-[#F1F5F9]">Belum Ada Studi Kasus untuk Segmen Ini</p>
                <p class="text-xs text-slate-400 mt-1">Silakan pilih kategori segmen lain untuk melihat model mobil yang tersedia.</p>
            </div>
        </div>
    </section>

    <!-- 2.5 SECTION LAYANAN & STANDAR TRANSPARANSI (TEPAT DI ATAS BERITA) -->
    <section id="layanan-transparansi" class="bg-[#1E293B] border-b border-slate-700/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10" data-gsap="reveal-section">
                <span class="inline-block px-3 py-1 rounded-full bg-amber-950 border border-amber-800 text-[10px] font-bold uppercase tracking-widest text-amber-400">
                    LAYANAN &amp; STANDAR TRANSPARANSI
                </span>
                <h2 class="text-2xl sm:text-[1.85rem] font-extrabold text-white tracking-tight mt-2.5">
                    Standar Baru Sewa Mobil Berbasis Data
                </h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-2 leading-relaxed">
                    Kami menggabungkan keterbukaan data studi kasus kendaraan dengan kemudahan layanan rental profesional di Malang Raya.
                </p>
            </div>

            <!-- 3 Kartu Keunggulan Utama -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6" data-gsap-stagger>
                <div class="rounded-2xl bg-[#1E293B]/70 border border-slate-700/80 p-6 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <h3 class="text-base font-extrabold text-white">Audit Teknis &amp; Servis Berkala</h3>
                    <p class="text-xs sm:text-[13px] text-slate-300 leading-relaxed">
                        Setiap unit memiliki catatan studi kasus aktual &mdash; mulai dari konsumsi BBM riil, kondisi suspensi, hingga kalibrasi pengereman sebelum diserahkan kepada penyewa.
                    </p>
                </div>

                <!-- Highlight Biru -->
                <div class="rounded-2xl bg-amber-500 text-white p-6 space-y-3 shadow-md shadow-amber-600/20">
                    <div class="w-10 h-10 rounded-xl bg-[#1E293B]/15 border border-white/25 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-base font-extrabold text-white">Lepas Kunci &amp; Driver Lokal Malang</h3>
                    <p class="text-xs sm:text-[13px] text-amber-100 leading-relaxed">
                        Bebas memilih paket Lepas Kunci 24 Jam untuk fleksibilitas penuh, atau paket All-In Driver Lokal yang menguasai rute wisata Batu, Bromo, dan pantai selatan.
                    </p>
                </div>

                <div class="rounded-2xl bg-[#1E293B]/70 border border-slate-700/80 p-6 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-base font-extrabold text-white">Tarif Transparan &amp; Antar-Jemput</h3>
                    <p class="text-xs sm:text-[13px] text-slate-300 leading-relaxed">
                        Tanpa biaya tersembunyi. Gratis pengantaran unit ke Stasiun Malang Kota Baru maupun hotel dalam kota, serta dukungan layanan Bandara Abdulrachman Saleh.
                    </p>
                </div>
            </div>

            <!-- 3 Kartu Paket Layanan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-gsap-stagger>
                <!-- Paket 01 -->
                <div class="rounded-2xl bg-[#1E293B] border border-slate-700/90 p-6 shadow-xs flex flex-col">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-md bg-amber-950 text-amber-400 text-[10px] font-bold">Paket 01</span>
                        <span class="text-[11px] font-medium text-slate-400">24 Jam Penuh</span>
                    </div>
                    <h3 class="text-base font-extrabold text-white">Sewa Lepas Kunci</h3>
                    <p class="text-xs text-slate-400 mt-1 mb-4">Ideal untuk penyewa yang ingin berkendara mandiri.</p>
                    <ul class="space-y-2 text-xs text-slate-300 flex-1 mb-5">
                        <li class="flex items-center gap-2"><span class="text-amber-400 font-bold">&#10003;</span> Wajib memiliki e-KTP &amp; SIM A aktif</li>
                        <li class="flex items-center gap-2"><span class="text-amber-400 font-bold">&#10003;</span> Area penggunaan Malang Raya &amp; Batu</li>
                        <li class="flex items-center gap-2"><span class="text-amber-400 font-bold">&#10003;</span> Gratis antar-jemput Stasiun Kota Baru</li>
                    </ul>
                    <button type="button" data-select-package="self_drive"
                            class="btn-jump-package w-full py-2.5 px-4 rounded-xl border border-slate-700 bg-[#1E293B] hover:bg-amber-950 hover:border-amber-300 text-xs font-bold text-amber-400 transition cursor-pointer">
                        Tampilkan Tarif Lepas Kunci
                    </button>
                </div>

                <!-- Paket 02 (Populer) -->
                <div class="rounded-2xl bg-[#1E293B] border-2 border-amber-600 p-6 shadow-sm flex flex-col">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-md bg-amber-500 text-white text-[10px] font-bold">Paket 02 &bull; Populer</span>
                        <span class="text-[11px] font-semibold text-amber-400">12 Jam / Hari</span>
                    </div>
                    <h3 class="text-base font-extrabold text-white">Dengan Driver + BBM</h3>
                    <p class="text-xs text-slate-400 mt-1 mb-4">Terima beres tanpa repot menyetir atau isi bensin.</p>
                    <ul class="space-y-2 text-xs text-slate-300 flex-1 mb-5">
                        <li class="flex items-center gap-2"><span class="text-amber-400 font-bold">&#10003;</span> Termasuk Unit + Jasa Driver + BBM</li>
                        <li class="flex items-center gap-2"><span class="text-amber-400 font-bold">&#10003;</span> Tanpa syarat deposit / jaminan dokumen</li>
                        <li class="flex items-center gap-2"><span class="text-amber-400 font-bold">&#10003;</span> Rekomendasi kuliner &amp; wisata Batu-Malang</li>
                    </ul>
                    <button type="button" data-select-package="driver_bbm"
                            class="btn-jump-package w-full py-2.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-xs font-bold text-white shadow-xs transition cursor-pointer">
                        Tampilkan Tarif Driver + BBM
                    </button>
                </div>

                <!-- Paket 03 -->
                <div class="rounded-2xl bg-[#1E293B] border border-slate-700/90 p-6 shadow-xs flex flex-col">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-md bg-amber-950 text-amber-400 text-[10px] font-bold">Paket 03</span>
                        <span class="text-[11px] font-bold text-emerald-100">Hemat hingga 15%</span>
                    </div>
                    <h3 class="text-base font-extrabold text-white">Paket Mingguan / Dinas</h3>
                    <p class="text-xs text-slate-400 mt-1 mb-4">Solusi hemat untuk kunjungan kerja &amp; liburan panjang.</p>
                    <ul class="space-y-2 text-xs text-slate-300 flex-1 mb-5">
                        <li class="flex items-center gap-2"><span class="text-amber-400 font-bold">&#10003;</span> Durasi sewa 7 hari penuh lebih ekonomis</li>
                        <li class="flex items-center gap-2"><span class="text-amber-400 font-bold">&#10003;</span> Prioritas unit tahun terbaru &amp; hybrid</li>
                        <li class="flex items-center gap-2"><span class="text-amber-400 font-bold">&#10003;</span> Tersedia kwitansi / invoice resmi kantor</li>
                    </ul>
                    <button type="button" data-select-package="weekly"
                            class="btn-jump-package w-full py-2.5 px-4 rounded-xl border border-slate-700 bg-[#1E293B] hover:bg-amber-950 hover:border-amber-300 text-xs font-bold text-amber-400 transition cursor-pointer">
                        Tampilkan Tarif Mingguan
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- 2.6 SECTION CARA PESAN DALAM 3 LANGKAH SIMPEL -->
    <section id="cara-pesan" class="bg-[#1E293B]/70 border-b border-slate-700/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-11" data-gsap="reveal-section">
                <span class="inline-block px-3.5 py-1 rounded-full bg-amber-950 border border-amber-800 text-[10px] font-bold uppercase tracking-widest text-amber-400">
                    PROSES MUDAH &amp; CEPAT
                </span>
                <h2 class="text-2xl sm:text-[1.9rem] font-extrabold text-white tracking-tight mt-2.5">
                    Cara Pesan dalam <span class="text-amber-400">3 Langkah Simpel</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-2 leading-relaxed">
                    Tidak perlu proses rumit. Pilih unit berbasis data studi kasus dan unit langsung kami siapkan di lokasi Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto" data-gsap-stagger>
                <!-- Langkah 01 -->
                <div class="relative bg-[#1E293B] rounded-2xl border border-slate-700/80 p-6 shadow-xs hover:border-amber-700/90 hover:shadow-sm transition overflow-hidden">
                    <span class="pointer-events-none select-none absolute top-4 right-5 text-4xl font-black text-slate-100 leading-none tracking-tight">01</span>
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-xs mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-white mb-2">Pilih Unit &amp; Cek Studi Kasus</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Telusuri 6 armada unggulan, bandingkan konsumsi BBM, skor tanjakan, serta baca catatan uji rute Malang-Batu sesuai kebutuhan perjalanan.
                    </p>
                </div>

                <!-- Langkah 02 -->
                <div class="relative bg-[#1E293B] rounded-2xl border border-slate-700/80 p-6 shadow-xs hover:border-amber-700/90 hover:shadow-sm transition overflow-hidden">
                    <span class="pointer-events-none select-none absolute top-4 right-5 text-4xl font-black text-slate-100 leading-none tracking-tight">02</span>
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-xs mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-white mb-2">Hitung Estimasi &amp; Atur Jadwal</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Gunakan kalkulator sewa interaktif untuk memilih paket (Lepas Kunci, Driver + BBM, atau Mingguan), durasi hari, dan titik serah terima.
                    </p>
                </div>

                <!-- Langkah 03 -->
                <div class="relative bg-[#1E293B] rounded-2xl border border-slate-700/80 p-6 shadow-xs hover:border-amber-700/90 hover:shadow-sm transition overflow-hidden">
                    <span class="pointer-events-none select-none absolute top-4 right-5 text-4xl font-black text-slate-100 leading-none tracking-tight">03</span>
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-xs mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-white mb-2">Konfirmasi WhatsApp &amp; Unit Diantar</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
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
                'image_url' => $mpvCs?->image_url ?? '/images/cars/innova-zenix.jpg',
                'price_day' => 350000,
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
                'image_url' => $suvCs?->image_url ?? '/images/cars/pajero-sport.jpg',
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
                'image_url' => $mpvCs?->image_url ?? '/images/cars/innova-zenix.jpg',
                'price_day' => 350000,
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
                'image_url' => $cityCs?->image_url ?? '/images/cars/honda-brio.jpg',
                'price_day' => $cityCs ? $cityCs->rental_profile['price_self_drive'] : 275000,
                'detail_url' => $cityCs ? route('case-studies.show', $cityCs->slug) : route('case-studies.index'),
            ],
        ];
        $activeTrip = $tripRoutes[0];
    @endphp
    <section id="trip-planner" class="relative overflow-hidden bg-[#1E293B] border-b border-slate-700/80 py-16 lg:py-20">
        <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8" data-gsap="reveal-section">
                <div class="relative z-20 max-w-lg">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-950 border border-amber-800 text-[10px] font-bold uppercase tracking-widest text-amber-400">
                        <svg class="w-3 h-3 text-amber-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        INTERACTIVE TRIP PLANNER
                    </span>
                    <h2 class="text-2xl sm:text-[1.95rem] font-extrabold text-white tracking-tight mt-2.5 leading-tight">
                        Rekomendasi Rute &amp; <span class="text-amber-400">Estimasi Wisata Malang</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-400 mt-2.5 leading-relaxed">
                        Pilih destinasi wisata populer Anda untuk melihat rekomendasi armada terbaik, estimasi jarak PP, konsumsi BBM, dan biaya sewa 1 hari.
                    </p>
                </div>

                <!-- Tombol Pill Rute Interaktif (z-20, Backdrop Bersih Anti-Tumpuk Peta) -->
                <div class="relative z-20 inline-flex flex-wrap items-center gap-2 p-2 rounded-2xl bg-[#090E1A]/95 backdrop-blur-sm border border-slate-700/80 shadow-sm max-w-[560px] lg:mr-14 xl:mr-20"
                     style="background-color: rgba(255, 255, 255, 0.96);"
                     id="trip-route-tabs">
                    @foreach($tripRoutes as $idx => $routeItem)
                        <button type="button"
                                data-trip-key="{{ $routeItem['key'] }}"
                                class="trip-route-btn inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap {{ $idx === 0 ? 'bg-amber-500 text-white shadow-xs' : 'text-slate-300 hover:text-amber-400 hover:bg-[#1E293B]/90' }}">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $routeItem['tab'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Kartu Detail Rute (z-20 di atas peta latar) -->
            <div class="relative z-20 bg-[#1E293B] rounded-3xl border border-slate-700/80 shadow-lg shadow-slate-900/5 overflow-hidden grid grid-cols-1 lg:grid-cols-12"
                 id="trip-planner-card"
                 data-routes='@json($tripRoutes)'>
                <!-- Kolom Kiri: Foto Asli Unit Armada Full-Bleed + Badge Medan Kontras Tegas + Nama Unit -->
                <div class="lg:col-span-5 bg-[#1E293B] flex flex-col border-b lg:border-b-0 lg:border-r border-slate-100">
                    <div class="relative w-full h-64 sm:h-72 lg:flex-1 lg:min-h-[280px] bg-slate-700 overflow-hidden">
                        <span class="absolute top-4 left-4 z-10 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900/85 backdrop-blur-sm border border-slate-700/60 shadow-sm text-[10.5px] font-bold text-white uppercase tracking-wide">
                            <svg class="w-3.5 h-3.5 text-amber-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-8 4 5 3-4 5 7H3z"/></svg>
                            <span id="trip-terrain-badge">{{ $activeTrip['terrain_badge'] }}</span>
                        </span>

                        <img id="trip-unit-image"
                             src="{{ $activeTrip['image_url'] }}"
                             alt="{{ $activeTrip['unit_name'] }}"
                             loading="lazy"
                             decoding="async"
                             onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                             class="w-full h-full object-cover object-center transition duration-300">
                    </div>

                    <div class="px-6 py-5 bg-[#1E293B] border-t border-slate-100">
                        <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-400">REKOMENDASI ARMADA TERBAIK</span>
                        <p id="trip-unit-name" class="text-lg sm:text-xl font-extrabold text-white tracking-tight mt-0.5">
                            {{ $activeTrip['unit_name'] }}
                        </p>
                    </div>
                </div>

                <!-- Kolom Kanan: Detail Rute, Destinasi, 3 Kotak Estimasi & Tombol Aksi -->
                <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-950 border border-amber-800 text-[10.5px] font-bold uppercase tracking-wider text-amber-400 mb-3">
                            <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span id="trip-route-badge">{{ $activeTrip['route_badge'] }}</span>
                        </span>
                        <h3 id="trip-route-title" class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                            {{ $activeTrip['title'] }}
                        </h3>
                        <p id="trip-route-desc" class="text-xs sm:text-sm text-slate-300 leading-relaxed mt-2">
                            {{ $activeTrip['description'] }}
                        </p>

                        <!-- Pill Destinasi -->
                        <div id="trip-route-spots" class="flex flex-wrap items-center gap-2 mt-4">
                            @foreach($activeTrip['spots'] as $spot)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-950/75 border border-amber-800 text-[11px] font-semibold text-amber-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    {{ $spot }}
                                </span>
                            @endforeach
                        </div>

                        <!-- 3 Kotak Estimasi dengan Ikon -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 my-6">
                            <div class="rounded-xl bg-[#1E293B]/70 border border-slate-700/80 p-3.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">ESTIMASI JARAK PP</span>
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                </div>
                                <span id="trip-est-distance" class="block text-sm sm:text-base font-extrabold text-white mt-1.5">{{ $activeTrip['distance'] }}</span>
                            </div>
                            <div class="rounded-xl bg-[#1E293B]/70 border border-slate-700/80 p-3.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">ESTIMASI BBM</span>
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <span id="trip-est-fuel" class="block text-sm sm:text-base font-extrabold text-white mt-1.5">{{ $activeTrip['fuel'] }}</span>
                            </div>
                            <div class="rounded-xl bg-amber-950/55 border border-amber-800 p-3.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400/80">ESTIMASI SEWA 1 HARI</span>
                                    <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                </div>
                                <span id="trip-est-price" class="block text-sm sm:text-base font-extrabold text-amber-400 mt-1.5">Rp {{ number_format($activeTrip['price_day'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="{{ $activeTrip['detail_url'] }}" id="trip-btn-study"
                           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs sm:text-sm font-bold shadow-sm shadow-amber-600/20 transition cursor-pointer">
                            <span>Lihat Detail Unit</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. SECTION BERITA OTOMOTIF & WISATA MALANG (LAYOUT ASIMETRIS 2 KOLOM) -->
    <section class="bg-[#1E293B]/90 border-b border-slate-700/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-9">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-950 border border-amber-800 text-[10px] font-bold uppercase tracking-widest text-amber-400">
                        WARTA TERKINI &amp; INFO RUTE
                    </span>
                    <h2 class="text-2xl sm:text-[1.85rem] font-extrabold text-white tracking-tight mt-2">
                        Berita Otomotif &amp; <span class="text-amber-400">Wisata Malang</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1.5 max-w-2xl">
                        Informasi terkini mengenai industri otomotif, kondisi rute wisata Malang Raya, rilis model baru, dan perkembangan teknologi kendaraan.
                    </p>
                </div>

                <div class="flex items-center gap-3 self-start md:self-end shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#1E293B] border border-slate-700/90 shadow-2xs text-[11px] font-semibold text-slate-300">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Diperbarui {{ now()->translatedFormat('F Y') }}
                    </span>
                    <a href="{{ route('news.index') }}" class="text-xs font-semibold text-amber-400 hover:text-amber-400 transition">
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
                    <article class="{{ $sideNews->isNotEmpty() ? 'lg:col-span-6' : 'lg:col-span-12' }} group bg-[#1E293B] rounded-2xl border border-slate-700/80 shadow-xs hover:shadow-md hover:border-amber-700/90 transition-all duration-200 overflow-hidden flex flex-col">
                        <a href="{{ route('news.show', $featuredNews->slug) }}"
                           class="relative block h-56 sm:h-64 bg-gradient-to-br from-amber-500 via-amber-600 to-amber-600 overflow-hidden">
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
                                <span class="px-3 py-1 rounded-full bg-amber-500/95 text-[10px] font-bold uppercase tracking-wider text-white shadow-xs">
                                    {{ $featuredNews->category?->name ?? 'Berita Utama' }}
                                </span>
                                <time datetime="{{ optional($featuredNews->published_at ?? $featuredNews->created_at)->toDateString() }}"
                                      class="px-2.5 py-1 rounded-full bg-[#1E293B]/90 backdrop-blur-xs text-[11px] font-semibold text-slate-200 shadow-xs">
                                    {{ optional($featuredNews->published_at ?? $featuredNews->created_at)->translatedFormat('d F Y') }}
                                </time>
                            </div>
                        </a>

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg sm:text-[1.35rem] font-extrabold text-white leading-snug tracking-tight mb-2.5">
                                    <a href="{{ route('news.show', $featuredNews->slug) }}" class="hover:text-amber-400 transition">
                                        {{ $featuredNews->title }}
                                    </a>
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed line-clamp-3">
                                    {{ $featuredNews->excerpt }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
<<<<<<< HEAD
                                <div class="text-xs text-slate-400">
                                    <span class="font-bold text-[#F1F5F9]">{{ $featuredNews->author_name ?: 'Tim Redaksi Rental Mobil Malang' }}</span>
=======
                                <div class="text-xs text-slate-500">
                                    <span class="font-bold text-slate-800">{{ $featuredNews->author_name ?: 'Tim Redaksi Rental Forklift Malang' }}</span>
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
                                    <span class="mx-1.5 text-slate-300">&bull;</span>
                                    <span>{{ $featuredNews->read_time ?: 4 }} menit baca</span>
                                </div>
                                <a href="{{ route('news.show', $featuredNews->slug) }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-xs transition">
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
                                <article class="group flex-1 bg-[#1E293B] rounded-2xl border border-slate-700/80 shadow-xs hover:border-amber-700/90 hover:shadow-sm transition-all duration-200 p-4 sm:p-5 flex items-start gap-4">
                                    <!-- Thumbnail Gambar Asli Berita (Fallback Gradien Biru Bersih) -->
                                    <a href="{{ route('news.show', $newsItem->slug) }}"
                                       class="w-24 h-24 sm:w-28 sm:h-24 shrink-0 rounded-xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-500 border border-slate-700/70 flex items-center justify-center">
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
                                                <span class="px-2 py-0.5 rounded-md bg-amber-950 text-amber-400 text-[10px] font-bold uppercase tracking-wide">
                                                    {{ $newsItem->category?->name ?? 'Berita Otomotif' }}
                                                </span>
                                                <time datetime="{{ optional($newsItem->published_at ?? $newsItem->created_at)->toDateString() }}"
                                                      class="text-[11px] text-slate-400 font-medium">
                                                    {{ optional($newsItem->published_at ?? $newsItem->created_at)->translatedFormat('d M Y') }}
                                                </time>
                                            </div>

                                            <h3 class="text-sm sm:text-[15px] font-extrabold text-white leading-snug">
                                                <a href="{{ route('news.show', $newsItem->slug) }}" class="group-hover:text-amber-400 transition line-clamp-2">
                                                    {{ $newsItem->title }}
                                                </a>
                                            </h3>

                                            <p class="text-xs text-slate-300 leading-relaxed line-clamp-2 mt-1">
                                                {{ $newsItem->excerpt }}
                                            </p>
                                        </div>

                                        <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px]">
                                            <span class="text-slate-400 font-medium">{{ $newsItem->read_time ?: 4 }} menit baca</span>
                                            <a href="{{ route('news.show', $newsItem->slug) }}"
                                               class="inline-flex items-center gap-1 font-bold text-amber-400 hover:text-amber-400 transition">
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
                <div class="bg-[#1E293B] rounded-2xl border border-dashed border-slate-600/90 py-12 px-6 text-center shadow-xs">
                    <div class="w-11 h-11 mx-auto rounded-full bg-slate-700 text-slate-400 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-[#F1F5F9]">Belum Ada Berita Terbaru</p>
                    <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Berita otomotif dan info rute Malang terbaru akan segera ditampilkan di sini setelah dipublikasikan.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- 4. SECTION ARTIKEL & PANDUAN PERJALANAN -->
    <section class="bg-[#1E293B] border-b border-slate-700/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-950 border border-amber-800 text-[10px] font-bold uppercase tracking-widest text-amber-400">
                        EDUKASI &amp; JURNAL BERKENDARA
                    </span>
                    <h2 class="text-2xl sm:text-[1.85rem] font-extrabold text-white tracking-tight mt-2">
                        Artikel &amp; <span class="text-amber-400">Panduan Perjalanan</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1.5 max-w-2xl">
                        Panduan berkendara, perawatan mobil, persiapan rute pegunungan, dan rekomendasi armada terbaik untuk Anda.
                    </p>
                </div>

                <a href="#studi-kasus-populer" class="text-xs font-semibold text-amber-400 hover:text-amber-400 shrink-0 transition">
                    Cek Ketersediaan Armada &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-gsap-stagger>
                @forelse($latestArticles as $article)
                    @php
                        $guideNumber = str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT);
                    @endphp
                    <article class="group bg-[#1E293B] rounded-2xl border border-slate-700/80 shadow-xs overflow-hidden hover:border-amber-700/90 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col">
                        <!-- Area Banner Gambar Asli Artikel + Badge Topik, Waktu Baca & Nomor Samar ("01", "02", "03") -->
                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="relative block h-44 bg-gradient-to-br from-amber-500 via-amber-600 to-amber-600 border-b border-slate-100 overflow-hidden">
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
                                <span class="px-2.5 py-1 rounded-full bg-[#090E1A]/95 text-[10px] font-bold text-amber-400 shadow-xs truncate max-w-[65%]">
                                    {{ $article->category?->name ?? 'Panduan Otomotif' }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-slate-900/65 backdrop-blur-xs text-[10px] font-semibold text-white shrink-0">
                                    {{ $article->read_time ?: 5 }} mnt baca
                                </span>
                            </div>
                        </a>

                        <!-- Ikon Kecil di Bawah Banner -->
                        <div class="-mt-5 ml-5 relative z-10 w-10 h-10 rounded-xl bg-amber-500 text-white shadow-sm ring-4 ring-white flex items-center justify-center">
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

                            <h3 class="text-sm sm:text-[15px] font-extrabold text-white leading-snug mb-2">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-amber-400 transition line-clamp-2">
                                    {{ $article->title }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-300 leading-relaxed line-clamp-3 flex-1">
                                {{ $article->excerpt }}
                            </p>

                            <div class="mt-5 pt-3.5 border-t border-slate-100">
                                <a href="{{ route('articles.show', $article->slug) }}"
                                   class="block w-full text-center py-2.5 px-4 rounded-xl border border-slate-700/90 bg-[#1E293B] hover:bg-amber-500 hover:border-amber-600 hover:text-white text-xs font-bold text-slate-200 transition">
                                    Baca Panduan Lengkap
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-[#1E293B]/70 rounded-2xl border border-dashed border-slate-600/90 py-12 px-6 text-center">
                        <div class="w-11 h-11 mx-auto rounded-full bg-[#1E293B] border border-slate-700 text-slate-400 flex items-center justify-center mb-3 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <p class="text-sm font-bold text-[#F1F5F9]">Belum Ada Artikel &amp; Panduan</p>
                        <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Artikel panduan berkendara dan tips perawatan mobil akan tampil di sini setelah diterbitkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4.5 SECTION FAQ SEPUTAR SEWA MOBIL MALANG -->
    @php
        $faqItems = [
            [
                'q' => 'Apa saja syarat sewa mobil lepas kunci di Rental Forklift Malang?',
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
    <section id="faq-sewa-mobil" class="bg-[#1E293B]/80 border-b border-slate-700/80 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10" data-gsap="reveal-section">
                <span class="inline-block px-3.5 py-1 rounded-full bg-amber-950 border border-amber-800 text-[10px] font-bold uppercase tracking-widest text-amber-400">
                    PERTANYAAN UMUM
                </span>
                <h2 class="text-2xl sm:text-[1.95rem] font-extrabold text-white tracking-tight mt-2.5">
                    FAQ Seputar <span class="text-amber-400">Sewa Mobil Malang</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-2 leading-relaxed">
                    Jawaban ringkas untuk pertanyaan yang paling sering diajukan sebelum melakukan reservasi.
                </p>
            </div>

            <div class="max-w-3xl mx-auto space-y-3.5" id="faq-accordion">
                @foreach($faqItems as $faq)
                    <div class="faq-item bg-[#1E293B] rounded-2xl border border-slate-700/85 shadow-2xs overflow-hidden transition hover:border-amber-700/80">
                        <button type="button"
                                aria-expanded="true"
                                class="faq-toggle w-full px-6 py-4.5 text-left flex items-center justify-between gap-4 cursor-pointer">
                            <span class="text-xs sm:text-sm font-bold text-white leading-snug">
                                {{ $faq['q'] }}
                            </span>
                            <svg class="faq-chevron w-4 h-4 text-amber-400 shrink-0 rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="faq-answer px-6 pb-5 pt-3 border-t border-slate-100 text-xs sm:text-[13px] text-slate-300 leading-relaxed">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. SECTION HUBUNGI KAMI -->
    <section id="hubungi-kami" class="bg-gradient-to-b from-slate-50/60 via-white to-slate-50/70 py-16 lg:py-24">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start" data-gsap="reveal-section">
                <!-- Kolom Kiri: Info & 3 Kartu Fitur -->
                <div class="lg:col-span-6 lg:pt-2">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-950/85 border border-amber-700/70 text-[11px] font-bold uppercase tracking-wider text-amber-400">
                        <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        KONSULTASI SEWA MOBIL
                    </span>

                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mt-4 leading-tight">
                        Hubungi Kami
                    </h2>

                    <p class="text-sm sm:text-base text-slate-300 mt-3 leading-relaxed max-w-lg">
                        Punya pertanyaan seputar sewa mobil atau layanan rental kami? Kirimkan pesan Anda di bawah ini.
                    </p>

                    <div class="mt-8 space-y-3.5">
                        <!-- Kartu 1: Konsultasi Sewa Mobil -->
                        <div class="flex items-center gap-4 rounded-2xl bg-[#1E293B] border border-slate-700/85 px-5 py-4 shadow-2xs transition hover:border-amber-700/80 hover:shadow-xs">
                            <div class="w-11 h-11 rounded-xl bg-amber-950 text-amber-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 17h.01M16 17h.01M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11m-14 0h14m-14 0a2 2 0 00-2 2v4a1 1 0 001 1h1a1 1 0 001-1v-1h10v1a1 1 0 001 1h1a1 1 0 001-1v-4a2 2 0 00-2-2"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-white">Konsultasi Sewa Mobil</h3>
                                <p class="text-xs sm:text-[13px] text-slate-400 mt-0.5 leading-relaxed">
                                    Pilihan unit kendaraan dan paket sewa sesuai kebutuhan Anda.
                                </p>
                            </div>
                        </div>

                        <!-- Kartu 2: Respon Cepat & Tanggap -->
                        <div class="flex items-center gap-4 rounded-2xl bg-[#1E293B] border border-slate-700/85 px-5 py-4 shadow-2xs transition hover:border-amber-700/80 hover:shadow-xs">
                            <div class="w-11 h-11 rounded-xl bg-amber-950 text-amber-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-white">Respon Cepat &amp; Tanggap</h3>
                                <p class="text-xs sm:text-[13px] text-slate-400 mt-0.5 leading-relaxed">
                                    Tim kami siap melayani dan menjawab pertanyaan Anda dengan cepat.
                                </p>
                            </div>
                        </div>

                        <!-- Kartu 3: WhatsApp Resmi -->
                        <a href="https://wa.me/6283866123474" target="_blank" rel="noopener"
                           class="flex items-center gap-4 rounded-2xl bg-[#1E293B] border border-slate-700/85 px-5 py-4 shadow-2xs transition hover:border-emerald-500 hover:shadow-xs group">
                            <div class="w-11 h-11 rounded-xl bg-emerald-600 text-emerald-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-white group-hover:text-emerald-700 transition">WhatsApp Resmi</h3>
                                <p class="text-xs sm:text-[13px] text-slate-400 mt-0.5 leading-relaxed">
                                    Tanya jawab langsung yang mudah, praktis, dan interaktif.
                                </p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Kartu Formulir Pertanyaan -->
                <div class="lg:col-span-6">
                    <div class="bg-[#1E293B] rounded-3xl border border-slate-700/85 shadow-xl shadow-slate-900/5 p-6 sm:p-8">
                        <div class="mb-6">
                            <h3 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">Formulir Pertanyaan</h3>
                            <p class="text-xs sm:text-sm text-slate-400 mt-1">Isi data berikut agar tim kami dapat menghubungi Anda.</p>
                        </div>

                        @if(session('contact_success'))
                            <div class="mb-5 rounded-xl bg-emerald-600 border border-emerald-500 p-4 text-xs sm:text-sm text-white font-medium flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-emerald-100 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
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

                        <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                            @csrf
                            @if(request('topik'))
                                <input type="hidden" name="subject" value="{{ request('topik') }}">
                            @endif

                            <!-- Field: Nama Lengkap * -->
                            <div>
                                <label for="full_name" class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] font-bold text-[#F1F5F9] mb-2">
                                    <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span>Nama Lengkap</span>
                                    <span class="text-slate-400 font-semibold">*</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </span>
                                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required
                                           placeholder="Contoh: Budi Santoso"
                                           class="w-full rounded-xl border border-slate-700 bg-[#1E293B] pl-10 pr-3.5 py-2.5 text-sm text-white placeholder-slate-400 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 outline-none transition-all duration-150">
                                </div>
                            </div>

                            <!-- Field: Nomor WhatsApp * dengan prefix +62 -->
                            <div>
                                <label for="whatsapp" class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] font-bold text-[#F1F5F9] mb-2">
                                    <svg class="w-4 h-4 text-emerald-100 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span>Nomor WhatsApp</span>
                                    <span class="text-slate-400 font-semibold">*</span>
                                </label>
                                <div class="flex items-stretch rounded-xl border border-slate-700 bg-[#1E293B] overflow-hidden focus-within:border-amber-500 focus-within:ring-4 focus-within:ring-amber-500/10 transition-all duration-150">
                                    <span class="inline-flex items-center gap-1.5 px-3.5 bg-[#1E293B]/80 border-r border-slate-700 text-xs sm:text-sm font-semibold text-slate-200 select-none shrink-0">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        +62
                                    </span>
                                    <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required
                                           placeholder="Contoh: 0812-3456-7890"
                                           class="w-full px-3.5 py-2.5 text-sm text-white placeholder-slate-400 bg-transparent outline-none">
                                </div>
                            </div>

                            <!-- Field: Pesan Anda * -->
                            <div>
                                <label for="message" class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] font-bold text-[#F1F5F9] mb-2">
                                    <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    <span>Pesan Anda</span>
                                    <span class="text-slate-400 font-semibold">*</span>
                                </label>
                                <textarea id="message" name="message" rows="4" required
                                          placeholder="Tuliskan pertanyaan Anda seputar sewa mobil, jenis unit, tarif, atau kebutuhan perjalanan Anda..."
<<<<<<< HEAD
                                          class="w-full rounded-xl border border-slate-700 bg-[#1E293B] px-3.5 py-3 text-sm text-white placeholder-slate-400 leading-relaxed focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 outline-none transition-all duration-150">{{ old('message', request('topik') ? 'Halo tim Rental Mobil Malang, saya ingin berkonsultasi mengenai ' . request('topik') . '.' : '') }}</textarea>
=======
                                          class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-900 placeholder-slate-400 leading-relaxed focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-150">{{ old('message', request('topik') ? 'Halo tim Rental Forklift Malang, saya ingin berkonsultasi mengenai ' . request('topik') . '.' : '') }}</textarea>
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
                            </div>

                            <div class="pt-1">
                                <button type="submit" data-loading-text="Mengirim pesan..."
                                        class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm shadow-md shadow-amber-600/20 transition cursor-pointer">
                                    <span>Kirim Pesan</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </button>
                                <p class="mt-3.5 flex items-center justify-center gap-1.5 text-[11px] sm:text-xs text-slate-400 font-medium text-center">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <span>Data Anda aman &amp; terjaga &bull; Kami akan segera merespons</span>
                                </p>
                            </div>
                        </form>
                    </div>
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
            infoHtml: 'Menampilkan tarif <strong class="text-[#F1F5F9]">Lepas Kunci / 24 Jam</strong> area Malang Raya.',
            waLabel: 'Lepas Kunci Harian (24 Jam)',
            priceKey: 'price_self_drive',
        },
        driver_bbm: {
            cardLabel: '+ Driver & BBM / 12 Jam',
            infoHtml: 'Menampilkan tarif <strong class="text-[#F1F5F9]">Dengan Driver + BBM (12 Jam/Hari)</strong> area Malang Raya.',
            waLabel: 'Dengan Driver + BBM (12 Jam / Hari)',
            priceKey: 'price_driver_bbm',
        },
        weekly: {
            cardLabel: 'Paket Mingguan / Hari (Hemat 15%)',
            infoHtml: 'Menampilkan tarif <strong class="text-[#F1F5F9]">Paket Mingguan / Dinas</strong> (hemat hingga 15% per hari).',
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
            btn.classList.toggle('bg-amber-500', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('shadow-xs', active);
            btn.classList.toggle('text-slate-300', !active);
        });

        if (activeRateInfo) {
            activeRateInfo.innerHTML = meta.infoHtml;
        }

        const fleetPkgSelect = document.getElementById('fleet-package-select');
        if (fleetPkgSelect && fleetPkgSelect.value !== activePackage) {
            fleetPkgSelect.value = activePackage;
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

    // 2. Filter Kategori / Segmen + Pencarian Armada & Transmisi
    const fleetForm = document.getElementById('fleet-search-form');
    const fleetSearchInput = document.getElementById('fleet-search-input');
    const fleetPkgSelect = document.getElementById('fleet-package-select');
    const fleetSegSelect = document.getElementById('fleet-segment-select');
    const fleetTransSelect = document.getElementById('fleet-transmission-select');
    const fleetResetBtn = document.getElementById('fleet-reset-btn');

    let currentSegment = 'Semua';

    function applyFleetFilters() {
        const keyword = (fleetSearchInput?.value || '').trim().toLowerCase();
        const transMode = fleetTransSelect?.value || 'all';
        let visibleCount = 0;

        cards.forEach((card) => {
            const unit = getUnitFromCard(card) || {};
            const cardSeg = card.dataset.segment || unit.segment || '';
            const matchSeg = currentSegment === 'Semua'
                || cardSeg === currentSegment
                || (currentSegment === 'SUV / Hybrid' && (cardSeg === 'EV / Hybrid' || cardSeg === 'SUV / Hybrid'));

            const haystack = `${unit.name || ''} ${unit.brand || ''} ${cardSeg} ${unit.summary || ''} ${unit.transmission || ''}`.toLowerCase();
            const matchKeyword = keyword === '' || haystack.includes(keyword);

            const transText = (unit.transmission || '').toLowerCase();
            let matchTrans = true;
            if (transMode === 'auto') {
                matchTrans = /cvt|at|a\/t|auto|matic|otomatis|e-cvt|ev|single/.test(transText);
            } else if (transMode === 'manual') {
                matchTrans = /manual|m\/t/.test(transText);
            }

            const match = matchSeg && matchKeyword && matchTrans;
            card.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });

        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', visibleCount > 0);
        }

        if (fleetSegSelect && fleetSegSelect.value !== currentSegment) {
            fleetSegSelect.value = currentSegment;
        }

        buttons.forEach((btn) => {
            const isActive = btn.dataset.segment === currentSegment;
            btn.classList.toggle('bg-amber-500', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('border-amber-600', isActive);
            btn.classList.toggle('shadow-xs', isActive);
            btn.classList.toggle('bg-[#1E293B]', !isActive);
            btn.classList.toggle('text-slate-300', !isActive);
            btn.classList.toggle('border-slate-700/90', !isActive);
        });
    }

    function filterSegment(segment) {
        currentSegment = segment || 'Semua';
        applyFleetFilters();
    }

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => filterSegment(btn.dataset.segment));
    });

    fleetPkgSelect?.addEventListener('change', () => setActivePackage(fleetPkgSelect.value));
    fleetSegSelect?.addEventListener('change', () => filterSegment(fleetSegSelect.value));
    fleetTransSelect?.addEventListener('change', applyFleetFilters);
    fleetSearchInput?.addEventListener('input', applyFleetFilters);

    fleetForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (fleetPkgSelect) setActivePackage(fleetPkgSelect.value);
        if (fleetSegSelect) currentSegment = fleetSegSelect.value;
        applyFleetFilters();

        const target = document.getElementById('studi-kasus-populer');
        if (target) {
            if (window.__lenis && typeof window.__lenis.scrollTo === 'function') {
                window.__lenis.scrollTo(target, { offset: -76 });
            } else {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        }
    });

    fleetResetBtn?.addEventListener('click', () => {
        if (fleetSearchInput) fleetSearchInput.value = '';
        if (fleetTransSelect) fleetTransSelect.value = 'all';
        setActivePackage('self_drive');
        filterSegment('Semua');
    });

    const initialSegment = @json($activeSegment);
    if (initialSegment && initialSegment !== 'Semua') {
        filterSegment(initialSegment);
    }

    // 3. Fitur Bandingkan Unit (Checkbox di Kanan Atas Kartu)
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
                    <tr class="border-b border-slate-700">
                        <th class="py-2.5 pr-4 text-slate-400 font-bold w-40">Spesifikasi</th>
                        ${list.map((u) => `<th class="py-2.5 px-3 font-extrabold text-white">${u.name}</th>`).join('')}
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr><td class="py-2.5 pr-4 text-slate-400 font-semibold">Segmen</td>${list.map((u) => `<td class="py-2.5 px-3">${u.segment}</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-400 font-semibold">Transmisi</td>${list.map((u) => `<td class="py-2.5 px-3">${u.transmission}</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-400 font-semibold">Kapasitas</td>${list.map((u) => `<td class="py-2.5 px-3">${u.capacity}</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-400 font-semibold">Konsumsi BBM</td>${list.map((u) => `<td class="py-2.5 px-3 font-semibold text-amber-400">${u.fuel_badge}</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-400 font-semibold">Rute Kota / Tanjakan</td>${list.map((u) => `<td class="py-2.5 px-3">${u.city_score}% / ${u.hill_score}%</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-400 font-semibold">Lepas Kunci / 24 Jam</td>${list.map((u) => `<td class="py-2.5 px-3 font-extrabold text-amber-400">${formatRupiah(u.price_self_drive)}</td>`).join('')}</tr>
                    <tr><td class="py-2.5 pr-4 text-slate-400 font-semibold">+ Driver &amp; BBM</td>${list.map((u) => `<td class="py-2.5 px-3 font-bold text-[#F1F5F9]">${formatRupiah(u.price_driver_bbm)}</td>`).join('')}</tr>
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
                btn.classList.toggle('bg-amber-500', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('shadow-xs', active);
                btn.classList.toggle('text-slate-300', !active);
                btn.classList.toggle('hover:text-amber-400', !active);
                btn.classList.toggle('hover:bg-[#1E293B]/90', !active);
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

            const imgEl = document.getElementById('trip-unit-image');
            if (imgEl && route.image_url) {
                imgEl.src = route.image_url;
                imgEl.alt = route.unit_name || 'Rekomendasi Armada';
            }

            const spotsEl = document.getElementById('trip-route-spots');
            if (spotsEl && Array.isArray(route.spots)) {
                spotsEl.innerHTML = route.spots
                    .map((spot) => `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-950/75 border border-amber-800 text-[11px] font-semibold text-amber-400"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>${spot}</span>`)
                    .join('');
            }
            const studyLink = document.getElementById('trip-btn-study');
            if (studyLink && route.detail_url) {
                studyLink.setAttribute('href', route.detail_url);
            }
        }

        tripButtons.forEach((btn) => {
            btn.addEventListener('click', () => renderTripRoute(btn.dataset.tripKey));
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
