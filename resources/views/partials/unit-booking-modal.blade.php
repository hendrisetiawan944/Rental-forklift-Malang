<!-- Modal Detail Unit: 1. Analisis Studi Kasus & Rute | 2. Kalkulator Sewa & Booking -->
<div id="unit-detail-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-slate-900/60 backdrop-blur-xs overflow-y-auto"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-unit-title">
    <div id="unit-modal-panel" class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl border border-slate-200/80 overflow-hidden my-auto">
        <!-- Header Biru Modal -->
        <div class="bg-blue-600 text-white px-5 sm:px-6 py-4 flex items-start justify-between gap-4">
            <div class="min-w-0">
                <p id="modal-unit-meta" class="text-[11px] font-semibold text-blue-100 tracking-wide uppercase truncate">
                    MPV / KELUARGA &bull; Pabrikan: Toyota &bull; Tahun: 2024
                </p>
                <div class="flex flex-wrap items-center gap-2.5 mt-1">
                    <h3 id="modal-unit-title" class="text-lg sm:text-xl font-extrabold tracking-tight text-white">
                        Nama Mobil
                    </h3>
                    <span id="modal-unit-rating" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white/15 border border-white/25 text-[11px] font-semibold text-white">
                        &#9733; 4.8 (120+ Sewa)
                    </span>
                </div>
            </div>
            <button type="button" id="close-unit-modal" aria-label="Tutup modal"
                    class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Bar 2 Tab Utama -->
        <div class="px-5 sm:px-6 border-b border-slate-200 bg-white flex items-center gap-6 overflow-x-auto">
            <button type="button" data-modal-tab="analysis"
                    class="modal-tab-btn py-3.5 text-xs sm:text-[13px] font-bold border-b-2 border-blue-600 text-blue-600 whitespace-nowrap transition cursor-pointer inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                1. Analisis Studi Kasus &amp; Rute
            </button>
            <button type="button" data-modal-tab="calculator"
                    class="modal-tab-btn py-3.5 text-xs sm:text-[13px] font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap transition cursor-pointer inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                2. Kalkulator Sewa &amp; Booking
            </button>
        </div>

        <!-- TAB 1: ANALISIS STUDI KASUS & RUTE -->
        <div id="modal-tab-analysis" class="p-5 sm:p-6 space-y-5 max-h-[75vh] overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                <!-- Foto Unit -->
                <div class="md:col-span-5 rounded-xl bg-slate-50 border border-slate-200/80 overflow-hidden aspect-[16/10] flex items-center justify-center">
                    <img id="modal-unit-image" src="/images/cars/innova-zenix.jpg" alt="Foto Unit"
                         onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                         class="w-full h-full object-cover">
                </div>

                <!-- Spesifikasi Ringkas -->
                <div class="md:col-span-7 space-y-3">
                    <p id="modal-unit-spec-tag" class="text-[11px] font-bold uppercase tracking-wider text-blue-600">
                        MPV / KELUARGA &bull; MANUAL / CVT &bull; 7 PENUMPANG
                    </p>
                    <p id="modal-unit-summary" class="text-xs sm:text-[13px] text-slate-600 leading-relaxed"></p>

                    <div class="grid grid-cols-3 gap-2.5 pt-1">
                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-2.5">
                            <span class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">BBM Aktual</span>
                            <span id="modal-unit-fuel" class="block text-xs sm:text-sm font-extrabold text-blue-600 mt-0.5 truncate">15,8 km/L</span>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-2.5">
                            <span class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Kapasitas</span>
                            <span id="modal-unit-capacity" class="block text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5 truncate">7 Penumpang</span>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-2.5">
                            <span class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Rute Terbaik</span>
                            <span id="modal-unit-route" class="block text-xs font-bold text-slate-900 mt-0.5 truncate">Malang &amp; Batu</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hasil Uji Performa & Suspensi Medan Malang-Batu -->
            <div class="rounded-xl bg-blue-50/60 border border-blue-100 p-4">
                <h4 class="text-xs sm:text-[13px] font-bold text-blue-900 flex items-center gap-2 mb-1.5">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Hasil Uji Performa &amp; Suspensi Medan Malang-Batu
                </h4>
                <p id="modal-unit-suspension" class="text-xs text-slate-600 leading-relaxed"></p>
            </div>

            <!-- Keunggulan Armada & Catatan Penggunaan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                    <h4 class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700 mb-2.5">Keunggulan Armada</h4>
                    <ul id="modal-unit-pros" class="space-y-2 text-xs text-slate-600"></ul>
                </div>

                <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                    <h4 class="text-[11px] font-extrabold uppercase tracking-wider text-amber-700 mb-2.5">Catatan Penggunaan</h4>
                    <ul id="modal-unit-cons" class="space-y-2 text-xs text-slate-600"></ul>
                </div>
            </div>

            <!-- Footer Tab 1 -->
            <div class="pt-4 border-t border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="block text-[11px] font-medium text-slate-500">Tarif Mulai (Lepas Kunci)</span>
                    <div class="flex items-baseline gap-1.5 mt-0.5">
                        <span id="modal-unit-start-price" class="text-lg sm:text-xl font-extrabold text-blue-600">Rp 350.000</span>
                        <span class="text-xs text-slate-500">/hari</span>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a id="modal-full-study-link" href="#"
                       class="px-3.5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                        Halaman Detail Lengkap
                    </a>
                    <button type="button" id="btn-go-calculator"
                            class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold shadow-sm transition cursor-pointer">
                        <span>Lanjut ke Kalkulator Sewa</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB 2: KALKULATOR SEWA & BOOKING -->
        <div id="modal-tab-calculator" class="hidden p-5 sm:p-6 max-h-[75vh] overflow-y-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Kolom Kiri: Form Kalkulator -->
                <div class="lg:col-span-7 space-y-4">
                    <!-- Paket Layanan Sewa -->
                    <div>
                        <label for="calc-package" class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Paket Layanan Sewa</label>
                        <select id="calc-package"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                            <option value="self_drive">Lepas Kunci Harian (24 Jam) — Terpopuler</option>
                            <option value="driver_bbm">Dengan Driver + BBM (12 Jam / Hari)</option>
                            <option value="weekly">Paket Mingguan / Dinas (Hemat 15%)</option>
                        </select>
                    </div>

                    <!-- Durasi Sewa (Slider + Pilihan Cepat) -->
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <label for="calc-duration" class="text-xs font-bold text-slate-700">Durasi Sewa</label>
                            <span id="calc-duration-badge" class="px-2.5 py-0.5 rounded-md bg-blue-600 text-white text-xs font-bold">1 Hari</span>
                        </div>
                        <input type="range" id="calc-duration" min="1" max="14" value="1"
                               class="w-full accent-blue-600 cursor-pointer">
                        <div class="flex items-center justify-between text-[11px] font-medium text-slate-500 mt-1.5">
                            <button type="button" data-preset-days="1" class="calc-day-preset hover:text-blue-600 cursor-pointer">1 Hari</button>
                            <button type="button" data-preset-days="7" class="calc-day-preset hover:text-blue-600 cursor-pointer">7 Hari (Mingguan)</button>
                            <button type="button" data-preset-days="14" class="calc-day-preset hover:text-blue-600 cursor-pointer">14 Hari</button>
                        </div>
                    </div>

                    <!-- Tanggal Mulai & Lokasi Serah Terima -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="calc-start-date" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Mulai Sewa</label>
                            <input type="date" id="calc-start-date"
                                   value="{{ now()->addDay()->format('Y-m-d') }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs sm:text-sm text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                        </div>
                        <div>
                            <label for="calc-location" class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Serah Terima</label>
                            <select id="calc-location"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs sm:text-sm text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                                <option value="Stasiun Kota Baru Malang" data-fee="0">Stasiun Kota Baru Malang (Gratis)</option>
                                <option value="Hotel / Alamat Dalam Kota Malang" data-fee="0">Hotel / Dalam Kota Malang (Gratis)</option>
                                <option value="Bandara Abdulrachman Saleh" data-fee="50000">Bandara Abd. Saleh (+Rp 50.000)</option>
                                <option value="Area Wisata Kota Batu" data-fee="50000">Area Kota Batu (+Rp 50.000)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Layanan Tambahan (Opsional) -->
                    <div>
                        <span class="block text-xs font-bold text-slate-700 mb-2">Layanan Tambahan (Opsional)</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="flex items-start gap-2.5 rounded-xl border border-slate-200 bg-white hover:border-blue-300 p-3 cursor-pointer transition">
                                <input type="checkbox" id="calc-addon-babyseat" class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="leading-tight">
                                    <span class="block text-xs font-bold text-slate-800">Child / Baby Seat</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">+Rp 35.000 / hari</span>
                                </span>
                            </label>
                            <label class="flex items-start gap-2.5 rounded-xl border border-slate-200 bg-white hover:border-blue-300 p-3 cursor-pointer transition">
                                <input type="checkbox" id="calc-addon-outzone" class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="leading-tight">
                                    <span class="block text-xs font-bold text-slate-800">Antar-Jemput Luar Zona</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">+Rp 100.000 (Surabaya / Juanda)</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Ringkasan Estimasi Sewa -->
                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-slate-50 border border-slate-200/90 p-5 space-y-4">
                        <h4 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Ringkasan Estimasi Sewa
                        </h4>

                        <div class="space-y-2.5 text-xs">
                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                <span id="calc-summary-base-label">Sewa armada (1 hari)</span>
                                <span id="calc-summary-base" class="font-bold text-slate-900">Rp 350.000</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                <span>Biaya antar titik lokasi</span>
                                <span id="calc-summary-location" class="font-bold text-slate-900">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                <span>Layanan tambahan</span>
                                <span id="calc-summary-addons" class="font-bold text-slate-900">Rp 0</span>
                            </div>
                        </div>

                        <div class="pt-3.5 border-t border-slate-200 flex items-baseline justify-between gap-2">
                            <span class="text-xs font-bold text-slate-700">Total Estimasi</span>
                            <span id="calc-summary-total" class="text-xl font-extrabold text-blue-600">Rp 350.000</span>
                        </div>

                        <a id="btn-booking-whatsapp"
                           href="https://wa.me/6283866123474"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] text-white text-xs sm:text-sm font-bold shadow-sm transition">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.49 0 .15 5.34.15 11.91c0 2.1.55 4.15 1.6 5.96L0 24l6.3-1.65a11.87 11.87 0 005.76 1.47h.01c6.57 0 11.91-5.34 11.91-11.91 0-3.18-1.24-6.17-3.46-8.43zM12.07 21.8h-.01a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.64-.24-.37a9.84 9.84 0 01-1.51-5.27c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.89 6.99c0 5.45-4.44 9.89-9.9 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>
                            <span>Booking via WhatsApp</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>

                        <p class="text-[11px] text-slate-500 text-center leading-relaxed">
                            Format pesan terisi otomatis ke WhatsApp <strong>0838-6612-3474</strong> untuk konfirmasi ketersediaan unit.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bar Perbandingan Unit Mengambang (Saat Checkbox Bandingkan Dipilih) -->
