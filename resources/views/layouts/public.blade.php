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
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 shadow-xs transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                                Panel Admin
                            </a>
                        @else
                            <span class="text-xs font-semibold text-slate-700">Halo, {{ Str::words(auth()->user()->name, 1, '') }}</span>
                            <form method="POST" action="{{ route('public.logout') }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50 transition cursor-pointer">
                                    Keluar
                                </button>
                            </form>
                            <a href="{{ route('admin.login') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 shadow-xs transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Login Admin
                            </a>
                        @endif
                    @else
                        <a href="{{ route('public.login') }}"
                           class="px-3 py-2 rounded-lg text-xs sm:text-[13px] font-semibold text-slate-700 hover:text-blue-600 transition">
                            Masuk / Daftar
                        </a>
                        <a href="{{ route('admin.login') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 shadow-xs transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Login Admin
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
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="w-full text-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-blue-600 text-white">Panel Admin</a>
                    @else
                        <form method="POST" action="{{ route('public.logout') }}">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2.5 rounded-lg text-sm font-semibold border border-slate-300 text-slate-700">Keluar ({{ auth()->user()->name }})</button>
                        </form>
                        <a href="{{ route('admin.login') }}" class="w-full text-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-blue-600 text-white">Login Admin</a>
                    @endif
                @else
                    <a href="{{ route('public.login') }}" class="w-full text-center px-4 py-2.5 rounded-lg text-sm font-semibold border border-slate-300 text-slate-700">Masuk / Daftar</a>
                    <a href="{{ route('admin.login') }}" class="w-full text-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-blue-600 text-white">Login Admin</a>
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
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                <!-- Kolom 1: Rental Mobil Malang -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full border-2 border-blue-500 text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <circle cx="12" cy="12" r="2.2"/>
                                <path stroke-linecap="round" d="M12 14.2V21M3.5 10.5h17"/>
                            </svg>
                        </div>
                        <span class="text-white font-extrabold text-base tracking-tight">Rental Mobil Malang</span>
                    </div>

                    <ul class="space-y-2.5 text-xs text-slate-400 leading-relaxed">
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Jl. Soekarno Hatta No. 45, Lowokwaru, Kota Malang, Jawa Timur</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>+62 812-3456-7890</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>halo@rentalmobilmalang.id</span>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div>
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
                <div>
                    <h4 class="text-white font-bold text-xs tracking-wide mb-4">Kategori Studi</h4>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'MPV / Keluarga']) }}" class="hover:text-white transition">Sejarah &amp; Asal-Usul</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'City Car']) }}" class="hover:text-white transition">Analisis Teknis &amp; Transmisi</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'SUV']) }}" class="hover:text-white transition">Kelebihan &amp; Tantangan</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'EV / Hybrid']) }}" class="hover:text-white transition">Kategori Mobil &amp; EV / Hybrid</a></li>
                    </ul>
                </div>

                <!-- Kolom 4: Sosial Media & Komunitas -->
                <div>
                    <h4 class="text-white font-bold text-xs tracking-wide mb-4">Sosial Media &amp; Komunitas</h4>
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('home') }}#hubungi-kami" aria-label="Facebook" class="w-8 h-8 rounded-lg bg-slate-800/80 hover:bg-blue-600 text-slate-400 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                        </a>
                        <a href="{{ route('home') }}#hubungi-kami" aria-label="Twitter" class="w-8 h-8 rounded-lg bg-slate-800/80 hover:bg-blue-600 text-slate-400 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 01-1.93.07 4.28 4.28 0 004 2.98 8.521 8.521 0 01-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/></svg>
                        </a>
                        <a href="{{ route('home') }}#hubungi-kami" aria-label="Instagram" class="w-8 h-8 rounded-lg bg-slate-800/80 hover:bg-blue-600 text-slate-400 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 2A3.75 3.75 0 004 7.75v8.5A3.75 3.75 0 007.75 20h8.5A3.75 3.75 0 0020 16.25v-8.5A3.75 3.75 0 0016.25 4h-8.5zm9.5 1.75a1 1 0 110 2 1 1 0 010-2zM12 7a5 5 0 110 10 5 5 0 010-10zm0 2a3 3 0 100 6 3 3 0 000-6z"/></svg>
                        </a>
                        <a href="{{ route('home') }}#hubungi-kami" aria-label="YouTube" class="w-8 h-8 rounded-lg bg-slate-800/80 hover:bg-blue-600 text-slate-400 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 00-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 00.5 6.2 31.4 31.4 0 000 12a31.4 31.4 0 00.5 5.8 3 3 0 002.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 002.1-2.1A31.4 31.4 0 0024 12a31.4 31.4 0 00-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-500">
                <p>&copy; 2026 Rental Mobil Malang. Hak Cipta Dilindungi.</p>
                <a href="{{ route('admin.login') }}" class="hover:text-slate-300 transition">Akses Administrator</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>