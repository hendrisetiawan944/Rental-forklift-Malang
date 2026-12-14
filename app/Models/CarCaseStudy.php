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
        if (! $this->featured_image) {
            return asset('images/cars/innova-zenix.jpg');
        }

        if (str_starts_with($this->featured_image, 'http://') || str_starts_with($this->featured_image, 'https://')) {
            return $this->featured_image;
        }

        if (str_starts_with($this->featured_image, 'images/')) {
            return asset($this->featured_image);
        }

        return asset('storage/' . ltrim($this->featured_image, '/'));
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
