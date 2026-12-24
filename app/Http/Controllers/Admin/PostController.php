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
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = $request->query('type', '');
        $status = $request->query('status', '');
        $categoryId = $request->query('category_id', '');

        $query = Post::select([
            'id', 'category_id', 'type', 'title', 'slug', 'excerpt',
            Post::lightweightImageSelect(),
            'status', 'show_on_home', 'views_count', 'published_at', 'created_at', 'updated_at',
        ])->with('category:id,name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if (in_array($type, ['news', 'article'], true)) {
            $query->where('type', $type);
        }

        if (in_array($status, ['published', 'draft'], true)) {
            $query->where('status', $status);
        }

        if ($categoryId !== '') {
            $query->where('category_id', $categoryId);
        }

        $posts = $query->orderByDesc('updated_at')->paginate(10)->withQueryString();
        $categories = Category::select(['id', 'name'])->orderBy('name')->get();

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
<<<<<<< HEAD
                'author_name' => 'Admin Rental Mobil Malang',
=======
                'author_name' => 'Admin Forklift Malang',
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
                'published_at' => now(),
            ]),
            'categories' => Category::select(['id', 'name'])->orderBy('name')->get(),
            'tags' => Tag::select(['id', 'name'])->orderBy('name')->get(),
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
<<<<<<< HEAD
            $data['featured_image'] = $this->storeImage($request->file('featured_image'));
=======
            $imageCol = Post::firstExistingColumn(['featured_image', 'cover_image', 'image', 'thumbnail', 'image_url']) ?? 'featured_image';
            $data[$imageCol] = $this->storeImage($request->file('featured_image'), $imageCol);
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
        }

        $post = $this->persistWithUniqueSlug(function (string $slug) use ($data): Post {
            $data['slug'] = $slug;

            return Post::create($data);
        }, $data['slug'], $slugSource);

        $tagIds = $this->resolveValidTagIds($request->input('tags', []));
        if ($tagIds !== []) {
            $post->tags()->sync($tagIds);
        }
        PublicCache::flushPosts($post->type);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Konten "' . $post->title . '" berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        $post->load('tags:id,name');

        return view('admin.posts.form', [
            'post' => $post,
            'categories' => Category::select(['id', 'name'])->orderBy('name')->get(),
            'tags' => Tag::select(['id', 'name'])->orderBy('name')->get(),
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
<<<<<<< HEAD
            $this->deleteOldUploadedImage($post->featured_image);
            $data['featured_image'] = $this->storeImage($request->file('featured_image'));
=======
            $this->deleteOldUploadedImage($post->raw_image);
            $imageCol = Post::firstExistingColumn(['featured_image', 'cover_image', 'image', 'thumbnail', 'image_url']) ?? 'featured_image';
            $data[$imageCol] = $this->storeImage($request->file('featured_image'), $imageCol);
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
        }

        $this->persistWithUniqueSlug(function (string $slug) use ($post, $data): Post {
            $data['slug'] = $slug;
            $post->update($data);

            return $post;
        }, $data['slug'], $slugSource, $post->id);

        $post->tags()->sync($this->resolveValidTagIds($request->input('tags', [])));
        PublicCache::flushPosts($previousType === $post->type ? $post->type : null);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Konten "' . $post->title . '" berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->title;
        $type = $post->type;
        $this->deleteOldUploadedImage($post->featured_image);
        $post->delete();
        PublicCache::flushPosts($type);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Konten "' . $title . '" berhasil dihapus.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:news,article'],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220'],
            'category_id' => ['nullable', 'exists:categories,id'],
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
            'show_on_home' => $request->boolean('show_on_home'),
            'published_at' => $publishedAt,
        ];
    }

    protected function resolveValidTagIds(mixed $rawTags): array
    {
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
        $base = Str::limit(Str::slug($source), 180, '') ?: 'konten-otomotif';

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
