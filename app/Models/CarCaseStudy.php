<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class CarCaseStudy extends Model
{
    use HasFactory;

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
            'published_at' => 'datetime',
        ];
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
        return $this->belongsToMany(Tag::class);
    }

    public function pageViews(): MorphMany
    {
        return $this->morphMany(PageView::class, 'viewable');
    }

    public function getImageUrlAttribute(): string
    {
        $fallback = file_exists(public_path('images/cars/innova-zenix.jpg'))
            ? '/images/cars/innova-zenix.jpg'
            : '/images/fallback-car.svg';

        if (! $this->featured_image) {
            return $fallback;
        }

        $raw = str_replace('\\', '/', trim($this->featured_image));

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

        return $fallback;
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
