<?php

namespace App\Console\Commands;

use App\Enums\PlatformUserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreatePlatformAdmin extends Command
{
    protected $signature = 'platform:admin:create
        {email? : The administrator email address}
        {--generate-password : Generate and display a strong password instead of using hidden prompts}';

    protected $description = 'Create a landlord platform super administrator';

    public function handle(): int
    {
        $email = strtolower(trim((string) ($this->argument('email') ?: $this->ask('Email address'))));
        $name = trim((string) $this->ask('Full name'));
        $generatedPassword = $this->option('generate-password') ? Str::password(20) : null;
        $password = $generatedPassword ?? (string) $this->secret('Password (minimum 12 characters)');
        $confirmation = $generatedPassword ?? (string) $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(12)->mixedCase()->numbers()->symbols()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => PlatformUserRole::SuperAdmin,
            'status' => UserStatus::Active,
        ]);

        $this->info("Platform administrator {$email} created.");
        if ($generatedPassword) {
            $this->newLine();
            $this->warn("Generated password (shown once): {$generatedPassword}");
        }

        return self::SUCCESS;
    }
}
