<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ForkliftCaseStudy;
use App\Models\ForkliftUnit;
use App\Models\ForkliftUnitImage;
use App\Models\Tag;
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

class CaseStudyController extends Controller
{
    public const SEGMENTS = [
        'Diesel',
        'Electric',
        'Reach Truck',
        'Heavy Duty',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $segment = (string) $request->query('segment', '');
        $status = (string) $request->query('status', '');
        $page = max(1, (int) $request->query('page', 1));

        $emptyPaginator = new LengthAwarePaginator([], 0, 10, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        $caseStudies = $emptyPaginator;
        $segments = self::SEGMENTS;

        try {
            if ($this->usesForkliftCaseStudiesTable()) {
                $query = ForkliftCaseStudy::query();

                if (Schema::hasTable('categories') && ForkliftCaseStudy::tableHasColumn('category_id')) {
                    $query->with('category:id,name');
                }

                if ($search !== '') {
                    $query->where(function ($q) use ($search): void {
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
            } elseif ($this->usesForkliftUnitsTable()) {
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
            }
        } catch (QueryException|\Throwable) {
            $caseStudies = $emptyPaginator;
        }

        return view('admin.case-studies.index', [
            'caseStudies' => $caseStudies,
            'segments' => $segments,
            'search' => $search,
            'activeSegment' => $segment,
            'activeStatus' => $status,
        ]);
    }

    public function create(): View
    {
        $model = $this->usesForkliftCaseStudiesTable()
            ? new ForkliftCaseStudy([
                'status' => 'published',
                'rating' => 4.9,
                'read_time' => 5,
                'author_name' => 'Admin Forklift Malang',
                'pros' => [''],
                'cons' => [''],
            ])
            : new ForkliftUnit([
                'status' => 'published',
                'rating' => 4.9,
                'read_time' => 5,
                'author_name' => 'Admin Forklift Malang',
            ]);

        return view('admin.case-studies.form', [
            'caseStudy' => $model,
            'segments' => $this->resolveAvailableSegments(),
            'categories' => $this->safeCategories(),
            'tags' => $this->safeTags(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $data = $this->preparePayload($request, $validated);
        $slugSource = trim((string) ($validated['slug'] ?? '')) ?: $validated['name'];

        $uploadedImage = null;
        if ($request->hasFile('featured_image')) {
            $uploadedImage = $this->storeImage($request->file('featured_image'));
        }

        if ($this->usesForkliftCaseStudiesTable()) {
            $data['user_id'] = auth()->id();
            $data['slug'] = $this->uniqueCaseStudySlug($slugSource);
            if ($uploadedImage !== null) {
                $data['featured_image'] = $uploadedImage;
            }

            $caseStudy = ForkliftCaseStudy::create($data);
            $tagIds = $this->resolveValidTagIds($request->input('tags', []));
            if ($tagIds !== [] && Schema::hasTable('forklift_case_study_tag')) {
                $caseStudy->tags()->sync($tagIds);
            }
            PublicCache::flushCaseStudies();

            return redirect()->route('admin.case-studies.index')
                ->with('success', 'Unit forklift "' . $caseStudy->name . '" berhasil ditambahkan.');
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

        return redirect()->route('admin.case-studies.index')
            ->with('error', 'Tabel unit/studi kasus forklift belum tersedia di database.');
    }

    public function edit(int $caseStudy): View
    {
        if ($this->usesForkliftCaseStudiesTable()) {
            $record = ForkliftCaseStudy::findOrFail($caseStudy);
            if (Schema::hasTable('forklift_case_study_tag') && Schema::hasTable('tags')) {
                $record->load('tags:id,name');
            }

            return view('admin.case-studies.form', [
                'caseStudy' => $record,
                'segments' => $this->resolveAvailableSegments(),
                'categories' => $this->safeCategories(),
                'tags' => $this->safeTags(),
                'isEdit' => true,
            ]);
        }

        $unit = ForkliftUnit::query()->with('images')->findOrFail($caseStudy);

        return view('admin.case-studies.form', [
            'caseStudy' => $unit,
            'segments' => $this->resolveAvailableSegments(),
            'categories' => $this->safeCategories(),
            'tags' => $this->safeTags(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, int $caseStudy): RedirectResponse
    {
        $validated = $this->validateData($request, $caseStudy);

        $uploadedImage = null;
        if ($request->hasFile('featured_image')) {
            $uploadedImage = $this->storeImage($request->file('featured_image'));
        }

        if ($this->usesForkliftCaseStudiesTable()) {
            $record = ForkliftCaseStudy::findOrFail($caseStudy);
            $data = $this->preparePayload($request, $validated, $record);
            $data['slug'] = $this->uniqueCaseStudySlug(
                trim((string) ($validated['slug'] ?? '')) ?: $validated['name'],
                $record->id,
                $record->slug
            );

            if ($uploadedImage !== null) {
                $this->deleteOldUploadedImage($record->raw_image);
                $data['featured_image'] = $uploadedImage;
            }

            $record->update($data);
            if (Schema::hasTable('forklift_case_study_tag')) {
                $record->tags()->sync($this->resolveValidTagIds($request->input('tags', [])));
            }
            PublicCache::flushCaseStudies();

            return redirect()->route('admin.case-studies.index')
                ->with('success', 'Unit forklift "' . $record->name . '" berhasil diperbarui.');
        }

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

    public function destroy(int $caseStudy): RedirectResponse
    {
        if ($this->usesForkliftCaseStudiesTable()) {
            $record = ForkliftCaseStudy::findOrFail($caseStudy);
            $name = $record->name;
            $this->deleteOldUploadedImage($record->raw_image);
            $record->delete();
            PublicCache::flushCaseStudies();

            return redirect()->route('admin.case-studies.index')
                ->with('success', 'Unit forklift "' . $name . '" berhasil dihapus.');
        }

        $unit = ForkliftUnit::query()->with('images')->findOrFail($caseStudy);
        $name = $unit->name;
        $this->deleteOldUploadedImage($unit->raw_image);
        $unit->delete();
        PublicCache::flushCaseStudies();

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Unit forklift "' . $name . '" berhasil dihapus.');
    }

    protected function validateData(Request $request, ?int $ignoreId = null): array
    {
        $categoryRules = ['nullable', 'integer'];
        if (Schema::hasTable('categories')) {
            $categoryRules[] = 'exists:categories,id';
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170'],
            'brand' => ['required', 'string', 'max:100'],
            'segment' => ['required', 'string', 'max:80'],
            'category_id' => $categoryRules,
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
            'name.required' => 'Nama model unit forklift wajib diisi.',
            'brand.required' => 'Merk / Brand wajib diisi.',
            'segment.required' => 'Segmen / kategori unit wajib dipilih.',
            'summary.required' => 'Ringkasan spesifikasi unit wajib diisi.',
            'founder.required' => 'Nama pabrikan / pendiri wajib diisi.',
            'founded_year.required' => 'Tahun unit / pabrikan wajib diisi.',
            'conclusion.required' => 'Ringkasan evaluasi unit wajib diisi.',
            'featured_image.image' => 'File foto utama harus berupa gambar (JPG, PNG, atau WEBP).',
            'featured_image.max' => 'Ukuran foto utama maksimal 2 MB agar proses simpan cepat.',
        ]);
    }

    protected function preparePayload(Request $request, array $validated, mixed $existing = null): array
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

        $categoryId = $validated['category_id'] ?? null;
        if (! $categoryId && Schema::hasTable('categories')) {
            try {
                $categoryId = Category::where('name', $validated['segment'])->value('id');
            } catch (\Throwable) {
                $categoryId = null;
            }
        }

        $status = $validated['status'];
        $publishedAt = $existing?->published_at ?? null;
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

    protected function mapForkliftUnitPayload(array $data, ?string $uploadedImage = null): array
    {
        $columns = ForkliftUnit::tableColumns();
        $mapped = [];

        foreach ($data as $key => $value) {
            if (in_array($key, $columns, true)) {
                $mapped[$key] = in_array($key, ['pros', 'cons'], true) ? json_encode($value) : $value;
            }
        }

        $aliases = [
            'title' => $data['name'],
            'category' => $data['segment'],
            'type' => $data['segment'],
            'power_type' => $data['fuel_type'],
            'short_description' => $data['summary'],
            'description' => $data['summary'],
            'price_daily' => $data['price_self_drive'],
            'daily_rate' => $data['price_self_drive'],
            'price_per_day' => $data['price_self_drive'],
            'price_with_operator' => $data['price_driver_bbm'],
            'price_weekly' => $data['price_weekly_day'] ? $data['price_weekly_day'] * 7 : null,
            'is_active' => $data['status'] === 'published',
            'is_available' => $data['status'] === 'published',
            'user_id' => auth()->id(),
        ];

        foreach ($aliases as $col => $val) {
            if (! array_key_exists($col, $mapped) && in_array($col, $columns, true) && $val !== null) {
                $mapped[$col] = $val;
            }
        }

        if ($uploadedImage !== null) {
            $imageCol = ForkliftUnit::firstExistingColumn(['featured_image', 'primary_image', 'image_url', 'image', 'thumbnail', 'photo']);
            if ($imageCol !== null) {
                $mapped[$imageCol] = $uploadedImage;
            }
        }

        return $mapped;
    }

    protected function shouldSaveToUnitImagesTable(): bool
    {
        return Schema::hasTable('forklift_unit_images')
            && ForkliftUnit::firstExistingColumn(['featured_image', 'primary_image', 'image_url', 'image', 'thumbnail', 'photo']) === null;
    }

    protected function storeForkliftUnitImage(int $unitId, string $imagePath): void
    {
        try {
            $cols = ForkliftUnitImage::tableColumns();
            $payload = [];

            if (in_array('forklift_unit_id', $cols, true)) {
                $payload['forklift_unit_id'] = $unitId;
            }

            $urlCol = ForkliftUnitImage::firstExistingColumn(['image_url', 'image_path', 'path', 'url', 'file_path']);
            if ($urlCol === null) {
                return;
            }
            $payload[$urlCol] = $imagePath;

            if (in_array('is_primary', $cols, true)) {
                ForkliftUnitImage::where('forklift_unit_id', $unitId)->update(['is_primary' => false]);
                $payload['is_primary'] = true;
            }

            ForkliftUnitImage::create($payload);
        } catch (\Throwable) {
            // Abaikan jika struktur tabel gambar berbeda
        }
    }

    protected function usesForkliftCaseStudiesTable(): bool
    {
        try {
            return Schema::hasTable('forklift_case_studies');
        } catch (\Throwable) {
            return false;
        }
    }

    protected function usesForkliftUnitsTable(): bool
    {
        try {
            return Schema::hasTable('forklift_units');
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * @return array<int, string>
     */
    protected function resolveAvailableSegments(): array
    {
        try {
            if ($this->usesForkliftUnitsTable()) {
                $segCol = ForkliftUnit::firstExistingColumn(['segment', 'category', 'type', 'power_type', 'fuel_type']);
                if ($segCol !== null) {
                    $dbSegments = ForkliftUnit::query()
                        ->whereNotNull($segCol)
                        ->distinct()
                        ->pluck($segCol)
                        ->map(fn ($v) => trim((string) $v))
                        ->filter()
                        ->values()
                        ->all();

                    if ($dbSegments !== []) {
                        return array_values(array_unique(array_merge($dbSegments, self::SEGMENTS)));
                    }
                }
            }
        } catch (\Throwable) {
            // Gunakan default
        }

        return self::SEGMENTS;
    }

    protected function safeCategories(): Collection
    {
        try {
            if (! Schema::hasTable('categories')) {
                return collect();
            }

            return Category::select(['id', 'name'])
                ->whereIn('type', ['case_study', 'all'])
                ->orderBy('name')
                ->get();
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

    protected function uniqueForkliftSlug(string $source, ?int $ignoreId = null, ?string $currentSlug = null): string
    {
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
        $table = $this->usesForkliftCaseStudiesTable() ? 'forklift_case_studies' : 'forklift_units';
        $col = $this->usesForkliftCaseStudiesTable()
            ? 'featured_image'
            : (ForkliftUnit::firstExistingColumn(['featured_image', 'primary_image', 'image_url', 'image', 'thumbnail', 'photo']) ?? 'featured_image');

        return ImageUploadHelper::storeForColumn($file, 'case-studies', $table, $col);
    }

    protected function deleteOldUploadedImage(?string $path): void
    {
        ImageUploadHelper::deleteOld($path);
    }
}
