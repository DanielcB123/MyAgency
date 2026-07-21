<?php

namespace App\Console\Commands;

use App\Domain\Tenancy\Actions\SeedTenantDemoData;
use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Throwable;

class SeedTenantDemo extends Command
{
    protected $signature = 'tenant:demo-seed
        {tenant : Tenant slug}
        {--generate-password : Generate and display a strong demo password instead of using hidden prompts}';

    protected $description = 'Migrate and seed one existing local tenant database with fictional demo data';

    public function handle(SeedTenantDemoData $seeder): int
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->error('Demo tenant seeding is disabled outside local and testing environments.');

            return self::FAILURE;
        }

        $tenant = Tenant::query()->where('slug', $this->argument('tenant'))->first();
        if (! $tenant) {
            $this->error('Tenant not found. Run db:seed --class=DemoLandlordSeeder first.');

            return self::FAILURE;
        }

        $generatedPassword = $this->option('generate-password') ? Str::password(20) : null;
        $password = $generatedPassword ?? (string) $this->secret('Password for demo tenant users');
        $confirmation = $generatedPassword ?? (string) $this->secret('Confirm password');
        $validator = Validator::make(
            ['password' => $password, 'password_confirmation' => $confirmation],
            ['password' => ['required', 'confirmed', Password::min(12)->mixedCase()->numbers()->symbols()]],
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        try {
            $tenant->makeCurrent();

            $exitCode = Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path' => 'database/migrations/tenant',
                '--force' => true,
            ]);

            if ($exitCode !== self::SUCCESS) {
                $this->error(Artisan::output());

                return self::FAILURE;
            }

            $seeder->handle($tenant, $password);
        } catch (Throwable $exception) {
            report($exception);
            $this->error('Tenant setup failed. Confirm the assigned database exists and credentials permit access.');

            return self::FAILURE;
        } finally {
            $tenant->forgetCurrent();
        }

        $domain = $tenant->domains()->where('is_primary', true)->value('hostname');
        $this->info("Demo data created for {$tenant->name}.");
        $this->line("Login: http://{$domain}:8000/login");
        $this->line("Owner: owner@{$tenant->slug}.test");
        if ($generatedPassword) {
            $this->newLine();
            $this->warn("Generated demo password (shown once): {$generatedPassword}");
        }

        return self::SUCCESS;
    }
}
