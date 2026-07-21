<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">
        <title>Sign in — {{ $tenant->settings['app_name'] ?? $tenant->name }}</title>
        @fonts
        @vite('resources/css/tenant.css')
    </head>
    <body style="--tenant-accent: {{ $tenant->settings['primary_color'] ?? '#19d3ae' }}">
        <main class="tenant-login">
            <section class="login-story">
                <a class="tenant-brand" href="/">
                    <span class="tenant-brand-mark">{{ str($tenant->name)->substr(0, 1)->upper() }}</span>
                    <span>{{ $tenant->settings['app_name'] ?? $tenant->name }}</span>
                </a>
                <div>
                    <p class="tenant-kicker">Private business workspace</p>
                    <h1>Run today.<br><em>See tomorrow.</em></h1>
                    <p>Your team, operations, customers, and performance—in one place built for {{ $tenant->name }}.</p>
                </div>
                <p class="tenant-footnote">Secure access · {{ request()->getHost() }}</p>
            </section>

            <section class="login-panel">
                <form method="POST" action="{{ route('tenant.login.store') }}">
                    @csrf
                    <header>
                        <p class="tenant-kicker">Welcome back</p>
                        <h2>Sign in to your workspace</h2>
                    </header>

                    <label>
                        <span>Email address</span>
                        <input name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                        @error('email') <small>{{ $message }}</small> @enderror
                    </label>

                    <label>
                        <span>Password</span>
                        <input name="password" type="password" autocomplete="current-password" required>
                        @error('password') <small>{{ $message }}</small> @enderror
                    </label>

                    <label class="remember">
                        <input name="remember" type="checkbox" value="1">
                        <span>Keep me signed in on this device</span>
                    </label>

                    <button type="submit">
                        Enter workspace
                        <span aria-hidden="true">↗</span>
                    </button>
                </form>
            </section>
        </main>
    </body>
</html>
