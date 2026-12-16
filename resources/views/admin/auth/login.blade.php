<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Rental Mobil Malang</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn')
</head>
<body data-page-type="auth" class="bg-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center px-4 py-10">
    <!-- Overlay Loading Transisi Saat Masuk ke Panel Admin -->
    <div id="admin-login-overlay"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-white/95 backdrop-blur-sm px-4"
         role="status"
         aria-live="polite">
        <div id="admin-login-overlay-card" class="w-full max-w-sm rounded-2xl border border-slate-200/90 bg-white shadow-md shadow-slate-900/5 overflow-hidden">
            <div class="h-1 w-full bg-blue-600"></div>
            <div class="p-7 text-center space-y-5">
                <div class="inline-flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full border-2 border-blue-600 bg-blue-50/70 text-blue-600 flex items-center justify-center shadow-xs shrink-0">
                        @include('partials.brand-icon', ['class' => 'w-6 h-6'])
                    </div>
                    <div class="text-left leading-tight">
                        <span class="block text-base font-extrabold text-slate-900 tracking-tight">Rental Mobil Malang</span>
                        <span class="block text-xs font-semibold text-blue-600">Panel Administrator</span>
                    </div>
                </div>

                <div class="flex flex-col items-center gap-3 pt-1">
                    <div class="w-8 h-8 rounded-full border-[3px] border-blue-100 border-t-blue-600 animate-spin"></div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Beralih ke Panel Admin Rental Mobil Malang...</p>
                        <p class="text-xs text-slate-500 mt-1">Memverifikasi sesi administrator Anda</p>
                    </div>
                </div>

                <div class="w-52 mx-auto h-1.5 rounded-full bg-slate-100 overflow-hidden">
                    <div id="overlay-progress-fill" class="h-full w-1/4 bg-blue-600 rounded-full transition-all duration-500 ease-out"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Login Terpusat dengan Aksen Garis Biru Atas -->
    <div data-page-transition class="w-full max-w-md bg-white rounded-2xl border border-slate-200/90 shadow-md shadow-slate-900/5 overflow-hidden">
        <div class="h-1 w-full bg-blue-600"></div>

        <div class="p-6 sm:p-8">
            <!-- Badge Logo Setir & Identitas -->
            <div class="pb-5 mb-6 border-b border-slate-100">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-full border-2 border-blue-600 bg-blue-50/40 text-blue-600 group-hover:bg-blue-50 flex items-center justify-center transition shrink-0">
                        @include('partials.brand-icon', ['class' => 'w-5 h-5'])
                    </div>
                    <div class="leading-tight">
                        <span class="block text-[15px] font-extrabold text-slate-900 tracking-tight">Rental Mobil Malang</span>
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-blue-600 mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            Panel Administrator
                        </span>
                    </div>
                </a>
            </div>

            <!-- Judul & Deskripsi -->
            <div class="mb-6">
                <h1 class="text-xl sm:text-[1.4rem] font-extrabold text-slate-900 tracking-tight">Masuk ke Panel Admin</h1>
                <p class="text-xs sm:text-[13px] text-slate-500 mt-1.5 leading-relaxed">
                    Masukkan email dan password administrator untuk mengelola studi kasus, berita, artikel, dan analitik.
                </p>
            </div>

            <!-- Notifikasi / Alert -->
            @if(session('success'))
                <div class="mb-5 rounded-xl bg-emerald-50/90 border border-emerald-200/80 px-3.5 py-3 text-xs sm:text-[13px] text-emerald-800 font-medium flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-xl bg-red-50/90 border border-red-200/80 px-3.5 py-3 text-xs sm:text-[13px] text-red-700 font-medium flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-xl bg-red-50/90 border border-red-200/80 px-3.5 py-3 text-xs sm:text-[13px] text-red-700 font-medium flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Form Login -->
            <form id="admin-login-form" method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Administrator</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="admin@rentalmobilmalang.id"
                           class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all duration-150">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all duration-150">
                </div>

                <div class="pt-0.5">
                    <label class="inline-flex items-center gap-2.5 text-xs sm:text-[13px] text-slate-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600">
                        <span>Tetap masuk di browser ini</span>
                    </label>
                </div>

                <div class="pt-1">
                    <button type="submit" data-loading-text="Memproses login..."
                            class="w-full h-11 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-xs hover:shadow-sm transition cursor-pointer inline-flex items-center justify-center gap-1.5">
                        <span>Masuk ke Dashboard Admin</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </form>

            <!-- Footer Kartu -->
            <div class="border-t border-slate-100 pt-4 mt-6 flex items-center justify-between gap-3 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-semibold text-blue-600 hover:text-blue-700 transition">
                    <span aria-hidden="true">&larr;</span>
                    <span>Kembali ke Beranda Publik</span>
                </a>
                <span class="text-slate-400">&copy; 2026 Rental Mobil Malang</span>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('admin-login-form');
            const overlay = document.getElementById('admin-login-overlay');
            const overlayCard = document.getElementById('admin-login-overlay-card');
            const progressFill = document.getElementById('overlay-progress-fill');

            function hideOverlay() {
                if (!overlay) return;
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
                overlay.style.opacity = '';
                if (progressFill) progressFill.style.width = '25%';
            }

            // Pastikan overlay selalu tertutup saat kembali dengan error / bfcache
            hideOverlay();
            window.addEventListener('pageshow', hideOverlay);

            form?.addEventListener('submit', () => {
                if (!form.checkValidity()) {
                    return;
                }
                if (typeof window.animateAdminLoginOverlay === 'function') {
                    window.animateAdminLoginOverlay(overlay, overlayCard, progressFill);
                } else if (overlay) {
                    overlay.classList.remove('hidden');
                    overlay.classList.add('flex');
                    if (progressFill) {
                        requestAnimationFrame(() => {
                            progressFill.style.width = '82%';
                        });
                    }
                }
            });
        });
    </script>
    @include('partials.loading-ux')
</body>
</html>
