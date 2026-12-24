<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Support\ContentSanitizer;
use App\Support\ImageUploadHelper;
use App\Support\PublicCache;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');
        $categoryId = (string) $request->query('category_id', '');
        $page = max(1, (int) $request->query('page', 1));

        $emptyPaginator = new LengthAwarePaginator([], 0, 10, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        $posts = $emptyPaginator;
        $categories = $this->safeCategories();

        try {
            if (Schema::hasTable('posts')) {
                $query = Post::query();

                if (Schema::hasTable('categories') && Post::tableHasColumn('category_id')) {
                    $query->with('category:id,name');
                }

                if ($search !== '') {
                    $query->where(function ($q) use ($search): void {
                        if (Post::tableHasColumn('title')) {
                            $q->where('title', 'like', "%{$search}%");
                        }
                        if (Post::tableHasColumn('excerpt')) {
                            $q->orWhere('excerpt', 'like', "%{$search}%");
                        }
                    });
                }

                $typeCol = Post::firstExistingColumn(['type', 'post_type']);
                if ($typeCol !== null && in_array($type, ['news', 'article'], true)) {
                    $query->where($typeCol, $type);
                }

                if (Post::tableHasColumn('status') && in_array($status, ['published', 'draft'], true)) {
                    $query->where('status', $status);
                }

                if ($categoryId !== '' && Post::tableHasColumn('category_id')) {
                    $query->where('category_id', $categoryId);
                }

                if (Post::tableHasColumn('updated_at')) {
                    $query->orderByDesc('updated_at');
                } else {
                    $query->orderByDesc('id');
                }

                $posts = $query->paginate(10)->withQueryString();
            }
        } catch (QueryException|\Throwable) {
            $posts = $emptyPaginator;
        }

        return view('admin.posts.index', [
            'posts' => $posts,
            'categories' => $categories,
            'search' => $search,
            'activeType' => $type,
            'activeStatus' => $status,
            'activeCategory' => $categoryId,
        ]);
    }

    public function create(Request $request): View
    {
        $defaultType = in_array($request->query('type'), ['news', 'article'], true)
            ? $request->query('type')
            : 'news';

        return view('admin.posts.form', [
            'post' => new Post([
                'type' => $defaultType,
                'status' => 'published',
                'show_on_home' => true,
                'read_time' => 5,
                'author_name' => 'Admin Forklift Malang',
                'published_at' => now(),
            ]),
            'categories' => $this->safeCategories(),
            'tags' => $this->safeTags(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $data = $this->preparePayload($request, $validated);
        $data['user_id'] = auth()->id();
        $slugSource = trim((string) ($validated['slug'] ?? '')) ?: $validated['title'];
        $data['slug'] = $this->uniqueSlug($slugSource);

        if ($request->hasFile('featured_image')) {
            $imageCol = Post::firstExistingColumn(['featured_image', 'cover_image', 'image', 'thumbnail', 'image_url']) ?? 'featured_image';
            $data[$imageCol] = $this->storeImage($request->file('featured_image'), $imageCol);
        }

        $filteredData = $this->filterToExistingPostColumns($data);

        $post = $this->persistWithUniqueSlug(function (string $slug) use ($filteredData): Post {
            if (Post::tableHasColumn('slug')) {
                $filteredData['slug'] = $slug;
            }

            return Post::create($filteredData);
        }, $data['slug'], $slugSource);

        $tagIds = $this->resolveValidTagIds($request->input('tags', []));
        if ($tagIds !== [] && Schema::hasTable('post_tag')) {
            $post->tags()->sync($tagIds);
        }
        PublicCache::flushPosts($post->type);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Konten "' . $post->title . '" berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        if (Schema::hasTable('post_tag') && Schema::hasTable('tags')) {
            $post->load('tags:id,name');
        }

        return view('admin.posts.form', [
            'post' => $post,
            'categories' => $this->safeCategories(),
            'tags' => $this->safeTags(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $previousType = $post->type;
        $validated = $this->validateData($request);
        $data = $this->preparePayload($request, $validated, $post);
        $slugSource = trim((string) ($validated['slug'] ?? '')) ?: $validated['title'];
        $data['slug'] = $this->uniqueSlug($slugSource, $post->id, $post->slug);

        if ($request->hasFile('featured_image')) {
            $this->deleteOldUploadedImage($post->raw_image);
            $imageCol = Post::firstExistingColumn(['featured_image', 'cover_image', 'image', 'thumbnail', 'image_url']) ?? 'featured_image';
            $data[$imageCol] = $this->storeImage($request->file('featured_image'), $imageCol);
        }

        $filteredData = $this->filterToExistingPostColumns($data);

        $this->persistWithUniqueSlug(function (string $slug) use ($post, $filteredData): Post {
            if (Post::tableHasColumn('slug')) {
                $filteredData['slug'] = $slug;
            }
            $post->update($filteredData);

            return $post;
        }, $data['slug'], $slugSource, $post->id);

        if (Schema::hasTable('post_tag')) {
            $post->tags()->sync($this->resolveValidTagIds($request->input('tags', [])));
        }
        PublicCache::flushPosts($previousType === $post->type ? $post->type : null);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Konten "' . $post->title . '" berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->title;
        $type = $post->type;
        $this->deleteOldUploadedImage($post->raw_image);
        $post->delete();
        PublicCache::flushPosts($type);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Konten "' . $title . '" berhasil dihapus.');
    }

    protected function validateData(Request $request): array
    {
        $categoryRules = ['nullable', 'integer'];
        if (Schema::hasTable('categories')) {
            $categoryRules[] = 'exists:categories,id';
        }

        return $request->validate([
            'type' => ['required', 'in:news,article'],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220'],
            'category_id' => $categoryRules,
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:120'],
            'read_time' => ['nullable', 'integer', 'min:1', 'max:60'],
            'status' => ['required', 'in:published,draft'],
            'published_at' => ['nullable', 'date'],
            'show_on_home' => ['nullable', 'boolean'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer'],
        ], [
            'title.required' => 'Judul konten wajib diisi.',
            'excerpt.required' => 'Ringkasan / snippet wajib diisi.',
            'excerpt.max' => 'Ringkasan / snippet maksimal 500 karakter.',
            'content.required' => 'Isi konten wajib diisi.',
            'author_name.required' => 'Nama penulis wajib diisi.',
            'featured_image.image' => 'Gambar utama harus berupa file gambar yang valid.',
            'featured_image.max' => 'Ukuran gambar utama maksimal 2 MB agar proses simpan cepat.',
        ]);
    }

    protected function preparePayload(Request $request, array $validated, ?Post $existing = null): array
    {
        $status = $validated['status'];
        $publishedAt = $validated['published_at'] ?? $existing?->published_at;
        if ($status === 'published' && ! $publishedAt) {
            $publishedAt = now();
        }

        $cleanContent = ContentSanitizer::clean($validated['content']);

        return [
            'category_id' => $validated['category_id'] ?? null,
            'type' => $validated['type'],
            'title' => trim($validated['title']),
            'excerpt' => trim($validated['excerpt']),
            'content' => $cleanContent,
            'body' => $cleanContent,
            'author_name' => $validated['author_name'],
            'read_time' => $validated['read_time'] ?? 5,
            'status' => $status,
            'is_published' => $status === 'published',
            'show_on_home' => $request->boolean('show_on_home'),
            'published_at' => $publishedAt,
        ];
    }

    protected function filterToExistingPostColumns(array $data): array
    {
        $columns = Post::tableColumns();
        if ($columns === []) {
            return $data;
        }

        return array_intersect_key($data, array_flip($columns));
    }

    protected function safeCategories(): Collection
    {
        try {
            if (! Schema::hasTable('categories')) {
                return collect();
            }

            return Category::select(['id', 'name'])->orderBy('name')->get();
        } catch (\Throwable) {
            return collect();
        }
    }

    protected function safeTags(): Collection
    {
        try {
            if (! Schema::hasTable('tags')) {
                return collect();
            }

            return Tag::select(['id', 'name'])->orderBy('name')->get();
        } catch (\Throwable) {
            return collect();
        }
    }

    protected function resolveValidTagIds(mixed $rawTags): array
    {
        if (! Schema::hasTable('tags')) {
            return [];
        }

        $ids = collect(is_array($rawTags) ? $rawTags : [])
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        if ($ids === []) {
            return [];
        }

        return Tag::whereIn('id', $ids)->pluck('id')->all();
    }

    protected function uniqueSlug(string $source, ?int $ignoreId = null, ?string $currentSlug = null): string
    {
        return Post::generateUniqueSlug($source, $ignoreId, $currentSlug);
    }

    protected function persistWithUniqueSlug(callable $callback, string $initialSlug, string $source, ?int $ignoreId = null): Post
    {
        $slug = $initialSlug;
        $base = Str::limit(Str::slug($source), 180, '') ?: 'konten-forklift';

        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                return $callback($slug);
            } catch (QueryException $e) {
                if (! $this->isDuplicateSlugException($e) || $attempt === 4) {
                    throw $e;
                }

                $slug = $this->uniqueSlug($base . '-' . Str::lower(Str::random(5)), $ignoreId);
            }
        }

        return $callback($base . '-' . Str::lower(Str::random(6)));
    }

    protected function isDuplicateSlugException(QueryException $e): bool
    {
        $sqlState = (string) ($e->errorInfo[0] ?? $e->getCode());
        $driverCode = (int) ($e->errorInfo[1] ?? 0);
        $message = strtolower($e->getMessage());

        return ($sqlState === '23000' || $driverCode === 1062)
            && (str_contains($message, 'slug') || str_contains($message, 'duplicate') || str_contains($message, 'unique'));
    }

    protected function storeImage($file, string $column = 'featured_image'): string
    {
        return ImageUploadHelper::storeForColumn($file, 'posts', 'posts', $column);
    }

    protected function deleteOldUploadedImage(?string $path): void
    {
        ImageUploadHelper::deleteOld($path);
    }
}
