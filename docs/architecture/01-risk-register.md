# Phase 1 Risk Register

Risk scale:

- Severity: Critical, High, Medium, Low
- Likelihood: High, Medium, Low
- Proposed phase references are recommendations only and do not authorize implementation.

## R-01 — Git state and source provenance are unavailable

- Severity: High
- Likelihood: High
- Evidence: `git status` and `git log` both report that the workspace is not a Git repository.
- Potential impact: user changes cannot be distinguished from generated or Cursor changes; rollback, review, history analysis, and safe refactoring are unreliable; `.env` tracking history cannot be checked.
- Proposed mitigation: confirm the intended repository root or establish version control before any application-changing phase; capture a clean baseline and preserve existing work.
- Address in: before Phase 2 completion and mandatory before Phase 3 implementation

## R-02 — Existing architecture documentation is stale and contradictory

- Severity: High
- Likelihood: High
- Evidence: `docs/rebuild-audit.md` says only `User` and default migrations exist, while source contains six business models, seven enums, six business migrations, and runtime migration status shows all business migrations ran. `docs/rebuild-plan.md` assumes Livewire and Alpine despite neither being installed.
- Potential impact: future tasks may overwrite real work, choose the wrong rendering model, add duplicate schema, or install conflicting packages.
- Proposed mitigation: treat this Phase 1 evidence as the current baseline; explicitly reconcile/supersede stale documents in architecture decisions without deleting historical records prematurely.
- Address in: Phase 2

## R-03 — Vue type checking is non-executable

- Severity: High
- Likelihood: High
- Evidence: `npm exec --no -- vue-tsc --noEmit` fails with `ERR_PACKAGE_PATH_NOT_EXPORTED` for TypeScript's `./lib/tsc`; locked versions are TypeScript 7.0.2 and vue-tsc 3.3.7.
- Potential impact: frontend type regressions can ship despite `strict` configuration; future Vue/Inertia refactors cannot claim type safety.
- Proposed mitigation: investigate the supported TypeScript/vue-tsc version matrix and make a targeted, approved compatibility change; add a stable `typecheck` script and CI gate.
- Address in: Phase 2 decision; repair in Phase 5 or an approved baseline-remediation phase

## R-04 — Locked Guzzle version has three medium security advisories

- Severity: Medium
- Likelihood: Medium
- Evidence: `composer audit` reports three advisories against Guzzle 7.14.2, all affecting versions below 7.15.1.
- Potential impact: redirect Referer information disclosure, incorrect host-only cookie scope, and denial-of-service exposure from unbounded response cookies if affected HTTP-client behaviors are used.
- Proposed mitigation: identify the dependency path and runtime use, review compatibility, and perform a constrained Guzzle update with tests; do not run a broad Composer update.
- Address in: approved security/dependency remediation before external integrations

## R-05 — No authentication or authorization implementation exists

- Severity: High
- Likelihood: High once private features begin
- Evidence: no auth routes/controllers/views, no policies/gates, no roles/permissions package, no organization or membership model, and no protected portal/admin routes. Only Laravel's default web guard configuration exists.
- Potential impact: private client or administrative features could be introduced without enforceable server-side access control.
- Proposed mitigation: decide identity, organization membership, capability, session, and API-token models before adding private routes; require policies and boundary tests.
- Address in: Phase 2 architecture; implementation in a separately approved feature phase

## R-06 — Organization scoping model is undefined

- Severity: High
- Likelihood: High
- Evidence: no organization, membership, tenant, role, capability, or ownership schema exists.
- Potential impact: cross-client data access, ambiguous authorization, difficult later migrations, and unsafe API design.
- Proposed mitigation: define organization ownership and membership invariants in ADRs before portal, billing, project, document, or message records are implemented.
- Address in: Phase 2

## R-07 — Existing database schema has already been deployed locally

- Severity: High
- Likelihood: Medium
- Evidence: all nine migrations, including six dated business migrations, report `Ran` against the active MySQL connection.
- Potential impact: replacing or renaming migrations/models as if the repository were blank can destroy data or create environment drift.
- Proposed mitigation: preserve migration history; use additive, backward-compatible migrations; confirm the database's ownership and backup policy before future schema changes.
- Address in: Phase 2 decisions and every database-changing phase

## R-08 — Business models reference missing factories

