<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\ContactMessage;
use App\Models\ForkliftCaseStudy;
use App\Models\ForkliftUnit;
use App\Models\PageView;
use App\Models\Post;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $range = (string) $request->query('range', '30d');
        $analytics = $this->buildTrafficAnalytics($range);

        // Agregasi tunggal per tabel dengan guard Schema::hasTable & Schema::hasColumn
        $csAgg = (object) ['total' => 0, 'published' => 0, 'total_views' => 0];
        try {
            if (Schema::hasTable('forklift_case_studies')) {
                $hasStatus = Schema::hasColumn('forklift_case_studies', 'status');
                $hasViews = Schema::hasColumn('forklift_case_studies', 'views_count');
                $csAgg = ForkliftCaseStudy::selectRaw(sprintf(
                    'COUNT(*) as total, %s as published, %s as total_views',
                    $hasStatus ? "SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END)" : 'COUNT(*)',
                    $hasViews ? 'COALESCE(SUM(views_count), 0)' : '0'
                ))->first() ?? $csAgg;
            } elseif (Schema::hasTable('forklift_units')) {
                $totalUnits = ForkliftUnit::count();
                $publishedUnits = ForkliftUnit::published()->count();
                $totalViews = ForkliftUnit::tableHasColumn('views_count')
                    ? (int) ForkliftUnit::sum('views_count')
                    : 0;
                $csAgg = (object) [
                    'total' => $totalUnits,
                    'published' => $publishedUnits,
                    'total_views' => $totalViews,
                ];
            }
        } catch (QueryException|\Throwable) {
            // Fallback default saat tabel belum tersedia
        }

        $postAgg = (object) ['total' => 0, 'news_count' => 0, 'article_count' => 0, 'total_views' => 0];
        try {
            if (Schema::hasTable('posts')) {
                $hasType = Post::tableHasColumn('type');
                $hasViews = Post::tableHasColumn('views_count');
                $postAgg = Post::selectRaw(sprintf(
                    'COUNT(*) as total, %s as news_count, %s as article_count, %s as total_views',
                    $hasType ? "SUM(CASE WHEN type = 'news' THEN 1 ELSE 0 END)" : '0',
                    $hasType ? "SUM(CASE WHEN type = 'article' THEN 1 ELSE 0 END)" : 'COUNT(*)',
                    $hasViews ? 'COALESCE(SUM(views_count), 0)' : '0'
                ))->first() ?? $postAgg;
            }
        } catch (QueryException|\Throwable) {
            // Fallback default
        }

        $categoriesCount = 0;
        try {
            if (Schema::hasTable('categories')) {
                $categoriesCount = Category::count();
            }
        } catch (QueryException|\Throwable) {
            $categoriesCount = 0;
        }

        $tagsCount = 0;
        try {
            if (Schema::hasTable('tags')) {
                $tagsCount = Tag::count();
            }
        } catch (QueryException|\Throwable) {
            $tagsCount = 0;
        }

        $todayVisits = 0;
        try {
            if (Schema::hasTable('page_views') && Schema::hasColumn('page_views', 'viewed_at')) {
                $todayVisits = PageView::where('viewed_at', '>=', Carbon::today())->count();
            }
        } catch (QueryException|\Throwable) {
            $todayVisits = 0;
        }

        $unreadMessages = 0;
        try {
            if (Schema::hasTable('contacts')) {
                $unreadMessages = Contact::tableHasColumn('is_read')
                    ? Contact::where('is_read', false)->count()
                    : Contact::count();
            } elseif (Schema::hasTable('contact_messages')) {
                $unreadMessages = ContactMessage::where('is_read', false)->count();
            }
        } catch (QueryException|\Throwable) {
            $unreadMessages = 0;
        }

        // Top studi kasus / unit forklift (hindari LONGTEXT & kolom yang belum ada)
        $topCaseStudies = collect();
        try {
            if (Schema::hasTable('forklift_case_studies')) {
                $selectCols = array_values(array_intersect(
                    ['id', 'category_id', 'name', 'slug', 'segment', 'rating', 'views_count'],
                    ForkliftCaseStudy::tableColumns()
                ));
                $query = ForkliftCaseStudy::query();
                if ($selectCols !== []) {
                    $query->select($selectCols);
                }
                if (Schema::hasColumn('forklift_case_studies', 'views_count')) {
                    $query->orderByDesc('views_count');
                } else {
                    $query->orderByDesc('id');
                }
                $topCaseStudies = $query->take(5)->get();
            } elseif (Schema::hasTable('forklift_units')) {
                $topCaseStudies = ForkliftUnit::query()
                    ->orderedForCatalog()
                    ->take(5)
                    ->get();
            }
        } catch (QueryException|\Throwable) {
            $topCaseStudies = collect();
        }

        $recentPosts = collect();
        try {
            if (Schema::hasTable('posts')) {
                $postQuery = Post::query();
                if (Schema::hasTable('categories') && Post::tableHasColumn('category_id')) {
                    $postQuery->with('category:id,name');
                }
                if (Post::tableHasColumn('updated_at')) {
                    $postQuery->orderByDesc('updated_at');
                } else {
                    $postQuery->orderByDesc('id');
                }
                $recentPosts = $postQuery->take(6)->get();
            }
        } catch (QueryException|\Throwable) {
            $recentPosts = collect();
        }

        // Agregasi views per kategori tanpa N+1 query
        $topCategories = collect();
        try {
            if (Schema::hasTable('categories')) {
                $csViewsByCat = Schema::hasTable('forklift_case_studies')
                    && Schema::hasColumn('forklift_case_studies', 'category_id')
                    && Schema::hasColumn('forklift_case_studies', 'views_count')
                    ? ForkliftCaseStudy::select('category_id', DB::raw('COALESCE(SUM(views_count), 0) as views'))
                        ->whereNotNull('category_id')
                        ->groupBy('category_id')
                        ->pluck('views', 'category_id')
                    : collect();

                $postViewsByCat = Schema::hasTable('posts')
                    && Post::tableHasColumn('category_id')
                    && Post::tableHasColumn('views_count')
                    ? Post::select('category_id', DB::raw('COALESCE(SUM(views_count), 0) as views'))
                        ->whereNotNull('category_id')
                        ->groupBy('category_id')
                        ->pluck('views', 'category_id')
                    : collect();

                $topCategories = Category::select(['id', 'name', 'slug'])
                    ->get()
                    ->map(function (Category $cat) use ($csViewsByCat, $postViewsByCat) {
                        $cat->total_views = (int) ($csViewsByCat[$cat->id] ?? 0) + (int) ($postViewsByCat[$cat->id] ?? 0);

                        return $cat;
                    })
                    ->sortByDesc('total_views')
                    ->take(6)
                    ->values();
            }
        } catch (QueryException|\Throwable) {
            $topCategories = collect();
        }

        // Tag paling banyak dibaca
        $topTags = collect();
        try {
            if (Schema::hasTable('tags')) {
                $tagQuery = Tag::select(['id', 'name', 'slug']);
                $hasCsTag = Schema::hasTable('forklift_case_study_tag')
                    && Schema::hasTable('forklift_case_studies')
                    && Schema::hasColumn('forklift_case_study_tag', 'tag_id')
                    && Schema::hasColumn('forklift_case_study_tag', 'forklift_case_study_id');
                $hasPostTag = Schema::hasTable('post_tag')
                    && Schema::hasTable('posts')
                    && Schema::hasColumn('post_tag', 'tag_id')
                    && Schema::hasColumn('post_tag', 'post_id');

                if ($hasCsTag) {
                    $tagQuery->withCount('caseStudies');
                    if (Schema::hasColumn('forklift_case_studies', 'views_count')) {
                        $tagQuery->withSum('caseStudies', 'views_count');
                    }
                }
                if ($hasPostTag) {
                    $tagQuery->withCount('posts');
                    if (Post::tableHasColumn('views_count')) {
                        $tagQuery->withSum('posts', 'views_count');
                    }
                }

                $topTags = $tagQuery->get()
                    ->map(function (Tag $tag) {
                        $tag->total_views = (int) ($tag->case_studies_sum_views_count ?? 0) + (int) ($tag->posts_sum_views_count ?? 0);
                        $tag->items_count = (int) ($tag->case_studies_count ?? 0) + (int) ($tag->posts_count ?? 0);

                        return $tag;
                    })
                    ->sortByDesc('total_views')
                    ->take(8)
                    ->values();
            }
        } catch (QueryException|\Throwable) {
            $topTags = collect();
        }

        // Distribusi Segmen Unit / Studi Kasus
        $segmentDistribution = collect();
        try {
            if (Schema::hasTable('forklift_case_studies') && Schema::hasColumn('forklift_case_studies', 'segment')) {
                $viewsExpr = Schema::hasColumn('forklift_case_studies', 'views_count')
                    ? 'COALESCE(SUM(views_count), 0)'
                    : '0';
                $segmentDistribution = ForkliftCaseStudy::select(
                    'segment',
                    DB::raw('COUNT(*) as total'),
                    DB::raw("{$viewsExpr} as total_views")
                )
                    ->groupBy('segment')
                    ->orderByDesc('total_views')
                    ->get();
            } elseif (Schema::hasTable('forklift_units')) {
                $segCol = ForkliftUnit::firstExistingColumn(['segment', 'category', 'type', 'power_type', 'fuel_type']);
                if ($segCol !== null) {
                    $viewsExpr = ForkliftUnit::tableHasColumn('views_count') ? 'COALESCE(SUM(views_count), 0)' : '0';
                    $segmentDistribution = ForkliftUnit::select(
                        DB::raw("{$segCol} as segment"),
                        DB::raw('COUNT(*) as total'),
                        DB::raw("{$viewsExpr} as total_views")
                    )
                        ->groupBy($segCol)
                        ->orderByDesc('total')
                        ->get();
                }
            }
        } catch (QueryException|\Throwable) {
            $segmentDistribution = collect();
        }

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
        $range = (string) $request->query('range', '30d');

        return response()->json($this->buildTrafficAnalytics($range));
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $caseStudies = collect();
        $posts = collect();
        $categories = collect();
        $tags = collect();

        if ($q !== '') {
            try {
                if (Schema::hasTable('forklift_case_studies')) {
                    $caseStudies = ForkliftCaseStudy::select(['id', 'name', 'brand', 'segment', 'slug'])
                        ->where(function ($query) use ($q): void {
                            $query->where('name', 'like', "%{$q}%")
                                ->orWhere('brand', 'like', "%{$q}%")
                                ->orWhere('segment', 'like', "%{$q}%");
                        })
                        ->orderByDesc('id')
                        ->take(10)
                        ->get();
                } elseif (Schema::hasTable('forklift_units')) {
                    $caseStudies = ForkliftUnit::query()
                        ->searchKeyword($q)
                        ->orderByDesc('id')
                        ->take(10)
                        ->get();
                }
            } catch (QueryException|\Throwable) {
                $caseStudies = collect();
            }

            try {
                if (Schema::hasTable('posts')) {
                    $posts = Post::query()
                        ->where(function ($query) use ($q): void {
                            if (Post::tableHasColumn('title')) {
                                $query->where('title', 'like', "%{$q}%");
                            }
                            if (Post::tableHasColumn('excerpt')) {
                                $query->orWhere('excerpt', 'like', "%{$q}%");
                            }
                        })
                        ->orderByDesc('id')
                        ->take(10)
                        ->get();
                }
            } catch (QueryException|\Throwable) {
                $posts = collect();
            }

            try {
                if (Schema::hasTable('categories')) {
                    $categories = Category::select(['id', 'name', 'slug'])
                        ->where('name', 'like', "%{$q}%")
                        ->take(10)
                        ->get();
                }
            } catch (QueryException|\Throwable) {
                $categories = collect();
            }

            try {
                if (Schema::hasTable('tags')) {
                    $tags = Tag::select(['id', 'name', 'slug'])
                        ->where('name', 'like', "%{$q}%")
                        ->take(10)
                        ->get();
                }
            } catch (QueryException|\Throwable) {
                $tags = collect();
            }
        }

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

        $bucketRows = collect();
        try {
            if (Schema::hasTable('page_views') && Schema::hasColumn('page_views', 'viewed_at')) {
                $readExpr = Schema::hasColumn('page_views', 'read_seconds')
                    ? 'COALESCE(SUM(read_seconds), 0)'
                    : '0';
                $bucketRows = PageView::selectRaw("{$bucketExpr} as bucket, COUNT(*) as total, {$readExpr} as sum_seconds")
                    ->where('viewed_at', '>=', $start)
                    ->groupBy('bucket')
                    ->get();
            }
        } catch (QueryException|\Throwable) {
            $bucketRows = collect();
        }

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
                if ($count > 0 && $count >= $peakValue) {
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
                if ($count > 0 && $count >= $peakValue) {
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
                if ($count > 0 && $count >= $peakValue) {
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
                if ($count > 0 && $count >= $peakValue) {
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
                if ($count > 0 && $count >= $peakValue) {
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
