<?php

namespace App\Models;

use App\Models\Concerns\SchemaInspectable;
use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;
    use SchemaInspectable;

    public const DB_MEDIA_MARKER = '__db_media__';

    public static function lightweightImageSelect(): Expression
    {
        $col = static::firstExistingColumn(['featured_image', 'cover_image', 'image', 'thumbnail', 'image_url']);

        if ($col === null) {
            return DB::raw('NULL as featured_image');
        }

        return DB::raw("CASE WHEN {$col} LIKE 'data:image/%' THEN '__db_media__' ELSE {$col} END as featured_image");
    }

    protected $fillable = [
        'category_id',
        'user_id',
        'type',
        'title',
        'slug',
        'excerpt',
        'content',
        'body',
        'featured_image',
        'author_name',
        'read_time',
        'status',
        'is_published',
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

    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            $rawSlug = trim((string) $post->slug);
            if ($rawSlug === '') {
                $post->slug = static::generateUniqueSlug((string) $post->title, $post->exists ? $post->id : null);
            }
        });
    }

    public static function generateUniqueSlug(string $source, ?int $ignoreId = null, ?string $currentSlug = null): string
    {
        $base = Str::limit(Str::slug($source), 180, '');
        if ($base === '') {
            $base = 'konten-otomotif-' . Str::lower(Str::random(5));
        }

        if (
            $currentSlug !== null
            && trim($currentSlug) !== ''
            && $base === $currentSlug
            && ! static::where('slug', $currentSlug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            return $currentSlug;
        }

        $slug = $base;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            if ($counter <= 20) {
                $slug = $base . '-' . $counter++;
            } else {
                $slug = $base . '-' . Str::lower(Str::random(5));
            }
        }

        return $slug;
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
        return $this->belongsToMany(Tag::class, 'post_tag', 'post_id', 'tag_id');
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

    public function getCategoryLabelAttribute(): string
    {
        if ($this->relationLoaded('category') && $this->getRelation('category')) {
            return (string) $this->getRelation('category')->name;
        }

        $direct = $this->firstFilledAttribute(['category_name', 'category_label']);
        if (is_string($direct) && trim($direct) !== '') {
            return trim($direct);
        }

        return $this->short_type_label;
    }

    public function getTypeAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['type', 'post_type'], 'article');
    }

    public function getContentAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['content', 'body'], '');
    }

    public function getBodyAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['body', 'content'], '');
    }

    public function getAuthorNameAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['author_name', 'author'], 'Admin Forklift Malang');
    }

    public function getReadTimeAttribute(): int
    {
        return (int) $this->firstFilledAttribute(['read_time', 'reading_time'], 5);
    }

    public function getViewsCountAttribute(): int
    {
        return (int) $this->firstFilledAttribute(['views_count', 'views'], 0);
    }

    public function getStatusAttribute(): string
    {
        if (array_key_exists('status', $this->attributes) && $this->attributes['status']) {
            return (string) $this->attributes['status'];
        }

        if (array_key_exists('is_published', $this->attributes)) {
            return $this->attributes['is_published'] ? 'published' : 'draft';
        }

        return 'published';
    }

    public function getRawImageAttribute(): ?string
    {
        $val = $this->firstFilledAttribute(['featured_image', 'cover_image', 'image', 'thumbnail', 'image_url']);

        return is_string($val) && trim($val) !== '' ? trim($val) : null;
    }
    public function getImageUrlAttribute(): string
    {
        $fallback = '/images/posts/malang-road.jpg';

        if (! $this->featured_image) {
            return $fallback;
        }

        $raw = str_replace('\\', '/', trim($this->featured_image));

        if ($raw === self::DB_MEDIA_MARKER || str_starts_with($raw, 'data:image/')) {
            if ($this->id) {
                $v = $this->updated_at?->timestamp ?? 1;

                return '/media/post/' . $this->id . '?v=' . $v;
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
