<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Rental Mobil Malang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn')
</head>
<body class="bg-gradient-to-b from-slate-100 to-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center px-4 py-10">
    <!-- Layar Transisi / Loading Overlay Saat Masuk ke Panel Admin -->
    <div id="admin-login-overlay"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-white/95 backdrop-blur-sm px-4"
         role="status"
         aria-live="polite">
        <div class="w-full max-w-sm text-center space-y-5">
            <div class="inline-flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center shadow-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                    </svg>
                </div>
                <div class="text-left leading-tight">
                    <span class="block text-lg font-extrabold text-slate-900 tracking-tight">Rental Mobil Malang</span>
                    <span class="block text-xs font-semibold text-blue-600">Panel Administrator</span>
                </div>
            </div>

            <div class="flex flex-col items-center gap-3 pt-1">
                <div class="w-9 h-9 rounded-full border-[3px] border-blue-100 border-t-blue-600 animate-spin"></div>
                <div>
                    <p class="text-sm font-bold text-slate-900">Beralih ke Panel Admin Rental Mobil Malang...</p>
                    <p class="text-xs text-slate-500 mt-1">Memverifikasi sesi administrator Anda</p>
                </div>
            </div>

            <div class="w-56 mx-auto h-1.5 rounded-full bg-slate-100 overflow-hidden">
                <div id="overlay-progress-fill" class="h-full w-1/4 bg-blue-600 rounded-full transition-all duration-500 ease-out"></div>
            </div>
        </div>
    </div>

    <div class="w-full max-w-[440px]">
        <!-- Identitas Brand -->
        <div class="text-center mb-7">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-blue-600 group-hover:bg-blue-700 text-white flex items-center justify-center shadow-sm transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                    </svg>
                </div>
                <div class="text-left leading-tight">
                    <span class="block text-lg font-extrabold text-slate-900 tracking-tight">Rental Mobil Malang</span>
                    <span class="block text-xs font-semibold text-blue-600">Panel Administrator</span>
                </div>
            </a>
        </div>

        <!-- Kartu Login -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-md p-7 sm:p-9">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Masuk ke Panel Admin</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1.5 leading-relaxed">
                    Masukkan email dan password administrator untuk mengelola studi kasus, berita, artikel, dan analitik.
                </p>
            </div>

            @if(session('success'))
                <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200/90 p-3.5 text-xs sm:text-sm text-emerald-800 font-medium flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200/90 p-3.5 text-xs sm:text-sm text-red-700 font-medium flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200/90 p-3.5 text-xs sm:text-sm text-red-700 font-medium flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form id="admin-login-form" method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Administrator</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="admin@rentalmobilmalang.id"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-150">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-150">
                </div>

                <label class="flex items-center gap-2.5 text-xs sm:text-sm text-slate-600 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span>Tetap masuk di browser ini</span>
                </label>

                <button type="submit" data-loading-text="Memproses login..."
                        class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    Masuk ke Dashboard Admin &rarr;
                </button>
            </form>

            <div class="mt-7 pt-5 border-t border-slate-100 flex items-center justify-between gap-3 text-xs text-slate-500">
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
            const progressFill = document.getElementById('overlay-progress-fill');

            function hideOverlay() {
                if (!overlay) return;
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
                if (progressFill) progressFill.style.width = '25%';
            }

            // Pastikan overlay selalu tertutup saat kembali dengan error / bfcache
            hideOverlay();
            window.addEventListener('pageshow', hideOverlay);

            form?.addEventListener('submit', (e) => {
                if (!form.checkValidity()) {
                    return;
                }
                if (overlay) {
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
