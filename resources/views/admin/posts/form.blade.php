@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Berita & Artikel: ' . $post->title : 'Tambah Berita & Artikel Baru')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="font-medium text-amber-400 hover:text-amber-400">Dashboard</a>
    <span class="mx-1 text-slate-400">/</span>
    <a href="{{ route('admin.posts.index') }}" class="font-medium text-amber-400 hover:text-amber-400">Manajemen Konten</a>
    <span class="mx-1 text-slate-400">/</span>
    <span class="font-semibold text-slate-200">{{ $isEdit ? 'Edit Konten' : 'Tambah Baru' }}</span>
@endsection

@section('content')
    @php
        $currentType = old('type', $post->type ?: 'news');
        $selectedTagIds = collect(old('tags', $isEdit ? $post->tags->pluck('id')->all() : []))->map(fn ($id) => (int) $id)->values()->all();
        $allTagsPayload = $tags->map(fn ($t) => ['id' => (int) $t->id, 'name' => $t->name])->values()->all();
        $storedAuthor = $isEdit ? $post->author_name : null;
<<<<<<< HEAD
        $selectedAuthor = old('author_name', $storedAuthor ?: 'Admin Rental Mobil Malang');
        $authorOptions = ['Admin Rental Mobil Malang'];
=======
        $selectedAuthor = old('author_name', $storedAuthor ?: 'Admin Forklift Malang');
        $authorOptions = ['Admin Forklift Malang'];
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
        if ($isEdit && $storedAuthor && ! in_array($storedAuthor, $authorOptions, true)) {
            $authorOptions[] = $storedAuthor;
        }
    @endphp

    <form id="post-form" method="POST"
          action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- Header Baris Judul + Segmented Toggle Tipe Konten -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
            <div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight">
                    {{ $isEdit ? 'Edit Berita & Artikel' : 'Tambah Berita & Artikel Baru' }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-0.5">
                    Buat, edit, dan publikasikan berita atau artikel edukasi otomotif terbaru ke website Rental Mobil Malang.
                </p>
            </div>

            <!-- Toggle Tipe Konten (Kanan Atas) -->
            <div class="flex items-center gap-2.5 self-start md:self-center shrink-0">
                <span class="text-xs font-medium text-slate-400">Tipe Konten:</span>
                <div class="inline-flex items-center p-1 rounded-lg bg-slate-700 border border-slate-700/90">
                    <label class="type-pill cursor-pointer px-3.5 py-1.5 rounded-md text-xs font-semibold transition {{ $currentType === 'news' ? 'bg-[#1E293B] text-amber-400 shadow-xs' : 'text-slate-300 hover:text-white' }}">
                        <input type="radio" name="type" value="news" class="sr-only" {{ $currentType === 'news' ? 'checked' : '' }}>
                        Berita
                    </label>
                    <label class="type-pill cursor-pointer px-3.5 py-1.5 rounded-md text-xs font-semibold transition {{ $currentType === 'article' ? 'bg-[#1E293B] text-amber-400 shadow-xs' : 'text-slate-300 hover:text-white' }}">
                        <input type="radio" name="type" value="article" class="sr-only" {{ $currentType === 'article' ? 'checked' : '' }}>
                        Artikel / Tips Otomotif
                    </label>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-xs sm:text-sm text-red-700">
                <p class="font-bold mb-1">Mohon periksa kembali isian formulir:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tata Letak 2 Kolom (Kiri ~67%, Kanan ~33%) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- KOLOM KIRI: Formulir Konten Baru -->
            <div class="lg:col-span-8 bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs p-5 sm:p-6 space-y-5">
                <h2 class="text-base font-bold text-white">
                    {{ $isEdit ? 'Formulir Edit Konten' : 'Formulir Konten Baru' }}
                </h2>

                <!-- 1. Judul Berita / Artikel -->
                <div>
                    <label for="post-title" class="block text-xs font-bold text-slate-200 mb-1.5">Judul Berita / Artikel</label>
                    <input type="text" id="post-title" name="title" value="{{ old('title', $post->title) }}" required
                           placeholder="Contoh: Rental Mobil Malang Hadirkan Analisis Toyota Innova Zenix Hybrid Terbaru"
                           class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2.5 text-sm text-white placeholder-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                </div>

                <!-- 2. Kategori & Tags Sejajar -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <!-- Kategori -->
                    <div class="md:col-span-5">
                        <label for="post-category" class="block text-xs font-bold text-slate-200 mb-1.5">Kategori</label>
                        <select id="post-category" name="category_id"
                                class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2.5 text-sm text-[#F1F5F9] focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) old('category_id', $post->category_id) === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tags Chip Selector -->
                    <div class="md:col-span-7">
                        <label class="block text-xs font-bold text-slate-200 mb-1.5">Tags</label>
                        <div class="relative">
                            <div id="tags-chip-box"
                                 class="min-h-[42px] w-full rounded-lg border border-slate-700 bg-[#1E293B] px-2.5 py-1.5 flex flex-wrap items-center gap-1.5 focus-within:border-amber-500 focus-within:ring-2 focus-within:ring-amber-500/15 transition">
                                <div id="selected-tags-list" class="flex flex-wrap items-center gap-1.5"></div>
                                <button type="button" id="open-tag-picker"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-xs font-medium text-slate-400 hover:text-amber-400 hover:bg-amber-950/70 transition cursor-pointer">
                                    <span>+ Tambah Tag</span>
                                </button>
                            </div>

                            <!-- Dropdown Pilihan Tag dari Database -->
                            <div id="tag-picker-dropdown"
                                 class="hidden absolute left-0 right-0 mt-1.5 bg-[#1E293B] rounded-xl border border-slate-700 shadow-lg p-2 z-30 max-h-48 overflow-y-auto">
                                <p class="px-2 py-1 text-[11px] font-semibold text-slate-400">Pilih tag yang tersedia:</p>
                                <div id="available-tags-list" class="flex flex-wrap gap-1.5 p-1"></div>
                            </div>

                            <!-- Hidden inputs untuk dikirim ke PostController (tags[]) -->
                            <div id="tags-hidden-inputs"></div>
                        </div>
                    </div>
                </div>

                <!-- 3. Ringkasan / Snippet -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="post-excerpt" class="block text-xs font-bold text-slate-200">Ringkasan / Snippet (Maks 500 Karakter)</label>
                        <span id="excerpt-counter" class="text-[11px] text-slate-400">0 / 500</span>
                    </div>
                    <textarea id="post-excerpt" name="excerpt" rows="3" maxlength="500" required
                              placeholder="Tuliskan ringkasan singkat berita atau artikel edukasi otomotif yang akan tampil di beranda..."
                              class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3.5 py-2.5 text-sm text-[#F1F5F9] placeholder-slate-400 leading-relaxed focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <!-- 4. Isi Konten (Rich Text Editor) -->
                <div>
                    <label class="block text-xs font-bold text-slate-200 mb-1.5">Isi Konten</label>
                    <div class="rounded-xl border border-slate-700 overflow-hidden focus-within:border-amber-500 focus-within:ring-2 focus-within:ring-amber-500/15 transition">
                        <!-- Toolbar Rich Text Editor -->
                        <div class="bg-[#1E293B] border-b border-slate-700 px-3 py-2 flex flex-wrap items-center gap-1 text-slate-300">
                            <button type="button" onclick="execFmt('bold')" title="Tebal (Bold)"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 text-xs font-extrabold flex items-center justify-center cursor-pointer">B</button>
                            <button type="button" onclick="execFmt('italic')" title="Miring (Italic)"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 text-xs italic font-serif font-bold flex items-center justify-center cursor-pointer">I</button>
                            <button type="button" onclick="execFmt('underline')" title="Garis Bawah"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 text-xs underline font-bold flex items-center justify-center cursor-pointer">U</button>

                            <span class="w-px h-4 bg-slate-600 mx-1"></span>

                            <button type="button" onclick="insertEditorLink()" title="Sisipkan Tautan"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 flex items-center justify-center cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            </button>
                            <button type="button" onclick="insertEditorImage()" title="Sisipkan Gambar via URL"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 flex items-center justify-center cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </button>

                            <span class="w-px h-4 bg-slate-600 mx-1"></span>

                            <button type="button" onclick="execFmt('formatBlock', 'h2')" title="Heading 1"
                                    class="px-1.5 h-7 rounded-md hover:bg-slate-600/80 text-[11px] font-bold flex items-center justify-center cursor-pointer">H1</button>
                            <button type="button" onclick="execFmt('formatBlock', 'h3')" title="Heading 2"
                                    class="px-1.5 h-7 rounded-md hover:bg-slate-600/80 text-[11px] font-bold flex items-center justify-center cursor-pointer">H2</button>
                            <button type="button" onclick="execFmt('insertUnorderedList')" title="Daftar Poin"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 flex items-center justify-center cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </button>
                            <button type="button" onclick="execFmt('justifyLeft')" title="Rata Kiri"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 flex items-center justify-center cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h10M4 14h16M4 18h10"/></svg>
                            </button>
                            <button type="button" onclick="execFmt('justifyCenter')" title="Rata Tengah"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 flex items-center justify-center cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 10h10M4 14h16M7 18h10"/></svg>
                            </button>
                            <button type="button" onclick="execFmt('justifyRight')" title="Rata Kanan"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 flex items-center justify-center cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M10 10h10M4 14h16M10 18h10"/></svg>
                            </button>

                            <span class="w-px h-4 bg-slate-600 mx-1"></span>

                            <button type="button" onclick="execFmt('formatBlock', 'blockquote')" title="Kutipan"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 text-sm font-serif font-bold flex items-center justify-center cursor-pointer">&rdquo;</button>
                            <button type="button" onclick="execFmt('undo')" title="Urungkan"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 flex items-center justify-center cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a5 5 0 015 5v2M3 10l4-4m-4 4l4 4"/></svg>
                            </button>
                            <button type="button" onclick="execFmt('redo')" title="Ulangi"
                                    class="w-7 h-7 rounded-md hover:bg-slate-600/80 flex items-center justify-center cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 10H11a5 5 0 00-5 5v2m15-7l-4-4m4 4l-4 4"/></svg>
                            </button>
                        </div>

                        <!-- Area Editor Konten -->
                        <div id="rich-editor"
                             contenteditable="true"
                             data-placeholder="Mulai tuliskan atau tempel isi berita atau panduan edukasi otomotif di sini..."
                             class="rich-editor-field min-h-[260px] p-4 bg-[#1E293B] editorial-content text-sm outline-none">{!! old('content', $post->content ?? '') !!}</div>
                    </div>
                    <textarea name="content" id="content-hidden" class="hidden">{{ old('content', $post->content) }}</textarea>
                </div>
            </div>

            <!-- KOLOM KANAN: Unggah Gambar Utama + Pengaturan Publikasi + Status -->
            <div class="lg:col-span-4 space-y-5">
                <!-- Card 1: Unggah Gambar Utama (Featured Image) -->
                <div class="bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs p-5">
                    <h3 class="text-sm font-bold text-white mb-3.5">Unggah Gambar Utama (Featured Image)</h3>

                    <!-- Dropzone Area -->
                    <div id="image-dropzone"
                         class="rounded-xl border-2 border-dashed border-slate-700 bg-[#1E293B]/60 hover:border-amber-400 hover:bg-amber-950/30 px-4 py-6 text-center transition cursor-pointer">
                        <div class="w-9 h-9 mx-auto rounded-full bg-[#1E293B] border border-slate-700 text-slate-400 flex items-center justify-center mb-2.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-slate-200">Klik atau Seret Gambar ke Sini</p>
                        <p class="text-[11px] text-slate-400 mt-1">Otomatis dikompres ke maks 1100 px (JPEG) agar unggah &amp; simpan cepat</p>
                    </div>
                    <p id="post-image-status" class="hidden text-[11px] font-medium text-emerald-700 mt-2"></p>

                    <input type="file" name="featured_image" id="post-image-input" accept="image/jpeg,image/png,image/webp" class="hidden">

                    <!-- Pratinjau Thumbnail + Tombol Ubah / Hapus -->
                    <div class="mt-4 flex items-center gap-3.5">
                        <div class="w-28 h-20 rounded-xl overflow-hidden border border-slate-700 bg-slate-700 shrink-0">
                            <img id="post-image-preview"
                                 src="{{ $isEdit && $post->featured_image ? $post->image_url : '/images/cars/innova-zenix.jpg' }}"
                                 data-default-src="{{ $isEdit && $post->featured_image ? $post->image_url : '/images/cars/innova-zenix.jpg' }}"
                                 alt="Pratinjau Gambar Utama"
                                 onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 space-y-2">
                            <button type="button" id="btn-change-image"
                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-[#1E293B] text-xs font-semibold text-slate-200 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Ubah Gambar
                            </button>
                            <button type="button" id="btn-reset-image"
                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-red-50 hover:border-red-200 text-xs font-semibold text-red-600 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Pengaturan Publikasi -->
                <div class="bg-[#1E293B] rounded-2xl border border-slate-700/90 shadow-xs p-5 space-y-4">
                    <h3 class="text-sm font-bold text-white">Pengaturan Publikasi</h3>

                    <div>
                        <label for="post-status" class="block text-xs font-semibold text-slate-300 mb-1.5">Status Publikasi</label>
                        <select id="post-status" name="status"
                                class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2.5 text-xs sm:text-sm font-medium text-[#F1F5F9] focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                            <option value="published" {{ old('status', $post->status ?: 'published') === 'published' ? 'selected' : '' }}>
                                Publikasikan Sekarang (Terbit)
                            </option>
                            <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>
                                Simpan ke Draft
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="post-published-at" class="block text-xs font-semibold text-slate-300 mb-1.5">Tanggal Terbit</label>
                        <input type="datetime-local" id="post-published-at" name="published_at"
                               value="{{ old('published_at', optional($post->published_at ?? now())->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2.5 text-xs sm:text-sm text-[#F1F5F9] focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                    </div>

                    <div>
                        <label for="post-author" class="block text-xs font-semibold text-slate-300 mb-1.5">Penulis / Author</label>
                        <select id="post-author" name="author_name"
                                class="w-full rounded-lg border border-slate-700 bg-[#1E293B] px-3 py-2.5 text-xs sm:text-sm text-[#F1F5F9] focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 outline-none transition">
                            @foreach($authorOptions as $authorOption)
                                <option value="{{ $authorOption }}" {{ $selectedAuthor === $authorOption ? 'selected' : '' }}>
                                    {{ $authorOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="read_time" value="{{ old('read_time', $post->read_time ?: 5) }}">

                    <!-- Toggle Tampilkan di Beranda -->
                    <div class="pt-1 space-y-3 border-t border-slate-100">
                        <label for="show_on_home" class="flex items-center justify-between gap-3 cursor-pointer pt-2">
                            <span class="text-xs font-bold text-slate-200">Tampilkan di Beranda</span>
                            <span class="relative inline-flex items-center">
                                <input type="checkbox" id="show_on_home" name="show_on_home" value="1"
                                       {{ old('show_on_home', $post->show_on_home ?? true) ? 'checked' : '' }}
                                       class="sr-only peer">
                                <span class="w-10 h-5.5 bg-slate-600 rounded-full peer peer-checked:bg-emerald-6000 transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-[#1E293B] after:rounded-full after:h-4.5 after:w-4.5 after:shadow-xs after:transition-all peer-checked:after:translate-x-[18px]"></span>
                            </span>
                        </label>

                        <label class="flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                            <input type="checkbox" checked class="w-4 h-4 rounded border-slate-600 text-amber-400 focus:ring-amber-500">
                            <span>Kirim Notifikasi ke Pembaca (Email/WA)</span>
                        </label>
                    </div>

                    <!-- Tombol Aksi Publikasi -->
                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                        <a href="{{ route('admin.posts.index') }}"
                           class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-[#1E293B] text-xs font-semibold text-slate-200 transition">
                            Batal
                        </a>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" id="btn-save-draft"
                                    class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-700 bg-[#1E293B] hover:bg-slate-700 text-xs font-semibold text-slate-200 transition cursor-pointer">
                                Simpan ke Draft
                            </button>
                            <button type="button" id="btn-publish-now"
                                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                                <span>Simpan &amp; Publikasikan</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Status Penyimpanan -->
                <div id="autosave-banner"
                     class="rounded-xl bg-emerald-600 border border-emerald-500/80 border-l-4 border-l-emerald-500 px-4 py-3 flex items-center gap-2.5 text-xs font-semibold text-emerald-700">
                    <svg class="w-4 h-4 text-emerald-100 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span id="autosave-text">Semua perubahan siap disimpan</span>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
@include('partials.image-compressor')
<script>
function execFmt(cmd, val = null) {
    document.getElementById('rich-editor')?.focus();
    document.execCommand(cmd, false, val);
}

function insertEditorLink() {
    const url = prompt('Masukkan URL tautan (contoh: https://...):');
    if (url) execFmt('createLink', url);
}

function insertEditorImage() {
    const url = prompt('Masukkan URL gambar untuk disisipkan:');
    if (url) execFmt('insertImage', url);
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('post-form');
    const editor = document.getElementById('rich-editor');
    const hiddenContent = document.getElementById('content-hidden');
    const statusSelect = document.getElementById('post-status');
    const excerptInput = document.getElementById('post-excerpt');
    const excerptCounter = document.getElementById('excerpt-counter');
    const autosaveText = document.getElementById('autosave-text');

    // Sync rich-text content on submit & edit
    function syncEditor() {
        if (!editor || !hiddenContent) return;
        const plain = (editor.textContent || '').trim();
        const hasMedia = editor.querySelector('img') !== null;
        if (plain === '' && !hasMedia) {
            if (editor.innerHTML !== '') editor.innerHTML = '';
            hiddenContent.value = '';
        } else {
            hiddenContent.value = editor.innerHTML;
        }
    }
    syncEditor();
    editor?.addEventListener('input', () => {
        syncEditor();
        if (autosaveText) autosaveText.textContent = 'Perubahan siap disimpan ke draft atau dipublikasikan';
    });

    // Character counter for snippet
    function updateCounter() {
        if (!excerptInput || !excerptCounter) return;
        const len = excerptInput.value.length;
        excerptCounter.textContent = `${len} / 500`;
        excerptCounter.classList.toggle('text-amber-600', len > 500);
    }
    updateCounter();
    excerptInput?.addEventListener('input', updateCounter);

    // Bottom action buttons ("Simpan ke Draft" vs "Publikasikan Sekarang")
    let pendingCompression = null;

    function triggerPostSubmit(targetStatus, clickedBtn) {
        syncEditor();
        if (statusSelect && targetStatus) {
            statusSelect.value = targetStatus;
        }
        if (form) form._activeSubmitter = clickedBtn;
        if (pendingCompression) {
            pendingCompression.finally(() => form?.requestSubmit());
        } else {
            form?.requestSubmit();
        }
    }

    document.getElementById('btn-save-draft')?.addEventListener('click', (e) => {
        triggerPostSubmit('draft', e.currentTarget);
    });

    document.getElementById('btn-publish-now')?.addEventListener('click', (e) => {
        let nextStatus = null;
        if (statusSelect && statusSelect.value !== 'draft') {
            nextStatus = 'published';
        } else if (statusSelect && !@json($isEdit)) {
            nextStatus = 'published';
        }
        triggerPostSubmit(nextStatus, e.currentTarget);
    });

    form?.addEventListener('submit', syncEditor);

    // Segmented Toggle Tipe Konten
    document.querySelectorAll('.type-pill input[name="type"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.type-pill').forEach(pill => {
                const input = pill.querySelector('input[type="radio"]');
                const active = input?.checked;
                pill.classList.toggle('bg-[#1E293B]', active);
                pill.classList.toggle('text-amber-400', active);
                pill.classList.toggle('shadow-xs', active);
                pill.classList.toggle('text-slate-300', !active);
            });
        });
    });

    // Interactive Tags Chip Selector
    const allTags = @json($allTagsPayload);
    let selectedIds = @json($selectedTagIds);

    const selectedListEl = document.getElementById('selected-tags-list');
    const availableListEl = document.getElementById('available-tags-list');
    const hiddenInputsEl = document.getElementById('tags-hidden-inputs');
    const openPickerBtn = document.getElementById('open-tag-picker');
    const pickerDropdown = document.getElementById('tag-picker-dropdown');

    function renderTags() {
        if (!selectedListEl || !availableListEl || !hiddenInputsEl) return;

        selectedListEl.innerHTML = '';
        hiddenInputsEl.innerHTML = '';

        selectedIds.forEach(id => {
            const tag = allTags.find(t => t.id === id);
            if (!tag) return;

            const chip = document.createElement('span');
            chip.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-700 border border-slate-700/80 text-xs font-medium text-slate-200';
            chip.innerHTML = `<span>${tag.name}</span><button type="button" class="text-slate-400 hover:text-slate-200 leading-none cursor-pointer" aria-label="Hapus tag">&times;</button>`;
            chip.querySelector('button').addEventListener('click', () => {
                selectedIds = selectedIds.filter(item => item !== id);
                renderTags();
            });
            selectedListEl.appendChild(chip);

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'tags[]';
            input.value = id;
            hiddenInputsEl.appendChild(input);
        });

        availableListEl.innerHTML = '';
        const remaining = allTags.filter(t => !selectedIds.includes(t.id));
        if (remaining.length === 0) {
            availableListEl.innerHTML = '<span class="text-xs text-slate-400 px-2 py-1">Semua tag sudah dipilih</span>';
        } else {
            remaining.forEach(tag => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'px-2.5 py-1 rounded-md bg-[#1E293B] hover:bg-amber-950 border border-slate-700 hover:border-amber-300 text-xs font-medium text-slate-200 hover:text-amber-400 transition cursor-pointer';
                btn.textContent = `+ ${tag.name}`;
                btn.addEventListener('click', () => {
                    selectedIds.push(tag.id);
                    renderTags();
                });
                availableListEl.appendChild(btn);
            });
        }
    }

    renderTags();

    openPickerBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        pickerDropdown?.classList.toggle('hidden');
    });

    pickerDropdown?.addEventListener('click', (e) => e.stopPropagation());
    document.addEventListener('click', () => pickerDropdown?.classList.add('hidden'));

    // Featured Image Upload (Click + Drag & Drop + Kompresi Canvas + Reset)
    const dropzone = document.getElementById('image-dropzone');
    const imgInput = document.getElementById('post-image-input');
    const imgPreview = document.getElementById('post-image-preview');
    const imgStatus = document.getElementById('post-image-status');
    const changeImgBtn = document.getElementById('btn-change-image');
    const resetImgBtn = document.getElementById('btn-reset-image');

    function handleImageFile(file) {
        if (!file || !file.type.startsWith('image/')) return;
        imgPreview.src = URL.createObjectURL(file);
        if (imgStatus) {
            imgStatus.textContent = 'Mengompres gambar...';
            imgStatus.classList.remove('hidden', 'text-emerald-700');
            imgStatus.classList.add('text-amber-400');
        }
        if (autosaveText) autosaveText.textContent = 'Mengompres gambar agar proses simpan lebih cepat...';

        pendingCompression = window.compressImageInputFile(file, imgInput, { maxWidth: 1100, quality: 0.78 })
            .then((result) => {
                if (result?.file && imgPreview) {
                    imgPreview.src = URL.createObjectURL(result.file);
                }
                if (result) {
                    const before = window.formatFileSize(result.originalSize);
                    const after = window.formatFileSize(result.compressedSize);
                    const summary = result.compressed
                        ? `Gambar dikompres: ${before} → ${after} (${result.width}px)`
                        : `Gambar siap diunggah (${after})`;
                    if (imgStatus) {
                        imgStatus.textContent = summary;
                        imgStatus.classList.remove('text-amber-400');
                        imgStatus.classList.add('text-emerald-700');
                    }
                    if (autosaveText) autosaveText.textContent = summary;
                }
            })
            .finally(() => {
                pendingCompression = null;
            });
    }

    dropzone?.addEventListener('click', () => imgInput?.click());
    changeImgBtn?.addEventListener('click', () => imgInput?.click());

    imgInput?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (file) handleImageFile(file);
    });

    ['dragenter', 'dragover'].forEach(evt => {
        dropzone?.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.add('border-amber-500', 'bg-amber-950/50');
        });
    });

    ['dragleave', 'drop'].forEach(evt => {
        dropzone?.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.remove('border-amber-500', 'bg-amber-950/50');
        });
    });

    dropzone?.addEventListener('drop', (e) => {
        const file = e.dataTransfer?.files?.[0];
        if (file && imgInput) {
            const dt = new DataTransfer();
            dt.items.add(file);
            imgInput.files = dt.files;
            handleImageFile(file);
        }
    });

    resetImgBtn?.addEventListener('click', () => {
        pendingCompression = null;
        if (imgInput) imgInput.value = '';
        if (imgPreview) imgPreview.src = imgPreview.dataset.defaultSrc;
        if (imgStatus) {
            imgStatus.textContent = '';
            imgStatus.classList.add('hidden');
        }
    });
});
</script>
@endpush
