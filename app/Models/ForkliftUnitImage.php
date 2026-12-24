<?php

namespace App\Models;

use App\Models\Concerns\SchemaInspectable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForkliftUnitImage extends Model
{
    use SchemaInspectable;

    protected $table = 'forklift_unit_images';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    public function forkliftUnit(): BelongsTo
    {
        return $this->belongsTo(ForkliftUnit::class, 'forklift_unit_id');
    }

    public function getRawUrlAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['image_url', 'image_path', 'path', 'url', 'file_path'], '');
    }
}
