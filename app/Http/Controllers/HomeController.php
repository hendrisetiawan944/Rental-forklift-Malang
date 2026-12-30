<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\ContactMessage;
use App\Models\ForkliftCaseStudy;
use App\Models\ForkliftUnit;
use App\Models\PageView;
use App\Models\Post;
use App\Support\PublicCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class HomeController extends Controller
{
    public const SEGMENTS = [
        'Semua',
        'MPV / Keluarga',
        'City Car',
        'SUV',
        'SUV / Hybrid',
    ];

    public function index(Request $request): View
    {
        $activeSegment = $request->query('segmen', 'Semua');

        $payload = PublicCache::remember('home_page', [], 90, function () {
            $caseStudies = Schema::hasTable('forklift_case_studies')
                ? ForkliftCaseStudy::query()
                    ->published()
                    ->orderByDesc('is_featured')
                    ->orderByDesc('views_count')
                    ->take(12)
                    ->get()
                : (Schema::hasTable('forklift_units')
                    ? ForkliftUnit::query()->with('images')->published()->orderedForCatalog()->take(12)->get()
                    : collect());

            $postListColumns = [
                'id', 'category_id', 'type', 'title', 'slug', 'excerpt',
                Post::lightweightImageSelect(),
                'author_name', 'read_time', 'show_on_home', 'published_at', 'created_at', 'updated_at',
            ];

            $recentPosts = Post::select($postListColumns)
                ->with('category:id,name')
                ->published()
                ->orderByDesc('show_on_home')
                ->orderByDesc('published_at')
                ->take(16)
                ->get();

            return [
                'caseStudies' => $caseStudies,
                'latestNews' => $recentPosts->where('type', 'news')->take(4)->values(),
                'latestArticles' => $recentPosts->where('type', 'article')->take(3)->values(),
            ];
        });

        return view('frontend.home', [
            'segments' => self::SEGMENTS,
            'activeSegment' => $activeSegment,
            'caseStudies' => $payload['caseStudies'],
            'latestNews' => $payload['latestNews'],
            'latestArticles' => $payload['latestArticles'],
        ]);
    }

    public function caseStudies(Request $request): View
    {
        $segment = (string) $request->query('segmen', 'Semua');
        $search = trim((string) $request->query('q', ''));
        $page = max(1, (int) $request->query('page', 1));
        $ttl = $search === '' ? 90 : 60;

        $caseStudies = PublicCache::remember(
            'case_studies_index',
            ['segmen' => $segment, 'q' => $search, 'page' => $page],
            $ttl,
            function () use ($segment, $search) {
                if (! Schema::hasTable('forklift_case_studies') && Schema::hasTable('forklift_units')) {
                    return ForkliftUnit::query()
                        ->with('images')
                        ->published()
                        ->filterSegment($segment)
                        ->searchKeyword($search)
                        ->orderedForCatalog()
                        ->paginate(9);
                }

                if (! Schema::hasTable('forklift_case_studies')) {
                    return new LengthAwarePaginator([], 0, 9, LengthAwarePaginator::resolveCurrentPage());
                }

                $query = ForkliftCaseStudy::query()->published();

                if ($segment !== 'Semua' && $segment !== '') {
                    if ($segment === 'SUV / Hybrid' || $segment === 'EV / Hybrid') {
                        $query->whereIn('segment', ['EV / Hybrid', 'SUV / Hybrid']);
                    } else {
                        $query->where('segment', $segment);
                    }
                }

                if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('brand', 'like', "%{$search}%")
                            ->orWhere('summary', 'like', "%{$search}%")
                            ->orWhere('transmission', 'like', "%{$search}%");
                    });
                }

                return $query->orderByDesc('is_featured')
                    ->orderByDesc('views_count')
                    ->paginate(9);
            }
        );

        $caseStudies->appends($request->query());

        return view('frontend.case-studies.index', [
            'segments' => self::SEGMENTS,
            'activeSegment' => $segment,
            'search' => $search,
            'caseStudies' => $caseStudies,
        ]);
    }

    public function showCaseStudy(string $slug, Request $request): View
    {
        if (! Schema::hasTable('forklift_case_studies') && ! Schema::hasTable('forklift_units')) {
            abort(404);
        }

        if (! Schema::hasTable('forklift_case_studies') && Schema::hasTable('forklift_units')) {
            $query = ForkliftUnit::query()->with('images')->where('slug', $slug);
            if (! auth()->check() || ! auth()->user()->isAdmin()) {
                $query->published();
            }
            $caseStudy = $query->firstOrFail();

            $related = PublicCache::remember('case_study_related', ['exclude' => $caseStudy->id], 90, function () use ($caseStudy) {
                return ForkliftUnit::query()
                    ->with('images')
                    ->published()
                    ->where('id', '!=', $caseStudy->id)
                    ->orderedForCatalog()
                    ->take(3)
                    ->get();
            });

            return view('frontend.case-studies.show', [
                'caseStudy' => $caseStudy,
                'related' => $related,
            ]);
        }

        $query = ForkliftCaseStudy::query()->where('slug', $slug);
        if (Schema::hasTable('categories')) {
            $query->with('category:id,name,slug');
        }
        if (Schema::hasTable('forklift_case_study_tag') && Schema::hasTable('tags')) {
            $query->with('tags:id,name,slug');
        }

        if (! auth()->check() || ! auth()->user()->isAdmin()) {
            $query->published();
        }

        $caseStudy = $query->firstOrFail();

        if ($caseStudy->status === 'published') {
            $ip = $request->ip();
            $ua = substr((string) $request->userAgent(), 0, 255);
            $csId = $caseStudy->id;
            $csSlug = $caseStudy->slug;
            $csCatId = $caseStudy->category_id;
            $readSec = max(120, ($caseStudy->read_time ?: 6) * 45);

            defer(function () use ($csId, $csSlug, $csCatId, $readSec, $ip, $ua) {
                try {
                    if (Schema::hasColumn('forklift_case_studies', 'views_count')) {
                        ForkliftCaseStudy::where('id', $csId)->increment('views_count');
                    }

                    if (Schema::hasTable('page_views')) {
                        PageView::create([
                            'viewable_type' => ForkliftCaseStudy::class,
                            'viewable_id' => $csId,
                            'path' => '/unit-mobil/' . $csSlug,
                            'category_id' => $csCatId,
                            'read_seconds' => $readSec,
                            'ip_address' => $ip,
                            'user_agent' => $ua,
                            'viewed_at' => now(),
                        ]);
                    }
                } catch (\Throwable) {
                    // Abaikan kegagalan analitik pada serverless
                }
            });
        }

        $related = PublicCache::remember('case_study_related', ['exclude' => $caseStudy->id], 90, function () use ($caseStudy) {
            return ForkliftCaseStudy::query()
                ->published()
                ->where('id', '!=', $caseStudy->id)
                ->orderByDesc('views_count')
                ->take(3)
                ->get();
        });

        return view('frontend.case-studies.show', [
            'caseStudy' => $caseStudy,
            'related' => $related,
        ]);
    }

    public function news(Request $request): View
    {
        return $this->renderPostIndex($request, 'news', 'Berita Otomotif Terbaru', 'Kabar terkini seputar industri otomotif, elektrifikasi, dan tren mobilitas di Malang Raya & Indonesia.');
    }

    public function articles(Request $request): View
    {
        return $this->renderPostIndex($request, 'article', 'Artikel & Tips Otomotif', 'Panduan edukatif, tips perawatan transmisi & mesin, serta rekomendasi pemilihan kendaraan terbaik.');
    }

    protected function renderPostIndex(Request $request, string $type, string $heading, string $subheading): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = (string) $request->query('kategori', '');
        $page = max(1, (int) $request->query('page', 1));
        $ttl = $search === '' ? 90 : 60;

        $posts = PublicCache::remember(
            'posts_index_' . $type,
            ['kategori' => $categorySlug, 'q' => $search, 'page' => $page],
            $ttl,
            function () use ($type, $search, $categorySlug) {
                $query = Post::select([
                    'id', 'category_id', 'type', 'title', 'slug', 'excerpt',
                    Post::lightweightImageSelect(),
                    'read_time', 'published_at', 'created_at', 'updated_at',
                ])->with('category:id,name,slug')->published()->where('type', $type);

                if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('excerpt', 'like', "%{$search}%");
                    });
                }

                if ($categorySlug !== '') {
                    $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
                }

                return $query->orderByDesc('published_at')->paginate(9);
            }
        );

        $posts->appends($request->query());

        $categories = PublicCache::remember('post_categories', [], 120, function () {
            return Category::select(['id', 'name', 'slug'])
                ->whereIn('type', ['post', 'all'])
                ->orderBy('name')
                ->get();
        });

        return view('frontend.posts.index', [
            'type' => $type,
            'heading' => $heading,
            'subheading' => $subheading,
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $categorySlug,
            'search' => $search,
        ]);
    }

    public function showPost(string $slug, Request $request): View
    {
        $query = Post::with(['category:id,name,slug', 'tags:id,name,slug'])->where('slug', $slug);

        if (! auth()->check() || ! auth()->user()->isAdmin()) {
            $query->published();
        }

        $post = $query->firstOrFail();

        if ($post->status === 'published') {
            $ip = $request->ip();
            $ua = substr((string) $request->userAgent(), 0, 255);
            $postId = $post->id;
            $postPath = ($post->type === 'news' ? '/berita/' : '/artikel/') . $post->slug;
            $postCatId = $post->category_id;
            $readSec = max(90, ($post->read_time ?: 5) * 42);

            defer(function () use ($postId, $postPath, $postCatId, $readSec, $ip, $ua) {
                Post::where('id', $postId)->increment('views_count');

                PageView::create([
                    'viewable_type' => Post::class,
                    'viewable_id' => $postId,
                    'path' => $postPath,
                    'category_id' => $postCatId,
                    'read_seconds' => $readSec,
                    'ip_address' => $ip,
                    'user_agent' => $ua,
                    'viewed_at' => now(),
                ]);
            });
        }

        $related = PublicCache::remember(
            'post_related_' . $post->type,
            ['exclude' => $post->id, 'cat' => $post->category_id],
            90,
            function () use ($post) {
                $limit = 8;
                $columns = [
                    'id', 'title', 'slug', 'excerpt',
                    Post::lightweightImageSelect(),
                    'published_at', 'created_at', 'updated_at', 'type', 'category_id',
                ];

                $sameCategory = collect();
                if ($post->category_id) {
                    $sameCategory = Post::select($columns)
                        ->published()
                        ->where('type', $post->type)
                        ->where('category_id', $post->category_id)
                        ->where('id', '!=', $post->id)
                        ->orderByDesc('published_at')
                        ->take($limit)
                        ->get();
                }

                $remaining = $limit - $sameCategory->count();
                if ($remaining <= 0) {
                    return $sameCategory;
                }

                $excludeIds = $sameCategory->pluck('id')->push($post->id)->all();

                $fallbackLatest = Post::select($columns)
                    ->published()
                    ->where('type', $post->type)
                    ->whereNotIn('id', $excludeIds)
                    ->orderByDesc('published_at')
                    ->take($remaining)
                    ->get();

                return $sameCategory->concat($fallbackLatest)->values();
            }
        );

        return view('frontend.posts.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'whatsapp' => ['required', 'string', 'max:35'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'message.required' => 'Pesan Anda wajib diisi.',
            'message.min' => 'Pesan minimal terdiri dari 10 karakter.',
        ]);

        ContactMessage::create([
            'full_name' => $validated['full_name'],
            'whatsapp' => $validated['whatsapp'],
            'subject' => $validated['subject'] ?? 'Pertanyaan Umum',
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->to(route('home') . '#hubungi-kami')
            ->with('contact_success', 'Terima kasih! Pesan Anda telah kami terima dan tersimpan. Tim kami akan segera menghubungi Anda melalui WhatsApp.');
    }
}
