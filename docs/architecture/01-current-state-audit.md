# Phase 1 Current-State Audit

Audit date: 2026-07-20  
Scope: repository evidence only; no application code, dependency, configuration, or database changes were authorized.

## Executive summary

This is a small Laravel 13 application with a Blade-hosted Vue 3 client, not an Inertia application. The only business-facing route is `GET /`, which renders `resources/views/welcome.blade.php`; that Blade view mounts the TypeScript entry point `resources/js/app.ts`, which mounts a single `App.vue` component. There is no Inertia package, Inertia middleware, page resolver, SSR entry point, API route file, authentication UI, authorization layer, admin boundary, webhook boundary, or CI workflow.

The repository is not blank. It contains six business tables, six associated Eloquent models, seven backed enums, and relationships covering services, service features, articles, categories, project inquiries, contact messages, and users. All nine migrations have run against the currently configured MySQL database. Existing documentation predates these additions and is materially stale: `docs/rebuild-audit.md` says that only the `User` model and framework migrations exist, while current source and migration status show the newer domain records.

The executable baseline is mixed:

- Laravel boots successfully.
- Composer's locked dependency set is installable on the current platform.
- The two existing PHPUnit tests pass.
- The route list and migration status commands succeed.
- The Vite production build succeeds.
- Vue type checking fails because `vue-tsc` 3.3.7 accesses a TypeScript compiler subpath that TypeScript 7.0.2 does not export.
- Pint reports existing formatting violations in five models.
- No frontend lint or formatting scripts are defined.
- Composer reports three medium-severity advisories against locked Guzzle 7.14.2; npm reports no vulnerabilities.

The workspace does not contain Git metadata. Branch, history, tracked-file state, pre-existing modifications, and whether `.env` has ever been committed cannot be established. Architecture design can use this audit, but application-changing phases should not begin until the correct Git repository root is confirmed or version control is established.

## Evidence scope and limitations

Inspected evidence includes:

- Dependency manifests and locks: `composer.json`, `composer.lock`, `package.json`, `package-lock.json`
- Tooling: `phpunit.xml`, `vite.config.ts`, `tsconfig.json`
- Boot and routing: `bootstrap/app.php`, `bootstrap/providers.php`, `routes/web.php`, `routes/console.php`
- All source files under `app`, `resources`, `database`, `tests`, and `config`
- Existing project documentation under `docs`
- `.env.example` and `.gitignore`
- Runtime output from Laravel, Composer, npm, PHPUnit, Vite, vue-tsc, Pint, and dependency audits

No secret values from `.env` were read or recorded. The active environment was characterized only through Laravel's non-secret `artisan about` output.

The following requested areas are absent:

- `.github/workflows`
- Docker and Compose files
- Deployment manifests
- `routes/api.php`
- Inertia and SSR entry points
- ESLint configuration
- Prettier configuration
- PHPStan/Larastan configuration
- A project-level Node version file or `package.json` `engines` declaration

## Actual stack and versions

### Runtime and framework

- PHP constraint: `^8.3` in `composer.json`
- Audited PHP runtime: 8.5.5
- Laravel constraint: `^13.8`
- Locked and running Laravel: 13.20.0
- Composer runtime: 2.9.8
- Node runtime: 22.22.0
- npm runtime: 10.8.1
- Project-level Node requirement: not declared
- Effective Vite engine requirement: Node `^20.19.0 || >=22.12.0`; the audited runtime satisfies it

### Frontend

- Vue: 3.5.40
- Inertia: not installed or configured
- TypeScript: enabled, strict mode, version 7.0.2
- vue-tsc: 3.3.7
- Tailwind CSS: 4.3.3 with `@tailwindcss/vite` 4.3.3
- Vite: 8.1.5
- Vue Vite plugin: 6.0.8
- Laravel Vite plugin: 3.1.3
- Pinia or other client store: not installed
- UI component packages: none
- Animation, scrolling, charting, WebGL, or 3D packages: none

Evidence: `package.json`, `package-lock.json`, `tsconfig.json`, and `vite.config.ts`.

### Backend packages and quality tooling

