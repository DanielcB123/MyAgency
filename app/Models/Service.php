<?php

namespace App\Models;

use App\Enums\ServiceCategory;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Cast;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'slug',
    'category',
    'accent_theme',
    'summary',
    'description',
    'sort_order',
    'is_featured',
    'published_at',
])]
#[Cast('category', ServiceCategory::class)]
#[Cast('published_at', 'datetime')]
#[Cast('is_featured', 'boolean')]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;
    use SoftDeletes;

    public function features(): HasMany
    {
        return $this->hasMany(ServiceFeature::class);
    }
}
