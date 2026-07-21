# Cursor Execution and Safety Protocol

This protocol governs every future Cursor task in this repository. It is mandatory, enforceable, and must be followed in every phase unless the user explicitly overrides a specific action.

## 1) Repository Inspection

Before modifying code during any future task:

1. Read the relevant architecture documents.
2. Inspect the affected files and their direct dependencies.
3. Inspect existing patterns before introducing new patterns.
4. Check `composer.json` and `package.json` before assuming versions or installed packages.
5. Check the Git working tree before making changes.
6. Identify uncommitted user work and preserve it.
7. Search for existing implementations before creating new ones.
8. Confirm how the application currently boots, routes requests, renders Vue, authenticates users, and runs tests.

Never assume the application is using Laravel 13, Inertia 3, Tailwind 4, Redis, Sanctum, Pest, Pinia, GSAP, Three.js, or any other package until repository evidence confirms it.

## 2) Git Safety

Never perform any of the following unless the user explicitly instructs it:

1. `git reset --hard`
2. `git clean`
3. Force pushing
4. Rebasing shared branches
5. Rewriting Git history
6. Deleting branches
7. Committing changes
8. Stashing or discarding unknown user changes
9. Reverting unrelated files
10. Replacing the repository with generated scaffolding

Do not overwrite changes that were not created during the current task.

At the beginning and end of each phase, report:

1. Current branch
2. Working tree status
3. Files modified during the phase
4. Files that were already modified before the phase
5. Whether any generated files changed

## 3) Dependency Safety

Do not install, remove, or upgrade dependencies without first determining:

1. Whether the dependency is already installed
2. Whether Laravel or Vue provides a native solution
3. Whether the dependency is actively maintained
4. Whether it is compatible with the installed runtime
5. Whether it introduces unnecessary bundle weight
6. Whether it has security or licensing concerns
7. Whether it is needed now rather than speculatively
8. Whether an existing dependency already provides the capability

Never run broad or destructive upgrade commands such as:

1. `composer update` without package constraints
2. `npm update` across the entire dependency graph
3. `npm audit fix --force`
4. Blind major-version upgrades
5. Framework installers that overwrite existing application files

When a new dependency is justified, document:

1. The exact package
2. The exact reason
3. Native alternatives considered
4. Runtime and framework compatibility
5. Expected production impact
6. How it will be tested
7. How it can be removed later

## 4) Database Safety

Never run destructive database commands against an unknown, shared, staging, or production database.

Forbidden without explicit authorization:

1. `migrate:fresh`
2. `migrate:refresh`
3. `db:wipe`
4. Dropping databases
5. Truncating production or shared tables
6. Destructive schema changes without a migration strategy
7. Changing production data manually
8. Running seeders against production
9. Removing columns before deployed code stops using them

Before running migrations:

1. Confirm the environment.
2. Read the database configuration without exposing secrets.
3. Inspect existing migrations.
4. Determine whether the change is backward compatible.
5. Explain rollback behavior.
6. Add indexes and foreign keys deliberately.
7. Define deletion behavior deliberately.
8. Avoid unbounded data migrations inside schema migrations.

Use transactions for multi-record business workflows where atomicity is required.

## 5) Secret and Privacy Safety

Never:

1. Print secrets
2. Commit `.env`
3. Commit tokens, credentials, API keys, private certificates, or webhook secrets
4. Log passwords or authentication tokens
5. Put sensitive client data in URLs
6. Expose private storage paths
7. Add production credentials to test fixtures
8. Copy personal data into architecture documents
9. Send production information to third-party services without authorization

Use environment variables and validated configuration.

When reporting configuration, report variable names, not secret values.

## 6) Security Rules

Never weaken security to make implementation easier.

Do not:

1. Disable CSRF protection globally
2. Remove authentication middleware
3. Bypass policies
4. Use client-provided roles as authorization
5. Trust organization IDs from request input without membership verification
6. Use mass assignment without controlled fillable or guarded behavior
7. Use raw SQL with interpolated input
8. Render untrusted content using `v-html`
9. Use `eval`
10. Deserialize untrusted objects
11. Expose private files through public disks
12. Disable TLS verification
13. Suppress security failures
14. Store passwords or tokens in plaintext
15. Create hidden administrator bypasses
16. Authorize access only by hiding UI elements

Authorization must be enforced server-side.

Every authenticated organization-scoped resource must verify:

1. The current user is authenticated
2. The user is active
3. The organization is active
4. The user belongs to the organization
5. The user possesses the required capability
6. The resource belongs to the organization

## 7) Laravel Architecture Rules

Use Laravel conventions before custom abstractions.

Expected request flow:

`Route -> Middleware -> Controller -> Form Request -> Typed Data Object -> Action or Use Case -> Domain Service when justified -> Model or Integration -> Event or Job -> Resource or Inertia Response`

Apply these rules:

