<?php

namespace App\Domain\Tenancy\Actions;

use App\Enums\UserStatus;
use App\Models\DashboardActivity;
use App\Models\DashboardMetric;
use App\Models\Tenant;
use App\Models\TenantUser;
use RuntimeException;

final class SeedTenantDemoData
{
    public function handle(Tenant $tenant, string $password): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Demo data may only be created in local or testing environments.');
        }

        $people = $tenant->settings['terminology']['people'] ?? 'Team members';
        $work = $tenant->settings['terminology']['work'] ?? 'Work items';

        foreach ([
            ['name' => 'Demo Owner', 'email' => "owner@{$tenant->slug}.test", 'role' => 'owner'],
            ['name' => 'Demo Manager', 'email' => "manager@{$tenant->slug}.test", 'role' => 'manager'],
            ['name' => "Demo {$people}", 'email' => "team@{$tenant->slug}.test", 'role' => 'staff'],
        ] as $user) {
            TenantUser::query()->updateOrCreate(
                ['email' => $user['email']],
                [
                    ...$user,
                    'password' => $password,
                    'status' => UserStatus::Active,
                    'email_verified_at' => now(),
                ],
            );
        }

        foreach ($this->metrics($tenant) as $metric) {
            DashboardMetric::query()->updateOrCreate(['key' => $metric['key']], $metric);
        }

        foreach ([
            ['type' => 'work', 'title' => "New {$work} scheduled", 'description' => 'Assigned to the operations team.'],
            ['type' => 'customer', 'title' => 'New customer added', 'description' => 'Contact details and preferences captured.'],
            ['type' => 'payment', 'title' => 'Payment received', 'description' => 'Invoice marked as paid.'],
            ['type' => 'team', 'title' => "{$people} status updated", 'description' => 'Availability was updated for this week.'],
        ] as $index => $activity) {
            DashboardActivity::query()->updateOrCreate(
                ['type' => $activity['type'], 'title' => $activity['title']],
                [...$activity, 'occurred_at' => now()->subMinutes(($index + 1) * 37)],
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function metrics(Tenant $tenant): array
    {
        if (($tenant->settings['industry'] ?? null) === 'real_estate') {
            return [
                ['key' => 'active_listings', 'label' => 'Active listings', 'value' => 42, 'format' => 'number', 'trend_percent' => 8.4, 'period' => 'This month', 'position' => 1],
                ['key' => 'pipeline_value', 'label' => 'Pipeline value', 'value' => 4850000, 'format' => 'currency', 'trend_percent' => 12.1, 'period' => 'Current pipeline', 'position' => 2],
                ['key' => 'showings', 'label' => 'Showings booked', 'value' => 87, 'format' => 'number', 'trend_percent' => 6.8, 'period' => 'This month', 'position' => 3],
                ['key' => 'close_rate', 'label' => 'Close rate', 'value' => 31.6, 'format' => 'percent', 'trend_percent' => 2.3, 'period' => 'Trailing 90 days', 'position' => 4],
            ];
        }

        return [
            ['key' => 'open_jobs', 'label' => 'Open service jobs', 'value' => 28, 'format' => 'number', 'trend_percent' => 9.2, 'period' => 'Today', 'position' => 1],
            ['key' => 'monthly_revenue', 'label' => 'Revenue', 'value' => 186420, 'format' => 'currency', 'trend_percent' => 14.7, 'period' => 'This month', 'position' => 2],
            ['key' => 'response_time', 'label' => 'Average response', 'value' => 24, 'format' => 'minutes', 'trend_percent' => -18.4, 'period' => 'Trailing 30 days', 'position' => 3],
            ['key' => 'completion_rate', 'label' => 'First-visit completion', 'value' => 92.8, 'format' => 'percent', 'trend_percent' => 3.1, 'period' => 'Trailing 30 days', 'position' => 4],
        ];
    }
}
