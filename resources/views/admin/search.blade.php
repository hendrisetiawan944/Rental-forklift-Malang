@extends('layouts.admin')

@section('title', 'Pencarian Global')

@section('breadcrumb')
    <span class="font-medium text-slate-500">Admin</span>
    <span class="mx-1.5 text-slate-600">/</span>
    <span class="font-bold text-slate-900">Pencarian</span>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-white">Hasil Pencarian Global</h1>
        <p class="text-sm text-slate-500 mt-0.5">Kata kunci: <strong class="text-slate-900">"{{ $q ?: '-' }}"</strong></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-base font-extrabold text-white mb-3">Studi Kasus Mobil ({{ $caseStudies->count() }})</h2>
            <div class="divide-y divide-slate-100">
                @forelse($caseStudies as $cs)
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <a href="{{ route('admin.case-studies.edit', $cs) }}" class="text-sm font-bold text-white hover:text-amber-400">{{ $cs->name }}</a>
                            <p class="text-xs text-slate-500">{{ $cs->brand }} &bull; {{ $cs->segment }}</p>
                        </div>
                        <a href="{{ route('admin.case-studies.edit', $cs) }}" class="text-xs font-semibold text-amber-400">Edit &rarr;</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-3">Tidak ada studi kasus yang cocok.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-base font-extrabold text-white mb-3">Berita &amp; Artikel ({{ $posts->count() }})</h2>
            <div class="divide-y divide-slate-100">
                @forelse($posts as $post)
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-bold text-white hover:text-amber-400 truncate block">{{ $post->title }}</a>
                            <p class="text-xs text-slate-500">{{ $post->type_label }} &bull; {{ $post->status === 'published' ? 'Terbit' : 'Draft' }}</p>
                        </div>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-xs font-semibold text-amber-400 shrink-0">Edit &rarr;</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-3">Tidak ada berita atau artikel yang cocok.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
