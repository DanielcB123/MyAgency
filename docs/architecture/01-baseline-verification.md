# Phase 1 Baseline Verification

Verification date: 2026-07-20  
Policy: safe, existing commands only; no repairs, installs, dependency updates, migrations, seeds, or destructive database operations.

## Summary

- Dependency installability: Composer and npm dry runs succeeded.
- Laravel boot: passed.
- Backend tests: passed, 2 tests and 2 assertions.
- Route listing: passed, 4 runtime routes.
- Migration status: passed, all 9 migrations ran previously; none pending.
- Production frontend build: passed with one optional font fallback warning.
- Vue type checking: failed before checking project types due tool incompatibility.
- PHP formatting: failed on 5 pre-existing model files.
- Frontend lint/format checks: unavailable because scripts and tools are not configured.
- Dependency audits: Composer found 3 medium advisories; npm found 0 vulnerabilities.
- Git state: unavailable because the workspace is not a Git repository.

## Commands and results

### Repository state

Command:

`git status --short --branch; git log -5 --oneline --decorate`

Result: failed. Both Git operations reported:

`fatal: not a git repository (or any of the parent directories): .git`

Impact: current branch, recent history, tracked/untracked files, pre-existing modifications, and generated-file diffs cannot be determined.

### Runtime versions

Command:

`php --version; composer --version; node --version; npm --version`

Result: passed.

- PHP 8.5.5
- Composer 2.9.8
- Node 22.22.0
- npm 10.8.1

The Composer diagnostic identified the PHP executable as `C:\Tools\php84\php.exe`, despite the binary reporting PHP 8.5.5. This naming mismatch is environmental and did not block the baseline.

### Composer metadata validation

Command:

`composer validate --no-check-publish`

Result: passed. Composer reported `composer.json` as valid.

### Composer installability

Command:

`composer install --dry-run --no-interaction`

Result: passed.

Composer verified that the lock file is installable on the current platform and reported nothing to install, update, or remove. Because this was a dry run, no dependency was changed.

### Backend tests

Command:

`composer test`

Result: passed.

- Tool: PHPUnit
- Tests: 2
- Passed: 2
- Assertions: 2
- Reported duration: 194 ms

The configured Composer script first ran `php artisan config:clear`, so generated configuration-cache state may have changed as an expected side effect of the repository's own test command. Application configuration source did not change.

Final verification confirmed that `bootstrap/cache/config.php` is absent and Laravel reports configuration `NOT CACHED`. This generated cache artifact was removed by the repository's configured test command.

Coverage limitation: the suite contains only the default unit assertion and a `GET /` status assertion.

### Laravel boot details

Command:

`php artisan about`

Result: passed.

Reported non-secret runtime state:

- Laravel 13.20.0
- PHP 8.5.5
- environment `local`
- debug enabled
- URL `localhost`
- maintenance mode off
- cache driver `database`
- database driver `mysql`
- mail driver `log`
- queue driver `database`
- session driver `database`
- logs `stack / single`
- public storage link not linked

The command run concurrently with the test command observed configuration, event, route, and view caches as cached. Because `composer test` clears configuration cache, cache status is timing-sensitive and is not treated as a source-code conclusion.

Final serial verification command:

`php artisan about; git status --short --branch`

Result: Laravel booted successfully and reported configuration `NOT CACHED`, while events, routes, and views remained cached. The subsequent Git operation again failed because the workspace is not a Git repository, making the combined command exit with code 128.

### Route list

Command:

`php artisan route:list`

Result: passed. Four routes were listed:

- `GET|HEAD /`
- `GET|HEAD storage/{path}`
- `PUT storage/{path}`
- `GET|HEAD up`

Command:

`php artisan route:list -vv`

Result: passed. It confirmed that `/` uses the `web` middleware group. No custom middleware was shown for the health or framework file-serving routes. Laravel's file handlers independently validate signed URLs for private reads and uploads.

### Migration status

Command:

`php artisan migrate:status --no-interaction`

Result: passed. The following migrations were already run:

- `0001_01_01_000000_create_users_table`
- `0001_01_01_000001_create_cache_table`
- `0001_01_01_000002_create_jobs_table`
- `2026_07_16_150001_create_services_table`
- `2026_07_16_150002_create_service_features_table`
- `2026_07_16_150003_create_article_categories_table`
- `2026_07_16_150004_create_articles_table`
- `2026_07_16_150005_create_project_inquiries_table`
- `2026_07_16_150006_create_contact_messages_table`

No migration was run and no pending migration was reported.

### npm installability

Command:

`npm ci --dry-run --ignore-scripts`

Result: passed.

npm calculated 55 platform/optional package additions and completed the dry run. No package installation or lifecycle script was authorized or performed.

### Production frontend build

Command:

`npm run build`

Result: passed using Vite 8.1.5.

Output:

- 10 modules transformed
- CSS bundle: 49.31 kB, 10.64 kB gzip
- JavaScript bundle: 58.91 kB, 23.37 kB gzip
- font assets and manifests emitted
- build duration: 517 ms

Warning:

`[plugin laravel:fonts] Optimized font fallbacks require the optional "fontaine" package.`

This is a non-fatal optional optimization warning. No package was installed.

Generated output under `public/build` changed as a result of the requested production-build verification. That directory is excluded by `.gitignore`; Git metadata is unavailable to provide a diff.

### Vue type checking

Command:

`npm exec --no -- vue-tsc --noEmit`

Result: failed with exit code 1 before project diagnostics ran.

Failure:

