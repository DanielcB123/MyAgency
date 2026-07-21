<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">
        <title>Dashboard — {{ $tenant->settings['app_name'] ?? $tenant->name }}</title>
        @fonts
        @vite('resources/css/tenant.css')
    </head>
    <body style="--tenant-accent: {{ $tenant->settings['primary_color'] ?? '#19d3ae' }}">
        <div class="tenant-app">
            <aside class="tenant-sidebar">
                <a class="tenant-brand" href="{{ route('tenant.dashboard') }}">
                    <span class="tenant-brand-mark">{{ str($tenant->name)->substr(0, 1)->upper() }}</span>
                    <span>{{ $tenant->settings['app_name'] ?? $tenant->name }}</span>
                </a>
                <nav aria-label="Workspace">
                    <a class="active" href="{{ route('tenant.dashboard') }}"><span>◫</span> Overview</a>
                    <a href="#"><span>◈</span> {{ $tenant->settings['terminology']['work'] ?? 'Operations' }}</a>
                    <a href="#"><span>◎</span> Customers</a>
                    <a href="#"><span>◇</span> {{ $tenant->settings['terminology']['people'] ?? 'Team' }}</a>
                    <a href="#"><span>⌁</span> Reports</a>
                </nav>
                <div class="sidebar-footer">
                    <p>{{ $user->name }}</p>
                    <span>{{ str($user->role)->headline() }}</span>
                    <form method="POST" action="{{ route('tenant.logout') }}">
                        @csrf
                        <button type="submit">Sign out</button>
                    </form>
                </div>
            </aside>

            <main class="tenant-main">
                <header class="dashboard-header">
                    <div>
                        <p class="tenant-kicker">{{ now()->format('l, F j') }}</p>
                        <h1>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ str($user->name)->before(' ') }}.</h1>
                    </div>
                    <div class="live-status"><i></i> All systems operational</div>
                </header>

                <section class="metric-grid" aria-label="Key performance indicators">
                    @foreach ($metrics as $metric)
                        <article class="metric">
                            <div>
                                <span>{{ $metric->label }}</span>
                                <small>{{ $metric->period }}</small>
                            </div>
                            <strong>
                                @if ($metric->format === 'currency') ${{ number_format((float) $metric->value, 0) }}
                                @elseif ($metric->format === 'percent') {{ number_format((float) $metric->value, 1) }}%
                                @elseif ($metric->format === 'minutes') {{ number_format((float) $metric->value, 0) }}m
                                @else {{ number_format((float) $metric->value, 0) }}
                                @endif
                            </strong>
                            @if ($metric->trend_percent !== null)
                                <em class="{{ (float) $metric->trend_percent >= 0 ? 'positive' : 'negative' }}">
                                    {{ (float) $metric->trend_percent >= 0 ? '↗' : '↘' }}
                                    {{ number_format(abs((float) $metric->trend_percent), 1) }}%
                                </em>
                            @endif
                        </article>
                    @endforeach
                </section>

                <section class="dashboard-grid">
                    <article class="performance-card">
                        <header>
                            <div>
                                <p class="tenant-kicker">Performance pulse</p>
                                <h2>Momentum is building</h2>
                            </div>
                            <span>Last 7 days</span>
                        </header>
                        <div class="pulse-visual" aria-label="Decorative performance trend">
                            @foreach ([34, 48, 42, 68, 59, 78, 92] as $height)
                                <i style="--bar-height: {{ $height }}%"><span></span></i>
                            @endforeach
                        </div>
                    </article>

                    <article class="activity-card">
                        <header>
                            <p class="tenant-kicker">Live activity</p>
                            <h2>What’s happening</h2>
                        </header>
                        <ol>
                            @forelse ($activities as $activity)
                                <li>
                                    <i>{{ str($activity->type)->substr(0, 1)->upper() }}</i>
                                    <div><strong>{{ $activity->title }}</strong><span>{{ $activity->description }}</span></div>
                                    <time>{{ $activity->occurred_at->diffForHumans() }}</time>
                                </li>
                            @empty
                                <li><div><strong>Your activity will appear here.</strong></div></li>
                            @endforelse
                        </ol>
                    </article>
                </section>
            </main>
        </div>
    </body>
</html>
