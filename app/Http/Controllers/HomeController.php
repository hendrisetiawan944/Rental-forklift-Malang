<?php

namespace App\Http\Controllers;

use App\Models\CarCaseStudy;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\PageView;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public const SEGMENTS = [
        'Semua',
        'MPV / Keluarga',
        'City Car',
        'SUV',
        'EV / Hybrid',
    ];

    public function index(Request $request): View
    {
        $activeSegment = $request->query('segmen', 'Semua');

        $caseStudies = CarCaseStudy::select([
            'id', 'name', 'slug', 'segment', 'transmission', 'capacity',
            'founder', 'founded_year', 'summary', 'featured_image', 'is_featured', 'views_count',
        ])
            ->published()
            ->orderByDesc('is_featured')
            ->orderByDesc('views_count')
            ->take(12)
            ->get();

        $postListColumns = ['id', 'type', 'title', 'slug', 'excerpt', 'featured_image', 'published_at', 'created_at'];

        $latestNews = Post::select($postListColumns)
            ->published()
            ->news()
            ->where('show_on_home', true)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        if ($latestNews->count() < 3) {
            $latestNews = Post::select($postListColumns)
                ->published()
                ->news()
                ->orderByDesc('published_at')
                ->take(3)
                ->get();
        }

        $latestArticles = Post::select($postListColumns)
            ->published()
            ->articles()
            ->where('show_on_home', true)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        if ($latestArticles->count() < 3) {
            $latestArticles = Post::select($postListColumns)
                ->published()
                ->articles()
                ->orderByDesc('published_at')
                ->take(3)
                ->get();
        }

        return view('frontend.home', [
            'segments' => self::SEGMENTS,
            'activeSegment' => $activeSegment,
            'caseStudies' => $caseStudies,
            'latestNews' => $latestNews,
            'latestArticles' => $latestArticles,
        ]);
    }

    public function caseStudies(Request $request): View
    {
        $segment = $request->query('segmen', 'Semua');
        $search = trim((string) $request->query('q', ''));

        $query = CarCaseStudy::select([
            'id', 'category_id', 'name', 'slug', 'brand', 'segment', 'transmission',
            'capacity', 'rating', 'founder', 'founded_year', 'summary', 'featured_image',
            'is_featured', 'views_count',
        ])->published();

        if ($segment !== 'Semua' && $segment !== '') {
            $query->where('segment', $segment);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('transmission', 'like', "%{$search}%");
            });
        }

        $caseStudies = $query->orderByDesc('is_featured')->orderByDesc('views_count')->paginate(9)->withQueryString();

        return view('frontend.case-studies.index', [
            'segments' => self::SEGMENTS,
            'activeSegment' => $segment,
            'search' => $search,
            'caseStudies' => $caseStudies,
        ]);
    }

    public function showCaseStudy(string $slug, Request $request): View
    {
        $query = CarCaseStudy::with(['category', 'tags'])->where('slug', $slug);

        if (! auth()->check() || ! auth()->user()->isAdmin()) {
            $query->published();
        }

        $caseStudy = $query->firstOrFail();

        if ($caseStudy->status === 'published') {
            $caseStudy->increment('views_count');

            PageView::create([
                'viewable_type' => CarCaseStudy::class,
                'viewable_id' => $caseStudy->id,
                'path' => '/studi-kasus/' . $caseStudy->slug,
                'category_id' => $caseStudy->category_id,
                'read_seconds' => max(120, ($caseStudy->read_time ?: 6) * 45),
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
                'viewed_at' => now(),
            ]);
        }

        $related = CarCaseStudy::select(['id', 'name', 'slug', 'segment', 'transmission', 'capacity', 'featured_image'])
            ->published()
            ->where('id', '!=', $caseStudy->id)
            ->orderByDesc('views_count')
            ->take(3)
            ->get();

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
        $categorySlug = $request->query('kategori', '');

        $query = Post::select([
            'id', 'category_id', 'type', 'title', 'slug', 'excerpt', 'featured_image',
            'read_time', 'published_at', 'created_at',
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

        $posts = $query->orderByDesc('published_at')->paginate(9)->withQueryString();
        $categories = Category::whereIn('type', ['post', 'all'])->orderBy('name')->get();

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
        $query = Post::with(['category', 'tags'])->where('slug', $slug);

        if (! auth()->check() || ! auth()->user()->isAdmin()) {
            $query->published();
        }

        $post = $query->firstOrFail();

        if ($post->status === 'published') {
            $post->increment('views_count');

            PageView::create([
                'viewable_type' => Post::class,
                'viewable_id' => $post->id,
                'path' => ($post->type === 'news' ? '/berita/' : '/artikel/') . $post->slug,
                'category_id' => $post->category_id,
                'read_seconds' => max(90, ($post->read_time ?: 5) * 42),
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
                'viewed_at' => now(),
            ]);
        }

        $related = Post::select(['id', 'type', 'title', 'slug', 'featured_image', 'published_at', 'created_at'])
            ->published()
            ->where('type', $post->type)
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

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
