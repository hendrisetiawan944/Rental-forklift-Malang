@extends('layouts.public')

@section('title', 'Profil & Spesifikasi Unit: ' . $caseStudy->name . ' — Rental Forklift dan Crane Malang')

@section('content')
    @php
        $rp = $caseStudy->rental_profile;
        $bookingConfig = [
            'name' => $caseStudy->name,
            'price_self_drive' => (int) $rp['price_self_drive'],
            'price_driver_bbm' => (int) $rp['price_driver_bbm'],
            'price_weekly_day' => (int) $rp['price_weekly_day'],
        ];
    @endphp

    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-8 sm:py-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center flex-wrap gap-2 text-xs sm:text-sm text-stone-500 mb-5" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-700 transition">Beranda</a>
            <span class="text-stone-600">/</span>
            <a href="{{ route('case-studies.index') }}" class="hover:text-amber-700 transition">Unit Forklift &amp; Crane</a>
            <span class="text-stone-600">/</span>
            <span class="text-[#1C1917] font-semibold">Detail {{ $caseStudy->name }}</span>
        </nav>

        <!-- Header Profil & Spesifikasi Unit -->
        <div class="mb-8">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200/90 text-amber-600 text-xs font-bold">
                    <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    {{ $caseStudy->segment }}
                </span>
                @if($caseStudy->status === 'draft')
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-stone-200 text-stone-700 text-xs font-bold">
                        Pratinjau Draft
                    </span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl lg:text-[2.15rem] font-extrabold text-[#1C1917] tracking-tight leading-tight">
                Profil &amp; Spesifikasi Unit: {{ $caseStudy->name }}
            </h1>

            <!-- Metadata -->
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-3.5 text-xs sm:text-[13px] text-stone-500 pb-6 border-b border-stone-200/80">
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span><strong class="font-semibold text-stone-700">{{ $caseStudy->author_name }}</strong></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ $caseStudy->updated_at->translatedFormat('d F Y') }}</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Kategori: <strong class="font-semibold text-stone-700">{{ $caseStudy->category?->name ?? $caseStudy->segment }}</strong></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Waktu baca: <strong class="font-semibold text-stone-700">{{ $caseStudy->read_time }} menit</strong></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span><strong class="font-semibold text-stone-700">{{ number_format($caseStudy->views_count, 0, ',', '.') }}</strong> pembaca</span>
                </div>
            </div>
        </div>

        <!-- Grid Utama 2 Kolom: Kiri (Foto + Ringkasan + 01 Sejarah) & Kanan (Panel Sewa & Booking) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-10">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-7 space-y-7">
                <!-- Foto Unit Utama Berbingkai Lembut -->
                <div class="rounded-2xl overflow-hidden border border-stone-200/80 bg-white shadow-sm p-3 sm:p-4">
                    <div class="aspect-[16/10] w-full rounded-xl overflow-hidden bg-white flex items-center justify-center">
                        <img src="{{ $caseStudy->image_url }}"
                             alt="{{ $caseStudy->name }}"
                             fetchpriority="high"
                             decoding="async"
                             onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                             class="w-full h-full object-contain">
                    </div>
                </div>

                <!-- Kartu RINGKASAN EKSEKUTIF -->
                <div class="bg-amber-50/60 border border-amber-200 rounded-2xl p-5 sm:p-6">
                    <p class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-amber-600 mb-2">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        RINGKASAN EKSEKUTIF
                    </p>
                    <p class="text-sm sm:text-[15px] text-stone-700 leading-relaxed">
                        {{ $caseStudy->summary }}
                    </p>
                </div>

                <!-- Section 01: Sejarah & Asal-usul Pabrikan -->
                <section>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-amber-500 text-white font-bold flex items-center justify-center text-xs shadow-xs">01</div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#1C1917] tracking-tight">Sejarah &amp; Asal-usul Pabrikan</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs">
                            <div class="flex items-center gap-2 mb-2.5">
                                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <h3 class="text-sm sm:text-base font-bold text-[#1C1917]">Pendirian &amp; Tokoh</h3>
                            </div>
                            <p class="text-[11px] font-semibold text-amber-600 mb-2">
                                {{ $caseStudy->founder }} ({{ $caseStudy->founded_year }})
                            </p>
                            <p class="text-xs sm:text-[13.5px] text-stone-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->history_founding }}</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs">
                            <div class="flex items-center gap-2 mb-2.5">
                                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                <h3 class="text-sm sm:text-base font-bold text-[#1C1917]">Evolusi Model</h3>
                            </div>
                            <p class="text-[11px] font-semibold text-stone-500 mb-2">
                                Generasi &amp; Inovasi
                            </p>
                            <p class="text-xs sm:text-[13.5px] text-stone-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->history_evolution }}</p>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Kolom Kanan: Panel Sewa & Booking (Kalkulator Sewa & Estimasi Instan) -->
            <aside id="sewa-booking"
                   data-booking='@json($bookingConfig)'
                   class="lg:col-span-5 lg:sticky lg:top-24 scroll-mt-24 bg-white rounded-2xl border border-stone-200/90 shadow-md shadow-stone-900/5 overflow-hidden">
                <!-- Header Navy-Biru -->
                <div class="px-5 sm:px-6 py-4 bg-gradient-to-r from-[#1C1917] via-stone-800 to-amber-600 text-white flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-[#1C1917]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold tracking-tight leading-tight">Sewa &amp; Booking</h2>
                        <p class="text-[11px] text-amber-100/90 mt-0.5">Kalkulator Sewa &amp; Estimasi Instan</p>
                    </div>
                </div>

                <div class="p-5 sm:p-6 space-y-4">
                    <!-- Pilihan Paket Layanan Sewa -->
                    <div>
                        <label for="detail-calc-package" class="block text-xs font-bold text-stone-700 mb-1.5">
                            Pilih Paket Layanan Sewa
                        </label>
                        <select id="detail-calc-package"
                                class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-xs sm:text-[13px] font-semibold text-[#1C1917] focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition cursor-pointer">
                            <option value="self_drive">Sewa Unit Harian / Shift (8 Jam) &mdash; Rp {{ number_format($rp['price_self_drive'], 0, ',', '.') }}/hari</option>
                            <option value="driver_bbm">All-In Unit + Operator &amp; BBM &mdash; Rp {{ number_format($rp['price_driver_bbm'], 0, ',', '.') }}/hari</option>
                            <option value="weekly">Paket Mingguan / Proyek (7 Hari) &mdash; Rp {{ number_format($rp['price_weekly_day'], 0, ',', '.') }}/hari</option>
                        </select>
                    </div>

                    <!-- Durasi Sewa (Tombol Pilihan Cepat + Slider) -->
                    <div class="rounded-xl border border-stone-200/80 bg-stone-50/80 p-3.5 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label for="detail-calc-duration" class="text-xs font-bold text-stone-700">Durasi Sewa</label>
                            <span id="detail-calc-duration-badge" class="px-2.5 py-0.5 rounded-md bg-amber-500 text-white text-[11px] font-bold">1 Hari</span>
                        </div>
                        <div class="grid grid-cols-4 gap-1.5" id="detail-duration-presets">
                            @foreach([1, 3, 7, 14] as $presetDay)
                                <button type="button"
                                        data-detail-preset="{{ $presetDay }}"
                                        class="detail-day-preset py-1.5 rounded-lg text-[11px] font-semibold border transition cursor-pointer {{ $presetDay === 1 ? 'bg-white border-amber-500 text-amber-600 shadow-2xs' : 'bg-stone-50/80 border-stone-200 text-stone-600 hover:border-amber-300 hover:text-amber-700' }}">
                                    {{ $presetDay }} Hari
                                </button>
                            @endforeach
                        </div>
                        <input type="range" id="detail-calc-duration" min="1" max="14" value="1"
                               class="w-full accent-amber-500 cursor-pointer">
                    </div>

                    <!-- Tanggal Mulai & Lokasi Serah Terima -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="detail-calc-date" class="block text-xs font-bold text-stone-700 mb-1.5">Tanggal Mulai Sewa</label>
                            <input type="date" id="detail-calc-date"
                                   value="{{ now()->addDay()->format('Y-m-d') }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs sm:text-[13px] text-[#1C1917] focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                        </div>
                        <div>
                            <label for="detail-calc-location" class="block text-xs font-bold text-stone-700 mb-1.5">Lokasi Serah Terima</label>
                            <select id="detail-calc-location"
                                    class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs sm:text-[13px] text-[#1C1917] focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition cursor-pointer">
                                <option value="Area Industri Kota Malang" data-fee="0">Area Industri Kota Malang (Gratis)</option>
                                <option value="Kawasan Singosari / Lawang" data-fee="0">Kawasan Singosari / Lawang (Gratis)</option>
                                <option value="Kawasan Pakisaji / Kepanjen" data-fee="50000">Kawasan Pakisaji / Kepanjen (+Rp 50rb)</option>
                                <option value="Area Proyek Luar Kota Malang" data-fee="50000">Area Proyek Luar Kota Malang (+Rp 50rb)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Layanan Tambahan (Opsional) -->
                    <div>
                        <span class="block text-xs font-bold text-stone-700 mb-2">Layanan Tambahan (Opsional)</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <label class="flex items-start gap-2 rounded-xl border border-stone-200 bg-white hover:border-amber-300 p-2.5 cursor-pointer transition">
                                <input type="checkbox" id="detail-addon-babyseat" class="mt-0.5 rounded border-stone-300 text-amber-600 focus:ring-amber-500">
                                <span class="leading-tight">
                                    <span class="block text-xs font-bold text-[#1C1917]">Rigger / Helper Lapangan</span>
                                    <span class="block text-[10.5px] text-stone-500 mt-0.5">+Rp 35.000 / hari</span>
                                </span>
                            </label>
                            <label class="flex items-start gap-2 rounded-xl border border-stone-200 bg-white hover:border-amber-300 p-2.5 cursor-pointer transition">
                                <input type="checkbox" id="detail-addon-outzone" class="mt-0.5 rounded border-stone-300 text-amber-600 focus:ring-amber-500">
                                <span class="leading-tight">
                                    <span class="block text-xs font-bold text-[#1C1917]">Mobilisasi Luar Zona</span>
                                    <span class="block text-[10.5px] text-stone-500 mt-0.5">+Rp 100.000 (Luar Malang Raya)</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Ringkasan Estimasi Sewa -->
                    <div class="rounded-xl bg-white/90 border border-stone-200/80 p-4 space-y-2.5">
                        <h3 class="text-xs font-extrabold text-[#1C1917]">Ringkasan Estimasi Sewa</h3>
                        <div class="space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-2 text-stone-600">
                                <span id="detail-summary-base-label">Sewa Armada (1 Hari)</span>
                                <span id="detail-summary-base" class="font-bold text-[#1C1917]">Rp {{ number_format($rp['price_self_drive'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-stone-600">
                                <span>Biaya Serah Terima</span>
                                <span id="detail-summary-location" class="font-bold text-[#1C1917]">Rp 0 (Gratis)</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-stone-600">
                                <span>Layanan Tambahan</span>
                                <span id="detail-summary-addons" class="font-bold text-[#1C1917]">Rp 0</span>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-stone-200/90 flex items-baseline justify-between gap-2">
                            <span class="text-xs font-bold text-stone-700">Total Estimasi</span>
                            <span id="detail-summary-total" class="text-xl font-extrabold text-amber-600">Rp {{ number_format($rp['price_self_drive'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Tombol Booking via WhatsApp -->
                    <a id="detail-btn-whatsapp"
                       href="https://wa.me/6283866123474"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] text-white text-xs sm:text-sm font-bold shadow-sm transition">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.49 0 .15 5.34.15 11.91c0 2.1.55 4.15 1.6 5.96L0 24l6.3-1.65a11.87 11.87 0 005.76 1.47h.01c6.57 0 11.91-5.34 11.91-11.91 0-3.18-1.24-6.17-3.46-8.43zM12.07 21.8h-.01a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.64-.24-.37a9.84 9.84 0 01-1.51-5.27c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.89 6.99c0 5.45-4.44 9.89-9.9 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>
                        <span>Booking via WhatsApp</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <p class="text-[11px] text-stone-500 text-center leading-relaxed">
                        Format pesanan otomatis terkirim ke Admin WhatsApp <strong>0838-6612-3474</strong> &bull; Proses Cepat &amp; Aman
                    </p>
                </div>
            </aside>
        </div>

        <!-- Section 02: Analisis Teknis & Transmisi (Grid 4 Kartu) -->
        <section class="mb-10">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-8 h-8 rounded-lg bg-amber-500 text-white font-bold flex items-center justify-center text-xs shadow-xs">02</div>
                <h2 class="text-lg sm:text-xl font-extrabold text-[#1C1917] tracking-tight">Analisis Teknis &amp; Transmisi</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Kartu 1: Sistem Transmisi -->
                <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs flex flex-col">
                    <div class="flex items-center gap-2 mb-2.5">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <h3 class="text-sm font-bold text-[#1C1917]">Sistem Transmisi</h3>
                    </div>
                    <p class="text-[11px] font-semibold text-amber-600 mb-2">{{ $caseStudy->transmission }}</p>
                    <p class="text-xs text-stone-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->tech_transmission }}</p>
                </div>

                <!-- Kartu 2: Performa Mesin -->
                <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs flex flex-col">
                    <div class="flex items-center gap-2 mb-2.5">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <h3 class="text-sm font-bold text-[#1C1917]">Performa Mesin</h3>
                    </div>
                    <p class="text-[11px] font-semibold text-amber-600 mb-2">{{ $caseStudy->engine }}</p>
                    <p class="text-xs text-stone-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->tech_engine }}</p>
                </div>

                <!-- Kartu 3: Konsumsi Bahan Bakar -->
                <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs flex flex-col">
                    <div class="flex items-center gap-2 mb-2.5">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h11M9 21V3m0 0L5 7m4-4l4 4m5 4v6a2 2 0 01-2 2h-1"/></svg>
                        <h3 class="text-sm font-bold text-[#1C1917]">Konsumsi Bahan Bakar</h3>
                    </div>
                    <p class="text-[11px] font-semibold text-amber-600 mb-2">{{ $caseStudy->fuel_type }}</p>
                    <p class="text-xs text-stone-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->tech_fuel }}</p>
                </div>

                <!-- Kartu 4: Sasis & Suspensi -->
                <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs flex flex-col">
                    <div class="flex items-center gap-2 mb-2.5">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l1.5-4.5A2 2 0 018.4 7h7.2a2 2 0 011.9 1.5L19 13M5 13h14v4a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H8v1a1 1 0 01-1 1H6a1 1 0 01-1-1v-4z"/></svg>
                        <h3 class="text-sm font-bold text-[#1C1917]">Sasis &amp; Suspensi</h3>
                    </div>
                    <p class="text-[11px] font-semibold text-amber-600 mb-2">{{ $caseStudy->drivetrain }}</p>
                    <p class="text-xs text-stone-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->tech_chassis }}</p>
                </div>
            </div>
        </section>

        <!-- Section 03: Evaluasi & Catatan Performa Unit -->
        <section class="mb-8">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-8 h-8 rounded-lg bg-amber-500 text-white font-bold flex items-center justify-center text-xs shadow-xs">03</div>
                <h2 class="text-lg sm:text-xl font-extrabold text-[#1C1917] tracking-tight">Evaluasi &amp; Catatan Performa Unit</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Daftar Kelebihan Utama (Nuansa Hijau Lembut) -->
                <div class="bg-emerald-600/55 rounded-2xl border border-emerald-500/80 p-6">
                    <h3 class="text-base font-extrabold text-[#1C1917] mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-100 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Kelebihan Utama
                    </h3>
                    <ul class="space-y-2.5">
                        @foreach(($caseStudy->pros ?? []) as $pro)
                            <li class="flex items-start gap-2.5 text-xs sm:text-sm text-stone-700 leading-relaxed">
                                <svg class="w-4 h-4 text-emerald-100 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $pro }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Daftar Tantangan & Catatan (Nuansa Kuning Lembut) -->
                <div class="bg-amber-50/65 rounded-2xl border border-amber-200/80 p-6">
                    <h3 class="text-base font-extrabold text-amber-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Tantangan &amp; Catatan
                    </h3>
                    <ul class="space-y-2.5">
                        @foreach(($caseStudy->cons ?? []) as $con)
                            <li class="flex items-start gap-2.5 text-xs sm:text-sm text-stone-700 leading-relaxed">
                                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>{{ $con }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Blok Biru Ringkasan Evaluasi Unit -->
            <div class="rounded-2xl bg-gradient-to-r from-[#1C1917] to-stone-800 text-white border-l-4 border-amber-500 p-6 sm:p-7 shadow-md shadow-stone-900/15">
                <h3 class="text-base sm:text-lg font-extrabold flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-amber-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    Ringkasan Evaluasi Unit
                </h3>
                <p class="text-xs sm:text-sm text-amber-50/95 leading-relaxed whitespace-pre-line">{{ $caseStudy->conclusion }}</p>
            </div>
        </section>

        <!-- Baris TAG TOPIK -->
        @if($caseStudy->tags->isNotEmpty())
            <div class="bg-white rounded-2xl border border-stone-200/80 px-5 py-4 mb-10 flex flex-wrap items-center gap-2 shadow-2xs">
                <span class="inline-flex items-center gap-1.5 mr-1 text-[11px] font-extrabold text-stone-500 uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    TAG TOPIK:
                </span>
                @foreach($caseStudy->tags as $tag)
                    <span class="px-3 py-1 rounded-full bg-amber-50/90 border border-amber-200 text-amber-600 text-xs font-semibold">
                        #{{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif

        <!-- Navigasi Bawah -->
        <div class="bg-white rounded-2xl border border-stone-200/80 p-6 sm:p-7 mb-12 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-xs">
            <div>
                <h3 class="text-base sm:text-lg font-extrabold text-[#1C1917]">Butuh informasi tambahan tentang {{ $caseStudy->name }}?</h3>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">Tim kami siap membantu konsultasi unit, jadwal sewa, dan rekomendasi rute di Malang Raya.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('home', ['topik' => 'Unit ' . $caseStudy->name]) }}#hubungi-kami"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs sm:text-sm shadow-xs transition">
                    Kirim Pertanyaan
                </a>
                <a href="{{ route('case-studies.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-[#1C1917] font-semibold text-xs sm:text-sm transition">
                    Kembali ke Daftar Unit Forklift &amp; Crane
                </a>
            </div>
        </div>

        <!-- Unit Forklift &amp; Crane Lainnya -->
        @if($related->isNotEmpty())
            <div>
                <h3 class="text-lg sm:text-xl font-extrabold text-[#1C1917] mb-5">Unit Forklift &amp; Crane Lainnya</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($related as $rel)
                        <a href="{{ route('case-studies.show', $rel->slug) }}"
                           class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden hover:border-amber-300 hover:shadow-sm transition group">
                            <div class="aspect-[16/10] bg-white p-3 flex items-center justify-center overflow-hidden border-b border-stone-100">
                                <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-contain group-hover:scale-103 transition duration-500">
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-bold text-amber-600">{{ $rel->segment }}</span>
                                <h4 class="font-bold text-[#1C1917] mt-1 group-hover:text-amber-700 transition">{{ $rel->name }}</h4>
                                <p class="text-xs text-stone-500 mt-1">{{ $rel->transmission }} &bull; {{ $rel->capacity }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const panel = document.getElementById('sewa-booking');
    if (!panel) return;

    let unit = {};
    try {
        unit = JSON.parse(panel.dataset.booking || '{}');
    } catch (_) {
        unit = {};
    }

    const WHATSAPP_NUMBER = '6283866123474';
    const pkgSelect = document.getElementById('detail-calc-package');
    const durationInput = document.getElementById('detail-calc-duration');
    const durationBadge = document.getElementById('detail-calc-duration-badge');
    const dateInput = document.getElementById('detail-calc-date');
    const locSelect = document.getElementById('detail-calc-location');
    const babySeatCb = document.getElementById('detail-addon-babyseat');
    const outZoneCb = document.getElementById('detail-addon-outzone');
    const waBtn = document.getElementById('detail-btn-whatsapp');
    const presetBtns = document.querySelectorAll('.detail-day-preset');

    const pkgLabels = {
        self_drive: { key: 'price_self_drive', label: 'Sewa Unit Harian / Shift (8 Jam)' },
        driver_bbm: { key: 'price_driver_bbm', label: 'All-In Unit + Operator & BBM' },
        weekly: { key: 'price_weekly_day', label: 'Paket Mingguan / Proyek (7 Hari)' },
    };

    function formatRupiah(num) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
    }

    function syncPresetButtons(days) {
        presetBtns.forEach((btn) => {
            const active = Number(btn.dataset.detailPreset) === days;
            btn.classList.toggle('bg-white', active);
            btn.classList.toggle('border-amber-500', active);
            btn.classList.toggle('text-amber-400', active);
            btn.classList.toggle('shadow-2xs', active);
            btn.classList.toggle('bg-stone-50', !active);
            btn.classList.toggle('border-stone-200', !active);
            btn.classList.toggle('text-stone-600', !active);
        });
    }

    function recalculate() {
        const pkgKey = pkgSelect?.value || 'self_drive';
        const pkg = pkgLabels[pkgKey] || pkgLabels.self_drive;
        const days = Math.max(1, Math.min(14, parseInt(durationInput?.value || '1', 10) || 1));

        if (durationBadge) durationBadge.textContent = `${days} Hari`;
        syncPresetButtons(days);

        const rate = Number(unit[pkg.key] || unit.price_self_drive || 350000);
        const baseTotal = rate * days;

        const selectedLoc = locSelect?.options[locSelect.selectedIndex];
        const locLabel = selectedLoc?.value || 'Area Industri Kota Malang';
        const locFee = Number(selectedLoc?.dataset?.fee || 0);

        let addonsTotal = 0;
        const addons = [];
        if (babySeatCb?.checked) {
            addonsTotal += 35000 * days;
            addons.push(`Rigger / Helper Lapangan (${days} hari)`);
        }
        if (outZoneCb?.checked) {
            addonsTotal += 100000;
            addons.push('Mobilisasi Luar Zona (Luar Malang Raya)');
        }

        const grandTotal = baseTotal + locFee + addonsTotal;

        const setTxt = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        };

        setTxt('detail-summary-base-label', `Sewa Armada (${days} Hari)`);
        setTxt('detail-summary-base', formatRupiah(baseTotal));
        setTxt('detail-summary-location', locFee === 0 ? 'Rp 0 (Gratis)' : formatRupiah(locFee));
        setTxt('detail-summary-addons', formatRupiah(addonsTotal));
        setTxt('detail-summary-total', formatRupiah(grandTotal));

        const lines = [
            'Halo Admin Rental Forklift dan Crane Malang, saya ingin konfirmasi ketersediaan & booking unit:',
            '',
            `• Unit Forklift/Crane: ${unit.name || '-'}`,
            `• Paket Layanan: ${pkg.label}`,
            `• Durasi Sewa: ${days} Hari`,
            `• Tanggal Mulai: ${dateInput?.value || '-'}`,
            `• Lokasi Serah Terima: ${locLabel}`,
            `• Layanan Tambahan: ${addons.length ? addons.join(', ') : 'Tidak ada'}`,
            `• Total Estimasi: ${formatRupiah(grandTotal)}`,
            '',
            'Mohon informasi ketersediaan unit tersebut. Terima kasih.',
        ];

        if (waBtn) {
            waBtn.href = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(lines.join('\n'))}`;
        }
    }

    presetBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const preset = btn.dataset.detailPreset;
            if (durationInput) durationInput.value = preset;
            if (preset === '7' && pkgSelect) pkgSelect.value = 'weekly';
            recalculate();
        });
    });

    [pkgSelect, durationInput, dateInput, locSelect, babySeatCb, outZoneCb].forEach((el) => {
        el?.addEventListener('input', recalculate);
        el?.addEventListener('change', recalculate);
    });

    recalculate();
});
</script>
@endpush