<div id="compare-floating-bar"
     class="fixed bottom-4 inset-x-4 z-40 hidden justify-center pointer-events-none">
    <div class="pointer-events-auto max-w-2xl w-full rounded-2xl bg-slate-900 text-white shadow-xl border border-slate-700/80 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <span id="compare-count-badge" class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">0</span>
            <p id="compare-names-text" class="text-xs font-medium text-slate-200 truncate">Pilih hingga 3 mobil untuk dibandingkan</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" id="btn-clear-compare"
                    class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-300 transition cursor-pointer">
                Reset
            </button>
            <button type="button" id="btn-open-compare-modal"
                    class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-xs font-semibold text-white transition cursor-pointer">
                Bandingkan &rarr;
            </button>
        </div>
    </div>
</div>

<!-- Modal Perbandingan Unit -->
<div id="compare-units-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs overflow-y-auto"
     role="dialog"
     aria-modal="true">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto">
        <div class="bg-blue-600 text-white px-5 py-4 flex items-center justify-between">
            <h3 class="text-base font-extrabold">Perbandingan Studi Kasus &amp; Tarif Unit</h3>
            <button type="button" id="close-compare-modal" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center cursor-pointer">&times;</button>
        </div>
        <div id="compare-modal-body" class="p-5 overflow-x-auto"></div>
    </div>
</div>
