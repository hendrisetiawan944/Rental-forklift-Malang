<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Support\ImageUploadHelper;
use App\Support\PublicCache;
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
            'id', 'category_id', 'type', 'title', 'slug', 'excerpt', 'featured_image',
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
                'author_name' => auth()->user()->name ?? 'Tim Redaksi Otomotif',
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
        $data['slug'] = $this->uniqueSlug(($validated['slug'] ?? '') ?: $validated['title']);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->storeImage($request->file('featured_image'));
        }

        $post = Post::create($data);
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
        $data['slug'] = $this->uniqueSlug(($validated['slug'] ?? '') ?: $validated['title'], $post->id, $post->slug);

        if ($request->hasFile('featured_image')) {
            $this->deleteOldUploadedImage($post->featured_image);
            $data['featured_image'] = $this->storeImage($request->file('featured_image'));
        }

        $post->update($data);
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

        return [
            'category_id' => $validated['category_id'] ?? null,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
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
        $base = Str::slug($source) ?: 'konten-otomotif';

        if ($currentSlug !== null && $base === $currentSlug) {
            return $currentSlug;
        }

        $slug = $base;
        $counter = 2;

        while (
            Post::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    protected function storeImage($file): string
    {
        return ImageUploadHelper::store($file, 'posts');
    }

    protected function deleteOldUploadedImage(?string $path): void
    {
        ImageUploadHelper::deleteOld($path);
    }
}
