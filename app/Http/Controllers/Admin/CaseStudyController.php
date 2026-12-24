<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
<<<<<<< HEAD
=======
use App\Models\ForkliftCaseStudy;
use App\Models\ForkliftUnit;
use App\Models\ForkliftUnitImage;
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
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

<<<<<<< HEAD
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('founder', 'like', "%{$search}%");
            });
=======
        $caseStudies = $emptyPaginator;
        $segments = self::SEGMENTS;

        try {
            if ($this->usesForkliftUnitsTable()) {
                $query = ForkliftUnit::query()->with('images');

                if ($search !== '') {
                    $query->searchKeyword($search);
                }

                if ($segment !== '') {
                    $query->filterSegment($segment);
                }

                if ($status !== '') {
                    if (ForkliftUnit::tableHasColumn('status')) {
                        $query->where('status', $status);
                    } elseif (ForkliftUnit::tableHasColumn('is_active')) {
                        $query->where('is_active', $status === 'published');
                    }
                }

                if (ForkliftUnit::tableHasColumn('updated_at')) {
                    $query->orderByDesc('updated_at');
                } else {
                    $query->orderByDesc('id');
                }

                $caseStudies = $query->paginate(10)->withQueryString();
                $segments = $this->resolveAvailableSegments();
            } elseif (Schema::hasTable('forklift_case_studies')) {
                $query = ForkliftCaseStudy::query();

                if (Schema::hasTable('categories') && ForkliftCaseStudy::tableHasColumn('category_id')) {
                    $query->with('category:id,name');
                }

                if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('brand', 'like', "%{$search}%")
                            ->orWhere('founder', 'like', "%{$search}%");
                    });
                }

                if ($segment !== '' && ForkliftCaseStudy::tableHasColumn('segment')) {
                    $query->where('segment', $segment);
                }

                if ($status !== '' && ForkliftCaseStudy::tableHasColumn('status')) {
                    $query->where('status', $status);
                }

                if (ForkliftCaseStudy::tableHasColumn('updated_at')) {
                    $query->orderByDesc('updated_at');
                } else {
                    $query->orderByDesc('id');
                }

                $caseStudies = $query->paginate(10)->withQueryString();
            }
        } catch (QueryException|\Throwable) {
            $caseStudies = $emptyPaginator;
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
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
<<<<<<< HEAD
                'rating' => 4.7,
                'read_time' => 7,
                'author_name' => 'Admin Rental Mobil Malang',
=======
                'rating' => 4.9,
                'read_time' => 5,
                'author_name' => 'Admin Forklift Malang',
            ])
            : new ForkliftCaseStudy([
                'status' => 'published',
                'rating' => 4.9,
                'read_time' => 5,
                'author_name' => 'Admin Forklift Malang',
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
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
<<<<<<< HEAD
        $data['user_id'] = auth()->id();
        $data['slug'] = $this->uniqueSlug(($validated['slug'] ?? '') ?: $validated['name']);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->storeImage($request->file('featured_image'));
=======
        $slugSource = trim((string) ($validated['slug'] ?? '')) ?: $validated['name'];

        $uploadedImage = null;
        if ($request->hasFile('featured_image')) {
            $uploadedImage = $this->storeImage($request->file('featured_image'));
        }

        if ($this->usesForkliftUnitsTable()) {
            $data['slug'] = $this->uniqueForkliftSlug($slugSource);
            $filtered = $this->mapForkliftUnitPayload($data, $uploadedImage);
            $unit = ForkliftUnit::create($filtered);

            if ($uploadedImage !== null && $this->shouldSaveToUnitImagesTable()) {
                $this->storeForkliftUnitImage($unit->id, $uploadedImage);
            }

            PublicCache::flushCaseStudies();

            return redirect()->route('admin.case-studies.index')
                ->with('success', 'Unit forklift "' . $unit->name . '" berhasil ditambahkan.');
        }

        if (! Schema::hasTable('forklift_case_studies')) {
            return redirect()->route('admin.case-studies.index')
                ->with('error', 'Tabel unit/studi kasus forklift belum tersedia di database.');
        }

        $data['user_id'] = auth()->id();
        $data['slug'] = $this->uniqueCaseStudySlug($slugSource);
        if ($uploadedImage !== null) {
            $data['featured_image'] = $uploadedImage;
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
        }

        $caseStudy = ForkliftCaseStudy::create($data);
        $tagIds = $this->resolveValidTagIds($request->input('tags', []));
<<<<<<< HEAD
        if ($tagIds !== []) {
=======
        if ($tagIds !== [] && Schema::hasTable('forklift_case_study_tag')) {
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
            $caseStudy->tags()->sync($tagIds);
        }
        PublicCache::flushCaseStudies();

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Studi kasus "' . $caseStudy->name . '" berhasil ditambahkan.');
    }

    public function edit(CarCaseStudy $caseStudy): View
    {
<<<<<<< HEAD
        $caseStudy->load('tags:id,name');
=======
        if ($this->usesForkliftUnitsTable()) {
            $unit = ForkliftUnit::query()->with('images')->findOrFail($caseStudy);

            return view('admin.case-studies.form', [
                'caseStudy' => $unit,
                'segments' => $this->resolveAvailableSegments(),
                'categories' => $this->safeCategories(),
                'tags' => $this->safeTags(),
                'isEdit' => true,
            ]);
        }

        $record = ForkliftCaseStudy::findOrFail($caseStudy);
        if (Schema::hasTable('forklift_case_study_tag') && Schema::hasTable('tags')) {
            $record->load('tags:id,name');
        }
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)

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

<<<<<<< HEAD
        $caseStudy->update($data);
        $caseStudy->tags()->sync($this->resolveValidTagIds($request->input('tags', [])));
=======
        if ($this->usesForkliftUnitsTable()) {
            $unit = ForkliftUnit::query()->with('images')->findOrFail($caseStudy);
            $data = $this->preparePayload($request, $validated, $unit);
            $data['slug'] = $this->uniqueForkliftSlug(
                trim((string) ($validated['slug'] ?? '')) ?: $validated['name'],
                $unit->id,
                $unit->slug
            );

            if ($uploadedImage !== null) {
                $this->deleteOldUploadedImage($unit->raw_image);
            }

            $filtered = $this->mapForkliftUnitPayload($data, $uploadedImage);
            $unit->update($filtered);

            if ($uploadedImage !== null && $this->shouldSaveToUnitImagesTable()) {
                $this->storeForkliftUnitImage($unit->id, $uploadedImage);
            }

            PublicCache::flushCaseStudies();

            return redirect()->route('admin.case-studies.index')
                ->with('success', 'Unit forklift "' . $unit->name . '" berhasil diperbarui.');
        }

        $record = ForkliftCaseStudy::findOrFail($caseStudy);
        $data = $this->preparePayload($request, $validated, $record);
        $data['slug'] = $this->uniqueCaseStudySlug(
            trim((string) ($validated['slug'] ?? '')) ?: $validated['name'],
            $record->id,
            $record->slug
        );

        if ($uploadedImage !== null) {
            $this->deleteOldUploadedImage($record->featured_image);
            $data['featured_image'] = $uploadedImage;
        }

        $record->update($data);
        if (Schema::hasTable('forklift_case_study_tag')) {
            $record->tags()->sync($this->resolveValidTagIds($request->input('tags', [])));
        }
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
        PublicCache::flushCaseStudies();

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Studi kasus "' . $caseStudy->name . '" berhasil diperbarui.');
    }

    public function destroy(CarCaseStudy $caseStudy): RedirectResponse
    {
<<<<<<< HEAD
        $name = $caseStudy->name;
        $this->deleteOldUploadedImage($caseStudy->featured_image);
        $caseStudy->delete();
=======
        if ($this->usesForkliftUnitsTable()) {
            $unit = ForkliftUnit::query()->with('images')->findOrFail($caseStudy);
            $name = $unit->name;
            $this->deleteOldUploadedImage($unit->raw_image);
            $unit->delete();
            PublicCache::flushCaseStudies();

            return redirect()->route('admin.case-studies.index')
                ->with('success', 'Unit forklift "' . $name . '" berhasil dihapus.');
        }

        $record = ForkliftCaseStudy::findOrFail($caseStudy);
        $name = $record->name;
        $this->deleteOldUploadedImage($record->featured_image);
        $record->delete();
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)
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
<<<<<<< HEAD
        $base = Str::slug($source) ?: 'studi-kasus-mobil';
=======
        $base = Str::slug($source) ?: 'unit-forklift';

        if (! ForkliftUnit::tableHasColumn('slug')) {
            return $base;
        }

        if ($currentSlug !== null && $base === $currentSlug) {
            return $currentSlug;
        }

        $slug = $base;
        $counter = 2;

        while (
            ForkliftUnit::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    protected function uniqueCaseStudySlug(string $source, ?int $ignoreId = null, ?string $currentSlug = null): string
    {
        $base = Str::slug($source) ?: 'unit-forklift';
>>>>>>> 22831b4 (Remove remaining car_case_studies references, harden image upload & schema guards, and unify Rental Forklift Malang branding)

        if ($currentSlug !== null && $base === $currentSlug) {
            return $currentSlug;
        }

        $slug = $base;
        $counter = 2;

        while (
            ForkliftCaseStudy::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    protected function storeImage($file): string
    {
        $table = $this->usesForkliftUnitsTable() ? 'forklift_units' : 'forklift_case_studies';
        $col = $this->usesForkliftUnitsTable()
            ? (ForkliftUnit::firstExistingColumn(['featured_image', 'primary_image', 'image_url', 'image', 'thumbnail', 'photo']) ?? 'featured_image')
            : 'featured_image';

        return ImageUploadHelper::storeForColumn($file, 'case-studies', $table, $col);
    }

    protected function deleteOldUploadedImage(?string $path): void
    {
        ImageUploadHelper::deleteOld($path);
    }
}
