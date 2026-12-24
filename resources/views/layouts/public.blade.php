<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rental Forklift Malang — Sewa Forklift & Solusi Material Handling')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=4">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v=4">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=4">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=4">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn', ['includePublicNav' => true])
</head>
<body data-page-type="public" class="bg-[#0F172A] text-[#F1F5F9] antialiased flex flex-col min-h-screen">
    <!-- Navbar Atas -->
    <header class="sticky top-0 z-40 bg-[#090E1A]/95 backdrop-blur border-b border-slate-700/70">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="flex items-center justify-between h-[76px] gap-4">
                <!-- Logo Brand Resmi Seragam (Kiri) -->
                <div class="flex items-center shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group" aria-label="RENTAL FORKLIFT MALANG — Sewa Forklift &amp; Material Handling">
                        <img src="{{ asset('images/logo-rental-mobil-malang.png') }}?v=2"
                             alt="Logo RENTAL FORKLIFT MALANG"
                             width="256"
                             height="284"
                             decoding="async"
                             class="w-10 h-10 sm:w-11 sm:h-11 object-contain shrink-0 group-hover:scale-103 transition select-none">
                        <span class="leading-tight">
<<<<<<< HEAD
                            <span class="block text-[14.5px] sm:text-[15.5px] font-extrabold tracking-tight text-[#0F172A] uppercase">RENTAL MOBIL MALANG</span>
                            <span class="block text-[11px] font-medium text-slate-400">Sewa Mobil &amp; Edukasi Otomotif</span>
