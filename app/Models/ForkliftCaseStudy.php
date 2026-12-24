<?php

namespace App\Models;

use App\Models\Concerns\SchemaInspectable;
use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;

class ForkliftCaseStudy extends Model
{
    use HasFactory;
    use SchemaInspectable;

    public const DB_MEDIA_MARKER = '__db_media__';

    protected $table = 'forklift_case_studies';

    protected $fillable = [
        'category_id',
        'user_id',
        'name',
        'slug',
        'brand',
        'segment',
        'transmission',
        'capacity',
        'engine',
        'fuel_type',
        'drivetrain',
        'rating',
        'price_self_drive',
        'price_driver_bbm',
        'price_weekly_day',
        'read_time',
        'summary',
        'founder',
        'founded_year',
        'history_founding',
        'history_evolution',
        'tech_transmission',
        'tech_engine',
        'tech_fuel',
        'tech_chassis',
        'pros',
        'cons',
        'conclusion',
        'featured_image',
        'author_name',
        'is_featured',
        'status',
        'views_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'pros' => 'array',
            'cons' => 'array',
            'is_featured' => 'boolean',
            'rating' => 'float',
            'price_self_drive' => 'integer',
            'price_driver_bbm' => 'integer',
            'price_weekly_day' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public static function lightweightImageSelect(): Expression
    {
        $col = static::firstExistingColumn(['featured_image', 'primary_image', 'image_url', 'image']);

        if ($col === null) {
            return DB::raw('NULL as featured_image');
        }

        return DB::raw("CASE WHEN {$col} LIKE 'data:image/%' THEN '__db_media__' ELSE {$col} END as featured_image");
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'forklift_case_study_tag', 'forklift_case_study_id', 'tag_id');
    }

    public function pageViews(): MorphMany
    {
        return $this->morphMany(PageView::class, 'viewable');
    }

    public function scopePublished(Builder $query): Builder
    {
        if (static::tableHasColumn('status')) {
            return $query->where('status', 'published');
        }

        return $query;
    }

    public function getRawImageAttribute(): ?string
    {
        $val = $this->firstFilledAttribute(['featured_image', 'primary_image', 'image_url', 'image']);

        return is_string($val) && trim($val) !== '' ? trim($val) : null;
    }

    public function getImageUrlAttribute(): string
    {
        $fallback = '/images/fallback-car.svg';
        $rawImage = $this->raw_image;

        if (! $rawImage) {
            return $fallback;
        }

        $raw = str_replace('\\', '/', $rawImage);

        if ($raw === self::DB_MEDIA_MARKER || str_starts_with($raw, 'data:image/')) {
            if ($this->id) {
                $v = $this->updated_at?->timestamp ?? 1;

                return '/media/case-study/' . $this->id . '?v=' . $v;
            }

            return $raw === self::DB_MEDIA_MARKER ? $fallback : $raw;
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $normalized = ltrim($raw, '/');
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
        $baseDaily = (int) ($this->price_self_drive ?? 0) > 0 ? (int) $this->price_self_drive : 1500000;
        $withOperator = (int) ($this->price_driver_bbm ?? 0) > 0 ? (int) $this->price_driver_bbm : ($baseDaily + 350000);
        $weeklyPerDay = (int) ($this->price_weekly_day ?? 0) > 0
            ? (int) $this->price_weekly_day
            : (int) (round(($baseDaily * 0.85) / 5000) * 5000);

        $pros = is_array($this->pros) && count($this->pros) > 0
            ? array_values(array_slice($this->pros, 0, 3))
            : [
                'Performa pengangkatan stabil dan respons hidrolik presisi.',
                'Unit rutin diinspeksi keselamatan (K3) sebelum mobilisasi.',
                'Tersedia opsi operator bersertifikat SIO dan dukungan teknisi cepat.',
            ];

        $cons = is_array($this->cons) && count($this->cons) > 0
            ? array_values(array_slice($this->cons, 0, 3))
            : [
                'Pastikan lebar jalur manuver dan ketinggian mast sesuai area kerja.',
                'Konfirmasi kapasitas beban aktual dan permukaan lantai sebelum pengiriman.',
            ];

        $rentCount = max(45, (int) round(((int) ($this->views_count ?? 0)) / 12));
        $fuelLabel = $this->fuel_type ?: 'Diesel / Electric';

        return [
            'fuel_badge' => $fuelLabel,
            'fuel_short' => $fuelLabel,
            'city_score' => 92,
            'hill_score' => 90,
            'best_route' => 'Area Industri & Gudang Malang Raya',
            'price_self_drive' => $baseDaily,
            'price_driver_bbm' => $withOperator,
            'price_weekly_day' => $weeklyPerDay,
            'suspension_note' => $this->tech_chassis ?: 'Rangka baja kokoh, mast stabil, dan ban solid/pneumatic siap medan pabrik & proyek.',
            'pros' => $pros,
            'cons' => $cons,
            'rating_display' => number_format((float) ($this->rating ?: 4.9), 1),
            'rent_count_label' => $rentCount . '+ Proyek',
        ];
    }
}
