<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'user_id',
        'type',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'author_name',
        'read_time',
        'status',
        'show_on_home',
        'views_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'show_on_home' => 'boolean',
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

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'news' ? 'Berita' : 'Artikel / Tips Otomotif';
    }

    public function getShortTypeLabelAttribute(): string
    {
        return $this->type === 'news' ? 'Berita' : 'Artikel';
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->featured_image) {
            return asset('images/posts/malang-road.jpg');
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

    public function scopeNews($query)
    {
        return $query->where('type', 'news');
    }

    public function scopeArticles($query)
    {
        return $query->where('type', 'article');
    }
}
