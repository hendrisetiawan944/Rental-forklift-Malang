<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'color',
    ];

    public function caseStudies(): HasMany
    {
        return $this->hasMany(ForkliftCaseStudy::class, 'category_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function pageViews(): HasMany
    {
        return $this->hasMany(PageView::class);
    }
}
