<!-- Bar Perbandingan Unit Mengambang (Saat Checkbox Bandingkan Dipilih) -->
<div id="compare-floating-bar"
     class="fixed bottom-4 inset-x-4 z-40 hidden justify-center pointer-events-none">
    <div class="pointer-events-auto max-w-2xl w-full rounded-2xl bg-[#1C1917] text-white shadow-xl border border-stone-700/80 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <span id="compare-count-badge" class="w-6 h-6 rounded-full bg-amber-500 text-white text-xs font-bold flex items-center justify-center shrink-0">0</span>
            <p id="compare-names-text" class="text-xs font-medium text-stone-200 truncate">Pilih hingga 3 unit forklift/crane untuk dibandingkan</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" id="btn-clear-compare"
                    class="px-3 py-1.5 rounded-lg bg-stone-800 hover:bg-stone-700 text-xs font-semibold text-stone-300 transition cursor-pointer">
                Reset
            </button>
            <button type="button" id="btn-open-compare-modal"
                    class="px-3.5 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-xs font-semibold text-white transition cursor-pointer">
                Bandingkan &rarr;
            </button>
        </div>
    </div>
</div>

<!-- Modal Perbandingan Unit -->
<div id="compare-units-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-stone-900/60 backdrop-blur-xs overflow-y-auto"
     role="dialog"
     aria-modal="true">
    <div class="w-full max-w-4xl bg-white text-stone-800 rounded-2xl shadow-2xl border border-stone-200 overflow-hidden my-auto">
        <div class="bg-amber-500 text-white px-5 py-4 flex items-center justify-between">
            <h3 class="text-base font-extrabold">Perbandingan Unit Forklift &amp; Crane</h3>
            <button type="button" id="close-compare-modal" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>
        <div id="compare-modal-body" class="p-5 overflow-x-auto bg-white text-stone-800"></div>
    </div>
</div>
