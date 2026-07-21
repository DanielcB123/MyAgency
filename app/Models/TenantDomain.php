<?php

namespace App\Models;

use App\Enums\TenantApplicationSurface;
use App\Enums\TenantDomainStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

#[Fillable(['tenant_id', 'hostname', 'surface', 'status', 'is_primary', 'verified_at', 'ssl_status'])]
class TenantDomain extends Model
{
    use UsesLandlordConnection;

    protected function casts(): array
    {
        return [
            'surface' => TenantApplicationSurface::class,
            'status' => TenantDomainStatus::class,
            'is_primary' => 'boolean',
            'verified_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
