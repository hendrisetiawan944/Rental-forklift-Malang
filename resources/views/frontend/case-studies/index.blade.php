@extends('layouts.public')

@section('title', 'Daftar Crane & Forklift - Rental Forklift dan Crane Malang')

@section('content')
    <section class="bg-white border-b border-stone-200/80 py-10">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <nav class="text-xs sm:text-sm text-stone-500 mb-3">
                <a href="{{ route('home') }}" class="hover:text-amber-700">Beranda</a> / <span class="text-[#1C1917] font-semibold">Unit Forklift &amp; Crane</span>
            </nav>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-2xl sm:text-4xl font-extrabold text-[#1C1917] tracking-tight">Daftar Unit Forklift &amp; Crane</h1>
                    <p class="text-sm sm:text-base text-stone-600 mt-2 max-w-2xl">
                        Jelajahi profil lengkap armada forklift dan crane, spesifikasi kapasitas angkat, sistem hidrolik &amp; mesin, serta estimasi tarif sewa harian hingga mingguan.
                    </p>
                </div>
                <form method="GET" action="{{ route('case-studies.index') }}" class="flex items-center gap-2 w-full md:w-auto">
                    @if($activeSegment && $activeSegment !== 'Semua')
                        <input type="hidden" name="segmen" value="{{ $activeSegment }}">
                    @endif
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari unit forklift atau crane..."
                           class="w-full md:w-72 rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold cursor-pointer">
                        Cari
                    </button>
                </form>
            </div>

            <!-- Filter Segmen -->
            <div class="flex flex-wrap items-center gap-2 mt-6">
                @foreach($segments as $seg)
                    <a href="{{ route('case-studies.index', array_filter(['segmen' => $seg === 'Semua' ? null : $seg, 'q' => $search ?: null])) }}"
                       class="px-4 py-2 rounded-full text-sm font-semibold border transition {{ $activeSegment === $seg ? 'bg-amber-500 text-white border-amber-600' : 'bg-white text-stone-700 border-stone-200 hover:border-amber-300 hover:text-amber-700' }}">
                        {{ $seg }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($caseStudies as $cs)
                <article class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-xs hover:shadow-md hover:-translate-y-0.5 hover:border-amber-300 transition-all duration-200 flex flex-col">
                    <div class="relative aspect-[16/10] bg-stone-100 overflow-hidden">
                        <img src="{{ $cs->image_url }}" alt="{{ $cs->name }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-xs font-bold bg-amber-500 text-white">{{ $cs->segment }}</span>
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md text-xs font-bold bg-white/95 text-[#1C1917] border border-stone-200">
                            &#9733; {{ number_format($cs->rating, 1) }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex flex-wrap gap-2 text-xs text-stone-600 mb-3">
                            <span class="px-2.5 py-1 rounded-md bg-stone-100 font-medium">{{ $cs->transmission }}</span>
                            <span class="px-2.5 py-1 rounded-md bg-stone-100 font-medium">{{ $cs->capacity }}</span>
                        </div>
                        <h2 class="text-xl font-bold text-[#1C1917] mb-1.5">
                            <a href="{{ route('case-studies.show', $cs->slug) }}" class="hover:text-amber-700 transition">{{ $cs->name }}</a>
                        </h2>
                        <p class="text-xs text-stone-500 mb-3 pb-3 border-b border-stone-100">
                            Pendiri: <strong class="text-stone-700">{{ $cs->founder }}</strong> &bull; Berdiri: <strong class="text-stone-700">{{ $cs->founded_year }}</strong>
                        </p>
                        <p class="text-sm text-stone-600 leading-relaxed line-clamp-3 flex-1">{{ $cs->summary }}</p>
                        <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between">
                            <span class="text-xs text-stone-500">{{ number_format($cs->views_count, 0, ',', '.') }} pembaca</span>
                            <a href="{{ route('case-studies.show', $cs->slug) }}" class="text-sm font-bold text-amber-600 hover:text-amber-700">
                                Detail Unit &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-dashed border-stone-300 py-14 px-6 text-center shadow-xs">
                    <div class="w-12 h-12 mx-auto rounded-full bg-stone-100 text-stone-500 flex items-center justify-center mb-3.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-[#1C1917]">Unit Forklift &amp; Crane Tidak Ditemukan</p>
                    <p class="text-xs text-stone-500 mt-1 max-w-md mx-auto">Belum ada data unit forklift atau crane yang cocok dengan filter atau kata kunci Anda.</p>
                    @if($search || ($activeSegment && $activeSegment !== 'Semua'))
                        <a href="{{ route('case-studies.index') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-lg border border-stone-200 bg-white hover:bg-stone-50 text-xs font-semibold text-amber-600 transition">
                            Reset Pencarian &amp; Filter
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $caseStudies->links() }}
        </div>
    </section>
@endsection