- Authentication packages: no Breeze, Fortify, Jetstream, Sanctum, Passport, or social-auth package
- Authorization packages: none; no role/permission package
- Testing: PHPUnit 12.5.31, Laravel test runner, Mockery 1.6.12
- Test-output tooling: Laravel Pao 1.1.2
- PHP formatter: Laravel Pint 1.29.3
- Static analysis: no direct PHPStan or Larastan dependency/configuration
- JavaScript linting/formatting: no ESLint or Prettier dependency, configuration, or script
- Frontend test framework: none
- Browser/E2E framework: none
- Observability: Laravel Pail 1.2.7 only; no application observability platform such as Sentry, Telescope, Pulse, or Nightwatch is installed

Evidence: direct dependencies in `composer.json`, `composer show --direct`, `package.json`, and `npm ls --depth=0`.

## Current backend structure

### Boot and request routing

`bootstrap/app.php` uses Laravel 13's fluent application configuration. It registers:

- `routes/web.php` as the web route file
- `routes/console.php` for console routes
- `/up` as the health endpoint
- JSON exception rendering for paths matching `api/*`

No API route file is registered. There is no custom middleware registration. `bootstrap/providers.php` registers only `App\Providers\AppServiceProvider`, whose `register` and `boot` methods are empty.

The source-defined web route is:

- `GET /` → route closure → `welcome` Blade view

The runtime route list contains four routes:

- `GET|HEAD /` with the `web` middleware group
- `GET|HEAD /up`
- signed local-file serving route `GET|HEAD storage/{path}`
- signed local-file upload route `PUT storage/{path}`

The storage routes are framework-generated because the `local` disk has `'serve' => true`. Framework source validates relative signatures for private reads and all uploads; their presence is not evidence that private files are anonymously exposed.

### Controllers and HTTP concerns

- `app/Http/Controllers/Controller.php` is the only controller and contains no behavior.
- No Form Requests, API Resources, custom middleware, route controllers, or HTTP validation flows exist.
- No application request currently writes business data.
- No explicit API, admin, portal, or webhook route boundary exists.

### Domain and data model

The application has a flat `App\Models` and `App\Enums` organization:

- `Service` has many `ServiceFeature` records.
- `ArticleCategory` has many `Article` records.
- `Article` belongs to a category and an author.
- `ProjectInquiry` optionally belongs to an assigned `User`.
- `User` has many assigned inquiries and authored articles.
- `ContactMessage` has no relationships.

Backed enums control:

- article status
- inquiry status
- service category
- project type
- budget range
- project timeline
- contact preference

Models use Laravel 13 model attributes for fillable fields and casts. Passwords are hidden and cast as `hashed` on `User`. Business models use explicit fillable fields; five use soft deletes.

There are no actions, services, repositories, queries, jobs, listeners, events, notifications, policies, observers, or domain modules. The current flat structure is proportionate to the implemented behavior and should not be replaced with speculative abstractions.

### Schema

Framework tables:

- `users`, `password_reset_tokens`, `sessions`
- `cache`, `cache_locks`
- `jobs`, `job_batches`, `failed_jobs`

Business tables:

- `services`
- `service_features`
- `article_categories`
- `articles`
- `project_inquiries`
- `contact_messages`

Migrations deliberately define unique slugs, query-oriented indexes, foreign keys, and deletion behavior. `service_features.service_id` cascades on deletion; optional article and assignee relationships null on deletion.

Only `UserFactory` exists. Five business models import business factory classes that are not present under `database/factories`; calls to those models' `factory()` methods are therefore not covered by the baseline and are likely incomplete. `DatabaseSeeder` creates one test user with a non-production example address.

## Current frontend structure

### Rendering model

The application is classified as **Laravel with Blade and embedded Vue**.

Evidence:

1. `routes/web.php` returns a Blade view.
2. `welcome.blade.php` owns the document shell and includes a `<div id="app"></div>`.
3. Vite loads `resources/js/app.ts`.
4. `app.ts` calls `createApp(App).mount('#app')`.
5. There is no Inertia dependency, `createInertiaApp`, Inertia middleware, page resolver, or SSR entry.

Blade and Vue are mixed only at the application shell boundary. No server data is currently passed into Vue.

### Organization

The complete custom frontend is:

- `resources/js/app.ts`
- `resources/js/App.vue`
- `resources/js/env.d.ts`
- `resources/css/app.css`
- `resources/views/welcome.blade.php`

There are no pages, layouts, features, shared components, composables, stores, client-side router, or frontend tests. `App.vue` is a minimal static status screen.

### TypeScript and CSS

