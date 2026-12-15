@extends('layouts.public')

@section('title', 'Rental Mobil Malang — Studi Kasus & Edukasi Otomotif')

@section('content')
    <!-- 1. HERO SECTION -->
    <section class="bg-white border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Kiri: Konten Hero -->
                <div class="lg:col-span-6 space-y-5">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 border border-slate-200/80 text-slate-600 text-[10px] font-bold tracking-wider uppercase">
                        <svg class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        PLATFORM EDUKASI &amp; STUDI KASUS OTOMOTIF TERBAIK
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[2.65rem] font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                        Studi Kasus &amp; Analisis Mendalam Berbagai Model Mobil
                    </h1>

                    <p class="text-sm sm:text-[15px] text-slate-600 leading-relaxed max-w-xl">
                        Pelajari sejarah, tokoh pendiri, tahun berdiri pabrikan, spesifikasi teknis, transmisi matic/manual, performa, serta ulasan mendalam setiap model mobil legendaris.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="#studi-kasus-populer"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs sm:text-sm shadow-xs transition">
                            Jelajahi Studi Kasus
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('case-studies.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-white hover:bg-slate-50 text-slate-800 font-semibold text-xs sm:text-sm border border-slate-200 transition">
                            Lihat Daftar Mobil
                        </a>
                    </div>

                    <!-- Daftar Poin Keunggulan -->
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-2 text-xs text-slate-600 font-medium">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Sejarah &amp; Asal-Usul
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Analisis Teknis &amp; Transmisi
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Kelebihan &amp; Tantangan
                        </span>
                    </div>
                </div>

                <!-- Kanan: Foto Mobil Hero -->
                <div class="lg:col-span-6">
                    <div class="rounded-2xl overflow-hidden border border-slate-200/80 bg-slate-100 shadow-sm">
                        <img src="/images/hero-car.jpg"
                             alt="Model Mobil Studi Kasus Rental Mobil Malang"
                             onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='/images/cars/innova-zenix.jpg';}else{this.onerror=null;this.src='/images/fallback-car.svg';}"
                             class="w-full h-[270px] sm:h-[340px] object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. SECTION STUDI KASUS MOBIL POPULER -->
    <section id="studi-kasus-populer" class="bg-[#F8FAFC] border-b border-slate-200/70 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-5">
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Studi Kasus Mobil Populer</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Analisis mendalam sejarah, spesifikasi, transmisi, dan hasil uji performa mobil pilihan
                </p>
            </div>

            <!-- Filter Kategori / Segmen -->
            <div class="flex flex-wrap items-center gap-2 mb-7" id="segment-filter-bar">
                @foreach($segments as $seg)
                    <button type="button"
                            data-segment="{{ $seg }}"
                            class="segment-btn px-3.5 py-1.5 rounded-full text-xs font-semibold border transition cursor-pointer {{ $activeSegment === $seg ? 'bg-blue-600 text-white border-blue-600 shadow-xs' : 'bg-white text-slate-600 border-slate-200 hover:border-blue-300 hover:text-blue-600' }}">
                        {{ $seg }}
                    </button>
                @endforeach
            </div>

            <!-- Grid 3 Kartu Studi Kasus -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="case-studies-grid">
                @forelse($caseStudies as $cs)
                    <article data-segment="{{ $cs->segment }}"
                             class="case-study-card bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-md hover:border-blue-200 transition flex flex-col">
                        <a href="{{ route('case-studies.show', $cs->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img src="{{ $cs->image_url }}"
                                 alt="{{ $cs->name }}"
                                 onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                                 class="w-full h-full object-cover hover:scale-102 transition duration-500">
                        </a>

                        <div class="p-5 flex-1 flex flex-col">
                            <!-- Tag Segmen / Transmisi / Kapasitas -->
                            <div class="mb-2.5">
                                <span class="inline-block px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold uppercase tracking-wide">
                                    {{ $cs->segment }} &bull; {{ $cs->transmission }} &bull; {{ $cs->capacity }}
                                </span>
                            </div>

                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug">
                                <a href="{{ route('case-studies.show', $cs->slug) }}" class="hover:text-blue-600 transition">
                                    {{ $cs->name }}
                                </a>
                            </h3>

                            <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 mb-2.5">
                                Pendiri: <span class="font-semibold text-slate-700">{{ $cs->founder }}</span> &bull; Berdiri: <span class="font-semibold text-slate-700">{{ $cs->founded_year }}</span>
                            </p>

                            <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed line-clamp-3 flex-1">
                                {{ $cs->summary }}
                            </p>

                            <div class="mt-4 pt-3.5 border-t border-slate-100">
                                <a href="{{ route('case-studies.show', $cs->slug) }}"
                                   class="block w-full text-center py-2 rounded-lg border border-slate-200 hover:border-blue-300 hover:bg-blue-50/50 text-xs font-semibold text-blue-600 transition">
                                    Lihat Studi Kasus <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                        Belum ada data studi kasus mobil yang dipublikasikan.
                    </div>
                @endforelse
            </div>

            <div id="empty-segment-msg" class="hidden bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500 mt-4">
                Belum ada studi kasus untuk segmen ini.
            </div>
        </div>
    </section>

    <!-- 3. SECTION BERITA TERBARU -->
    <section class="bg-white pt-14 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Berita Terbaru</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Informasi terkini mengenai industri otomotif, rilis model baru, dan perkembangan teknologi
                    </p>
                </div>
                <a href="{{ route('news.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">
                    Lihat Semua Berita &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($latestNews as $news)
                    <article class="bg-white rounded-xl border border-slate-200/80 overflow-hidden hover:border-blue-200 hover:shadow-sm transition flex flex-col">
                        <a href="{{ route('news.show', $news->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img src="{{ $news->image_url }}" alt="{{ $news->title }}" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-cover hover:scale-102 transition duration-500">
                        </a>
                        <div class="p-4 flex-1 flex flex-col">
                            <time datetime="{{ optional($news->published_at)->toDateString() }}" class="text-[11px] text-slate-400 font-medium mb-1.5 block">
                                {{ optional($news->published_at ?? $news->created_at)->translatedFormat('d M Y') }}
                            </time>
                            <h3 class="text-sm sm:text-[15px] font-bold text-slate-900 leading-snug mb-1.5">
                                <a href="{{ route('news.show', $news->slug) }}" class="hover:text-blue-600 transition">
                                    {{ $news->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                                {{ $news->excerpt }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 text-center py-8 text-sm text-slate-500">Belum ada berita terbaru.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. SECTION ARTIKEL & TIPS OTOMOTIF -->
    <section class="bg-white pt-6 pb-14 border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Artikel &amp; Tips Otomotif</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Panduan berkendara, perawatan mobil, dan rekomendasi mendalam untuk Anda
                    </p>
                </div>
                <a href="{{ route('articles.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">
                    Lihat Semua Artikel &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($latestArticles as $article)
                    <article class="bg-white rounded-xl border border-slate-200/80 overflow-hidden hover:border-blue-200 hover:shadow-sm transition flex flex-col">
                        <a href="{{ route('articles.show', $article->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-cover hover:scale-102 transition duration-500">
                        </a>
                        <div class="p-4 flex-1 flex flex-col">
                            <h3 class="text-sm sm:text-[15px] font-bold text-slate-900 leading-snug mb-1.5">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-blue-600 transition">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                                {{ $article->excerpt }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 text-center py-8 text-sm text-slate-500">Belum ada artikel edukasi.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 5. SECTION HUBUNGI KAMI -->
    <section id="hubungi-kami" class="bg-[#F8FAFC] py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto">
                <div class="mb-6 text-center">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Hubungi Kami</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Punya pertanyaan seputar studi kasus mobil atau edukasi otomotif? Kirimkan pesan Anda di bawah ini.
                    </p>
                </div>

                <!-- Formulir Pertanyaan -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-7">
                    <h3 class="text-sm font-bold text-slate-900 mb-4">Formulir Pertanyaan</h3>

                    @if(session('contact_success'))
                        <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-3.5 text-xs sm:text-sm text-emerald-800 font-medium flex items-start gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('contact_success') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3.5 text-xs text-red-700">
                            <ul class="list-disc pl-4 space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-3.5">
                        @csrf
                        @if(request('topik'))
                            <input type="hidden" name="subject" value="{{ request('topik') }}">
                        @endif

                        <div>
                            <label for="full_name" class="sr-only">Nama Lengkap</label>
                            <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required
                                   placeholder="Nama Lengkap"
                                   class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                        </div>

                        <div>
                            <label for="whatsapp" class="sr-only">Nomor WhatsApp</label>
                            <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required
                                   placeholder="Nomor WhatsApp"
                                   class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                        </div>

                        <div>
                            <label for="message" class="sr-only">Pesan Anda</label>
                            <textarea id="message" name="message" rows="4" required
                                      placeholder="Pesan Anda"
                                      class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">{{ old('message', request('topik') ? 'Halo tim Rental Mobil Malang, saya ingin berdiskusi mengenai ' . request('topik') . '.' : '') }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer">
                            Kirim Pesan <span aria-hidden="true">&rarr;</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.segment-btn');
    const cards = document.querySelectorAll('.case-study-card');
    const emptyMsg = document.getElementById('empty-segment-msg');

    function filterSegment(segment) {
        let visibleCount = 0;
        cards.forEach(card => {
            const match = segment === 'Semua' || card.dataset.segment === segment;
            card.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });
        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', visibleCount > 0);
        }
        buttons.forEach(btn => {
            const isActive = btn.dataset.segment === segment;
            btn.classList.toggle('bg-blue-600', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('border-blue-600', isActive);
            btn.classList.toggle('shadow-xs', isActive);
            btn.classList.toggle('bg-white', !isActive);
            btn.classList.toggle('text-slate-600', !isActive);
            btn.classList.toggle('border-slate-200', !isActive);
        });
    }

    buttons.forEach(btn => {
        btn.addEventListener('click', () => filterSegment(btn.dataset.segment));
    });

    const initialSegment = @json($activeSegment);
    if (initialSegment && initialSegment !== 'Semua') {
        filterSegment(initialSegment);
    }
});
</script>
@endpush
