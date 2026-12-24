<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tag;
use App\Support\PublicCache;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TaxonomyController extends Controller
{
    public function index(): View
    {
        $categories = collect();
        $tags = collect();

        try {
            if (Schema::hasTable('categories')) {
                $catQuery = Category::query();
                if (Schema::hasColumn('categories', 'name')) {
                    $catQuery->orderBy('name');
                } else {
                    $catQuery->orderBy('id');
                }

                if (Schema::hasTable('posts') && Schema::hasColumn('posts', 'category_id')) {
                    $catQuery->withCount('posts');
                }

                $categories = $catQuery->get();
            }
        } catch (QueryException|\Throwable) {
            $categories = collect();
        }

        try {
            if (Schema::hasTable('tags')) {
                $tagQuery = Tag::query();
                if (Schema::hasColumn('tags', 'name')) {
                    $tagQuery->orderBy('name');
                } else {
                    $tagQuery->orderBy('id');
                }

                if (
                    Schema::hasTable('post_tag')
                    && Schema::hasTable('posts')
                    && Schema::hasColumn('post_tag', 'tag_id')
                    && Schema::hasColumn('post_tag', 'post_id')
                ) {
                    $tagQuery->withCount('posts');
                }

                $tags = $tagQuery->get();
            }
        } catch (QueryException|\Throwable) {
            $tags = collect();
        }

        return view('admin.taxonomy.index', compact('categories', 'tags'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('categories')) {
            return redirect()->route('admin.taxonomy.index')
                ->with('error', 'Tabel categories belum tersedia pada database ini. Gunakan Tag untuk pengelompokan konten.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:case_study,post,all'],
            'description' => ['nullable', 'string', 'max:400'],
            'color' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        $slug = $this->uniqueCategorySlug($validated['name']);

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'color' => $validated['color'] ?? 'blue',
        ]);
        PublicCache::flushTaxonomy();

        return redirect()->route('admin.taxonomy.index')
            ->with('success', 'Kategori "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, int $category): RedirectResponse
    {
        if (! Schema::hasTable('categories')) {
            return redirect()->route('admin.taxonomy.index')
                ->with('error', 'Tabel categories belum tersedia pada database ini.');
        }

        $record = Category::findOrFail($category);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:case_study,post,all'],
            'description' => ['nullable', 'string', 'max:400'],
            'color' => ['nullable', 'string', 'max:30'],
        ]);

        $record->update([
            'name' => $validated['name'],
            'slug' => $this->uniqueCategorySlug($validated['name'], $record->id),
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'color' => $validated['color'] ?? 'blue',
        ]);
        PublicCache::flushTaxonomy();

        return redirect()->route('admin.taxonomy.index')
            ->with('success', 'Kategori "' . $record->name . '" berhasil diperbarui.');
    }

    public function destroyCategory(int $category): RedirectResponse
    {
        if (! Schema::hasTable('categories')) {
            return redirect()->route('admin.taxonomy.index')
                ->with('error', 'Tabel categories belum tersedia pada database ini.');
        }

        $record = Category::findOrFail($category);
        $name = $record->name;
        $record->delete();
        PublicCache::flushTaxonomy();

        return redirect()->route('admin.taxonomy.index')
            ->with('success', 'Kategori "' . $name . '" berhasil dihapus.');
    }

    public function storeTag(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('tags')) {
            return redirect()->route('admin.taxonomy.index')
                ->with('error', 'Tabel tags belum tersedia pada database ini.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
        ], [
            'name.required' => 'Nama tag wajib diisi.',
        ]);

        $slug = $this->uniqueTagSlug($validated['name']);

        Tag::create([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);
        PublicCache::flushTaxonomy();

        return redirect()->route('admin.taxonomy.index')
            ->with('success', 'Tag "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function updateTag(Request $request, Tag $tag): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
        ]);

        $tag->update([
            'name' => $validated['name'],
            'slug' => $this->uniqueTagSlug($validated['name'], $tag->id),
        ]);
        PublicCache::flushTaxonomy();

        return redirect()->route('admin.taxonomy.index')
            ->with('success', 'Tag "' . $tag->name . '" berhasil diperbarui.');
    }

    public function destroyTag(Tag $tag): RedirectResponse
    {
        $name = $tag->name;
        $tag->delete();
        PublicCache::flushTaxonomy();

        return redirect()->route('admin.taxonomy.index')
            ->with('success', 'Tag "' . $name . '" berhasil dihapus.');
    }

    protected function uniqueCategorySlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $i = 2;

        while (Category::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    protected function uniqueTagSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'tag';
        $slug = $base;
        $i = 2;

        while (Tag::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