`tsconfig.json` enables `strict`, `isolatedModules`, ES2022, bundler module resolution, and includes TypeScript and Vue files. TypeScript is intended to be enforced, but the current vue-tsc/TypeScript combination does not execute successfully. `env.d.ts` declares Vue modules with an `any` component data type.

Tailwind 4 is integrated through the Vite plugin and CSS-first `@import 'tailwindcss'`. The only custom theme token is the Instrument Sans font. `App.vue` still contains arbitrary color values. No design system, reduced-motion foundation, component library, or animation layer exists.

The Blade fallback embeds a large compiled Tailwind stylesheet when neither the Vite manifest nor hot file exists. This preserves starter-page rendering but duplicates generated CSS in source and should be evaluated before the final frontend architecture.

## Authentication and authorization

Laravel's default session guard and Eloquent `User` provider are configured in `config/auth.php`. The user table, password-reset table, sessions table, authenticatable user model, hashed password cast, and password-reset throttling configuration exist.

Authentication is not implemented as an application experience:

- no login, logout, registration, verification, or password-reset routes
- no authentication controllers or views
- no login throttling route or middleware to assess
- no API authentication package or token guard

Authorization is also not implemented:

- no policies, gates, roles, permissions, capabilities, organization model, membership model, or organization-scoping logic
- no admin or private routes currently require protection

These are missing capabilities, not currently exploitable bypasses, because no protected portal/admin/API functionality exists.

## Data and infrastructure

### Active non-secret runtime profile

`php artisan about` reported:

- environment: local
- debug mode: enabled
- database: MySQL
- cache: database
- queue: database
- session: database
- filesystem: local
- mail: log
- logging: stack/single
- public storage link: not linked

All migrations report as run. No migration was executed during this audit.

### Configuration defaults

`.env.example` defaults differ from the active database profile:

- SQLite database
- database cache, queue, and session
- local private filesystem
- log mailer
- `APP_DEBUG=true`
- `APP_URL=http://localhost`

Redis connections are available in Laravel's default configuration, but Redis is not the active cache, queue, or session driver and no Redis-specific application code exists. Redis must not be treated as part of the deployed architecture without later evidence.

The local filesystem root is `storage/app/private`; the public disk is `storage/app/public`; S3 is configured only through environment-variable placeholders. Private local serving uses signed URLs. No upload feature exists.

There are no Docker files, deployment manifests, scheduler setup, queue-process definition, CDN configuration, WAF configuration, or production topology evidence.

## Testing and CI

Existing tests:

- one unit test asserting `true`
- one feature test asserting `GET /` returns 200

The tests do not cover models, enum casts, relationships, migrations, factories, authentication, authorization, security boundaries, or frontend behavior.

There is no CI workflow. The repository therefore has no automated quality gate for tests, formatting, type checking, production builds, dependency audits, or migrations.

Current checks are detailed in `01-baseline-verification.md`.

## Security findings

### Confirmed controls

- `.gitignore` excludes `.env`, environment backups/production files, auth credentials, storage keys, dependencies, generated builds, and the public storage link.
- No secret-like literal was found in application, route, resource, or database source. Standard hashed test passwords and schema token fields are not exposed credentials.
- `User` hides passwords and remember tokens and hashes assigned passwords.
- Models use controlled fillable lists rather than unguarded mass assignment.
- No raw SQL interpolation, `eval`, unsafe deserialization, `v-html`, CSRF bypass, or middleware bypass was found.
- The only web route uses Laravel's standard `web` middleware group, which includes CSRF protection for state-changing web requests.
- Private local file reads and uploads require valid signed URLs in Laravel's filesystem handlers.
- Session cookies default to HTTP-only, SameSite `lax`, and JSON serialization.

### Risks and gaps

- Git metadata is absent, so `.env` tracking history and source provenance cannot be verified.
- Debug mode is enabled in the active local environment, and `.env.example` also defaults debug to true. Production must explicitly disable it.
- `.env.example` does not establish `SESSION_SECURE_COOKIE=true`; production HTTPS and trusted-proxy expectations are undocumented.
- The active log level is represented by a debug-oriented local default; sensitive logging policy is undocumented.
- Composer reports three medium advisories for Guzzle 7.14.2.
- No authentication or authorization implementation exists for future private capabilities.
- No login throttling can be verified because no login endpoint exists.
- No webhook validation can be verified because no webhooks exist.
- No CORS configuration or API surface exists. This is not currently unsafe, but API CORS policy remains undecided.
- No security headers policy is implemented beyond headers Laravel applies to signed local file responses.
- Public forms do not yet exist, so request validation, abuse throttling, and spam controls remain unimplemented.