1. Controllers remain thin.
2. Form Requests handle HTTP authorization and validation.
3. Form Requests are not passed deep into the application.
4. Validated data is converted into typed immutable data objects.
5. Actions represent specific application use cases.
6. Services represent cohesive domain capabilities.
7. Query objects are used only for complex reusable reads.
8. Policies protect model and resource actions.
9. Middleware protects broad route or account conditions.
10. Events describe meaningful facts that already occurred.
11. Jobs handle work that should not delay a request.
12. Transactions protect atomic multi-write workflows.
13. PHP enums replace uncontrolled status strings.
14. Eloquent casts should convert supported attributes to enums and value types.
15. Avoid repositories that merely wrap Eloquent.
16. Avoid generic classes such as `HelperService`, `CommonService`, or `UtilityService`.
17. Avoid abstract base classes unless multiple real implementations justify them.
18. Avoid traits used only to hide unrelated behavior.
19. Avoid service containers filled with speculative interfaces.
20. Avoid placing business logic in controllers, route closures, Vue pages, or Blade templates.

Use newer Laravel features only when:

1. The installed Laravel version supports them.
2. They improve clarity.
3. They match existing repository conventions.
4. They do not create framework-version incompatibility.

## 8) Vue and Frontend Architecture Rules

Use Vue 3 Composition API and TypeScript when the installed application supports them.

Apply these rules:

1. Pages coordinate page-level concerns.
2. Layouts define experience shells.
3. Feature folders contain feature-specific components, composables, schemas, types, and utilities.
4. Reusable visual primitives belong in shared component directories.
5. Composables contain reusable stateful logic.
6. Server-controlled data should remain in Inertia page props unless persistent client state is justified.
7. Do not put every server record into Pinia.
8. Use typed props and typed emitted events.
9. Avoid large page components.
10. Avoid duplicated validation rules where Laravel can remain authoritative.
11. Do not load 3D, animation, charting, or editor packages in the initial bundle unless required.
12. Heavy experiences must support lazy loading.
13. All animation must support reduced-motion behavior.
14. WebGL content must have a usable fallback.
15. Do not sacrifice semantic HTML or keyboard access for animation.
16. Do not use untrusted runtime templates or untrusted `v-html`.
17. Do not copy a generic component library design and call it a finished brand system.

## 9) Scope Control

For every phase:

1. Modify only files required for that phase.
2. Do not build future features early.
3. Do not create empty directories for appearance.
4. Do not create placeholder services, repositories, interfaces, events, or jobs.
5. Do not add speculative database tables.
6. Do not introduce fake production data.
7. Do not perform broad unrelated cleanup.
8. Do not rename files merely for stylistic preference.
9. Preserve existing working behavior.
10. Record deferred work rather than silently expanding scope.

## 10) Testing and Verification

Never claim a phase is complete unless the relevant verification was performed.

Use the repository’s actual commands. Determine them from:

1. `composer.json`
2. `package.json`
3. CI configuration
4. Existing documentation

Depending on what is installed, verification may include:

1. PHP syntax checks
2. Laravel tests
3. Pest or PHPUnit
4. Static analysis
5. Laravel Pint
6. ESLint
7. Prettier
8. `vue-tsc`
9. Vitest
10. Vite production build
11. Playwright
12. Route inspection
13. Migration status
14. Configuration validation

Never conceal failing tests.

If a test cannot be run, report:

1. Which test was not run
2. Why it could not run
3. What is required to run it
4. What remains unverified

## 11) Completion Report

At the end of every future phase, Cursor must provide:

1. Summary of work completed
2. Architectural decisions made
3. Exact files created
4. Exact files modified
5. Exact files moved
6. Exact files deleted
7. Dependencies changed
8. Database changes
9. Security implications
10. Tests and checks executed
11. Test results
12. Known limitations
13. Deferred work
14. Risks
15. Whether the phase acceptance criteria were met
16. Whether it is safe to proceed to the next phase

## 12) Stop Conditions

Stop and report instead of guessing when:

1. Repository state contradicts the architecture specification
2. Required versions are incompatible
3. Existing user work would be overwritten
4. A migration could destroy data
5. The application cannot currently build or boot
6. A dependency installation would require an unapproved major upgrade
7. Security requirements conflict with the requested implementation
8. The correct organization or authorization model cannot be determined
9. A required external credential is unavailable
10. Tests reveal unrelated baseline failures that prevent reliable verification

## Phase 0: Required Work

For this phase only:

1. Create `docs/architecture` if it does not exist.
2. Create `docs/architecture/CURSOR_EXECUTION_PROTOCOL.md`.
3. Preserve all existing application behavior.
4. Do not change dependencies.
5. Do not modify application code.
6. Do not create additional architecture documents yet.
7. Report the created file and Git status.

Stop after completing this phase. Do not begin the repository audit.

## Phase 0: Acceptance Criteria

This phase is complete only when:

1. The protocol file exists.
2. It contains every rule above.
3. No application behavior changed.
4. No dependency changed.
5. No database operation was performed.
6. Git status and modified files are accurately reported.
