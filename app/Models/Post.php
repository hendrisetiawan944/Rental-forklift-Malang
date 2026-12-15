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
        $fallback = '/images/posts/malang-road.jpg';

        if (! $this->featured_image) {
            return $fallback;
        }

        $raw = str_replace('\\', '/', trim($this->featured_image));

        if (
            str_starts_with($raw, 'data:image/')
            || str_starts_with($raw, 'http://')
            || str_starts_with($raw, 'https://')
        ) {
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

        // Di lingkungan serverless (Vercel), aset statis public/images/ disajikan oleh @vercel/static
        if (str_starts_with(strtolower($normalized), 'images/') && ! str_starts_with(strtolower($normalized), 'images/uploads/')) {
            return '/' . strtolower($normalized);
        }

        return $fallback;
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
