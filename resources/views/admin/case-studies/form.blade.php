@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Studi Kasus: ' . $caseStudy->name : 'Tambah Studi Kasus Mobil')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="font-medium text-amber-400 hover:text-amber-400">Dashboard</a>
    <span class="mx-1 text-slate-400">/</span>
    <a href="{{ route('admin.case-studies.index') }}" class="font-medium text-amber-400 hover:text-amber-400">Studi Kasus</a>
    <span class="mx-1 text-slate-400">/</span>
    <span class="font-semibold text-slate-200">{{ $isEdit ? 'Edit ' . $caseStudy->name : 'Tambah Baru' }}</span>
@endsection

@section('content')
    @php
        $prosItems = old('pros', $caseStudy->pros ?: ['']);
        $consItems = old('cons', $caseStudy->cons ?: ['']);
        $selectedTags = old('tags', $isEdit ? $caseStudy->tags->pluck('id')->all() : []);
        $storedCsAuthor = $isEdit ? $caseStudy->author_name : null;
<<<<<<< HEAD
        $selectedCsAuthor = old('author_name', $storedCsAuthor ?: 'Admin Rental Mobil Malang');
        $csAuthorOptions = ['Admin Rental Mobil Malang'];
=======
        $selectedCsAuthor = old('author_name', $storedCsAuthor ?: 'Admin Forklift Malang');
        $csAuthorOptions = ['Admin Forklift Malang'];
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
        if ($isEdit && $storedCsAuthor && ! in_array($storedCsAuthor, $csAuthorOptions, true)) {
            $csAuthorOptions[] = $storedCsAuthor;
        }
    @endphp

    <form id="case-study-form"
          method="POST"
          action="{{ $isEdit ? route('admin.case-studies.update', $caseStudy) : route('admin.case-studies.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- Header Halaman + Tombol Aksi Kanan Atas -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
            <div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight">
                    {{ $isEdit ? 'Edit Studi Kasus: ' . $caseStudy->name : 'Tambah Studi Kasus Mobil Baru' }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-0.5">
                    {{ $isEdit ? 'Perbarui informasi sejarah pabrikan, pendiri, spesifikasi teknis, tipe transmisi, dan analisis temuan studi kasus.' : 'Lengkapi informasi profil mobil, sejarah pabrikan, spesifikasi teknis, transmisi, serta kelebihan dan tantangan studi kasus.' }}
                </p>
            </div>

            <div class="flex items-center gap-2.5 self-start md:self-center shrink-0">
                @if($isEdit)
                    <a href="{{ route('case-studies.show', $caseStudy->slug) }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-[#1E293B] text-xs font-semibold text-slate-200 transition">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Pratinjau Halaman
                    </a>
                @else
                    <a href="{{ route('admin.case-studies.index') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-[#1E293B] text-xs font-semibold text-slate-200 transition">
                        &larr; Daftar Studi Kasus
                    </a>
                @endif

                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Studi Kasus' }}
                </button>
            </div>
        </div>

        <!-- Navigasi Bagian (Smooth Jump Tabs) -->
        <div class="mb-5">
            <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-xl bg-slate-700/90 border border-slate-700/80" id="section-nav-tabs">
                <a href="#sec-informasi" data-target="sec-informasi"
                   class="sec-nav-link px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#1E293B] text-amber-400 shadow-xs transition">
                    1. Informasi Umum &amp; Foto
                </a>
                <a href="#sec-sejarah" data-target="sec-sejarah"
                   class="sec-nav-link px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:text-white transition">
                    2. Sejarah &amp; Pabrikan
                </a>
                <a href="#sec-teknis" data-target="sec-teknis"
                   class="sec-nav-link px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:text-white transition">
                    3. Spesifikasi Teknis
                </a>
                <a href="#sec-temuan" data-target="sec-temuan"
                   class="sec-nav-link px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:text-white transition">
                    4. Temuan &amp; Analisis
                </a>
            </div>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-xs sm:text-sm text-red-700">
                <p class="font-bold mb-1">Mohon periksa kembali isian formulir berikut:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tata Letak 2 Kolom (Kiri 8 Kolom, Kanan 4 Kolom) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start pb-6">
            <!-- KOLOM KIRI UTAMA -->
            <div class="lg:col-span-8 space-y-5">
                <!-- BAGIAN 1: Informasi Umum & Profil Mobil -->
                <section id="sec-informasi" class="scroll-mt-24 bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs p-5 sm:p-6">
                    <h2 class="text-base font-bold text-white mb-4">1. Informasi Umum &amp; Profil Mobil</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-3.5">
                        <div>
                            <label for="cs-name" class="block text-[11px] font-semibold text-slate-400 mb-1">Nama Model Mobil</label>
                            <input type="text" id="cs-name" name="name" value="{{ old('name', $caseStudy->name) }}" required
                                   placeholder="Contoh: Toyota Innova Zenix"
                                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                        </div>

                        <div>
                            <label for="cs-brand" class="block text-[11px] font-semibold text-slate-400 mb-1">Merk / Brand</label>
                            <input type="text" id="cs-brand" name="brand" value="{{ old('brand', $caseStudy->brand) }}" required
                                   placeholder="Contoh: Toyota"
                                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                        </div>

                        <div>
                            <label for="cs-segment" class="block text-[11px] font-semibold text-slate-400 mb-1">Tipe / Segmen</label>
                            <select id="cs-segment" name="segment" required
                                    class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                                @foreach($segments as $seg)
                                    <option value="{{ $seg }}" {{ old('segment', $caseStudy->segment) === $seg ? 'selected' : '' }}>{{ $seg }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="cs-capacity" class="block text-[11px] font-semibold text-slate-400 mb-1">Kapasitas</label>
                            <input type="text" id="cs-capacity" name="capacity" value="{{ old('capacity', $caseStudy->capacity) }}" required
                                   placeholder="Contoh: 7 Penumpang"
                                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                        </div>

                        <div>
                            <label for="cs-drivetrain" class="block text-[11px] font-semibold text-slate-400 mb-1">Penggerak</label>
                            <input type="text" id="cs-drivetrain" name="drivetrain" value="{{ old('drivetrain', $caseStudy->drivetrain) }}" required
                                   placeholder="Contoh: FWD (Penggerak Roda Depan)"
                                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                        </div>

                        <div>
                            <label for="cs-engine" class="block text-[11px] font-semibold text-slate-400 mb-1">Mesin</label>
                            <input type="text" id="cs-engine" name="engine" value="{{ old('engine', $caseStudy->engine) }}" required
                                   placeholder="Contoh: 2.0L M20A-FXS 4-Silinder Hybrid"
                                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                        </div>

                        <div>
                            <label for="cs-fuel" class="block text-[11px] font-semibold text-slate-400 mb-1">Bahan Bakar</label>
                            <input type="text" id="cs-fuel" name="fuel_type" value="{{ old('fuel_type', $caseStudy->fuel_type) }}" required
                                   placeholder="Contoh: Hybrid / Bensin"
                                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                        </div>

                        <div>
                            <label for="cs-category" class="block text-[11px] font-semibold text-slate-400 mb-1">Kategori Database</label>
                            <select id="cs-category" name="category_id"
                                    class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                                <option value="">Otomatis sesuai segmen</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (string) old('category_id', $caseStudy->category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="cs-rating" class="block text-[11px] font-semibold text-slate-400 mb-1">Rating Studi Kasus (1–5)</label>
                            <input type="number" step="0.1" min="1" max="5" id="cs-rating" name="rating" value="{{ old('rating', $caseStudy->rating) }}" required
                                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="cs-read-time" class="block text-[11px] font-semibold text-slate-400 mb-1">Waktu Baca (mnt)</label>
                                <input type="number" min="1" max="60" id="cs-read-time" name="read_time" value="{{ old('read_time', $caseStudy->read_time) }}" required
                                       class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2 text-sm text-white focus:border-amber-500 outline-none">
                            </div>
                            <div>
                                <label for="cs-author" class="block text-[11px] font-semibold text-slate-400 mb-1">Penulis / Author</label>
                                <select id="cs-author" name="author_name" required
                                        class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-2.5 py-2 text-sm text-white focus:border-amber-500 outline-none">
                                    @foreach($csAuthorOptions as $authorOption)
                                        <option value="{{ $authorOption }}" {{ $selectedCsAuthor === $authorOption ? 'selected' : '' }}>
                                            {{ $authorOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="md:col-span-2 rounded-xl bg-amber-950/50 border border-amber-800 p-4 mt-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <div>
                                    <h3 class="text-xs font-bold text-[#F1F5F9] uppercase tracking-wide">Tarif Sewa &amp; Paket Layanan (Rp)</h3>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Nilai harga langsung tampil pada kartu mobil, toggle paket, kalkulator sewa, dan booking WhatsApp.</p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#1E293B] border border-amber-700/80 text-[10px] font-semibold text-amber-400">
                                    Terhubung ke Beranda
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                                <div>
                                    <label for="cs-price-self" class="block text-[11px] font-semibold text-slate-300 mb-1">
                                        Lepas Kunci / 24 Jam (Rp)
                                    </label>
                                    <input type="number" min="0" step="5000" id="cs-price-self" name="price_self_drive"
                                           value="{{ old('price_self_drive', $caseStudy->price_self_drive) }}"
                                           placeholder="Contoh: 350000"
                                           class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                                </div>

                                <div>
                                    <label for="cs-price-driver" class="block text-[11px] font-semibold text-slate-300 mb-1">
                                        + Driver &amp; BBM / 12 Jam (Rp)
                                    </label>
                                    <input type="number" min="0" step="5000" id="cs-price-driver" name="price_driver_bbm"
                                           value="{{ old('price_driver_bbm', $caseStudy->price_driver_bbm) }}"
                                           placeholder="Contoh: 625000"
                                           class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                                </div>

                                <div>
                                    <label for="cs-price-weekly" class="block text-[11px] font-semibold text-slate-300 mb-1">
                                        Paket Mingguan / 7 Hari (Rp / hari)
                                    </label>
                                    <input type="number" min="0" step="5000" id="cs-price-weekly" name="price_weekly_day"
                                           value="{{ old('price_weekly_day', $caseStudy->price_weekly_day) }}"
                                           placeholder="Contoh: 300000"
                                           class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label for="cs-summary" class="block text-[11px] font-semibold text-slate-400 mb-1">Ringkasan Analisis (Tampil di Kartu Beranda &amp; Ringkasan Eksekutif)</label>
                            <textarea id="cs-summary" name="summary" rows="2" required
                                      placeholder="Ringkasan singkat keunggulan dan karakter utama model mobil..."
                                      class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-[#F1F5F9] leading-relaxed focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">{{ old('summary', $caseStudy->summary) }}</textarea>
                        </div>

                        <input type="hidden" name="slug" value="{{ old('slug', $caseStudy->slug) }}">
                    </div>
                </section>

                <!-- BAGIAN 2: Sejarah & Pabrikan -->
                <section id="sec-sejarah" class="scroll-mt-24 bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs p-5 sm:p-6">
                    <h2 class="text-base font-bold text-white mb-4">2. Sejarah &amp; Pabrikan</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-3.5">
                        <div>
                            <label for="cs-founder" class="block text-[11px] font-semibold text-slate-400 mb-1">Didirikan Oleh (Pendiri)</label>
                            <input type="text" id="cs-founder" name="founder" value="{{ old('founder', $caseStudy->founder) }}" required
                                   placeholder="Contoh: Kiichiro Toyoda"
                                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                        </div>

                        <div>
                            <label for="cs-founded-year" class="block text-[11px] font-semibold text-slate-400 mb-1">Tahun Berdiri</label>
                            <input type="text" id="cs-founded-year" name="founded_year" value="{{ old('founded_year', $caseStudy->founded_year) }}" required
                                   placeholder="Contoh: 1937"
                                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                        </div>

                        <div>
                            <label for="cs-history-founding" class="block text-[11px] font-semibold text-slate-400 mb-1">Sejarah Pendirian &amp; Asal-usul Pabrikan</label>
                            <textarea id="cs-history-founding" name="history_founding" rows="5" required
                                      placeholder="Ceritakan asal-usul pabrikan, tokoh pendiri, dan filosofinya..."
                                      class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2.5 text-sm text-[#F1F5F9] leading-relaxed focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">{{ old('history_founding', $caseStudy->history_founding) }}</textarea>
                        </div>

                        <div>
                            <label for="cs-history-evolution" class="block text-[11px] font-semibold text-slate-400 mb-1">Evolusi Model di Indonesia</label>
                            <textarea id="cs-history-evolution" name="history_evolution" rows="5" required
                                      placeholder="Ceritakan perkembangan generasi model dari awal hingga versi terbaru..."
                                      class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2.5 text-sm text-[#F1F5F9] leading-relaxed focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">{{ old('history_evolution', $caseStudy->history_evolution) }}</textarea>
                        </div>
                    </div>
                </section>

                <!-- BAGIAN 3: Sistem Transmisi & Spesifikasi Teknis -->
                <section id="sec-teknis" class="scroll-mt-24 bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs p-5 sm:p-6">
                    <h2 class="text-base font-bold text-white mb-4">3. Sistem Transmisi &amp; Spesifikasi Teknis</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-3.5">
                        <div class="space-y-3.5">
                            <div>
                                <label for="cs-transmission" class="block text-[11px] font-semibold text-slate-400 mb-1">Jenis Transmisi</label>
                                <input type="text" id="cs-transmission" name="transmission" value="{{ old('transmission', $caseStudy->transmission) }}" required
                                       placeholder="Contoh: e-CVT / CVT 10-Speed"
                                       class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2 text-sm text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                            </div>

                            <div>
                                <label for="cs-tech-engine" class="block text-[11px] font-semibold text-slate-400 mb-1">Analisis Performa Mesin</label>
                                <textarea id="cs-tech-engine" name="tech_engine" rows="4" required
                                          placeholder="Jelaskan tenaga puncak, torsi, dan responsivitas mesin..."
                                          class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2.5 text-sm text-[#F1F5F9] leading-relaxed focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">{{ old('tech_engine', $caseStudy->tech_engine) }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-3.5">
                            <div>
                                <label for="cs-tech-transmission" class="block text-[11px] font-semibold text-slate-400 mb-1">Detail Sistem Transmisi</label>
                                <textarea id="cs-tech-transmission" name="tech_transmission" rows="3" required
                                          placeholder="Jelaskan mekanisme transmisi, mode berkendara, dan kehalusan perpindahan..."
                                          class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2.5 text-sm text-[#F1F5F9] leading-relaxed focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">{{ old('tech_transmission', $caseStudy->tech_transmission) }}</textarea>
                            </div>

                            <div>
                                <label for="cs-tech-fuel" class="block text-[11px] font-semibold text-slate-400 mb-1">Konsumsi Bahan Bakar</label>
                                <textarea id="cs-tech-fuel" name="tech_fuel" rows="3" required
                                          placeholder="Jelaskan rata-rata konsumsi BBM rute dalam kota, tol, dan efisiensi..."
                                          class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2.5 text-sm text-[#F1F5F9] leading-relaxed focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">{{ old('tech_fuel', $caseStudy->tech_fuel) }}</textarea>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label for="cs-tech-chassis" class="block text-[11px] font-semibold text-slate-400 mb-1">Sasis &amp; Suspensi</label>
                            <textarea id="cs-tech-chassis" name="tech_chassis" rows="3" required
                                      placeholder="Jelaskan platform rangka/monokok, suspensi depan-belakang, dan kenyamanan berkendara..."
                                      class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2.5 text-sm text-[#F1F5F9] leading-relaxed focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">{{ old('tech_chassis', $caseStudy->tech_chassis) }}</textarea>
                        </div>
                    </div>
                </section>

                <!-- BAGIAN 4: Temuan & Analisis (Kesimpulan & Tag Topik) -->
                <section id="sec-temuan" class="scroll-mt-24 bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs p-5 sm:p-6 space-y-4">
                    <h2 class="text-base font-bold text-white">4. Temuan &amp; Kesimpulan Studi Kasus</h2>

                    <div>
                        <label for="cs-conclusion" class="block text-[11px] font-semibold text-slate-400 mb-1">Kesimpulan Studi Kasus</label>
                        <textarea id="cs-conclusion" name="conclusion" rows="4" required
                                  placeholder="Tuliskan kesimpulan akhir hasil studi kasus dan rekomendasi pemakaian kendaraan..."
                                  class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2.5 text-sm text-[#F1F5F9] leading-relaxed focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">{{ old('conclusion', $caseStudy->conclusion) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-400 mb-2">Tag Topik Terkait</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($tags as $tag)
                                <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-700 bg-[#1E293B]/70 hover:border-amber-300 text-xs font-medium text-slate-200 cursor-pointer transition">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                           {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}
                                           class="rounded border-slate-600 text-amber-400 focus:ring-amber-500">
                                    <span>#{{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </section>
            </div>

            <!-- KOLOM KANAN: Foto Utama, Kelebihan & Kekurangan, Status Publikasi -->
            <div class="lg:col-span-4 space-y-5">
                <!-- Card 1: Foto Utama Studi Kasus -->
                <div class="bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs p-5">
                    <h3 class="text-sm font-bold text-white mb-3.5">Foto Utama Studi Kasus</h3>

                    <div class="flex items-start gap-3.5">
                        <div id="cs-photo-trigger"
                             class="w-28 h-20 rounded-xl overflow-hidden border border-slate-700 bg-slate-700 shrink-0 cursor-pointer hover:opacity-90 transition">
                            <img id="cs-image-preview"
                                 src="{{ $isEdit && $caseStudy->featured_image ? $caseStudy->image_url : '/images/cars/innova-zenix.jpg' }}"
                                 data-default-src="{{ $isEdit && $caseStudy->featured_image ? $caseStudy->image_url : '/images/cars/innova-zenix.jpg' }}"
                                 alt="Foto Utama Studi Kasus"
                                 onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                                 class="w-full h-full object-cover">
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" id="btn-change-photo"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-[#1E293B] text-xs font-semibold text-slate-200 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Ganti Foto
                                </button>
                                <button type="button" id="btn-reset-photo"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-red-200/80 bg-[#1E293B] hover:bg-red-50 text-xs font-semibold text-red-600 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-2">Otomatis dikompres ke maks 1100 px (JPEG) agar unggah &amp; simpan lebih cepat.</p>
                            <p id="cs-image-status" class="hidden text-[11px] font-medium text-emerald-700 mt-1"></p>
                        </div>
                    </div>

                    <input type="file" name="featured_image" id="cs-image-input" accept="image/jpeg,image/png,image/webp" class="hidden">
                </div>

                <!-- Card 2: Kelebihan & Kekurangan (Hasil Studi) -->
                <div class="bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs p-5 space-y-5">
                    <h3 class="text-sm font-bold text-white">Kelebihan &amp; Kekurangan (Hasil Studi)</h3>

                    <!-- Daftar Kelebihan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-200 mb-2">Kelebihan</label>
                        <div id="pros-container" class="space-y-2">
                            @foreach($prosItems as $pro)
                                <div class="flex items-center gap-2 rounded-lg border border-slate-700 bg-[#1E293B] px-2.5 py-1.5 focus-within:border-amber-500 focus-within:ring-2 focus-within:ring-amber-500/15 transition">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <input type="text" name="pros[]" value="{{ $pro }}" placeholder="Tuliskan poin kelebihan utama..."
                                           class="flex-1 bg-transparent text-xs text-[#F1F5F9] outline-none py-0.5">
                                    <button type="button" onclick="this.parentElement.remove()" title="Hapus poin"
                                            class="text-slate-400 hover:text-red-600 text-sm leading-none px-1 cursor-pointer">&times;</button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addFindingRow('pros')"
                                class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-amber-400 hover:text-amber-400 cursor-pointer">
                            + Tambah Kelebihan
                        </button>
                    </div>

                    <!-- Daftar Tantangan -->
                    <div class="pt-3 border-t border-slate-100">
                        <label class="block text-xs font-bold text-slate-200 mb-2">Tantangan</label>
                        <div id="cons-container" class="space-y-2">
                            @foreach($consItems as $con)
                                <div class="flex items-center gap-2 rounded-lg border border-slate-700 bg-[#1E293B] px-2.5 py-1.5 focus-within:border-amber-500 focus-within:ring-2 focus-within:ring-amber-500/15 transition">
                                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    <input type="text" name="cons[]" value="{{ $con }}" placeholder="Tuliskan poin tantangan / kekurangan..."
                                           class="flex-1 bg-transparent text-xs text-[#F1F5F9] outline-none py-0.5">
                                    <button type="button" onclick="this.parentElement.remove()" title="Hapus poin"
                                            class="text-slate-400 hover:text-red-600 text-sm leading-none px-1 cursor-pointer">&times;</button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addFindingRow('cons')"
                                class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-amber-400 hover:text-amber-400 cursor-pointer">
                            + Tambah Tantangan
                        </button>
                    </div>
                </div>

                <!-- Card 3: Pengaturan Publikasi -->
                <div class="bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs p-5 space-y-4">
                    <h3 class="text-sm font-bold text-white">Pengaturan Publikasi</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="cs-status" class="block text-[11px] font-semibold text-slate-400 mb-1">Status</label>
                            <select id="cs-status" name="status"
                                    class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-2.5 py-2 text-xs font-semibold text-[#F1F5F9] focus:border-amber-500 outline-none">
                                <option value="published" {{ old('status', $caseStudy->status ?: 'published') === 'published' ? 'selected' : '' }}>Terbit (Publik)</option>
                                <option value="draft" {{ old('status', $caseStudy->status) === 'draft' ? 'selected' : '' }}>Draft (Arsip)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-slate-400 mb-1">Tanggal Publikasi</label>
                            <input type="text" readonly
                                   value="{{ optional($caseStudy->published_at ?? now())->translatedFormat('d F Y') }}"
                                   class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2 text-xs font-medium text-slate-200 outline-none">
                        </div>
                    </div>

                    <label for="cs-is-featured" class="flex items-center justify-between gap-3 pt-2 border-t border-slate-100 cursor-pointer">
                        <span class="text-xs font-semibold text-slate-200">Tampilkan di Unggulan Beranda</span>
                        <span class="relative inline-flex items-center shrink-0">
                            <input type="checkbox" id="cs-is-featured" name="is_featured" value="1"
                                   {{ old('is_featured', $caseStudy->is_featured) ? 'checked' : '' }}
                                   class="sr-only peer">
                            <span class="w-10 h-5.5 bg-slate-600 rounded-full peer peer-checked:bg-amber-500 transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-[#1E293B] after:rounded-full after:h-4.5 after:w-4.5 after:shadow-xs after:transition-all peer-checked:after:translate-x-[18px]"></span>
                        </span>
                    </label>

                    <!-- Tombol Aksi Publikasi -->
                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                        <a href="{{ route('admin.case-studies.index') }}"
                           class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-[#1E293B] text-xs font-semibold text-slate-200 transition">
                            Batal
                        </a>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" id="btn-cs-draft"
                                    class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-slate-700 text-xs font-semibold text-slate-200 transition cursor-pointer">
                                Simpan ke Draft
                            </button>
                            <button type="button" id="btn-cs-publish"
                                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                                <span>Simpan &amp; Publikasikan</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
@include('partials.image-compressor')
<script>
function addFindingRow(type) {
    const isPro = type === 'pros';
    const container = document.getElementById(isPro ? 'pros-container' : 'cons-container');
    const icon = isPro
        ? '<svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
        : '<svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';

    const row = document.createElement('div');
    row.className = 'flex items-center gap-2 rounded-lg border border-slate-700 bg-[#1E293B] px-2.5 py-1.5 focus-within:border-amber-500 focus-within:ring-2 focus-within:ring-amber-500/15 transition';
    row.innerHTML = `${icon}<input type="text" name="${isPro ? 'pros[]' : 'cons[]'}" placeholder="${isPro ? 'Tuliskan poin kelebihan utama...' : 'Tuliskan poin tantangan / kekurangan...'}" class="flex-1 bg-transparent text-xs text-[#F1F5F9] outline-none py-0.5"><button type="button" onclick="this.parentElement.remove()" title="Hapus poin" class="text-slate-400 hover:text-red-600 text-sm leading-none px-1 cursor-pointer">&times;</button>`;
    container.appendChild(row);
    row.querySelector('input')?.focus();
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('case-study-form');
    const statusSelect = document.getElementById('cs-status');
    const imgInput = document.getElementById('cs-image-input');
    const imgPreview = document.getElementById('cs-image-preview');
    const imgStatus = document.getElementById('cs-image-status');
    let pendingCompression = null;

    function triggerSubmit(statusValue, clickedBtn) {
        if (statusSelect && statusValue) statusSelect.value = statusValue;
        if (form) form._activeSubmitter = clickedBtn;
        if (pendingCompression) {
            pendingCompression.finally(() => form?.requestSubmit());
        } else {
            form?.requestSubmit();
        }
    }

    // Bottom action bar handlers (instan tanpa delay buatan)
    document.getElementById('btn-cs-draft')?.addEventListener('click', (e) => {
        triggerSubmit('draft', e.currentTarget);
    });

    document.getElementById('btn-cs-publish')?.addEventListener('click', (e) => {
        triggerSubmit('published', e.currentTarget);
    });

    // Photo controls + kompresi otomatis HTML5 Canvas
    document.getElementById('btn-change-photo')?.addEventListener('click', () => imgInput?.click());
    document.getElementById('cs-photo-trigger')?.addEventListener('click', () => imgInput?.click());
    document.getElementById('btn-reset-photo')?.addEventListener('click', () => {
        pendingCompression = null;
        if (imgInput) imgInput.value = '';
        if (imgPreview) imgPreview.src = imgPreview.dataset.defaultSrc;
        if (imgStatus) {
            imgStatus.textContent = '';
            imgStatus.classList.add('hidden');
        }
    });

    imgInput?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;

        if (imgPreview) imgPreview.src = URL.createObjectURL(file);
        if (imgStatus) {
            imgStatus.textContent = 'Mengompres gambar...';
            imgStatus.classList.remove('hidden', 'text-emerald-700');
            imgStatus.classList.add('text-amber-400');
        }

        pendingCompression = window.compressImageInputFile(file, imgInput, { maxWidth: 1100, quality: 0.78 })
            .then((result) => {
                if (result?.file && imgPreview) {
                    imgPreview.src = URL.createObjectURL(result.file);
                }
                if (imgStatus && result) {
                    const before = window.formatFileSize(result.originalSize);
                    const after = window.formatFileSize(result.compressedSize);
                    imgStatus.textContent = result.compressed
                        ? `Siap diunggah: ${before} → ${after} (${result.width}px)`
                        : `Siap diunggah: ${after}`;
                    imgStatus.classList.remove('text-amber-400');
                    imgStatus.classList.add('text-emerald-700');
                }
            })
            .finally(() => {
                pendingCompression = null;
            });
    });

    // Section navigation active state
    const navLinks = document.querySelectorAll('.sec-nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            navLinks.forEach(item => {
                const active = item === link;
                item.classList.toggle('bg-[#1E293B]', active);
                item.classList.toggle('text-amber-400', active);
                item.classList.toggle('shadow-xs', active);
                item.classList.toggle('font-semibold', active);
                item.classList.toggle('text-slate-300', !active);
                item.classList.toggle('font-medium', !active);
            });
        });
    });
});
</script>
@endpush