- Severity: Medium
- Likelihood: High
- Evidence: `Article`, `ArticleCategory`, `ContactMessage`, `ProjectInquiry`, `Service`, and `ServiceFeature` import named factory classes, but only `database/factories/UserFactory.php` exists.
- Potential impact: model factory calls and future tests may fail; fixtures for relationships and enum states cannot be created consistently.
- Proposed mitigation: first verify intended test/data-generation use; add only factories needed by real tests, or remove inaccurate imports in an authorized code phase.
- Address in: Phase 4 or the first real feature-test phase

## R-09 — Automated tests provide almost no business coverage

- Severity: High
- Likelihood: High
- Evidence: the complete suite is one `true` assertion and one root-route 200 assertion; no model, enum, relationship, migration, security, or frontend tests exist.
- Potential impact: architecture refactors can silently break casts, relationships, schema assumptions, access rules, and rendering.
- Proposed mitigation: add focused characterization tests before moving existing classes or changing rendering; establish quality gates proportionate to each boundary.
- Address in: Phase 2 testing strategy; implementation starting Phase 3/4

## R-10 — PHP formatting baseline is already failing

- Severity: Low
- Likelihood: High
- Evidence: Pint reports `class_attributes_separation` violations in five models.
- Potential impact: future formatting checks remain noisy and cannot distinguish new violations from baseline debt.
- Proposed mitigation: record the baseline, then apply a narrow formatter-only change in an authorized phase and review its diff separately.
- Address in: baseline-remediation phase or Phase 4

## R-11 — Frontend linting and formatting gates are absent

- Severity: Medium
- Likelihood: High
- Evidence: no ESLint/Prettier dependencies or configurations and no `lint` or `format` npm scripts.
- Potential impact: inconsistent Vue/TypeScript code, avoidable defects, and no enforceable frontend quality standard.
- Proposed mitigation: select tools compatible with Vue 3 and TypeScript 7 only after compatibility review; document and automate minimal rules without broad dependency upgrades.
- Address in: Phase 5

## R-12 — No continuous integration or deployment definition exists

- Severity: High
- Likelihood: High
- Evidence: `.github/workflows`, Docker/Compose files, Procfile, and common deployment manifests are absent.
- Potential impact: tests and audits are manual; production runtime, workers, scheduler, cache warming, migrations, and rollback behavior are undefined.
- Proposed mitigation: define deployment topology and required quality gates in Phase 2; implement CI and deployment automation in a separately approved infrastructure phase.
- Address in: Phase 2 architecture; implementation before release

## R-13 — Debug and HTTPS/session production policy is not established

- Severity: High
- Likelihood: Medium
- Evidence: active local runtime reports debug enabled; `.env.example` uses `APP_DEBUG=true` and `APP_URL=http://localhost`; it does not prescribe `SESSION_SECURE_COOKIE=true`. Session defaults are HTTP-only and SameSite `lax`, but secure-cookie behavior depends on environment.
- Potential impact: copied local defaults may expose stack traces, send cookies without HTTPS-only enforcement, or create proxy/scheme errors in production.
- Proposed mitigation: document production environment requirements, trusted proxy/TLS termination, secure cookies, debug-off enforcement, and environment validation without committing secrets.
- Address in: Phase 2 deployment/security architecture and pre-release hardening

## R-14 — Rendering strategy is unresolved

- Severity: High
- Likelihood: High
- Evidence: current implementation is Blade-hosted Vue with no Inertia, while the intended direction names Inertia, Vue hydration, and SSR.
- Potential impact: premature folder moves or page implementation could be discarded; route contracts, data loading, testing, and SSR constraints may be chosen inconsistently.
- Proposed mitigation: make an evidence-based ADR comparing preservation of the current model, Inertia adoption, standalone SPA, and public pre-rendering/SSR; define a staged compatibility path.
- Address in: Phase 2

## R-15 — Existing content/lead concepts have no application boundary

- Severity: Medium
- Likelihood: High
- Evidence: models and schema exist for services, articles, inquiries, and contact messages, but there are no actions, requests, policies, controllers, jobs, or tests.
- Potential impact: business logic may accumulate directly in future controllers or Vue pages, and ownership between proposed modules may become ambiguous.
- Proposed mitigation: map existing concepts to a minimal module catalog, define dependency direction, and introduce use-case boundaries only when real routes/workflows require them.
- Address in: Phase 2 architecture and Phase 4 conventions

