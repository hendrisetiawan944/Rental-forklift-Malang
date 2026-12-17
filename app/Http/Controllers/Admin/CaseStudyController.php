<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarCaseStudy;
use App\Models\Category;
use App\Models\Tag;
use App\Support\ImageUploadHelper;
use App\Support\PublicCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public const SEGMENTS = [
        'MPV / Keluarga',
        'City Car',
        'SUV',
        'EV / Hybrid',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $segment = $request->query('segment', '');
        $status = $request->query('status', '');

        $query = CarCaseStudy::select([
            'id', 'category_id', 'name', 'slug', 'brand', 'segment', 'transmission',
            'capacity', 'rating', 'price_self_drive', 'price_driver_bbm', 'price_weekly_day',
            'founder', 'founded_year', CarCaseStudy::lightweightImageSelect(),
            'is_featured', 'status', 'views_count', 'updated_at',
        ])->with('category:id,name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('founder', 'like', "%{$search}%");
            });
        }

        if ($segment !== '') {
            $query->where('segment', $segment);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $caseStudies = $query->orderByDesc('updated_at')->paginate(10)->withQueryString();

        return view('admin.case-studies.index', [
            'caseStudies' => $caseStudies,
            'segments' => self::SEGMENTS,
            'search' => $search,
            'activeSegment' => $segment,
            'activeStatus' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.case-studies.form', [
            'caseStudy' => new CarCaseStudy([
                'status' => 'published',
                'rating' => 4.7,
                'read_time' => 7,
                'author_name' => 'Admin Rental Mobil Malang',
                'pros' => [''],
                'cons' => [''],
            ]),
            'segments' => self::SEGMENTS,
            'categories' => Category::select(['id', 'name'])->whereIn('type', ['case_study', 'all'])->orderBy('name')->get(),
            'tags' => Tag::select(['id', 'name'])->orderBy('name')->get(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $data = $this->preparePayload($request, $validated);
        $data['user_id'] = auth()->id();
        $data['slug'] = $this->uniqueSlug(($validated['slug'] ?? '') ?: $validated['name']);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->storeImage($request->file('featured_image'));
        }

        $caseStudy = CarCaseStudy::create($data);
        $tagIds = $this->resolveValidTagIds($request->input('tags', []));
        if ($tagIds !== []) {
            $caseStudy->tags()->sync($tagIds);
        }
        PublicCache::flushCaseStudies();

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Studi kasus "' . $caseStudy->name . '" berhasil ditambahkan.');
    }

    public function edit(CarCaseStudy $caseStudy): View
    {
        $caseStudy->load('tags:id,name');

        return view('admin.case-studies.form', [
            'caseStudy' => $caseStudy,
            'segments' => self::SEGMENTS,
            'categories' => Category::select(['id', 'name'])->whereIn('type', ['case_study', 'all'])->orderBy('name')->get(),
            'tags' => Tag::select(['id', 'name'])->orderBy('name')->get(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, CarCaseStudy $caseStudy): RedirectResponse
    {
        $validated = $this->validateData($request, $caseStudy->id);
        $data = $this->preparePayload($request, $validated, $caseStudy);
        $data['slug'] = $this->uniqueSlug(($validated['slug'] ?? '') ?: $validated['name'], $caseStudy->id, $caseStudy->slug);

        if ($request->hasFile('featured_image')) {
            $this->deleteOldUploadedImage($caseStudy->featured_image);
            $data['featured_image'] = $this->storeImage($request->file('featured_image'));
        }

        $caseStudy->update($data);
        $caseStudy->tags()->sync($this->resolveValidTagIds($request->input('tags', [])));
        PublicCache::flushCaseStudies();

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Studi kasus "' . $caseStudy->name . '" berhasil diperbarui.');
    }

    public function destroy(CarCaseStudy $caseStudy): RedirectResponse
    {
        $name = $caseStudy->name;
        $this->deleteOldUploadedImage($caseStudy->featured_image);
        $caseStudy->delete();
        PublicCache::flushCaseStudies();

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Studi kasus "' . $name . '" berhasil dihapus.');
    }

    protected function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170'],
            'brand' => ['required', 'string', 'max:100'],
            'segment' => ['required', 'string', 'max:80'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'transmission' => ['required', 'string', 'max:120'],
            'capacity' => ['required', 'string', 'max:60'],
            'engine' => ['required', 'string', 'max:150'],
            'fuel_type' => ['required', 'string', 'max:100'],
            'drivetrain' => ['required', 'string', 'max:100'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'price_self_drive' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'price_driver_bbm' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'price_weekly_day' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'read_time' => ['required', 'integer', 'min:1', 'max:60'],
            'summary' => ['required', 'string', 'max:1000'],
            'founder' => ['required', 'string', 'max:120'],
            'founded_year' => ['required', 'string', 'max:20'],
            'history_founding' => ['required', 'string'],
            'history_evolution' => ['required', 'string'],
            'tech_transmission' => ['required', 'string'],
            'tech_engine' => ['required', 'string'],
            'tech_fuel' => ['required', 'string'],
            'tech_chassis' => ['required', 'string'],
            'pros' => ['nullable', 'array'],
            'pros.*' => ['nullable', 'string', 'max:500'],
            'cons' => ['nullable', 'array'],
            'cons.*' => ['nullable', 'string', 'max:500'],
            'conclusion' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:120'],
            'status' => ['required', 'in:published,draft'],
            'is_featured' => ['nullable', 'boolean'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer'],
        ], [
            'name.required' => 'Nama model mobil wajib diisi.',
            'brand.required' => 'Merk / Brand wajib diisi.',
            'segment.required' => 'Segmen mobil wajib dipilih.',
            'summary.required' => 'Ringkasan analisis wajib diisi.',
            'founder.required' => 'Nama pendiri pabrikan wajib diisi.',
            'founded_year.required' => 'Tahun berdiri pabrikan wajib diisi.',
            'conclusion.required' => 'Kesimpulan studi kasus wajib diisi.',
            'featured_image.image' => 'File foto utama harus berupa gambar (JPG, PNG, atau WEBP).',
            'featured_image.max' => 'Ukuran foto utama maksimal 2 MB agar proses simpan cepat.',
        ]);
    }

    protected function preparePayload(Request $request, array $validated, ?CarCaseStudy $existing = null): array
    {
        $pros = collect($request->input('pros', []))
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->values()
            ->all();

        $cons = collect($request->input('cons', []))
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->values()
            ->all();

        // Auto-match category from segment if category_id empty
        $categoryId = $validated['category_id'] ?? null;
        if (! $categoryId) {
            $categoryId = Category::where('name', $validated['segment'])->value('id');
        }

        $status = $validated['status'];
        $publishedAt = $existing?->published_at;
        if ($status === 'published' && ! $publishedAt) {
            $publishedAt = now();
        }

        return [
            'category_id' => $categoryId,
            'name' => $validated['name'],
            'brand' => $validated['brand'],
            'segment' => $validated['segment'],
            'transmission' => $validated['transmission'],
            'capacity' => $validated['capacity'],
            'engine' => $validated['engine'],
            'fuel_type' => $validated['fuel_type'],
            'drivetrain' => $validated['drivetrain'],
            'rating' => $validated['rating'],
            'price_self_drive' => filled($validated['price_self_drive'] ?? null) && (int) $validated['price_self_drive'] > 0 ? (int) $validated['price_self_drive'] : null,
            'price_driver_bbm' => filled($validated['price_driver_bbm'] ?? null) && (int) $validated['price_driver_bbm'] > 0 ? (int) $validated['price_driver_bbm'] : null,
            'price_weekly_day' => filled($validated['price_weekly_day'] ?? null) && (int) $validated['price_weekly_day'] > 0 ? (int) $validated['price_weekly_day'] : null,
            'read_time' => $validated['read_time'],
            'summary' => $validated['summary'],
            'founder' => $validated['founder'],
            'founded_year' => $validated['founded_year'],
            'history_founding' => $validated['history_founding'],
            'history_evolution' => $validated['history_evolution'],
            'tech_transmission' => $validated['tech_transmission'],
            'tech_engine' => $validated['tech_engine'],
            'tech_fuel' => $validated['tech_fuel'],
            'tech_chassis' => $validated['tech_chassis'],
            'pros' => $pros,
            'cons' => $cons,
            'conclusion' => $validated['conclusion'],
            'author_name' => $validated['author_name'],
            'status' => $status,
            'is_featured' => $request->boolean('is_featured'),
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
        $base = Str::slug($source) ?: 'studi-kasus-mobil';

        if ($currentSlug !== null && $base === $currentSlug) {
            return $currentSlug;
        }

        $slug = $base;
        $counter = 2;

        while (
            CarCaseStudy::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    protected function storeImage($file): string
    {
        return ImageUploadHelper::store($file, 'case-studies');
    }

    protected function deleteOldUploadedImage(?string $path): void
    {
        ImageUploadHelper::deleteOld($path);
    }
}