`Error [ERR_PACKAGE_PATH_NOT_EXPORTED]: Package subpath './lib/tsc' is not defined by "exports" in node_modules/typescript/package.json`

Audited combination:

- TypeScript 7.0.2
- vue-tsc 3.3.7
- Node 22.22.0

Interpretation: TypeScript strictness is configured, but the type-checking quality gate is currently non-executable. Project type correctness remains unverified.

### Frontend linting and formatting

Commands:

`npm run lint`

`npm run format`

Result: both failed because the scripts do not exist.

Requirements to verify:

- select and configure supported lint/format tooling;
- add explicit package scripts;
- run them in a future authorized phase.

No ESLint or Prettier package/configuration was found.

### Dependency vulnerability audits

Commands:

`composer audit --no-interaction`

`npm audit --audit-level=high`

Composer result: completed and reported 3 medium advisories affecting locked `guzzlehttp/guzzle` 7.14.2:

1. `PKSA-fy2t-3c5f-827y` / `GHSA-h95v-h523-3mw8` — URI fragments disclosed in redirect Referer headers
2. `PKSA-qxvb-2bpp-dnk6` / `GHSA-wm3w-8rrp-j577` — host-only cookie scope not preserved
3. `PKSA-bbs6-q5q9-f3t4` / `GHSA-f283-ghqc-fg79` — unbounded response cookies may permit denial of service

All three identify affected versions below 7.15.1. No dependency was updated.

npm result: 0 vulnerabilities.

### PHP formatting

Command:

`.\vendor\bin\pint --test`

Result: failed with exit code 1.

Pint reported `class_attributes_separation` violations in:

- `app/Models/Article.php`
- `app/Models/ContactMessage.php`
- `app/Models/ProjectInquiry.php`
- `app/Models/Service.php`
- `app/Models/ServiceFeature.php`

No formatting was applied.

### Installed direct dependencies

Command:

`composer show --direct --format=json`

Result: passed. It confirmed the direct Composer versions recorded in the current-state audit, including Laravel 13.20.0, PHPUnit 12.5.31, Pint 1.29.3, Pao 1.1.2, and Pail 1.2.7.

Command:

`npm ls --depth=0 --json`

Result: command exited successfully but reported five extraneous packages in `node_modules`:

- `@emnapi/core` 1.11.1
- `@emnapi/runtime` 1.11.1
- `@emnapi/wasi-threads` 1.2.2
- `@napi-rs/wasm-runtime` 1.1.6
- `@tybys/wasm-util` 0.10.3

The expected direct npm dependencies were also present at locked versions. The extraneous state was not repaired.

### Repository inventory and security scans

Dedicated repository inspection tools were used successfully for source directories and identified the files documented in the current-state audit.

Three attempted shell `rg` commands failed because `rg` is not available on the PowerShell `PATH`:

- repository file inventory excluding generated/dependency directories
- secret-like source scan
- security-sensitive code-pattern scan

These failures did not become the evidence source. Equivalent dedicated searches were run separately over `app`, `resources`, `routes`, and `database`. They found:

- no secret-like literal outside standard password/token model, factory, and schema fields;
- no `v-html`, `eval`, raw SQL helpers, unsafe unserialization, CSRF bypass, or middleware bypass;
- one source-defined HTTP route.

Command:

`Get-ChildItem -Force -File -Name | Where-Object { $_ -match 'Docker|docker|compose|Procfile|deploy|vercel|netlify|fly' }; if (Test-Path .github) { Get-ChildItem .github -Recurse -File | Select-Object -ExpandProperty FullName }`

Result: the broad name pattern incorrectly matched `composer.json` and `composer.lock`; it did not identify deployment files or a `.github` directory. Direct file checks subsequently confirmed that common Docker, Compose, Procfile, CI, and deployment files are absent.

## Existing failures

These failures existed before the audit documents were created:

1. vue-tsc cannot run with the locked TypeScript/tool combination.
2. Pint reports five model formatting violations.
3. `lint` and `format` npm scripts are absent.
4. Composer reports three medium Guzzle advisories.
5. `npm ls` reports five extraneous installed packages.
6. The test suite is too shallow to verify the existing business model/schema layer.
7. Five business model factories referenced by imports are absent.
8. Git metadata is unavailable.

Cursor did not repair or suppress any failure.

## Environment limitations

- No Git repository is visible at `C:\Users\burge\Documents\MyBusiness` or its parents.
- Active `.env` values were intentionally not read.
- Production environment, HTTPS termination, proxy configuration, worker processes, scheduler, and deployment topology are unknown.
- No CI environment exists for comparison.
- No browser, accessibility, or end-to-end test tooling is configured.
- No standalone static-analysis tooling is configured.
- No SSR build exists.

## Items not verified

- Production boot and configuration
- Production database contents or backups
- Runtime queue worker behavior
- Scheduler behavior
- Real mail delivery
- Redis connectivity or behavior
- S3 connectivity or visibility rules in an actual bucket
- Authentication and authorization flows, because they do not exist
- API and webhook behavior, because those boundaries do not exist
- Frontend type correctness, because vue-tsc failed before analysis
- Frontend lint and formatting compliance
- Browser rendering beyond the backend root-route response and successful asset build
- Keyboard, screen-reader, reduced-motion, responsive, and cross-browser behavior
- Dependency provenance or file changes through Git

## Baseline conclusion

The application is bootable and buildable, and the current database schema is fully migrated. The baseline is not fully green: type checking, formatting, dependency security, dependency-tree hygiene, and quality-gate coverage require explicit future work. These findings do not prevent documentation-only architecture design, but Git visibility and baseline-failure ownership should be resolved before application-changing implementation.
