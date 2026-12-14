<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarCaseStudy;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\PageView;
use App\Models\Post;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $range = $request->query('range', '30d');
        $analytics = $this->buildTrafficAnalytics($range);

        $totalCaseStudies = CarCaseStudy::count();
        $publishedCaseStudies = CarCaseStudy::where('status', 'published')->count();
        $totalPosts = Post::count();
        $newsCount = Post::where('type', 'news')->count();
        $articleCount = Post::where('type', 'article')->count();
        $categoriesCount = Category::count();
        $tagsCount = Tag::count();
        $totalReaders = (int) CarCaseStudy::sum('views_count') + (int) Post::sum('views_count');
        $todayVisits = PageView::where('viewed_at', '>=', Carbon::today())->count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();

        $topCaseStudies = CarCaseStudy::with('category')
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $recentPosts = Post::with('category')
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        // Kategori paling banyak dibaca (gabungan views studi kasus + berita/artikel)
        $topCategories = Category::withCount(['caseStudies', 'posts'])
            ->get()
            ->map(function (Category $cat) {
                $csViews = (int) CarCaseStudy::where('category_id', $cat->id)->sum('views_count');
                $postViews = (int) Post::where('category_id', $cat->id)->sum('views_count');
                $cat->total_views = $csViews + $postViews;
                return $cat;
            })
            ->sortByDesc('total_views')
            ->take(6)
            ->values();

        // Tag paling banyak dibaca
        $topTags = Tag::with(['caseStudies:id,views_count', 'posts:id,views_count'])
            ->get()
            ->map(function (Tag $tag) {
                $tag->total_views = (int) $tag->caseStudies->sum('views_count') + (int) $tag->posts->sum('views_count');
                $tag->items_count = $tag->caseStudies->count() + $tag->posts->count();
                return $tag;
            })
            ->sortByDesc('total_views')
            ->take(8)
            ->values();

        // Distribusi Segmen Studi Kasus
        $segmentDistribution = CarCaseStudy::select('segment', DB::raw('COUNT(*) as total'), DB::raw('SUM(views_count) as total_views'))
            ->groupBy('segment')
            ->orderByDesc('total_views')
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'total_case_studies' => $totalCaseStudies,
                'published_case_studies' => $publishedCaseStudies,
                'total_posts' => $totalPosts,
                'news_count' => $newsCount,
                'article_count' => $articleCount,
                'categories_count' => $categoriesCount,
                'tags_count' => $tagsCount,
                'taxonomy_total' => $categoriesCount + $tagsCount,
                'total_readers' => $totalReaders,
                'today_visits' => $todayVisits,
                'unread_messages' => $unreadMessages,
            ],
            'activeRange' => $range,
            'analytics' => $analytics,
            'topCaseStudies' => $topCaseStudies,
            'recentPosts' => $recentPosts,
            'topCategories' => $topCategories,
            'topTags' => $topTags,
            'segmentDistribution' => $segmentDistribution,
        ]);
    }

    public function chartData(Request $request): JsonResponse
    {
        $range = $request->query('range', '30d');
        return response()->json($this->buildTrafficAnalytics($range));
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $caseStudies = $q !== ''
            ? CarCaseStudy::where('name', 'like', "%{$q}%")
                ->orWhere('brand', 'like', "%{$q}%")
                ->orWhere('segment', 'like', "%{$q}%")
                ->latest()->take(10)->get()
            : collect();

        $posts = $q !== ''
            ? Post::where('title', 'like', "%{$q}%")
                ->orWhere('excerpt', 'like', "%{$q}%")
                ->latest()->take(10)->get()
            : collect();

        $categories = $q !== ''
            ? Category::where('name', 'like', "%{$q}%")->take(10)->get()
            : collect();

        $tags = $q !== ''
            ? Tag::where('name', 'like', "%{$q}%")->take(10)->get()
            : collect();

        return view('admin.search', compact('q', 'caseStudies', 'posts', 'categories', 'tags'));
    }

    protected function buildTrafficAnalytics(string $range): array
    {
        $now = Carbon::now();
        $labels = [];
        $values = [];
        $peakLabel = '-';
        $peakValue = 0;

        if ($range === 'today') {
            $start = $now->copy()->startOfDay();
            $views = PageView::where('viewed_at', '>=', $start)->get();
            $grouped = $views->groupBy(fn ($v) => $v->viewed_at->format('H'));
            $maxHour = (int) $now->format('G');

            for ($h = 0; $h <= $maxHour; $h++) {
                $key = str_pad((string) $h, 2, '0', STR_PAD_LEFT);
                $label = $key . ':00';
                $count = isset($grouped[$key]) ? $grouped[$key]->count() : 0;
                $labels[] = $label;
                $values[] = $count;
                if ($count >= $peakValue) {
                    $peakValue = $count;
                    $peakLabel = 'Pukul ' . $label;
                }
            }
        } elseif ($range === '7d') {
            $start = $now->copy()->subDays(6)->startOfDay();
            $views = PageView::where('viewed_at', '>=', $start)->get();
            $grouped = $views->groupBy(fn ($v) => $v->viewed_at->format('Y-m-d'));

            for ($i = 6; $i >= 0; $i--) {
                $day = $now->copy()->subDays($i);
                $key = $day->format('Y-m-d');
                $label = $day->translatedFormat('d M');
                $count = isset($grouped[$key]) ? $grouped[$key]->count() : 0;
                $labels[] = $label;
                $values[] = $count;
                if ($count >= $peakValue) {
                    $peakValue = $count;
                    $peakLabel = $day->translatedFormat('d F Y');
                }
            }
        } elseif ($range === '6m') {
            $start = $now->copy()->subMonths(5)->startOfMonth();
            $views = PageView::where('viewed_at', '>=', $start)->get();
            $grouped = $views->groupBy(fn ($v) => $v->viewed_at->format('Y-m'));

            for ($i = 5; $i >= 0; $i--) {
                $month = $now->copy()->subMonths($i);
                $key = $month->format('Y-m');
                $label = $month->translatedFormat('M Y');
                $count = isset($grouped[$key]) ? $grouped[$key]->count() : 0;
                $labels[] = $label;
                $values[] = $count;
                if ($count >= $peakValue) {
                    $peakValue = $count;
                    $peakLabel = $month->translatedFormat('F Y');
                }
            }
        } elseif ($range === '1y') {
            $start = $now->copy()->subMonths(11)->startOfMonth();
            $views = PageView::where('viewed_at', '>=', $start)->get();
            $grouped = $views->groupBy(fn ($v) => $v->viewed_at->format('Y-m'));

            for ($i = 11; $i >= 0; $i--) {
                $month = $now->copy()->subMonths($i);
                $key = $month->format('Y-m');
                $label = $month->translatedFormat('M y');
                $count = isset($grouped[$key]) ? $grouped[$key]->count() : 0;
                $labels[] = $label;
                $values[] = $count;
                if ($count >= $peakValue) {
                    $peakValue = $count;
                    $peakLabel = $month->translatedFormat('F Y');
                }
            }
        } else {
            // Default 30d
            $range = '30d';
            $start = $now->copy()->subDays(29)->startOfDay();
            $views = PageView::where('viewed_at', '>=', $start)->get();
            $grouped = $views->groupBy(fn ($v) => $v->viewed_at->format('Y-m-d'));

            for ($i = 29; $i >= 0; $i--) {
                $day = $now->copy()->subDays($i);
                $key = $day->format('Y-m-d');
                $label = $day->translatedFormat('d M');
                $count = isset($grouped[$key]) ? $grouped[$key]->count() : 0;
                $labels[] = $label;
                $values[] = $count;
                if ($count >= $peakValue) {
                    $peakValue = $count;
                    $peakLabel = $day->translatedFormat('d F Y');
                }
            }
        }

        $avgSeconds = $views->count() > 0 ? (int) round($views->avg('read_seconds')) : 270;
        $avgMinutes = intdiv($avgSeconds, 60);
        $remSeconds = $avgSeconds % 60;

        return [
            'range' => $range,
            'labels' => $labels,
            'values' => $values,
            'total_period_views' => array_sum($values),
            'peak_value' => $peakValue,
            'peak_label' => $peakLabel,
            'avg_read_time' => sprintf('%d menit %02d dtk', $avgMinutes, $remSeconds),
        ];
    }
}
