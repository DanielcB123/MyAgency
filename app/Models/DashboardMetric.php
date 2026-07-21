<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

#[Fillable(['key', 'label', 'value', 'format', 'trend_percent', 'period', 'position'])]
class DashboardMetric extends Model
{
    use UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'trend_percent' => 'decimal:2',
            'position' => 'integer',
        ];
    }
}
