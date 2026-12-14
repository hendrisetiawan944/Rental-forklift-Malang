@extends('layouts.admin')

@section('title', 'Pencarian Global')

@section('breadcrumb')
    <span class="font-medium text-slate-400">Admin</span>
    <span class="mx-1.5 text-slate-300">/</span>
    <span class="font-bold text-slate-800">Pencarian</span>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Hasil Pencarian Global</h1>
        <p class="text-sm text-slate-500 mt-0.5">Kata kunci: <strong class="text-slate-800">"{{ $q ?: '-' }}"</strong></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-base font-extrabold text-slate-900 mb-3">Studi Kasus Mobil ({{ $caseStudies->count() }})</h2>
            <div class="divide-y divide-slate-100">
                @forelse($caseStudies as $cs)
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <a href="{{ route('admin.case-studies.edit', $cs) }}" class="text-sm font-bold text-slate-900 hover:text-blue-600">{{ $cs->name }}</a>
                            <p class="text-xs text-slate-500">{{ $cs->brand }} &bull; {{ $cs->segment }}</p>
                        </div>
                        <a href="{{ route('admin.case-studies.edit', $cs) }}" class="text-xs font-semibold text-blue-600">Edit &rarr;</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-3">Tidak ada studi kasus yang cocok.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-base font-extrabold text-slate-900 mb-3">Berita &amp; Artikel ({{ $posts->count() }})</h2>
            <div class="divide-y divide-slate-100">
                @forelse($posts as $post)
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-bold text-slate-900 hover:text-blue-600 truncate block">{{ $post->title }}</a>
                            <p class="text-xs text-slate-500">{{ $post->type_label }} &bull; {{ $post->status === 'published' ? 'Terbit' : 'Draft' }}</p>
                        </div>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-xs font-semibold text-blue-600 shrink-0">Edit &rarr;</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-3">Tidak ada berita atau artikel yang cocok.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
