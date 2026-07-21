<?php

namespace Database\Seeders;

use App\Enums\TenantApplicationSurface;
use App\Enums\TenantDomainStatus;
use App\Enums\TenantStatus;
use App\Models\Tenant;
use App\Models\TenantDomain;
use Illuminate\Database\Seeder;
use RuntimeException;

class DemoLandlordSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Demo tenants may only be seeded in local or testing environments.');
        }

        foreach ($this->tenants() as $attributes) {
            $domains = $attributes['domains'];
            unset($attributes['domains']);

            $tenant = Tenant::query()->updateOrCreate(
                ['slug' => $attributes['slug']],
                $attributes,
            );

            foreach ($domains as $hostname) {
                TenantDomain::query()->updateOrCreate(
                    ['hostname' => $hostname],
                    [
                        'tenant_id' => $tenant->getKey(),
                        'surface' => TenantApplicationSurface::Operations,
                        'status' => TenantDomainStatus::Active,
                        'is_primary' => true,
                        'verified_at' => now(),
                        'ssl_status' => 'local',
                    ],
                );
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function tenants(): array
    {
        return [
            [
                'name' => 'Northstar Plumbing Demo',
                'slug' => 'northstar-plumbing',
                'database' => 'tenant_northstar_plumbing',
                'status' => TenantStatus::Active,
                'provisioned_at' => now(),
                'settings' => [
                    'app_name' => 'Northstar FieldOps',
                    'industry' => 'plumbing',
                    'primary_color' => '#19d3ae',
                    'terminology' => ['people' => 'Technicians', 'work' => 'Service Jobs'],
                ],
                'domains' => ['northstar-plumbing.localhost'],
            ],
            [
                'name' => 'Meridian Realty Demo',
                'slug' => 'meridian-realty',
                'database' => 'tenant_meridian_realty',
                'status' => TenantStatus::Active,
                'provisioned_at' => now(),
                'settings' => [
                    'app_name' => 'Meridian Command',
                    'industry' => 'real_estate',
                    'primary_color' => '#ffb86b',
                    'terminology' => ['people' => 'Agents', 'work' => 'Listings'],
                ],
                'domains' => ['meridian-realty.localhost'],
            ],
        ];
    }
}
