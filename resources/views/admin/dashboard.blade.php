@extends('layouts.admin')

@section('title', 'Dashboard Utama')

@section('breadcrumb')
    <span class="font-medium text-stone-500">Admin</span>
    <span class="mx-1.5 text-stone-600">/</span>
    <span class="font-bold text-[#1C1917]">Dashboard</span>
@endsection

@section('content')
    <!-- Header Dashboard -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-[#1C1917]">Dashboard Analitik &amp; Konten</h1>
            <p class="text-sm text-stone-500 mt-0.5">Ringkasan performa unit forklift &amp; crane, berita, artikel, dan aktivitas pengunjung secara real-time.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.case-studies.create') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-stone-200 hover:border-amber-300 text-stone-700 hover:text-amber-700 text-sm font-semibold transition">
                + Tambah Unit Baru
            </a>
            <a href="{{ route('admin.posts.create') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold shadow-xs transition">
                + Berita / Artikel
            </a>
        </div>
    </div>

    <!-- 4 Kartu Ringkasan Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs hover:shadow-sm transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Unit Armada</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/></svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-[#1C1917] mt-3">{{ number_format($stats['total_case_studies'], 0, ',', '.') }}</p>
            <p class="text-xs text-stone-500 mt-1.5">
                <span class="font-semibold text-emerald-100">{{ $stats['published_case_studies'] }} terbit</span> di halaman publik
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs hover:shadow-sm transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Berita &amp; Artikel</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-[#1C1917] mt-3">{{ number_format($stats['total_posts'], 0, ',', '.') }}</p>
            <p class="text-xs text-stone-500 mt-1.5">
                <strong class="text-stone-700">{{ $stats['news_count'] }}</strong> Berita &bull; <strong class="text-stone-700">{{ $stats['article_count'] }}</strong> Artikel
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs hover:shadow-sm transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Kategori &amp; Tag</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-[#1C1917] mt-3">{{ number_format($stats['taxonomy_total'], 0, ',', '.') }}</p>
            <p class="text-xs text-stone-500 mt-1.5">
                <strong class="text-stone-700">{{ $stats['categories_count'] }}</strong> Kategori &bull; <strong class="text-stone-700">{{ $stats['tags_count'] }}</strong> Tag aktif
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs hover:shadow-sm transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Pembaca &amp; Kunjungan</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-emerald-100 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-[#1C1917] mt-3">{{ number_format($stats['total_readers'], 0, ',', '.') }}</p>
            <p class="text-xs text-stone-500 mt-1.5">
                <span class="font-semibold text-amber-600">+{{ number_format($stats['today_visits'], 0, ',', '.') }}</span> kunjungan tercatat hari ini
            </p>
        </div>
    </div>

    <!-- Grafik Tren Pembaca & Kunjungan + Top Unit Forklift &amp; Crane Terpopuler -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 mb-6">
        <!-- Grafik Tren -->
        <div class="xl:col-span-8 bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-lg font-extrabold text-[#1C1917]">Tren Pembaca &amp; Kunjungan</h2>
                    <p class="text-xs text-stone-500">Data log pembaca dari database MySQL berdasarkan rentang waktu</p>
                </div>
                <!-- Filter Rentang Waktu -->
                <div class="flex flex-wrap items-center gap-1.5 bg-stone-100 p-1 rounded-xl" id="chart-range-tabs">
                    @foreach([
                        'today' => 'Hari Ini',
                        '7d' => '7 Hari',
                        '30d' => '30 Hari',
                        '6m' => '6 Bulan',
                        '1y' => '1 Tahun',
                    ] as $key => $label)
                        <button type="button"
                                data-range="{{ $key }}"
                                class="range-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer {{ $activeRange === $key ? 'bg-white text-amber-600 shadow-xs' : 'text-stone-600 hover:text-[#1C1917]' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Metrik Kunjungan Puncak & Waktu Baca Rata-rata -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5">
                <div class="rounded-xl bg-white border border-stone-200/80 px-4 py-3">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-500">Kunjungan Periode</p>
                    <p id="metric-period-total" class="text-xl font-extrabold text-[#1C1917] mt-0.5">{{ number_format($analytics['total_period_views'], 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl bg-amber-50/80 border border-amber-200/90 px-4 py-3">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Kunjungan Puncak</p>
                    <p class="text-xl font-extrabold text-amber-900 mt-0.5">
                        <span id="metric-peak-value">{{ number_format($analytics['peak_value'], 0, ',', '.') }}</span>
                        <span id="metric-peak-label" class="text-xs font-medium text-amber-600 ml-1">({{ $analytics['peak_label'] }})</span>
                    </p>
                </div>
                <div class="rounded-xl bg-emerald-600/70 border border-emerald-500/80 px-4 py-3">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Waktu Baca Rata-rata</p>
                    <p id="metric-avg-read" class="text-xl font-extrabold text-emerald-900 mt-0.5">{{ $analytics['avg_read_time'] }}</p>
                </div>
            </div>

            <div class="h-72 relative">
                <canvas id="trafficTrendChart"></canvas>
            </div>
        </div>

        <!-- Panel Top Unit Forklift &amp; Crane Terpopuler -->
        <div class="xl:col-span-4 bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-xs flex flex-col">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-extrabold text-[#1C1917]">Top Unit Forklift &amp; Crane Terpopuler</h2>
                    <p class="text-xs text-stone-500">Peringkat berdasarkan jumlah pembaca</p>
                </div>
                <a href="{{ route('admin.case-studies.index') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700">Kelola</a>
            </div>

            @php $maxViews = max(1, (int) $topCaseStudies->max('views_count')); @endphp
            <div class="space-y-4 flex-1">
                @forelse($topCaseStudies as $idx => $cs)
                    @php $pct = round(($cs->views_count / $maxViews) * 100); @endphp
                    <div class="group">
                        <div class="flex items-center justify-between gap-3 mb-1.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-6 h-6 rounded-lg text-xs font-extrabold flex items-center justify-center shrink-0 {{ $idx === 0 ? 'bg-amber-500 text-white' : 'bg-stone-100 text-stone-700' }}">
                                    {{ $idx + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.case-studies.edit', $cs) }}" class="text-sm font-bold text-[#1C1917] hover:text-amber-700 truncate block">
                                        {{ $cs->name }}
                                    </a>
                                    <span class="text-[11px] text-stone-500">{{ $cs->segment }} &bull; &#9733; {{ number_format($cs->rating, 1) }}</span>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-[#1C1917] shrink-0">
                                {{ number_format($cs->views_count, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-stone-100 overflow-hidden">
                            <div class="h-full rounded-full bg-amber-500" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-stone-300 bg-stone-50/80 py-8 px-4 text-center">
                        <p class="text-xs font-bold text-stone-700">Belum Ada Unit Forklift &amp; Crane</p>
                        <p class="text-[11px] text-stone-500 mt-1">Tambahkan unit forklift atau crane pertama Anda untuk mulai memantau pengunjung.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Aktivitas Konten Terbaru & Kategori/Tag Paling Banyak Dibaca -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <!-- Aktivitas Konten Terbaru -->
        <div class="xl:col-span-7 bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#1C1917]">Aktivitas Konten Terbaru</h2>
                    <p class="text-xs text-stone-500">Berita dan artikel terbaru yang diperbarui</p>
                </div>
                <a href="{{ route('admin.posts.index') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700">Lihat Semua &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-stone-200 text-[11px] font-bold uppercase tracking-wider text-stone-500">
                            <th class="py-2.5 pr-3">Judul Konten</th>
                            <th class="py-2.5 px-3">Tipe</th>
                            <th class="py-2.5 px-3">Tanggal</th>
                            <th class="py-2.5 pl-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-sm">
                        @forelse($recentPosts as $post)
                            <tr class="hover:bg-stone-50/70">
                                <td class="py-3 pr-3">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-[#1C1917] hover:text-amber-700 line-clamp-1">
                                        {{ $post->title }}
                                    </a>
                                    <p class="text-xs text-stone-500">{{ $post->category?->name ?? 'Tanpa Kategori' }} &bull; {{ number_format($post->views_count, 0, ',', '.') }} pembaca</p>
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $post->type === 'news' ? 'bg-amber-50 text-amber-600' : 'bg-emerald-600 text-emerald-700' }}">
                                        {{ $post->short_type_label }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-xs text-stone-500 whitespace-nowrap">
                                    {{ optional($post->published_at ?? $post->updated_at)->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-3 pl-3 text-right whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $post->status === 'published' ? 'bg-amber-500 text-[#1C1917]' : 'bg-stone-100 text-stone-700' }}">
                                        {{ $post->status === 'published' ? 'Terbit' : 'Draft' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8">
                                    <div class="rounded-xl border border-dashed border-stone-300 bg-stone-50/80 py-8 px-4 text-center">
                                        <p class="text-xs font-bold text-stone-700">Belum Ada Berita atau Artikel</p>
                                        <p class="text-[11px] text-stone-500 mt-1">Konten yang Anda buat atau perbarui akan tercatat di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kategori & Tag Paling Banyak Dibaca + Distribusi Segmen -->
        <div class="xl:col-span-5 space-y-6">
            <!-- Kategori Paling Banyak Dibaca -->
            <div class="bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-extrabold text-[#1C1917]">Kategori &amp; Segmen Paling Banyak Dibaca</h2>
                    <a href="{{ route('admin.taxonomy.index') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700">Kelola</a>
                </div>
                @php $maxCatViews = max(1, (int) $topCategories->max('total_views')); @endphp
                <div class="space-y-3">
                    @foreach($topCategories as $cat)
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-semibold text-[#1C1917]">{{ $cat->name }}</span>
                                <span class="text-stone-500 font-bold">{{ number_format($cat->total_views, 0, ',', '.') }} baca</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-stone-100 overflow-hidden">
                                <div class="h-full rounded-full bg-amber-500" style="width: {{ round(($cat->total_views / $maxCatViews) * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tag Populer & Distribusi Segmen -->
            <div class="bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-xs">
                <h2 class="text-base font-extrabold text-[#1C1917] mb-3">Tag Paling Banyak Dibaca</h2>
                <div class="flex flex-wrap gap-2 mb-5">
                    @foreach($topTags as $tag)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-stone-100 border border-stone-200 text-xs font-semibold text-stone-700">
                            #{{ $tag->name }}
                            <span class="text-[11px] font-bold text-amber-600">{{ number_format($tag->total_views, 0, ',', '.') }}</span>
                        </span>
                    @endforeach
                </div>

                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500 mb-2.5 pt-4 border-t border-stone-100">Distribusi Kategori Unit</h3>
                <div class="grid grid-cols-2 gap-2.5">
                    @foreach($segmentDistribution as $seg)
                        <div class="rounded-xl bg-white border border-stone-200/80 p-3">
                            <p class="text-xs font-bold text-[#1C1917]">{{ $seg->segment }}</p>
                            <p class="text-[11px] text-stone-500 mt-0.5">{{ $seg->total }} model &bull; {{ number_format($seg->total_views, 0, ',', '.') }} pembaca</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const initialData = @json($analytics);
    const canvas = document.getElementById('trafficTrendChart');
    if (!canvas) return;

    function initDashboardChart() {
        if (typeof window.Chart === 'undefined') return;
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 280);
        gradient.addColorStop(0, 'rgba(245, 158, 11, 0.25)');
        gradient.addColorStop(1, 'rgba(245, 158, 11, 0.01)');

        const chart = new window.Chart(ctx, {
            type: 'line',
            data: {
                labels: initialData.labels,
                datasets: [{
                    label: 'Pembaca & Kunjungan',
                    data: initialData.values,
                    borderColor: '#F59E0B',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#F59E0B',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1C1917',
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: (context) => `${context.parsed.y.toLocaleString('id-ID')} kunjungan`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748b', font: { size: 11 }, maxTicksLimit: 10 }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: { color: '#64748b', font: { size: 11 }, precision: 0 }
                    }
                }
            }
        });

        const buttons = document.querySelectorAll('.range-btn');
        const endpoint = @json(route('admin.dashboard.chart-data'));

        buttons.forEach(btn => {
            btn.addEventListener('click', async () => {
                const range = btn.dataset.range;
                buttons.forEach(b => {
                    const active = b.dataset.range === range;
                    b.classList.toggle('bg-white', active);
                    b.classList.toggle('text-amber-400', active);
                    b.classList.toggle('shadow-xs', active);
                    b.classList.toggle('text-stone-600', !active);
                });

                try {
                    const res = await fetch(`${endpoint}?range=${encodeURIComponent(range)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    chart.data.labels = data.labels;
                    chart.data.datasets[0].data = data.values;
                    chart.update();

                    document.getElementById('metric-period-total').textContent = Number(data.total_period_views).toLocaleString('id-ID');
                    document.getElementById('metric-peak-value').textContent = Number(data.peak_value).toLocaleString('id-ID');
                    document.getElementById('metric-peak-label').textContent = `(${data.peak_label})`;
                    document.getElementById('metric-avg-read').textContent = data.avg_read_time;
                } catch (err) {
                    console.error('Gagal memuat data grafik:', err);
                }
            });
        });
    }

    if (typeof window.Chart !== 'undefined') {
        initDashboardChart();
    } else {
        window.addEventListener('chartjs:ready', initDashboardChart, { once: true });
    }
});
</script>
@endpush
