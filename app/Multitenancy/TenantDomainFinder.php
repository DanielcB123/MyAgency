<?php

namespace App\Multitenancy;

use App\Enums\TenantDomainStatus;
use App\Enums\TenantStatus;
use App\Models\TenantDomain;
use Illuminate\Http\Request;
use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\TenantFinder\TenantFinder;

final class TenantDomainFinder extends TenantFinder
{
    public function findForRequest(Request $request): ?IsTenant
    {
        $hostname = strtolower(rtrim($request->getHost(), '.'));
        $platformHostname = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

        if ($hostname === $platformHostname || in_array($hostname, ['localhost', '127.0.0.1'], true)) {
            return null;
        }

        $domain = TenantDomain::query()
            ->with('tenant')
            ->where('hostname', $hostname)
            ->where('status', TenantDomainStatus::Active)
            ->whereNotNull('verified_at')
            ->first();

        if (! $domain || $domain->tenant->status !== TenantStatus::Active) {
            return null;
        }

        app()->instance(TenantDomain::class, $domain);

        return $domain->tenant;
    }
}
