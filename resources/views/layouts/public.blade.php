<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rental Mobil Malang — Studi Kasus & Edukasi Otomotif')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn', ['includePublicNav' => true])
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased flex flex-col min-h-screen">
    <!-- Navbar Atas -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Logo Brand -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <div class="w-9 h-9 rounded-full border-2 border-blue-600 text-blue-600 flex items-center justify-center group-hover:bg-blue-50 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="12" cy="12" r="2.2"/>
                            <path stroke-linecap="round" d="M12 14.2V21M3.5 10.5h17"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <span class="block text-[15px] sm:text-base font-extrabold tracking-tight text-slate-900">Rental Mobil Malang</span>
                        <span class="block text-[10px] font-medium text-slate-500">Studi Kasus &amp; Edukasi Otomotif</span>
                    </div>
                </a>

                <!-- Menu Navigasi Desktop -->
                <nav class="hidden lg:flex items-center gap-6">
                    <a href="{{ route('home') }}"
                       class="py-1 text-xs sm:text-[13px] font-semibold transition border-b-2 {{ request()->routeIs('home') ? 'text-blue-600 border-blue-600' : 'text-slate-600 border-transparent hover:text-blue-600' }}">
                        Beranda
                    </a>
                    <a href="{{ route('case-studies.index') }}"
                       class="py-1 text-xs sm:text-[13px] font-semibold transition border-b-2 {{ request()->routeIs('case-studies.*') ? 'text-blue-600 border-blue-600' : 'text-slate-600 border-transparent hover:text-blue-600' }}">
                        Studi Kasus Mobil
                    </a>
                    <a href="{{ route('news.index') }}"
                       class="py-1 text-xs sm:text-[13px] font-semibold transition border-b-2 {{ request()->routeIs('news.*') ? 'text-blue-600 border-blue-600' : 'text-slate-600 border-transparent hover:text-blue-600' }}">
                        Berita
                    </a>
                    <a href="{{ route('articles.index') }}"
                       class="py-1 text-xs sm:text-[13px] font-semibold transition border-b-2 {{ request()->routeIs('articles.*') ? 'text-blue-600 border-blue-600' : 'text-slate-600 border-transparent hover:text-blue-600' }}">
                        Artikel
                    </a>
                    <a href="{{ route('home') }}#hubungi-kami"
                       class="py-1 text-xs sm:text-[13px] font-semibold text-slate-600 border-b-2 border-transparent hover:text-blue-600 transition">
                        Hubungi Kami
                    </a>
                </nav>

                <!-- Tombol Aksi Kanan -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <span class="text-xs font-semibold text-slate-700">Halo, {{ Str::words(auth()->user()->name, 1, '') }}</span>
                        <form method="POST" action="{{ route('public.logout') }}">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50 transition cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('public.login') }}"
                           class="px-4 py-2 rounded-lg text-xs sm:text-[13px] font-semibold text-slate-700 border border-slate-200 hover:border-blue-300 hover:text-blue-600 transition">
                            Masuk / Daftar
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger -->
                <button id="mobile-menu-toggle" type="button" class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-4 space-y-1.5">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>
            <a href="{{ route('case-studies.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('case-studies.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Studi Kasus Mobil</a>
            <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('news.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Berita</a>
            <a href="{{ route('articles.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('articles.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Artikel</a>
            <a href="{{ route('home') }}#hubungi-kami" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">Hubungi Kami</a>
            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                @auth
                    <form method="POST" action="{{ route('public.logout') }}">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 rounded-lg text-sm font-semibold border border-slate-300 text-slate-700">Keluar ({{ auth()->user()->name }})</button>
                    </form>
                @else
                    <a href="{{ route('public.login') }}" class="w-full text-center px-4 py-2.5 rounded-lg text-sm font-semibold border border-slate-300 text-slate-700">Masuk / Daftar</a>
                @endauth
            </div>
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
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer Gelap -->
    <footer class="bg-[#0B1324] text-slate-300 border-t border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                <!-- Kolom 1: Rental Mobil Malang -->
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full border-2 border-blue-500 text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <circle cx="12" cy="12" r="2.2"/>
                                <path stroke-linecap="round" d="M12 14.2V21M3.5 10.5h17"/>
                            </svg>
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
                        <li><a href="{{ route('case-studies.index') }}" class="hover:text-white transition">Studi Kasus Mobil</a></li>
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

    @stack('scripts')
</body>
</html>