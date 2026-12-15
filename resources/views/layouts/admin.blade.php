<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — Rental Mobil Malang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn', ['includeCharts' => true])
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased">
    <div class="min-h-screen w-full">
        <!-- Mobile Sidebar Overlay -->
        <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden"></div>

        <!-- Sidebar Gelap Kiri (Terkunci/Statis Penuh Layar) -->
        <aside id="admin-sidebar"
               class="fixed top-0 left-0 z-50 w-64 h-screen bg-[#0F172A] text-slate-300 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-200 lg:transition-none border-r border-slate-800/80 select-none">
            <!-- Brand Header -->
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800/80 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                        </svg>
                    </div>
                    <div class="leading-tight min-w-0">
                        <span class="block text-sm font-extrabold text-white tracking-tight truncate">RENTAL MOBIL</span>
                        <span class="block text-[10px] text-slate-400 font-medium truncate">Admin Panel &bull; Konten &amp; Publikasi</span>
                    </div>
                </a>
                <button id="close-sidebar-btn" type="button" class="lg:hidden text-slate-400 hover:text-white p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Menu Navigasi Sidebar -->
            <nav class="flex-1 overflow-y-auto overscroll-contain px-3 py-5 space-y-1.5">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold tracking-wide transition-colors duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    DASHBOARD
                </a>

                <a href="{{ route('admin.case-studies.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold tracking-wide transition-colors duration-150 {{ request()->routeIs('admin.case-studies.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    STUDI KASUS MOBIL
                </a>

                <!-- Grup Manajemen Konten -->
                @php
                    $isContentSection = request()->routeIs('admin.posts.*') || request()->routeIs('admin.taxonomy.*');
                @endphp
                <div class="pt-1">
                    <div class="rounded-xl {{ $isContentSection ? 'bg-slate-800/60 pb-2' : '' }}">
                        <div class="flex items-center justify-between px-3.5 py-2.5 text-xs font-bold tracking-wide {{ $isContentSection ? 'text-white' : 'text-slate-400' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                MANAJEMEN KONTEN
                            </span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </div>

                        <div class="px-2 space-y-1">
                            <a href="{{ route('admin.posts.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] transition-colors duration-150 {{ request()->routeIs('admin.posts.index') || request()->routeIs('admin.posts.edit') ? 'bg-blue-600 text-white font-semibold shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.posts.index') || request()->routeIs('admin.posts.edit') ? 'bg-white' : 'bg-slate-500' }}"></span>
                                Daftar Berita &amp; Artikel
                            </a>
                            <a href="{{ route('admin.posts.create') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] transition-colors duration-150 {{ request()->routeIs('admin.posts.create') ? 'bg-blue-600 text-white font-semibold shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.posts.create') ? 'bg-white' : 'bg-slate-500' }}"></span>
                                Tambah Baru
                            </a>
                            <a href="{{ route('admin.taxonomy.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] transition-colors duration-150 {{ request()->routeIs('admin.taxonomy.*') ? 'bg-blue-600 text-white font-semibold shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.taxonomy.*') ? 'bg-white' : 'bg-slate-500' }}"></span>
                                Kategori &amp; Tag
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('admin.messages.index') }}"
                   class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold tracking-wide transition-colors duration-150 {{ request()->routeIs('admin.messages.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        PESAN MASUK
                    </span>
                    @if(($unreadMessagesCount ?? 0) > 0)
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-400/30">
                            {{ $unreadMessagesCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.settings.account') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold tracking-wide transition-colors duration-150 {{ request()->routeIs('admin.settings.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    PENGATURAN AKUN
                </a>
            </nav>

            <!-- Footer Sidebar -->
            <div class="px-4 py-3.5 border-t border-slate-800/80 space-y-2.5 shrink-0">
                <a href="{{ route('home') }}" target="_blank"
                   class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-slate-800/80 hover:bg-slate-800 text-[11px] font-semibold text-slate-300 hover:text-white transition-colors duration-150">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Lihat Website Publik
                </a>
                <div class="flex items-center justify-between text-[11px] text-slate-500 px-1">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Versi 2.4 &bull; Admin Panel
                    </span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </div>
            </div>
        </aside>

        <!-- Wrapper Konten Kanan (Lebar penuh mengisi sisa layar di sebelah kanan sidebar) -->
        <div class="w-full min-h-screen flex flex-col min-w-0 lg:pl-64">
            <!-- Topbar Putih -->
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200/80 px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button id="open-sidebar-btn" type="button" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>

                <!-- Kolom Pencarian Global + Aksi Topbar -->
                <div class="flex items-center gap-2.5 sm:gap-3 ml-auto">
                    <form method="GET" action="{{ route('admin.search') }}" class="hidden md:flex items-center relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari data, artikel, berita..."
                               class="w-56 xl:w-64 pl-9 pr-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                    </form>

                    <!-- Tombol + Buat Konten -->
                    <div class="relative">
                        <button id="quick-add-btn" type="button"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                            <span>+ Buat Konten</span>
                        </button>
                        <div id="quick-add-menu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-50">
                            <a href="{{ route('admin.posts.create', ['type' => 'news']) }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                Berita Otomotif Baru
                            </a>
                            <a href="{{ route('admin.posts.create', ['type' => 'article']) }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Artikel &amp; Tips Baru
                            </a>
                            <a href="{{ route('admin.case-studies.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                <span class="w-2 h-2 rounded-full bg-slate-700"></span>
                                Studi Kasus Mobil Baru
                            </a>
                        </div>
                    </div>

                    <!-- Notifikasi & Bantuan -->
                    <a href="{{ route('admin.messages.index') }}" title="Notifikasi Pesan Masuk"
                       class="relative p-2 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-slate-100 transition">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if(($unreadMessagesCount ?? 0) > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                        @endif
                    </a>

                    <a href="{{ route('admin.settings.account') }}" title="Bantuan & Pengaturan"
                       class="hidden sm:inline-flex p-2 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-slate-100 transition">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </a>

                    <!-- Profil Admin -->
                    <a href="{{ route('admin.settings.account') }}"
                       class="hidden sm:flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl border border-slate-200/80 bg-slate-50/60 hover:bg-slate-100/70 transition">
                        <div class="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-[11px] flex items-center justify-center uppercase shrink-0">
                            {{ substr(auth()->user()->name, 0, 2) }}
                        </div>
                        <div class="leading-tight">
                            <p class="text-xs font-bold text-slate-800 max-w-[140px] truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-slate-500">{{ auth()->user()->job_title ?: 'Super Admin' }}</p>
                        </div>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </a>

                    <!-- Tombol Keluar / Logout -->
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-red-50 hover:text-red-700 hover:border-red-200 transition cursor-pointer">
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Konten Utama (Full Width) -->
            <main class="flex-1 w-full max-w-none px-4 sm:px-6 lg:px-8 py-6">
                <!-- Breadcrumb Halaman -->
                @hasSection('breadcrumb')
                    <nav class="text-xs text-slate-500 mb-2 flex items-center flex-wrap gap-1" aria-label="Breadcrumb">
                        @yield('breadcrumb')
                    </nav>
                @endif

                @if(session('success'))
                    <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm font-medium text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('open-sidebar-btn');
            const closeBtn = document.getElementById('close-sidebar-btn');
            const quickAddBtn = document.getElementById('quick-add-btn');
            const quickAddMenu = document.getElementById('quick-add-menu');

            function toggleSidebar(open) {
                sidebar?.classList.toggle('-translate-x-full', !open);
                backdrop?.classList.toggle('hidden', !open);
            }

            openBtn?.addEventListener('click', () => toggleSidebar(true));
            closeBtn?.addEventListener('click', () => toggleSidebar(false));
            backdrop?.addEventListener('click', () => toggleSidebar(false));

            quickAddBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                quickAddMenu?.classList.toggle('hidden');
            });

            document.addEventListener('click', () => {
                quickAddMenu?.classList.add('hidden');
            });
        });
    </script>
    @include('partials.loading-ux')
    @stack('scripts')
</body>
</html>
