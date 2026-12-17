<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rental Mobil Malang — Studi Kasus & Edukasi Otomotif')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn', ['includePublicNav' => true])
</head>
<body data-page-type="public" class="bg-[#F8FAFC] text-slate-800 antialiased flex flex-col min-h-screen">
    <!-- Navbar Atas -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/75">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[76px] gap-4">
                <!-- Logo Brand Emblem Perisai Biru + Siluet Mobil Putih (Kiri) -->
                <div class="flex items-center shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                        <div class="w-11 h-11 flex items-center justify-center shrink-0 group-hover:scale-103 transition">
                            <svg class="w-11 h-11 drop-shadow-xs" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <defs>
                                    <linearGradient id="rmmShieldOuter" x1="8" y1="6" x2="48" y2="50" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#1E3A8A"/>
                                        <stop offset="50%" stop-color="#94A3B8"/>
                                        <stop offset="100%" stop-color="#1D4ED8"/>
                                    </linearGradient>
                                    <linearGradient id="rmmShieldFill" x1="28" y1="6" x2="28" y2="50" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#2563EB"/>
                                        <stop offset="48%" stop-color="#1E3A8A"/>
                                        <stop offset="100%" stop-color="#0B1936"/>
                                    </linearGradient>
                                    <linearGradient id="rmmCarBody" x1="8" y1="22" x2="48" y2="38" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#FFFFFF"/>
                                        <stop offset="65%" stop-color="#F1F5F9"/>
                                        <stop offset="100%" stop-color="#CBD5E1"/>
                                    </linearGradient>
                                </defs>
                                <!-- Perisai Biru Tua Berbingkai Metalik Terang -->
                                <path d="M28 4L47 10.6V25.5C47 37.4 39 46.7 28 51C17 46.7 9 37.4 9 25.5V10.6L28 4Z"
                                      fill="url(#rmmShieldFill)" stroke="url(#rmmShieldOuter)" stroke-width="2.2" stroke-linejoin="round"/>
                                <!-- Bingkai Putih/Perak Dalam -->
                                <path d="M28 7.5L43.8 13V25.2C43.8 35.1 37.1 43 28 46.8C18.9 43 12.2 35.1 12.2 25.2V13L28 7.5Z"
                                      stroke="#E2E8F0" stroke-opacity="0.85" stroke-width="1.35" stroke-linejoin="round"/>
                                <!-- Garis Aksen Diagonal Halus di Dalam Perisai -->
                                <path d="M13 21.5L43 13.5" stroke="#60A5FA" stroke-opacity="0.35" stroke-width="1.2"/>
                                <!-- Siluet Mobil Putih Modern 3/4 Menghadap Kanan Depan -->
                                <path d="M5.5 34.8C5.6 31.8 7.4 29.2 10.6 28.2L16.2 24.4C19.2 22.3 23.1 21.5 27.6 21.8C32.4 22.1 36.2 23.8 39.2 26.6L46.4 28.4C48.8 29.1 50.2 30.8 50.2 33.1V36.4C50.2 37.6 49.2 38.5 47.9 38.5H8.2C6.7 38.5 5.5 37.3 5.5 35.8V34.8Z"
                                      fill="url(#rmmCarBody)" stroke="#0F172A" stroke-width="1.35" stroke-linejoin="round"/>
                                <!-- Kaca Depan & Samping Gelap -->
                                <path d="M17.2 25.6C19.8 23.9 23.2 23.3 26.8 23.5C30.4 23.7 33.4 25 35.9 27.1L27.5 28.2L13.5 28.1L17.2 25.6Z"
                                      fill="#1E3A8A"/>
                                <path d="M27.8 23.7L30.2 27.8" stroke="#E2E8F0" stroke-width="1.1"/>
                                <!-- Garis Bodi Dinamis -->
                                <path d="M12.5 31.2C20.5 31.2 29.5 30.8 39.5 29.8" stroke="#64748B" stroke-opacity="0.55" stroke-width="1.1" stroke-linecap="round"/>
                                <!-- Lampu Depan & Grille Sport -->
                                <path d="M40.5 30.5L47.5 31.2L46.2 33L40 32.3Z" fill="#3B82F6"/>
                                <path d="M43 34.4H48.6C48.4 35.9 47.4 36.8 45.8 36.8H42.2L43 34.4Z" fill="#0F172A"/>
                                <!-- Roda Depan & Belakang -->
                                <circle cx="14.5" cy="37.4" r="4.2" fill="#0F172A" stroke="#E2E8F0" stroke-width="1.3"/>
                                <circle cx="14.5" cy="37.4" r="1.7" fill="#93C5FD"/>
                                <circle cx="36.2" cy="37.4" r="4.5" fill="#0F172A" stroke="#E2E8F0" stroke-width="1.3"/>
                                <circle cx="36.2" cy="37.4" r="1.8" fill="#93C5FD"/>
                                <!-- Garis Bayangan Bawah -->
                                <path d="M6 40.6H49.5" stroke="#1E3A8A" stroke-opacity="0.45" stroke-width="1.2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block text-[14.5px] sm:text-[15.5px] font-extrabold tracking-tight text-[#0F172A] uppercase">RENTAL MOBIL MALANG</span>
                            <span class="block text-[11px] font-medium text-slate-500">Sewa Mobil &amp; Edukasi Otomotif</span>
                        </div>
                    </a>
                </div>

                <!-- Menu Navigasi Desktop (Terpusat dengan Indikator Titik Biru Aktif) -->
                <nav class="hidden lg:flex items-center justify-center gap-7 xl:gap-8 mx-auto h-full" aria-label="Navigasi Utama">
                    @php
                        $navItems = [
                            ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
                            ['label' => 'Unit Mobil', 'href' => route('case-studies.index'), 'active' => request()->routeIs('case-studies.*')],
                            ['label' => 'Berita', 'href' => route('news.index'), 'active' => request()->routeIs('news.*')],
                            ['label' => 'Artikel', 'href' => route('articles.index'), 'active' => request()->routeIs('articles.*')],
                            ['label' => 'Hubungi Kami', 'href' => route('home') . '#hubungi-kami', 'active' => false],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ $item['href'] }}" data-motion="nav-link"
                           class="relative h-full inline-flex flex-col items-center justify-center px-1 text-[13.5px] font-semibold transition {{ $item['active'] ? 'text-[#1D4ED8]' : 'text-slate-600 hover:text-blue-600' }}">
                            <span>{{ $item['label'] }}</span>
                            @if($item['active'])
                                <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB] mt-1"></span>
                                <span class="absolute bottom-0 inset-x-0 h-[2.5px] rounded-t-full bg-[#2563EB]"></span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <!-- Pencarian Unit Mobil + Tombol Sewa Sekarang (Kanan) + Hamburger Mobile -->
                <div class="flex items-center justify-end gap-2.5 shrink-0">
                    <form method="GET" action="{{ route('case-studies.index') }}" class="hidden lg:flex items-center relative w-48 xl:w-56">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="search"
                               name="q"
                               value="{{ request()->routeIs('case-studies.*') ? request('q') : '' }}"
                               placeholder="Cari Unit Mobil..."
                               aria-label="Cari Unit Mobil"
                               class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-slate-50/85 hover:bg-white focus:bg-white border border-slate-200/90 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                    </form>

                    <a href="{{ request()->routeIs('home') ? '#studi-kasus-populer' : route('home') . '#studi-kasus-populer' }}"
                       data-motion="btn"
                       class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/20 transition whitespace-nowrap">
                        <span>Sewa Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    <button id="mobile-menu-toggle" type="button" aria-label="Buka menu navigasi"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-4 space-y-1.5">
            <form method="GET" action="{{ route('case-studies.index') }}" class="relative mb-2.5">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="search"
                       name="q"
                       value="{{ request()->routeIs('case-studies.*') ? request('q') : '' }}"
                       placeholder="Cari Unit Mobil..."
                       aria-label="Cari Unit Mobil"
                       class="w-full pl-9 pr-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
            </form>
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>
            <a href="{{ route('case-studies.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('case-studies.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Unit Mobil</a>
            <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('news.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Berita</a>
            <a href="{{ route('articles.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('articles.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Artikel</a>
            <a href="{{ route('home') }}#hubungi-kami" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">Hubungi Kami</a>
            <a href="{{ request()->routeIs('home') ? '#studi-kasus-populer' : route('home') . '#studi-kasus-populer' }}"
               class="mt-2 block w-full text-center px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition">
                Sewa Sekarang &rarr;
            </a>
        </div>
    </header>

    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm font-medium text-red-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1" data-page-transition>
        @yield('content')
    </main>

    @include('partials.page-skeleton')

    <!-- Footer Gelap -->
    <footer class="bg-[#0B1324] text-slate-300 border-t border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                <!-- Kolom 1: Rental Mobil Malang -->
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full border-2 border-blue-500 text-blue-400 flex items-center justify-center shrink-0">
                            @include('partials.brand-icon', ['class' => 'w-4 h-4'])
                        </div>
                        <div>
                            <span class="block text-white font-extrabold text-base tracking-tight leading-tight">Rental Mobil Malang</span>
                            <span class="block text-[11px] text-blue-400 font-medium">Studi Kasus &amp; Edukasi Otomotif</span>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 leading-relaxed max-w-md">
                        Platform studi kasus, analisis teknis, dan edukasi otomotif terstruktur untuk mengenal sejarah pabrikan, sistem transmisi, serta keunggulan dan tantangan berbagai model mobil di Indonesia.
                    </p>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div class="md:col-span-3">
                    <h4 class="text-white font-bold text-xs tracking-wide mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('case-studies.index') }}" class="hover:text-white transition">Unit Mobil</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-white transition">Berita</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-white transition">Artikel</a></li>
                        <li><a href="{{ route('home') }}#hubungi-kami" class="hover:text-white transition">Hubungi Kami</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kategori Studi -->
                <div class="md:col-span-4">
                    <h4 class="text-white font-bold text-xs tracking-wide mb-4">Kategori Studi</h4>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'MPV / Keluarga']) }}" class="hover:text-white transition">Sejarah &amp; Asal-Usul</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'City Car']) }}" class="hover:text-white transition">Analisis Teknis &amp; Transmisi</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'SUV']) }}" class="hover:text-white transition">Kelebihan &amp; Tantangan</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'EV / Hybrid']) }}" class="hover:text-white transition">Kategori Mobil &amp; EV / Hybrid</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-500">
                <p>&copy; 2026 Rental Mobil Malang. Hak Cipta Dilindungi.</p>
                <p>Studi Kasus &amp; Edukasi Otomotif</p>
            </div>
        </div>
    </footer>

    @include('partials.loading-ux')
    @stack('scripts')
</body>
</html>