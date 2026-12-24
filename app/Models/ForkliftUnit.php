<?php

namespace App\Models;

use App\Models\Concerns\SchemaInspectable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ForkliftUnit extends Model
{
    use SchemaInspectable;

    protected $table = 'forklift_units';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'is_available' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(ForkliftUnitImage::class, 'forklift_unit_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        if (static::tableHasColumn('status')) {
            return $query->whereIn('status', ['published', 'active', 'available']);
        }

        if (static::tableHasColumn('is_active')) {
            return $query->where('is_active', true);
        }

        if (static::tableHasColumn('is_published')) {
            return $query->where('is_published', true);
        }

        return $query;
    }

    public function scopeOrderedForCatalog(Builder $query): Builder
    {
        if (static::tableHasColumn('is_featured')) {
            $query->orderByDesc('is_featured');
        }

        if (static::tableHasColumn('sort_order')) {
            $query->orderBy('sort_order');
        }

        if (static::tableHasColumn('views_count')) {
            $query->orderByDesc('views_count');
        }

        return $query->orderBy('id');
    }

    public function scopeFilterSegment(Builder $query, string $segment): Builder
    {
        if ($segment === '' || $segment === 'Semua') {
            return $query;
        }

        $segmentCol = static::firstExistingColumn(['segment', 'category', 'type', 'power_type', 'fuel_type']);
        if ($segmentCol === null) {
            return $query;
        }

        return $query->where($segmentCol, $segment);
    }

    public function scopeSearchKeyword(Builder $query, string $search): Builder
    {
        if ($search === '') {
            return $query;
        }

        $searchable = array_values(array_intersect(
            ['name', 'title', 'model', 'brand', 'segment', 'category', 'fuel_type', 'power_type', 'transmission', 'capacity', 'summary', 'description'],
            static::tableColumns()
        ));

        if ($searchable === []) {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($searchable, $search): void {
            foreach ($searchable as $idx => $col) {
                if ($idx === 0) {
                    $sub->where($col, 'like', "%{$search}%");
                } else {
                    $sub->orWhere($col, 'like', "%{$search}%");
                }
            }
        });
    }

    public function getNameAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['name', 'title', 'unit_name', 'model_name'], 'Unit Forklift #' . ($this->attributes['id'] ?? ''));
    }

    public function getSlugAttribute(): string
    {
        $raw = (string) $this->firstFilledAttribute(['slug'], '');

        return $raw !== '' ? $raw : Str::slug($this->name . '-' . ($this->attributes['id'] ?? ''));
    }

    public function getBrandAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['brand', 'manufacturer', 'founder'], 'Forklift Industrial');
    }

    public function getFounderAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['founder', 'brand', 'manufacturer'], 'Forklift Industrial');
    }

    public function getFoundedYearAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['founded_year', 'year', 'manufacture_year'], '2024');
    }

    public function getSegmentAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['segment', 'category', 'type', 'power_type', 'fuel_type'], 'Forklift');
    }

    public function getTransmissionAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['transmission', 'drive_type', 'power_type', 'fuel_type'], 'Automatic / Hidrolik');
    }

    public function getCapacityAttribute(): string
    {
        $raw = $this->firstFilledAttribute(['capacity', 'capacity_label', 'lifting_capacity']);
        if ($raw !== null) {
            return (string) $raw;
        }

        $ton = $this->firstFilledAttribute(['capacity_ton', 'tonnage']);
        if ($ton !== null) {
            return rtrim(rtrim((string) $ton, '0'), '.') . ' Ton';
        }

        return '3 Ton';
    }

    public function getSummaryAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['summary', 'short_description', 'description'], 'Unit forklift siap kerja untuk operasional gudang, pabrik, dan proyek di Malang Raya.');
    }

    public function getRatingAttribute(): float
    {
        return (float) $this->firstFilledAttribute(['rating'], 4.9);
    }

    public function getViewsCountAttribute(): int
    {
        return (int) $this->firstFilledAttribute(['views_count', 'views'], 0);
    }

    public function getAuthorNameAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['author_name'], 'Admin Forklift Malang');
    }

    public function getStatusAttribute(): string
    {
        if (array_key_exists('status', $this->attributes) && $this->attributes['status']) {
            return (string) $this->attributes['status'];
        }

        if (array_key_exists('is_active', $this->attributes)) {
            return $this->attributes['is_active'] ? 'published' : 'draft';
        }

        return 'published';
    }

    public function getTagsAttribute(): Collection
    {
        return collect();
    }

    public function getRawImageAttribute(): ?string
    {
        $direct = $this->firstFilledAttribute(['featured_image', 'primary_image', 'image_url', 'image', 'thumbnail', 'photo']);
        if (is_string($direct) && trim($direct) !== '') {
            return trim($direct);
        }

        if ($this->relationLoaded('images') && $this->images->isNotEmpty()) {
            $primary = $this->images->first(fn (ForkliftUnitImage $img) => (bool) ($img->is_primary ?? false))
                ?? $this->images->first();

            if ($primary && $primary->raw_url !== '') {
                return $primary->raw_url;
            }
        }

        return null;
    }

    public function getImageUrlAttribute(): string
    {
        $fallback = '/images/fallback-car.svg';
        $raw = $this->raw_image;

        if (! $raw) {
            return $fallback;
        }

        $normalizedRaw = str_replace('\\', '/', trim($raw));

        if (str_starts_with($normalizedRaw, 'data:image/')) {
            if ($this->id) {
                $v = $this->updated_at?->timestamp ?? 1;

                return '/media/case-study/' . $this->id . '?v=' . $v;
            }

            return $normalizedRaw;
        }

        if (str_starts_with($normalizedRaw, 'http://') || str_starts_with($normalizedRaw, 'https://')) {
            return $normalizedRaw;
        }

        $normalized = ltrim($normalizedRaw, '/');
        $candidates = str_starts_with($normalized, 'images/') || str_starts_with($normalized, 'storage/')
            ? [$normalized, strtolower($normalized)]
            : ['storage/' . $normalized, 'images/' . $normalized, strtolower('images/' . $normalized)];

        foreach (array_unique($candidates) as $candidate) {
            if (file_exists(public_path($candidate))) {
                return '/' . $candidate;
            }
        }

        if (str_starts_with(strtolower($normalized), 'images/') && ! str_starts_with(strtolower($normalized), 'images/uploads/')) {
            return '/' . strtolower($normalized);
        }

        return $fallback;
    }

    public function getRentalProfileAttribute(): array
    {
        $baseDaily = (int) $this->firstFilledAttribute([
            'price_daily',
            'daily_rate',
            'price_per_day',
            'price_shift',
            'price_8h',
            'price_self_drive',
            'price',
        ], 1500000);

        if ($baseDaily <= 0) {
            $baseDaily = 1500000;
        }

        $withOperator = (int) $this->firstFilledAttribute([
            'price_with_operator',
            'price_driver_bbm',
            'operator_rate',
            'price_full_service',
        ], 0) ?: ($baseDaily + 350000);

        $weeklyPerDay = (int) $this->firstFilledAttribute(['price_weekly_day', 'weekly_daily_rate'], 0)
            ?: (int) (round(($baseDaily * 0.85) / 5000) * 5000);

        $fuelLabel = (string) $this->firstFilledAttribute(['fuel_type', 'power_type'], 'Diesel / Electric');
        $rentCount = max(45, (int) round($this->views_count / 12));

        return [
            'fuel_badge' => $fuelLabel,
            'fuel_short' => $fuelLabel,
            'city_score' => 92,
            'hill_score' => 90,
            'best_route' => 'Area Industri & Gudang Malang Raya',
            'price_self_drive' => $baseDaily,
            'price_driver_bbm' => $withOperator,
            'price_weekly_day' => $weeklyPerDay,
            'suspension_note' => 'Rangka baja kokoh, mast stabil, dan ban solid/pneumatic siap medan pabrik & proyek.',
            'pros' => [
                'Performa pengangkatan stabil dan respons hidrolik presisi.',
                'Unit rutin diinspeksi keselamatan (K3) sebelum mobilisasi.',
                'Tersedia opsi operator bersertifikat SIO dan dukungan teknisi cepat.',
            ],
            'cons' => [
                'Pastikan lebar jalur manuver dan ketinggian mast sesuai area kerja.',
                'Konfirmasi kapasitas beban aktual dan permukaan lantai sebelum pengiriman.',
            ],
            'rating_display' => number_format($this->rating ?: 4.9, 1),
            'rent_count_label' => $rentCount . '+ Proyek',
        ];
    }
}
