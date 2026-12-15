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

        // Agregasi tunggal per tabel untuk meminimalkan round-trip ke TiDB Cloud / MySQL
        $csAgg = CarCaseStudy::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published,
            COALESCE(SUM(views_count), 0) as total_views
        ")->first();

        $postAgg = Post::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN type = 'news' THEN 1 ELSE 0 END) as news_count,
            SUM(CASE WHEN type = 'article' THEN 1 ELSE 0 END) as article_count,
            COALESCE(SUM(views_count), 0) as total_views
        ")->first();

        $categoriesCount = Category::count();
        $tagsCount = Tag::count();
        $todayVisits = PageView::where('viewed_at', '>=', Carbon::today())->count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();

        // Pilih kolom ringkas saja (hindari LONGTEXT & featured_image)
        $topCaseStudies = CarCaseStudy::select(['id', 'category_id', 'name', 'slug', 'segment', 'rating', 'views_count'])
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $recentPosts = Post::select(['id', 'category_id', 'type', 'title', 'slug', 'status', 'views_count', 'published_at', 'updated_at'])
            ->with('category:id,name')
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        // Agregasi views per kategori tanpa N+1 query
        $csViewsByCat = CarCaseStudy::select('category_id', DB::raw('COALESCE(SUM(views_count), 0) as views'))
            ->whereNotNull('category_id')
            ->groupBy('category_id')
            ->pluck('views', 'category_id');

        $postViewsByCat = Post::select('category_id', DB::raw('COALESCE(SUM(views_count), 0) as views'))
            ->whereNotNull('category_id')
            ->groupBy('category_id')
            ->pluck('views', 'category_id');

        $topCategories = Category::select(['id', 'name', 'slug'])
            ->get()
            ->map(function (Category $cat) use ($csViewsByCat, $postViewsByCat) {
                $cat->total_views = (int) ($csViewsByCat[$cat->id] ?? 0) + (int) ($postViewsByCat[$cat->id] ?? 0);
                return $cat;
            })
            ->sortByDesc('total_views')
            ->take(6)
            ->values();

        // Tag paling banyak dibaca dengan withSum & withCount (tanpa load model relasi penuh)
        $topTags = Tag::select(['id', 'name', 'slug'])
            ->withCount(['caseStudies', 'posts'])
            ->withSum('caseStudies', 'views_count')
            ->withSum('posts', 'views_count')
            ->get()
            ->map(function (Tag $tag) {
                $tag->total_views = (int) ($tag->case_studies_sum_views_count ?? 0) + (int) ($tag->posts_sum_views_count ?? 0);
                $tag->items_count = (int) $tag->case_studies_count + (int) $tag->posts_count;
                return $tag;
            })
            ->sortByDesc('total_views')
            ->take(8)
            ->values();

        // Distribusi Segmen Studi Kasus
        $segmentDistribution = CarCaseStudy::select('segment', DB::raw('COUNT(*) as total'), DB::raw('COALESCE(SUM(views_count), 0) as total_views'))
            ->groupBy('segment')
            ->orderByDesc('total_views')
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'total_case_studies' => (int) ($csAgg->total ?? 0),
                'published_case_studies' => (int) ($csAgg->published ?? 0),
                'total_posts' => (int) ($postAgg->total ?? 0),
                'news_count' => (int) ($postAgg->news_count ?? 0),
                'article_count' => (int) ($postAgg->article_count ?? 0),
                'categories_count' => $categoriesCount,
                'tags_count' => $tagsCount,
                'taxonomy_total' => $categoriesCount + $tagsCount,
                'total_readers' => (int) ($csAgg->total_views ?? 0) + (int) ($postAgg->total_views ?? 0),
                'today_visits' => $todayVisits,
                'unread_messages' => $unreadMessages,
            ],
            'unreadMessagesCount' => $unreadMessages,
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
            ? CarCaseStudy::select(['id', 'name', 'brand', 'segment', 'slug'])
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('brand', 'like', "%{$q}%")
                        ->orWhere('segment', 'like', "%{$q}%");
                })
                ->latest()->take(10)->get()
            : collect();

        $posts = $q !== ''
            ? Post::select(['id', 'title', 'type', 'status', 'slug'])
                ->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                        ->orWhere('excerpt', 'like', "%{$q}%");
                })
                ->latest()->take(10)->get()
            : collect();

        $categories = $q !== ''
            ? Category::select(['id', 'name', 'slug'])->where('name', 'like', "%{$q}%")->take(10)->get()
            : collect();

        $tags = $q !== ''
            ? Tag::select(['id', 'name', 'slug'])->where('name', 'like', "%{$q}%")->take(10)->get()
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

        $driver = DB::connection()->getDriverName();

        if ($range === 'today') {
            $start = $now->copy()->startOfDay();
            $bucketExpr = $driver === 'sqlite'
                ? "strftime('%H', viewed_at)"
                : "DATE_FORMAT(viewed_at, '%H')";
        } elseif ($range === '7d') {
            $start = $now->copy()->subDays(6)->startOfDay();
            $bucketExpr = $driver === 'sqlite'
                ? "strftime('%Y-%m-%d', viewed_at)"
                : "DATE_FORMAT(viewed_at, '%Y-%m-%d')";
        } elseif ($range === '6m') {
            $start = $now->copy()->subMonths(5)->startOfMonth();
            $bucketExpr = $driver === 'sqlite'
                ? "strftime('%Y-%m', viewed_at)"
                : "DATE_FORMAT(viewed_at, '%Y-%m')";
        } elseif ($range === '1y') {
            $start = $now->copy()->subMonths(11)->startOfMonth();
            $bucketExpr = $driver === 'sqlite'
                ? "strftime('%Y-%m', viewed_at)"
                : "DATE_FORMAT(viewed_at, '%Y-%m')";
        } else {
            $range = '30d';
            $start = $now->copy()->subDays(29)->startOfDay();
            $bucketExpr = $driver === 'sqlite'
                ? "strftime('%Y-%m-%d', viewed_at)"
                : "DATE_FORMAT(viewed_at, '%Y-%m-%d')";
        }

        // Agregasi tunggal di database untuk count per bucket + rata-rata durasi baca
        $bucketRows = PageView::selectRaw("{$bucketExpr} as bucket, COUNT(*) as total, COALESCE(SUM(read_seconds), 0) as sum_seconds")
            ->where('viewed_at', '>=', $start)
            ->groupBy('bucket')
            ->get();

        $grouped = $bucketRows->pluck('total', 'bucket');
        $totalRows = (int) $bucketRows->sum('total');
        $totalReadSeconds = (int) $bucketRows->sum('sum_seconds');
        $avgSeconds = $totalRows > 0 ? (int) round($totalReadSeconds / $totalRows) : 270;

        if ($range === 'today') {
            $maxHour = (int) $now->format('G');
            for ($h = 0; $h <= $maxHour; $h++) {
                $key = str_pad((string) $h, 2, '0', STR_PAD_LEFT);
                $label = $key . ':00';
                $count = (int) ($grouped[$key] ?? 0);
                $labels[] = $label;
                $values[] = $count;
                if ($count >= $peakValue) {
                    $peakValue = $count;
                    $peakLabel = 'Pukul ' . $label;
                }
            }
        } elseif ($range === '7d') {
            for ($i = 6; $i >= 0; $i--) {
                $day = $now->copy()->subDays($i);
                $key = $day->format('Y-m-d');
                $label = $day->translatedFormat('d M');
                $count = (int) ($grouped[$key] ?? 0);
                $labels[] = $label;
                $values[] = $count;
                if ($count >= $peakValue) {
                    $peakValue = $count;
                    $peakLabel = $day->translatedFormat('d F Y');
                }
            }
        } elseif ($range === '6m') {
            for ($i = 5; $i >= 0; $i--) {
                $month = $now->copy()->subMonths($i);
                $key = $month->format('Y-m');
                $label = $month->translatedFormat('M Y');
                $count = (int) ($grouped[$key] ?? 0);
                $labels[] = $label;
                $values[] = $count;
                if ($count >= $peakValue) {
                    $peakValue = $count;
                    $peakLabel = $month->translatedFormat('F Y');
                }
            }
        } elseif ($range === '1y') {
            for ($i = 11; $i >= 0; $i--) {
                $month = $now->copy()->subMonths($i);
                $key = $month->format('Y-m');
                $label = $month->translatedFormat('M y');
                $count = (int) ($grouped[$key] ?? 0);
                $labels[] = $label;
                $values[] = $count;
                if ($count >= $peakValue) {
                    $peakValue = $count;
                    $peakLabel = $month->translatedFormat('F Y');
                }
            }
        } else {
            for ($i = 29; $i >= 0; $i--) {
                $day = $now->copy()->subDays($i);
                $key = $day->format('Y-m-d');
                $label = $day->translatedFormat('d M');
                $count = (int) ($grouped[$key] ?? 0);
                $labels[] = $label;
                $values[] = $count;
                if ($count >= $peakValue) {
                    $peakValue = $count;
                    $peakLabel = $day->translatedFormat('d F Y');
                }
            }
        }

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
