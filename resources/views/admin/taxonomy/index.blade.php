@extends('layouts.admin')

@section('title', 'Kategori & Tag')

@section('breadcrumb')
    <span class="font-medium text-stone-500">Admin</span>
    <span class="mx-1.5 text-stone-600">/</span>
    <span class="font-medium text-stone-500">Manajemen Konten</span>
    <span class="mx-1.5 text-stone-600">/</span>
    <span class="font-bold text-[#1C1917]">Kategori &amp; Tag</span>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-[#1C1917]">Manajemen Kategori &amp; Tag</h1>
        <p class="text-sm text-stone-500 mt-0.5">Kelola pengelompokan kategori unit forklift &amp; crane, berita industri, dan tag topik.</p>
    </div>

    @if($errors->any())
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- Panel Kategori -->
        <div class="xl:col-span-7 space-y-5">
            <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
                <h2 class="text-base font-extrabold text-[#1C1917] mb-4">Tambah Kategori Baru</h2>
                <form method="POST" action="{{ route('admin.categories.store') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    @csrf
                    <div class="sm:col-span-5">
                        <input type="text" name="name" required placeholder="Nama kategori (mis. Forklift Diesel 5 Ton)"
                               class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-500 outline-none">
                    </div>
                    <div class="sm:col-span-4">
                        <select name="type" class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
                            <option value="all">Semua Konten</option>
                            <option value="case_study">Unit Forklift &amp; Crane</option>
                            <option value="post">Berita &amp; Artikel</option>
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <button type="submit" class="w-full py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold cursor-pointer">
                            + Tambah
                        </button>
                    </div>
                    <div class="sm:col-span-12">
                        <input type="text" name="description" placeholder="Deskripsi singkat kategori (opsional)..."
                               class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-500 outline-none">
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200 flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-[#1C1917]">Daftar Kategori ({{ $categories->count() }})</h3>
                </div>
                <div class="divide-y divide-stone-100">
                    @forelse($categories as $cat)
                        <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-stone-50/70">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-bold text-[#1C1917] text-sm">{{ $cat->name }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-stone-100 text-stone-600">
                                        {{ $cat->type === 'case_study' ? 'Unit Forklift & Crane' : ($cat->type === 'post' ? 'Berita & Artikel' : 'Semua') }}
                                    </span>
                                    <span class="text-xs text-stone-500">/{{ $cat->slug }}</span>
                                </div>
                                @if($cat->description)
                                    <p class="text-xs text-stone-500 mt-1">{{ $cat->description }}</p>
                                @endif
                                <p class="text-[11px] text-stone-500 mt-1">
                                    {{ $cat->case_studies_count }} Unit &bull; {{ $cat->posts_count }} Berita/Artikel
                                </p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button"
                                        onclick="openEditCategory({{ $cat->id }}, @js($cat->name), @js($cat->type), @js($cat->description ?? ''))"
                                        class="px-2.5 py-1.5 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 text-xs font-semibold cursor-pointer">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($cat->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-semibold cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="p-6 text-center text-sm text-stone-500">Belum ada kategori.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Panel Tag -->
        <div class="xl:col-span-5 space-y-5">
            <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
                <h2 class="text-base font-extrabold text-[#1C1917] mb-4">Tambah Tag Baru</h2>
                <form method="POST" action="{{ route('admin.tags.store') }}" class="flex items-center gap-2.5">
                    @csrf
                    <input type="text" name="name" required placeholder="Nama tag (mis. Keselamatan K3)"
                           class="flex-1 rounded-xl border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-500 outline-none">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold cursor-pointer shrink-0">
                        + Tambah
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200">
                    <h3 class="text-sm font-extrabold text-[#1C1917]">Daftar Tag ({{ $tags->count() }})</h3>
                </div>
                <div class="divide-y divide-stone-100">
                    @forelse($tags as $tag)
                        <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-stone-50/70">
                            <div>
                                <span class="font-semibold text-[#1C1917] text-sm">#{{ $tag->name }}</span>
                                <span class="block text-[11px] text-stone-500">{{ $tag->case_studies_count + $tag->posts_count }} konten terkait</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                        onclick="openEditTag({{ $tag->id }}, @js($tag->name))"
                                        class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 text-xs font-semibold cursor-pointer">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}" onsubmit="return confirm('Hapus tag #{{ addslashes($tag->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-semibold cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="p-6 text-center text-sm text-stone-500">Belum ada tag.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div id="edit-cat-modal" class="hidden fixed inset-0 z-50 bg-stone-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-extrabold text-[#1C1917] mb-4">Edit Kategori</h3>
            <form id="edit-cat-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Nama Kategori</label>
                    <input type="text" id="edit-cat-name" name="name" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Tipe</label>
                    <select id="edit-cat-type" name="type" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm outline-none focus:border-amber-500">
                        <option value="all">Semua Konten</option>
                        <option value="case_study">Unit Forklift &amp; Crane</option>
                        <option value="post">Berita &amp; Artikel</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Deskripsi</label>
                    <textarea id="edit-cat-desc" name="description" rows="2" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm outline-none focus:border-amber-500"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('edit-cat-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 text-white text-sm font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Tag -->
    <div id="edit-tag-modal" class="hidden fixed inset-0 z-50 bg-stone-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl">
            <h3 class="text-lg font-extrabold text-[#1C1917] mb-4">Edit Tag</h3>
            <form id="edit-tag-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Nama Tag</label>
                    <input type="text" id="edit-tag-name" name="name" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm outline-none focus:border-amber-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('edit-tag-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 text-white text-sm font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function openEditCategory(id, name, type, desc) {
    document.getElementById('edit-cat-form').action = `/admin/kategori/${id}`;
    document.getElementById('edit-cat-name').value = name;
    document.getElementById('edit-cat-type').value = type;
    document.getElementById('edit-cat-desc').value = desc;
    document.getElementById('edit-cat-modal').classList.remove('hidden');
}

function openEditTag(id, name) {
    document.getElementById('edit-tag-form').action = `/admin/tag/${id}`;
    document.getElementById('edit-tag-name').value = name;
    document.getElementById('edit-tag-modal').classList.remove('hidden');
}
</script>
@endpush
