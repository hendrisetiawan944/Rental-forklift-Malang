@extends('layouts.admin')

@section('title', 'Pencarian Global')

@section('breadcrumb')
    <span class="font-medium text-stone-500">Admin</span>
    <span class="mx-1.5 text-stone-600">/</span>
    <span class="font-bold text-[#1C1917]">Pencarian</span>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-[#1C1917]">Hasil Pencarian Global</h1>
        <p class="text-sm text-stone-500 mt-0.5">Kata kunci: <strong class="text-[#1C1917]">"{{ $q ?: '-' }}"</strong></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <h2 class="text-base font-extrabold text-[#1C1917] mb-3">Unit Forklift &amp; Crane ({{ $caseStudies->count() }})</h2>
            <div class="divide-y divide-stone-100">
                @forelse($caseStudies as $cs)
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <a href="{{ route('admin.case-studies.edit', $cs) }}" class="text-sm font-bold text-[#1C1917] hover:text-amber-700">{{ $cs->name }}</a>
                            <p class="text-xs text-stone-500">{{ $cs->brand }} &bull; {{ $cs->segment }}</p>
                        </div>
                        <a href="{{ route('admin.case-studies.edit', $cs) }}" class="text-xs font-semibold text-amber-600">Edit &rarr;</a>
                    </div>
                @empty
                    <p class="text-sm text-stone-500 py-3">Tidak ada unit forklift atau crane yang cocok.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <h2 class="text-base font-extrabold text-[#1C1917] mb-3">Berita &amp; Artikel ({{ $posts->count() }})</h2>
            <div class="divide-y divide-stone-100">
                @forelse($posts as $post)
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-bold text-[#1C1917] hover:text-amber-700 truncate block">{{ $post->title }}</a>
                            <p class="text-xs text-stone-500">{{ $post->type_label }} &bull; {{ $post->status === 'published' ? 'Terbit' : 'Draft' }}</p>
                        </div>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-xs font-semibold text-amber-600 shrink-0">Edit &rarr;</a>
                    </div>
                @empty
                    <p class="text-sm text-stone-500 py-3">Tidak ada berita atau artikel yang cocok.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
