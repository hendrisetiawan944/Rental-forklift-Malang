@extends('layouts.public')

@section('title', 'Rental Forklift & Crane Malang | Sewa Forklift dan Crane')

@section('content')
    <section class="relative isolate overflow-hidden bg-gradient-to-br from-[#0B1324] via-[#14233A] to-[#20334B] text-white">
        <div class="pointer-events-none absolute inset-0 opacity-30" aria-hidden="true">
            <div class="absolute -top-32 right-0 h-[32rem] w-[32rem] rounded-full bg-amber-400/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/4 h-72 w-72 rounded-full bg-sky-500/15 blur-3xl"></div>
            <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,.035)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,.035)_1px,transparent_1px)] bg-[size:42px_42px]"></div>
        </div>

        <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-6 py-16 sm:px-8 lg:grid-cols-2 lg:gap-14 lg:px-12 lg:py-24">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 rounded-full border border-amber-400/40 bg-amber-400/10 px-4 py-2 text-[11px] font-bold uppercase tracking-[.16em] text-amber-300">
                    <span class="h-2 w-2 rounded-full bg-amber-400 shadow-[0_0_12px_#fbbf24]"></span>
                    Layanan alat berat Malang Raya
                </div>
                <h1 class="mt-6 max-w-2xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                    Rental Forklift <span class="text-amber-400">&amp; Crane</span> Malang
                </h1>
                <p class="mt-5 max-w-xl text-base leading-7 text-slate-300 sm:text-lg">
                    Solusi sewa forklift dan crane untuk bongkar muat, pemindahan material, dan kebutuhan proyek. Ceritakan pekerjaan Anda, kami bantu mencarikan unit yang sesuai.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="https://wa.me/6283866123474?text=Halo%2C%20saya%20ingin%20konsultasi%20sewa%20forklift%20atau%20crane%20di%20Malang." target="_blank" rel="noopener noreferrer" data-motion="btn"
                       class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-5 py-3.5 text-sm font-extrabold text-slate-950 shadow-lg shadow-amber-950/30 transition hover:bg-amber-300">
                        Konsultasi kebutuhan unit <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="#studi-kasus-populer" data-motion="btn"
                       class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:border-amber-300/60 hover:bg-white/10">
                        Lihat layanan
                    </a>
                </div>
                <div class="mt-9 flex flex-wrap gap-x-6 gap-y-3 text-xs font-semibold text-slate-300 sm:text-sm">
                    <span class="inline-flex items-center gap-2"><span class="text-amber-400">?</span> Forklift untuk kebutuhan material</span>
                    <span class="inline-flex items-center gap-2"><span class="text-amber-400">?</span> Crane untuk pekerjaan angkat</span>
                    <span class="inline-flex items-center gap-2"><span class="text-amber-400">?</span> Area Malang Raya dan sekitarnya</span>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-[590px]" data-gsap="hero-media">
                <div class="absolute inset-8 rounded-full bg-sky-400/10 blur-3xl" aria-hidden="true"></div>
                <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/45 p-4 shadow-2xl shadow-black/30 backdrop-blur-sm sm:p-7">
                    <div class="absolute inset-x-12 top-12 h-48 rounded-full border border-sky-300/15" aria-hidden="true"></div>
                    <div class="absolute inset-x-20 top-20 h-36 rounded-full border border-sky-300/10" aria-hidden="true"></div>
                    <svg class="relative z-10 mx-auto w-full max-w-[470px]" viewBox="0 0 520 360" role="img" aria-labelledby="hero-machine-title hero-machine-desc">
                        <title id="hero-machine-title">Ilustrasi forklift dan crane</title>
                        <desc id="hero-machine-desc">Ilustrasi alat angkat berwarna biru tua dan amber di atas area kerja.</desc>
                        <defs>
                            <linearGradient id="machine-blue" x1="0" x2="1" y1="0" y2="1"><stop stop-color="#38BDF8"/><stop offset="1" stop-color="#2563EB"/></linearGradient>
                            <linearGradient id="machine-amber" x1="0" x2="1" y1="0" y2="1"><stop stop-color="#FBBF24"/><stop offset="1" stop-color="#F97316"/></linearGradient>
                            <filter id="machine-shadow" x="-20%" y="-20%" width="140%" height="160%"><feGaussianBlur stdDeviation="8"/></filter>
                        </defs>
                        <ellipse cx="262" cy="318" rx="202" ry="22" fill="#020617" opacity=".45" filter="url(#machine-shadow)"/>
                        <ellipse cx="262" cy="310" rx="190" ry="20" fill="#0F2742" stroke="#38BDF8" stroke-opacity=".35" stroke-width="2"/>
                        <path d="M86 284h346" stroke="#38BDF8" stroke-opacity=".35" stroke-width="2" stroke-dasharray="8 9"/>
                        <!-- Mobile crane -->
                        <path d="M88 264h162l-12 22H100z" fill="#173B5C" stroke="#60A5FA" stroke-width="3"/>
                        <circle cx="127" cy="287" r="17" fill="#0B1324" stroke="#94A3B8" stroke-width="5"/>
                        <circle cx="215" cy="287" r="17" fill="#0B1324" stroke="#94A3B8" stroke-width="5"/>
                        <path d="M146 260l20-77h43l17 77z" fill="url(#machine-blue)" stroke="#BAE6FD" stroke-width="3"/>
                        <path d="M161 180L87 72l12-10 111 114" fill="#123252" stroke="#FBBF24" stroke-width="7" stroke-linejoin="round"/>
                        <path d="M166 178l-59-89m72 75l-45-72m30 58l-32-51" stroke="#7DD3FC" stroke-width="3" opacity=".8"/>
                        <path d="M86 70l-9-13 18-15 14 4-10 18" fill="url(#machine-amber)" stroke="#FDE68A" stroke-width="3"/>
                        <path d="M91 75v96m-7 0h15m-14 0l7 10 7-10" fill="none" stroke="#CBD5E1" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M150 187h48l11 67h-76z" fill="#0E2439" stroke="#7DD3FC" stroke-width="3"/>
                        <path d="M162 198h24l8 39h-43z" fill="#38BDF8" fill-opacity=".28"/>
                        <!-- Forklift -->
                        <path d="M266 257h164v27H254z" fill="#153B5A" stroke="#7DD3FC" stroke-width="3"/>
                        <circle cx="302" cy="284" r="22" fill="#0B1324" stroke="#CBD5E1" stroke-width="6"/>
                        <circle cx="400" cy="284" r="22" fill="#0B1324" stroke="#CBD5E1" stroke-width="6"/>
                        <path d="M280 251v-75h66l35 75z" fill="url(#machine-amber)" stroke="#FDE68A" stroke-width="3" stroke-linejoin="round"/>
                        <path d="M298 188h38l24 52h-62z" fill="#143451" stroke="#F8FAFC" stroke-width="3"/>
                        <path d="M347 178h29v80h-29zm30 75h54l15 11h-69z" fill="#2563EB" stroke="#BAE6FD" stroke-width="4" stroke-linejoin="round"/>
                        <path d="M435 164v101m-10 0h25m-23-8h19" stroke="#E2E8F0" stroke-width="5" stroke-linecap="round"/>
                        <path d="M271 256h-24m0 0v-9m0 9h-9" stroke="#FBBF24" stroke-width="6" stroke-linecap="round"/>
                        <rect x="309" y="258" width="23" height="8" rx="3" fill="#0F172A"/>
                        <path d="M88 310h345" stroke="#FBBF24" stroke-opacity=".5" stroke-width="2"/>
                    </svg>
                    <div class="relative z-10 mt-1 grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-white/10 bg-[#101D31]/90 px-4 py-3">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-sky-300">Layanan</span>
                            <span class="mt-1 block text-sm font-extrabold text-white">Forklift &amp; Crane</span>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-[#101D31]/90 px-4 py-3">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-amber-300">Cakupan</span>
                            <span class="mt-1 block text-sm font-extrabold text-white">Malang Raya</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="studi-kasus-populer" class="bg-[#F8FAFC] py-16 text-slate-900 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 sm:px-8 lg:px-12">
            <div class="mx-auto mb-10 max-w-2xl text-center" data-gsap="reveal-section">
                <span class="text-xs font-extrabold uppercase tracking-[.18em] text-amber-600">Layanan Kami</span>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Dukungan alat angkat untuk pekerjaan Anda</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">Pilih jenis layanan, lalu konsultasikan detail pekerjaan agar unit dan jadwal dapat disesuaikan.</p>
            </div>
            <div class="grid gap-5 md:grid-cols-3" data-gsap-stagger>
                <article class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-amber-300 hover:shadow-xl hover:shadow-slate-900/5">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17h14l-1.5-5H8l-2-3H3v8zm14-5h2l2 3v2h-4m-9 0a2 2 0 104 0m5 0a2 2 0 104 0M8 12V6h7v6"/></svg>
                    </div>
                    <h3 class="mt-5 text-xl font-extrabold">Sewa Forklift</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Untuk membantu pemindahan, penataan, dan bongkar muat material di gudang, area industri, maupun proyek.</p>
                    <a href="https://wa.me/6283866123474?text=Halo%2C%20saya%20ingin%20konsultasi%20sewa%20forklift." target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-amber-700 transition group-hover:text-amber-800">Konsultasikan forklift <span aria-hidden="true">&rarr;</span></a>
                </article>
                <article class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-sky-300 hover:shadow-xl hover:shadow-slate-900/5">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-100 text-sky-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18M6 20V8l3-3 3 3v12m-6-9h6m2 9V5h2l4 4v11m-6-8h6m-3-3v3m-2 8h.01"/></svg>
                    </div>
                    <h3 class="mt-5 text-xl font-extrabold">Sewa Crane</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Dukungan pengangkatan untuk kebutuhan proyek dan pemindahan beban. Unit disesuaikan dengan kondisi lokasi kerja.</p>
                    <a href="https://wa.me/6283866123474?text=Halo%2C%20saya%20ingin%20konsultasi%20sewa%20crane." target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-sky-700 transition group-hover:text-sky-800">Konsultasikan crane <span aria-hidden="true">&rarr;</span></a>
                </article>
                <article class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-emerald-300 hover:shadow-xl hover:shadow-slate-900/5">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16M7 4v16m10-16v16M2 7h2m16 0h2M2 17h2m16 0h2"/></svg>
                    </div>
                    <h3 class="mt-5 text-xl font-extrabold">Material Handling</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Bicarakan kebutuhan bongkar muat dan pemindahan material agar jenis alat, waktu, serta lokasi kerja dapat direncanakan.</p>
                    <a href="https://wa.me/6283866123474?text=Halo%2C%20saya%20ingin%20konsultasi%20kebutuhan%20material%20handling." target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-emerald-700 transition group-hover:text-emerald-800">Konsultasi pekerjaan <span aria-hidden="true">&rarr;</span></a>
                </article>
            </div>
        </div>
    </section>

    <section class="border-y border-slate-700/70 bg-[#111C2E] py-16 text-white sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 sm:px-8 lg:grid-cols-2 lg:items-center lg:px-12">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-[.18em] text-amber-300">Rental Forklift &amp; Crane Malang</span>
                <h2 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Mulai dari kebutuhan kerja, kami bantu arahkan pilihan unit.</h2>
                <p class="mt-4 max-w-xl text-sm leading-7 text-slate-300 sm:text-base">Setiap pekerjaan memiliki kondisi berbeda. Informasi tentang beban, tinggi angkat, akses lokasi, dan durasi membantu kami menyiapkan rekomendasi serta penawaran yang lebih tepat.</p>
                <a href="https://wa.me/6283866123474?text=Halo%2C%20saya%20ingin%20meminta%20penawaran%20rental%20forklift%20atau%20crane." target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex items-center gap-2 rounded-xl border border-amber-300/50 bg-amber-400/10 px-4 py-3 text-sm font-bold text-amber-200 transition hover:bg-amber-400/20">Minta penawaran <span aria-hidden="true">&rarr;</span></a>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5"><span class="text-2xl font-black text-amber-300">01</span><h3 class="mt-3 font-extrabold">Ceritakan pekerjaan</h3><p class="mt-1 text-sm leading-6 text-slate-400">Jelaskan jenis material, lokasi, dan target pekerjaan.</p></div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5"><span class="text-2xl font-black text-sky-300">02</span><h3 class="mt-3 font-extrabold">Tentukan kebutuhan unit</h3><p class="mt-1 text-sm leading-6 text-slate-400">Bahas kapasitas, jangkauan angkat, serta kondisi akses.</p></div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5"><span class="text-2xl font-black text-emerald-300">03</span><h3 class="mt-3 font-extrabold">Cek jadwal dan penawaran</h3><p class="mt-1 text-sm leading-6 text-slate-400">Konfirmasi ketersediaan, durasi, dan rincian layanan.</p></div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5"><span class="text-2xl font-black text-orange-300">04</span><h3 class="mt-3 font-extrabold">Koordinasi lokasi kerja</h3><p class="mt-1 text-sm leading-6 text-slate-400">Siapkan titik proyek dan waktu pelaksanaan bersama admin.</p></div>
            </div>
        </div>
    </section>

    <section id="faq-rental-forklift-crane" class="bg-[#F8FAFC] py-16 text-slate-900 sm:py-20">
        <div class="mx-auto max-w-4xl px-6 sm:px-8 lg:px-12">
            <div class="mb-9 text-center">
                <span class="text-xs font-extrabold uppercase tracking-[.18em] text-amber-600">Pertanyaan umum</span>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Sebelum menyewa forklift atau crane</h2>
                <p class="mt-3 text-sm text-slate-600">Beberapa hal yang sering ditanyakan sebelum pekerjaan dimulai.</p>
            </div>
            <div class="space-y-3">
                <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" open><summary class="cursor-pointer list-none pr-6 font-bold text-slate-900 marker:hidden">Bagaimana memilih unit yang sesuai?</summary><p class="mt-3 text-sm leading-6 text-slate-600">Sampaikan berat dan ukuran beban, tinggi angkat, kondisi akses lokasi, serta lama pemakaian. Informasi ini membantu menentukan jenis unit yang sesuai.</p></details>
                <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><summary class="cursor-pointer list-none pr-6 font-bold text-slate-900 marker:hidden">Apakah sewa dapat disertai operator?</summary><p class="mt-3 text-sm leading-6 text-slate-600">Ketersediaan operator bergantung pada jenis unit dan jadwal. Sampaikan kebutuhan operator saat meminta penawaran.</p></details>
                <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><summary class="cursor-pointer list-none pr-6 font-bold text-slate-900 marker:hidden">Area mana yang dilayani?</summary><p class="mt-3 text-sm leading-6 text-slate-600">Layanan mencakup Malang Raya dan area sekitarnya. Hubungi admin dengan alamat proyek untuk memastikan jangkauan dan jadwal.</p></details>
                <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><summary class="cursor-pointer list-none pr-6 font-bold text-slate-900 marker:hidden">Informasi apa yang dibutuhkan untuk penawaran?</summary><p class="mt-3 text-sm leading-6 text-slate-600">Siapkan jenis pekerjaan, detail beban, tinggi angkat, lokasi, tanggal, dan durasi sewa.</p></details>
            </div>
        </div>
    </section>

    <section id="hubungi-kami" class="relative overflow-hidden bg-[#0B1324] py-16 text-white sm:py-20">
        <div class="absolute -right-24 -top-28 h-80 w-80 rounded-full bg-amber-400/10 blur-3xl" aria-hidden="true"></div>
        <div class="relative mx-auto flex max-w-7xl flex-col gap-8 px-6 sm:px-8 md:flex-row md:items-center md:justify-between lg:px-12">
            <div class="max-w-2xl">
                <span class="text-xs font-extrabold uppercase tracking-[.18em] text-amber-300">Hubungi kami</span>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Siap membahas kebutuhan proyek Anda?</h2>
                <p class="mt-3 text-sm leading-6 text-slate-300 sm:text-base">Kirim detail pekerjaan dan lokasi. Admin kami siap membantu mengecek unit serta jadwal sewa.</p>
            </div>
            <a href="https://wa.me/6283866123474?text=Halo%2C%20saya%20ingin%20konsultasi%20rental%20forklift%20atau%20crane%20di%20Malang." target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center justify-center gap-3 rounded-xl bg-amber-400 px-6 py-4 text-sm font-extrabold text-slate-950 shadow-lg shadow-amber-950/30 transition hover:bg-amber-300">
                WhatsApp 0838-6612-3474 <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </section>
@endsection
