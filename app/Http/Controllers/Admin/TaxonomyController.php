<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tag;
use App\Support\PublicCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TaxonomyController extends Controller
{
    public function index(): View
    {
<<<<<<< HEAD
        $categories = Category::withCount(['caseStudies', 'posts'])->orderBy('name')->get();
        $tags = Tag::withCount(['caseStudies', 'posts'])->orderBy('name')->get();
=======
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

                $counts = [];
                if (
                    Schema::hasTable('forklift_case_studies')
                    && Schema::hasColumn('forklift_case_studies', 'category_id')
                ) {
                    $counts[] = 'caseStudies';
                }
                if (
                    Schema::hasTable('posts')
                    && Schema::hasColumn('posts', 'category_id')
                ) {
                    $counts[] = 'posts';
                }
                if ($counts !== []) {
                    $catQuery->withCount($counts);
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

                $counts = [];
                if (
                    Schema::hasTable('forklift_case_study_tag')
                    && Schema::hasTable('forklift_case_studies')
                    && Schema::hasColumn('forklift_case_study_tag', 'tag_id')
                    && Schema::hasColumn('forklift_case_study_tag', 'forklift_case_study_id')
                ) {
                    $counts[] = 'caseStudies';
                }
                if (
                    Schema::hasTable('post_tag')
                    && Schema::hasTable('posts')
                    && Schema::hasColumn('post_tag', 'tag_id')
                    && Schema::hasColumn('post_tag', 'post_id')
                ) {
                    $counts[] = 'posts';
                }
                if ($counts !== []) {
                    $tagQuery->withCount($counts);
                }
                $tags = $tagQuery->get();
            }
        } catch (QueryException|\Throwable) {
            $tags = collect();
        }
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)

        return view('admin.taxonomy.index', compact('categories', 'tags'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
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

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:case_study,post,all'],
            'description' => ['nullable', 'string', 'max:400'],
            'color' => ['nullable', 'string', 'max:30'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => $this->uniqueCategorySlug($validated['name'], $category->id),
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'color' => $validated['color'] ?? 'blue',
        ]);
        PublicCache::flushTaxonomy();

        return redirect()->route('admin.taxonomy.index')
            ->with('success', 'Kategori "' . $category->name . '" berhasil diperbarui.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $name = $category->name;
        $category->delete();
        PublicCache::flushTaxonomy();

        return redirect()->route('admin.taxonomy.index')
            ->with('success', 'Kategori "' . $name . '" berhasil dihapus.');
    }

    public function storeTag(Request $request): RedirectResponse
    {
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
