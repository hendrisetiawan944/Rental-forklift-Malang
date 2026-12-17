@extends('layouts.public')

@section('title', 'Studi Kasus & Profil Lengkap: ' . $caseStudy->name . ' — Rental Mobil Malang')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center flex-wrap gap-2 text-xs sm:text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('case-studies.index') }}" class="hover:text-blue-600 transition">Unit Mobil</a>
            <span>/</span>
            <span class="text-slate-900 font-semibold">Detail {{ $caseStudy->name }}</span>
        </nav>

        <!-- Header Studi Kasus -->
        <div class="mb-8">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                @if($caseStudy->is_featured)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        Studi Kasus Unggulan
                    </span>
                @endif
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold">
                    {{ $caseStudy->segment }}
                </span>
                @if($caseStudy->status === 'draft')
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold">
                        Pratinjau Draft
                    </span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Studi Kasus &amp; Profil Lengkap: {{ $caseStudy->name }}
            </h1>

            <!-- Metadata -->
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 mt-4 text-xs sm:text-sm text-slate-500 pb-6 border-b border-slate-200">
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Penulis: <strong class="text-slate-700">{{ $caseStudy->author_name }}</strong></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Diperbarui: <strong class="text-slate-700">{{ $caseStudy->updated_at->translatedFormat('d F Y') }}</strong></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Kategori: <strong class="text-slate-700">{{ $caseStudy->category?->name ?? $caseStudy->segment }}</strong></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Waktu baca: <strong class="text-slate-700">{{ $caseStudy->read_time }} menit</strong></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span><strong class="text-slate-700">{{ number_format($caseStudy->views_count, 0, ',', '.') }}</strong> pembaca</span>
                </div>
            </div>
        </div>

        <!-- Foto Utama Kiri & Kotak Spesifikasi Ringkas Model Kanan -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-12 items-start">
            <div class="lg:col-span-7 space-y-5">
                <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm">
                    <img src="{{ $caseStudy->image_url }}"
                         alt="{{ $caseStudy->name }}"
                         fetchpriority="high"
                         decoding="async"
                         onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                         class="w-full aspect-[16/10] object-cover">
                </div>
                <div class="bg-blue-50/70 border border-blue-200/80 rounded-2xl p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700 mb-1.5">Ringkasan Eksekutif</p>
                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $caseStudy->summary }}</p>
                </div>
            </div>

            @php
                $rp = $caseStudy->rental_profile;
                $bookingConfig = [
                    'name' => $caseStudy->name,
                    'price_self_drive' => (int) $rp['price_self_drive'],
                    'price_driver_bbm' => (int) $rp['price_driver_bbm'],
                    'price_weekly_day' => (int) $rp['price_weekly_day'],
                ];
            @endphp
            <!-- Panel Kanan: Sewa & Booking (Kalkulator Sewa Terhubung Harga Database) -->
            <aside id="sewa-booking"
                   data-booking='@json($bookingConfig)'
                   class="lg:col-span-5 scroll-mt-24 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-6 py-4 bg-blue-600 text-white flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold tracking-tight">Sewa &amp; Booking</h2>
                        <p class="text-[11px] text-blue-100 mt-0.5">Kalkulator Sewa &amp; Estimasi Instan</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-200/40 text-emerald-50 text-[11px] font-bold shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                        Tersedia Hari Ini
                    </span>
                </div>

                <div class="p-5 sm:p-6 space-y-4">
                    <!-- Pilihan Paket Layanan Sewa -->
                    <div>
                        <label for="detail-calc-package" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Pilih Paket Layanan Sewa
                        </label>
                        <select id="detail-calc-package"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                            <option value="self_drive">Lepas Kunci Harian (24 Jam) &mdash; Rp {{ number_format($rp['price_self_drive'], 0, ',', '.') }}/hari</option>
                            <option value="driver_bbm">Dengan Driver + BBM (12 Jam) &mdash; Rp {{ number_format($rp['price_driver_bbm'], 0, ',', '.') }}/hari</option>
                            <option value="weekly">Paket Mingguan / Dinas (7 Hari) &mdash; Rp {{ number_format($rp['price_weekly_day'], 0, ',', '.') }}/hari</option>
                        </select>
                    </div>

                    <!-- Durasi Sewa -->
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5">
                        <div class="flex items-center justify-between mb-2">
                            <label for="detail-calc-duration" class="text-xs font-bold text-slate-700">Durasi Sewa</label>
                            <span id="detail-calc-duration-badge" class="px-2.5 py-0.5 rounded-md bg-blue-600 text-white text-xs font-bold">1 Hari</span>
                        </div>
                        <input type="range" id="detail-calc-duration" min="1" max="14" value="1"
                               class="w-full accent-blue-600 cursor-pointer">
                        <div class="flex items-center justify-between text-[11px] font-medium text-slate-500 mt-1.5">
                            <button type="button" data-detail-preset="1" class="detail-day-preset hover:text-blue-600 cursor-pointer">1 Hari</button>
                            <button type="button" data-detail-preset="3" class="detail-day-preset hover:text-blue-600 cursor-pointer">3 Hari</button>
                            <button type="button" data-detail-preset="7" class="detail-day-preset hover:text-blue-600 cursor-pointer">7 Hari (Mingguan)</button>
                            <button type="button" data-detail-preset="14" class="detail-day-preset hover:text-blue-600 cursor-pointer">14 Hari</button>
                        </div>
                    </div>

                    <!-- Tanggal Mulai & Lokasi Serah Terima -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="detail-calc-date" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Mulai Sewa</label>
                            <input type="date" id="detail-calc-date"
                                   value="{{ now()->addDay()->format('Y-m-d') }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs sm:text-sm text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                        </div>
                        <div>
                            <label for="detail-calc-location" class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Serah Terima</label>
                            <select id="detail-calc-location"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs sm:text-sm text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                                <option value="Stasiun Kota Baru Malang" data-fee="0">Stasiun Kota Baru (Gratis)</option>
                                <option value="Hotel / Dalam Kota Malang" data-fee="0">Hotel / Dalam Kota (Gratis)</option>
                                <option value="Bandara Abdulrachman Saleh" data-fee="50000">Bandara Abd. Saleh (+Rp 50rb)</option>
                                <option value="Area Wisata Kota Batu" data-fee="50000">Area Kota Batu (+Rp 50rb)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Layanan Tambahan Opsional -->
                    <div>
                        <span class="block text-xs font-bold text-slate-700 mb-2">Layanan Tambahan (Opsional)</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <label class="flex items-start gap-2 rounded-xl border border-slate-200 bg-white hover:border-blue-300 p-2.5 cursor-pointer transition">
                                <input type="checkbox" id="detail-addon-babyseat" class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="leading-tight">
                                    <span class="block text-xs font-bold text-slate-800">Child / Baby Seat</span>
                                    <span class="block text-[10.5px] text-slate-500 mt-0.5">+Rp 35.000 / hari</span>
                                </span>
                            </label>
                            <label class="flex items-start gap-2 rounded-xl border border-slate-200 bg-white hover:border-blue-300 p-2.5 cursor-pointer transition">
                                <input type="checkbox" id="detail-addon-outzone" class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="leading-tight">
                                    <span class="block text-xs font-bold text-slate-800">Antar Luar Zona</span>
                                    <span class="block text-[10.5px] text-slate-500 mt-0.5">+Rp 100.000 (Sby / Juanda)</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Ringkasan Estimasi Sewa -->
                    <div class="rounded-xl bg-slate-50 border border-slate-200/85 p-4 space-y-2.5">
                        <h3 class="text-xs font-extrabold uppercase tracking-wide text-slate-800">Ringkasan Estimasi Sewa</h3>
                        <div class="space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                <span id="detail-summary-base-label">Sewa armada (1 hari)</span>
                                <span id="detail-summary-base" class="font-bold text-slate-900">Rp {{ number_format($rp['price_self_drive'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                <span>Biaya antar titik lokasi</span>
                                <span id="detail-summary-location" class="font-bold text-slate-900">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                <span>Layanan tambahan</span>
                                <span id="detail-summary-addons" class="font-bold text-slate-900">Rp 0</span>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-slate-200 flex items-baseline justify-between gap-2">
                            <span class="text-xs font-bold text-slate-700">Total Estimasi</span>
                            <span id="detail-summary-total" class="text-xl font-extrabold text-blue-600">Rp {{ number_format($rp['price_self_drive'], 0, ',', '.') }}</span>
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
                    <p class="text-[11px] text-slate-500 text-center leading-relaxed">
                        Format pesanan otomatis terkirim ke Admin WhatsApp <strong>0838-6612-3474</strong> untuk konfirmasi ketersediaan unit.
                    </p>
                </div>
            </aside>
        </div>

        <!-- Section 1: Sejarah & Asal-usul Pabrikan -->
        <section class="mb-12">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-sm">01</div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Sejarah &amp; Asal-usul Pabrikan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-slate-900">Pendirian &amp; Tokoh</h3>
                        <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-xs font-bold">
                            {{ $caseStudy->founder }} ({{ $caseStudy->founded_year }})
                        </span>
                    </div>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $caseStudy->history_founding }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-slate-900">Evolusi Model</h3>
                        <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-bold">
                            Generasi &amp; Inovasi
                        </span>
                    </div>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $caseStudy->history_evolution }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Section 2: Analisis Teknis & Transmisi -->
        <section class="mb-12">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-sm">02</div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Analisis Teknis &amp; Transmisi</h2>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden divide-y divide-slate-200">
                <div class="grid grid-cols-1 md:grid-cols-12 p-6 gap-4">
                    <div class="md:col-span-3">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            Sistem Transmisi
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $caseStudy->transmission }}</p>
                    </div>
                    <div class="md:col-span-9 text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $caseStudy->tech_transmission }}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 p-6 gap-4 bg-slate-50/50">
                    <div class="md:col-span-3">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            Performa Mesin
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $caseStudy->engine }}</p>
                    </div>
                    <div class="md:col-span-9 text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $caseStudy->tech_engine }}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 p-6 gap-4">
                    <div class="md:col-span-3">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            Konsumsi Bahan Bakar
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $caseStudy->fuel_type }}</p>
                    </div>
                    <div class="md:col-span-9 text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $caseStudy->tech_fuel }}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 p-6 gap-4 bg-slate-50/50">
                    <div class="md:col-span-3">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            Sasis &amp; Suspensi
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $caseStudy->drivetrain }}</p>
                    </div>
                    <div class="md:col-span-9 text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $caseStudy->tech_chassis }}
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3: Temuan Studi Kasus (Kelebihan & Tantangan) -->
        <section class="mb-12">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-sm">03</div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Temuan Studi Kasus (Kelebihan &amp; Tantangan)</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Daftar Kelebihan -->
                <div class="bg-white rounded-2xl border border-emerald-200 p-6 shadow-xs">
                    <h3 class="text-lg font-bold text-emerald-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Kelebihan Utama
                    </h3>
                    <ul class="space-y-3">
                        @foreach(($caseStudy->pros ?? []) as $pro)
                            <li class="flex items-start gap-2.5 text-sm sm:text-base text-slate-700">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $pro }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Daftar Tantangan -->
                <div class="bg-white rounded-2xl border border-amber-200 p-6 shadow-xs">
                    <h3 class="text-lg font-bold text-amber-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Tantangan &amp; Catatan
                    </h3>
                    <ul class="space-y-3">
                        @foreach(($caseStudy->cons ?? []) as $con)
                            <li class="flex items-start gap-2.5 text-sm sm:text-base text-slate-700">
                                <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>{{ $con }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Kotak Kesimpulan Studi Kasus -->
            <div class="rounded-2xl bg-blue-600 text-white p-6 sm:p-8 shadow-sm">
                <h3 class="text-lg font-extrabold mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Kesimpulan Studi Kasus
                </h3>
                <p class="text-sm sm:text-base text-blue-50 leading-relaxed whitespace-pre-line">
                    {{ $caseStudy->conclusion }}
                </p>
            </div>
        </section>

        @if($caseStudy->tags->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2 mb-10">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 mr-1">Tag Topik:</span>
                @foreach($caseStudy->tags as $tag)
                    <span class="px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-700">
                        #{{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif

        <!-- Box Ajakan Diskusi -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-xs mb-12">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Punya Pertanyaan Tentang {{ $caseStudy->name }}?</h3>
                <p class="text-sm text-slate-600 mt-1">
                    Diskusikan kebutuhan perjalanan, perbandingan performa, atau perawatan model ini bersama tim edukasi otomotif kami.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('home', ['topik' => 'Studi Kasus ' . $caseStudy->name]) }}#hubungi-kami"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-sm transition">
                    Kirim Pertanyaan
                </a>
                <a href="{{ route('case-studies.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-sm transition">
                    Kembali ke Daftar Unit Mobil
                </a>
            </div>
        </div>

        <!-- Studi Kasus Lainnya -->
        @if($related->isNotEmpty())
            <div>
                <h3 class="text-xl font-extrabold text-slate-900 mb-5">Studi Kasus Model Lainnya</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($related as $rel)
                        <a href="{{ route('case-studies.show', $rel->slug) }}"
                           class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-blue-300 hover:shadow-sm transition group">
                            <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                                <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-cover group-hover:scale-103 transition duration-500">
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-bold text-blue-600">{{ $rel->segment }}</span>
                                <h4 class="font-bold text-slate-900 mt-1 group-hover:text-blue-600 transition">{{ $rel->name }}</h4>
                                <p class="text-xs text-slate-500 mt-1">{{ $rel->transmission }} &bull; {{ $rel->capacity }}</p>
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

    const pkgLabels = {
        self_drive: { key: 'price_self_drive', label: 'Lepas Kunci Harian (24 Jam)' },
        driver_bbm: { key: 'price_driver_bbm', label: 'Dengan Driver + BBM (12 Jam / Hari)' },
        weekly: { key: 'price_weekly_day', label: 'Paket Mingguan / Dinas (7 Hari)' },
    };

    function formatRupiah(num) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
    }

    function recalculate() {
        const pkgKey = pkgSelect?.value || 'self_drive';
        const pkg = pkgLabels[pkgKey] || pkgLabels.self_drive;
        const days = Math.max(1, Math.min(14, parseInt(durationInput?.value || '1', 10) || 1));

        if (durationBadge) durationBadge.textContent = `${days} Hari`;

        const rate = Number(unit[pkg.key] || unit.price_self_drive || 350000);
        const baseTotal = rate * days;

        const selectedLoc = locSelect?.options[locSelect.selectedIndex];
        const locLabel = selectedLoc?.value || 'Stasiun Kota Baru Malang';
        const locFee = Number(selectedLoc?.dataset?.fee || 0);

        let addonsTotal = 0;
        const addons = [];
        if (babySeatCb?.checked) {
            addonsTotal += 35000 * days;
            addons.push(`Child / Baby Seat (${days} hari)`);
        }
        if (outZoneCb?.checked) {
            addonsTotal += 100000;
            addons.push('Antar-Jemput Luar Zona (Surabaya / Juanda)');
        }

        const grandTotal = baseTotal + locFee + addonsTotal;

        const setTxt = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        };

        setTxt('detail-summary-base-label', `Sewa armada (${days} hari)`);
        setTxt('detail-summary-base', formatRupiah(baseTotal));
        setTxt('detail-summary-location', formatRupiah(locFee));
        setTxt('detail-summary-addons', formatRupiah(addonsTotal));
        setTxt('detail-summary-total', formatRupiah(grandTotal));

        const lines = [
            'Halo Admin Rental Mobil Malang, saya ingin konfirmasi ketersediaan & booking unit:',
            '',
            `• Model Mobil: ${unit.name || '-'}`,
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

    document.querySelectorAll('.detail-day-preset').forEach((btn) => {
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
