<!-- Skeleton Loading Transisi Halaman Publik (Tampil di Bawah Navbar Saat Memuat Konten Baru) -->
<div id="page-transition-skeleton"
     aria-hidden="true"
     class="fixed inset-x-0 top-[76px] bottom-0 z-30 hidden opacity-0 bg-white overflow-hidden pointer-events-none transition-opacity duration-150 ease-out">

    <!-- Mode 1: Skeleton Grid Kartu (Unit Forklift & Crane, Berita, Artikel, Beranda) -->
    <div data-skeleton-panel="grid" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <!-- Header & Filter Placeholder -->
        <div class="space-y-3">
            <div class="h-3 w-28 rounded-full bg-amber-100 motion-safe:animate-pulse"></div>
            <div class="h-7 w-72 max-w-[80%] rounded-lg bg-stone-200 motion-safe:animate-pulse"></div>
            <div class="h-4 w-96 max-w-full rounded-md bg-stone-100 motion-safe:animate-pulse"></div>
            <div class="flex flex-wrap items-center gap-2 pt-2">
                <div class="h-8 w-20 rounded-full bg-amber-100 motion-safe:animate-pulse"></div>
                <div class="h-8 w-28 rounded-full bg-stone-100 motion-safe:animate-pulse"></div>
                <div class="h-8 w-24 rounded-full bg-stone-100 motion-safe:animate-pulse"></div>
                <div class="h-8 w-20 rounded-full bg-stone-100 motion-safe:animate-pulse"></div>
            </div>
        </div>

        <!-- Grid 6 Kartu -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @for ($i = 0; $i < 6; $i++)
                <div class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-xs">
                    <div class="aspect-[16/10] bg-stone-200/80 motion-safe:animate-pulse"></div>
                    <div class="p-5 space-y-3">
                        <div class="h-4 w-36 rounded-md bg-stone-100 motion-safe:animate-pulse"></div>
                        <div class="h-5 w-4/5 rounded-md bg-stone-200 motion-safe:animate-pulse"></div>
                        <div class="space-y-2 pt-1">
                            <div class="h-3.5 w-full rounded bg-stone-100 motion-safe:animate-pulse"></div>
                            <div class="h-3.5 w-5/6 rounded bg-stone-100 motion-safe:animate-pulse"></div>
                        </div>
                        <div class="pt-2">
                            <div class="h-4 w-28 rounded bg-amber-100 motion-safe:animate-pulse"></div>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    <!-- Mode 2: Skeleton Halaman Detail (2 Kolom Editorial: Berita / Artikel / Unit Forklift & Crane) -->
    <div data-skeleton-panel="detail" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <!-- Kolom Kiri Utama -->
            <div class="lg:col-span-8 space-y-5">
                <div class="h-3.5 w-56 rounded bg-stone-100 motion-safe:animate-pulse"></div>
                <div class="flex items-center gap-2">
                    <div class="h-6 w-24 rounded-full bg-amber-100 motion-safe:animate-pulse"></div>
                    <div class="h-6 w-28 rounded-full bg-stone-100 motion-safe:animate-pulse"></div>
                </div>
                <div class="space-y-2.5">
                    <div class="h-8 w-full rounded-lg bg-stone-200 motion-safe:animate-pulse"></div>
                    <div class="h-8 w-3/4 rounded-lg bg-stone-200 motion-safe:animate-pulse"></div>
                </div>
                <div class="h-4 w-72 max-w-full rounded bg-stone-100 motion-safe:animate-pulse"></div>
                <div class="aspect-[16/9] w-full rounded-2xl bg-stone-200/80 motion-safe:animate-pulse"></div>
                <div class="bg-white rounded-2xl border border-stone-200/80 p-6 space-y-3">
                    <div class="h-4 w-full rounded bg-stone-100 motion-safe:animate-pulse"></div>
                    <div class="h-4 w-11/12 rounded bg-stone-100 motion-safe:animate-pulse"></div>
                    <div class="h-4 w-4/5 rounded bg-stone-100 motion-safe:animate-pulse"></div>
                </div>
            </div>

            <!-- Kolom Kanan Sidebar -->
            <div class="lg:col-span-4 space-y-5">
                <div class="space-y-2 pb-3 border-b border-stone-200/80">
                    <div class="h-5 w-36 rounded bg-stone-200 motion-safe:animate-pulse"></div>
                    <div class="h-3 w-44 rounded bg-stone-100 motion-safe:animate-pulse"></div>
                </div>
                @for ($j = 0; $j < 4; $j++)
                    <div class="flex items-start gap-3.5">
                        <div class="w-20 h-20 rounded-lg bg-stone-200/80 shrink-0 motion-safe:animate-pulse"></div>
                        <div class="flex-1 space-y-2">
                            <div class="h-4 w-full rounded bg-stone-200 motion-safe:animate-pulse"></div>
                            <div class="h-4 w-4/5 rounded bg-stone-200 motion-safe:animate-pulse"></div>
                            <div class="h-3 w-11/12 rounded bg-stone-100 motion-safe:animate-pulse"></div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</div>