## R-16 — `Service` naming can conflict with architectural service classes

- Severity: Medium
- Likelihood: Medium
- Evidence: `App\Models\Service` represents a sellable offering, while the target architecture also uses the term “service” for cohesive domain capabilities.
- Potential impact: ambiguous imports, class names such as `ServiceService`, and unclear module ownership.
- Proposed mitigation: decide ubiquitous language in the module catalog; consider terms such as Offering only if evidence and compatibility justify a future rename. Do not rename merely for style.
- Address in: Phase 2 naming ADR; implementation only if justified

## R-17 — npm installation state contains extraneous packages

- Severity: Low
- Likelihood: Medium
- Evidence: `npm ls --depth=0 --json` reports five extraneous WASM/runtime packages.
- Potential impact: local behavior may diverge from clean installations, and diagnostics may remain noisy.
- Proposed mitigation: reproduce with a clean, controlled install in disposable CI or a confirmed clean worktree; do not delete `node_modules` or run cleanup without authorization.
- Address in: Phase 5 tooling or CI setup

## R-18 — Font build emits an optional optimization warning

- Severity: Low
- Likelihood: High
- Evidence: Vite build succeeds but reports that optimized font fallbacks require optional `fontaine`.
- Potential impact: fallback font metrics may be less optimized, potentially affecting layout shift; adding a package prematurely would increase dependency surface.
- Proposed mitigation: measure actual font-loading and layout behavior during frontend performance work; either configure `optimizedFallbacks: false` or justify the optional package based on evidence.
- Address in: Phase 5

## R-19 — Private file delivery depends on signed-URL invariants that lack application tests

- Severity: Medium
- Likelihood: Medium once uploads exist
- Evidence: the local private disk has `'serve' => true`; Laravel registers read/upload routes and framework handlers require valid relative signatures. No application upload/download tests exist.
- Potential impact: future code could generate overly broad URLs, use the public disk for private files, or omit resource-level authorization before generating a valid signature.
- Proposed mitigation: require server-side resource authorization before signed URL issuance; define public/private disk rules and add tests for unauthorized access, expiry, and organization ownership.
- Address in: Phase 2 storage ADR; implementation with first file feature

## R-20 — Observability and sensitive-logging controls are undefined

- Severity: Medium
- Likelihood: Medium
- Evidence: only Pail and default Laravel logging are present; active logging is stack/single, local defaults use debug level, and no redaction/audit policy is documented.
- Potential impact: production incidents may be hard to diagnose, while future request or integration logging could expose personal data or credentials.
- Proposed mitigation: define structured logging, redaction, audit-event, retention, alerting, and correlation requirements before integrations and private workflows.
- Address in: Phase 2 observability ADR and pre-release infrastructure

## R-21 — Redis is configured as an option but not an active dependency

- Severity: Low
- Likelihood: Medium
- Evidence: Laravel's default Redis connections and Redis-capable cache/queue configurations exist, but runtime reports database-backed cache and queue and no Redis application code is present.
- Potential impact: architecture documents may incorrectly assume Redis availability, operational maturity, or production deployment.
- Proposed mitigation: keep Redis conceptual until a measured cache, lock, queue, rate-limit, or stream use case justifies it; define key naming, TTL, memory, security, and failure behavior before adoption.
- Address in: Phase 2 cache/queue ADR; implementation only when required

## R-22 — Seed data can be inappropriate outside development/testing

- Severity: Medium
- Likelihood: Low
- Evidence: `DatabaseSeeder` creates a fixed test user and `UserFactory` uses a shared test password value, hashed before storage.
- Potential impact: running seeders in production could create a known account identity or unintended data.
- Proposed mitigation: explicitly prohibit production seeding, make environment intent clear, and separate test/demo seeders if real staging data is later needed.
- Address in: Phase 4 conventions and deployment controls

## Current disposition

No risk was remediated in Phase 1. The audit only established evidence and recommended ownership.

Phase 2 documentation may proceed using this baseline. Application-changing phases should remain blocked by R-01 until Git visibility is restored or deliberately established, and database-changing work must also resolve the environment ownership concern in R-07.