=======
                            <span class="block text-[14.5px] sm:text-[15.5px] font-extrabold tracking-tight text-[#0F172A] uppercase">RENTAL FORKLIFT MALANG</span>
                            <span class="block text-[11px] font-medium text-slate-500">Sewa Forklift &amp; Material Handling</span>
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
                        </span>
                    </a>
                </div>

                <!-- Menu Navigasi Desktop (Terpusat dengan Indikator Titik Biru Aktif) -->
                <nav class="hidden lg:flex items-center justify-center gap-7 xl:gap-8 mx-auto h-full" aria-label="Navigasi Utama">
                    @php
                        $navItems = [
                            ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
                            ['label' => 'Unit Armada', 'href' => route('case-studies.index'), 'active' => request()->routeIs('case-studies.*')],
                            ['label' => 'Berita', 'href' => route('news.index'), 'active' => request()->routeIs('news.*')],
                            ['label' => 'Artikel', 'href' => route('articles.index'), 'active' => request()->routeIs('articles.*')],
                            ['label' => 'Hubungi Kami', 'href' => route('home') . '#hubungi-kami', 'active' => false],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ $item['href'] }}" data-motion="nav-link"
                           class="relative h-full inline-flex flex-col items-center justify-center px-1 text-[13.5px] font-semibold transition {{ $item['active'] ? 'text-[#F59E0B]' : 'text-slate-300 hover:text-amber-400' }}">
                            <span>{{ $item['label'] }}</span>
                            @if($item['active'])
                                <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B] mt-1"></span>
                                <span class="absolute bottom-0 inset-x-0 h-[2.5px] rounded-t-full bg-[#F59E0B]"></span>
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
                               class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-[#1E293B]/85 hover:bg-[#1E293B] focus:bg-[#1E293B] border border-slate-700/90 text-xs text-[#F1F5F9] placeholder-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                    </form>

                    <a href="{{ request()->routeIs('home') ? '#studi-kasus-populer' : route('home') . '#studi-kasus-populer' }}"
                       data-motion="btn"
                       class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-amber-600 text-white text-xs font-bold shadow-md shadow-amber-600/20 transition whitespace-nowrap">
                        <span>Sewa Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    <button id="mobile-menu-toggle" type="button" aria-label="Buka menu navigasi"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-300 hover:bg-slate-700 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-700 bg-[#1E293B] px-4 pt-3 pb-4 space-y-1.5">
            <form method="GET" action="{{ route('case-studies.index') }}" class="relative mb-2.5">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="search"
                       name="q"
                       value="{{ request()->routeIs('case-studies.*') ? request('q') : '' }}"
                       placeholder="Cari Unit Mobil..."
                       aria-label="Cari Unit Mobil"
                       class="w-full pl-9 pr-3.5 py-2 rounded-xl bg-[#1E293B] border border-slate-700 text-xs text-[#F1F5F9] placeholder-slate-400 focus:bg-[#1E293B] focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
            </form>
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-amber-950 text-amber-400' : 'text-slate-200 hover:bg-[#1E293B]' }}">Beranda</a>
            <a href="{{ route('case-studies.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('case-studies.*') ? 'bg-amber-950 text-amber-400' : 'text-slate-200 hover:bg-[#1E293B]' }}">Unit Armada</a>
            <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('news.*') ? 'bg-amber-950 text-amber-400' : 'text-slate-200 hover:bg-[#1E293B]' }}">Berita</a>
            <a href="{{ route('articles.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('articles.*') ? 'bg-amber-950 text-amber-400' : 'text-slate-200 hover:bg-[#1E293B]' }}">Artikel</a>
            <a href="{{ route('home') }}#hubungi-kami" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-200 hover:bg-[#1E293B]">Hubungi Kami</a>
            <a href="{{ request()->routeIs('home') ? '#studi-kasus-populer' : route('home') . '#studi-kasus-populer' }}"
               class="mt-2 block w-full text-center px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-amber-600 text-white text-xs font-bold shadow-xs transition">
                Sewa Sekarang &rarr;
            </a>
        </div>
    </header>

    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-600 border border-emerald-500 px-4 py-3 text-sm font-medium text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-100 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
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
    <footer class="bg-[#090E1A] text-slate-300 border-t border-slate-800/80">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                <!-- Kolom 1: Rental Forklift Malang -->
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-3">
                        @include('partials.brand-icon', ['class' => 'w-10 h-10 shrink-0'])
                        <div>
<<<<<<< HEAD
                            <span class="block text-white font-extrabold text-base tracking-tight leading-tight">RENTAL MOBIL MALANG</span>
                            <span class="block text-[11px] text-amber-400 font-medium">Sewa Mobil &amp; Edukasi Otomotif</span>
=======
                            <span class="block text-white font-extrabold text-base tracking-tight leading-tight">RENTAL FORKLIFT MALANG</span>
                            <span class="block text-[11px] text-blue-400 font-medium">Sewa Forklift &amp; Material Handling</span>
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 leading-relaxed max-w-md">
                        Platform layanan sewa mobil, profil armada, analisis teknis, dan edukasi otomotif terstruktur untuk perjalanan nyaman di Malang Raya, Batu, Bromo, dan sekitarnya.
                    </p>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div class="md:col-span-3">
                    <h4 class="text-white font-bold text-xs tracking-wide mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('case-studies.index') }}" class="hover:text-white transition">Unit Armada</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-white transition">Berita</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-white transition">Artikel</a></li>
                        <li><a href="{{ route('home') }}#hubungi-kami" class="hover:text-white transition">Hubungi Kami</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kategori Armada -->
                <div class="md:col-span-4">
                    <h4 class="text-white font-bold text-xs tracking-wide mb-4">Kategori Armada</h4>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'MPV / Keluarga']) }}" class="hover:text-white transition">Sejarah &amp; Asal-Usul</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'City Car']) }}" class="hover:text-white transition">Analisis Teknis &amp; Transmisi</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'SUV']) }}" class="hover:text-white transition">Kelebihan &amp; Tantangan</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'EV / Hybrid']) }}" class="hover:text-white transition">Kategori Mobil &amp; EV / Hybrid</a></li>
                    </ul>
                </div>
            </div>

<<<<<<< HEAD
            <div class="mt-10 pt-6 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-400">
                <p>&copy; 2026 Rental Mobil Malang. Hak Cipta Dilindungi.</p>
                <p>Sewa Mobil &amp; Edukasi Otomotif</p>
=======
            <div class="mt-10 pt-6 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-500">
                <p>&copy; 2026 Rental Forklift Malang. Hak Cipta Dilindungi.</p>
                <p>Sewa Forklift &amp; Solusi Material Handling</p>
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
            </div>
        </div>
    </footer>

    @include('partials.loading-ux')
    @stack('scripts')
</body>
</html>