No production credential values were inspected. Findings about production configuration are therefore readiness gaps, not claims about a deployed environment.

## Architecture classification

Classification: **Laravel with Blade and embedded Vue**.

It is not:

- an Inertia application, because Inertia is absent
- a standalone Vue SPA, because Laravel serves the document and there is no client router/API boundary
- an API application, because no API routes are registered
- a traditional Blade-only application, because Vue owns the mounted page content

The codebase is early-stage and transitional in product scope, but its current technical rendering pattern is unambiguous.

## Architecture assessment

### Strengths to preserve

- Modern, locked Laravel 13/PHP 8.3+ and Vue 3/TypeScript/Tailwind/Vite baseline
- Strict TypeScript compiler configuration
- Small, comprehensible boot and route setup
- Explicit Eloquent fillable fields and enum casts
- Stable string-backed business enums
- Deliberate foreign keys, indexes, and deletion behavior
- Private-by-default local storage root
- Passing backend tests and production frontend build
- No premature repository/service/interface hierarchy

### Architectural debt and inconsistencies

- Existing rebuild documents contradict current source and dependencies.
- Domain models exist without any use-case, HTTP, policy, or test layer.
- Business model factories are referenced but absent.
- There is no boundary between content, lead/discovery, and identity concepts beyond table/model names.
- The root route still uses a closure and starter Blade shell.
- Type checking is configured but broken by the installed tool combination.
- Formatting is not clean, and frontend lint/format tooling is absent.
- There is no CI, deployment, worker, scheduler, or observability architecture.
- `docs/rebuild-plan.md` assumes a Blade/Livewire/Alpine direction and packages that are not installed, which conflicts with the newly stated Vue/Inertia direction.
- Naming overlaps are likely: the `Service` model can be confused with application service classes in a modular architecture.

### Upgrade and refactor risks

- Laravel 13, Vite 8, and TypeScript 7 are recent major versions; package compatibility must be verified rather than assumed.
- Introducing Inertia changes the rendering contract and must be an explicit ADR, not a folder-only refactor.
- Existing migrations have run; destructive replacement or renaming requires additive, backward-compatible migration planning.
- Moving models into modules changes namespaces and can affect relationships, factories, policies, morph maps, serialized jobs, and tests.
- Existing enum database values must remain stable across reorganizations.
- The current route and Blade/Vue output should remain operational until a tested replacement exists.

## Preserve, improve, replace, and defer

### Preserve

- Existing migration history and stored enum values
- Model relationships, fillable controls, casts, indexes, and explicit deletion rules
- Laravel 13 boot mechanism
- Strict TypeScript intent
- Passing root-route behavior until an intentional rendering migration
- Dependency locks until targeted compatibility/security changes are approved

### Improve

- Establish Git/version-control visibility before code-changing work.
- Reconcile or supersede stale rebuild documentation.
- Add real model/migration/factory tests before namespace or schema refactors.
- Restore executable type checking and add it to a script/quality gate.
- Resolve Pint findings through a separately authorized code phase.
- Define frontend linting and formatting policy.
- Add CI, production environment guidance, security headers, HTTPS/session requirements, and worker deployment plans.
- Define authentication, authorization, organization scoping, and audit logging before private routes exist.

### Replace only through explicit decisions

- The Blade-mounted Vue rendering model, if Inertia is selected
- The starter `welcome.blade.php` fallback and status-only `App.vue`
- Stale rebuild plans that prescribe uninstalled Livewire/Alpine tooling

These should not be removed until replacement behavior and tests exist.

### Defer

- Redis adoption
- API authentication
- organization/membership schema
- portal and admin implementation
- webhooks and integrations
- 3D, animation, and component-library dependencies
- speculative domain modules, repositories, services, events, and jobs
- production infrastructure choices not supported by repository evidence

## Decision readiness

The repository contains enough evidence to begin Phase 2 architecture documentation. It is **not safe to begin application-changing implementation phases** until:

1. the correct Git repository root is confirmed or version control is established;
2. the intended rendering migration from Blade-mounted Vue to Inertia is decided;
3. existing business schema/model ownership is reconciled with the module design;
4. baseline type-check, formatting, and dependency-advisory failures are accepted and scheduled;
5. the active database is confirmed as an appropriate development database before any future migration work.
