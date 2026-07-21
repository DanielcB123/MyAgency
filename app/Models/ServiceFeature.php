<?php

namespace App\Models;

use Database\Factories\ServiceFeatureFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'service_id',
    'title',
    'description',
    'sort_order',
])]
class ServiceFeature extends Model
{
    /** @use HasFactory<ServiceFeatureFactory> */
    use HasFactory;
    use SoftDeletes;

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
