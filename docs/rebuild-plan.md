# Rebuild Plan

## Phase 1: Audit and safety
**Objective:** establish baseline, document scope, identify gaps.  
**Inspect:** `composer.json`, `package.json`, `routes/*`, `resources/*`, `app/*`, `config/*`, `database/*`, `tests/*`, `bootstrap/app.php`.  
**Create:** `docs/rebuild-audit.md`, `docs/rebuild-plan.md`, `docs/database-schema.md`, `docs/code-removal-plan.md`.  
**Modify:** none (documentation only).  
**Tests:** `php artisan test`, `npm run build`.  
**Risks:** baseline build failures due to missing env or Node deps.

## Phase 2: Backend foundation
**Objective:** define schema, models, enums, services, actions, policies, jobs.  
**Create/modify:** 
- Migrations for domain tables, indexes, and pivots.
- Models, enums, factories, seeders.
- Form Requests, services, actions.
- Policies, gates, middleware.
- Jobs, events, listeners, notifications.
**Schema changes:** new domain tables (services, portfolio, pricing, inquiries, media, articles, settings, roles).  
**Dependencies:** `laravel/pint`, `phpstan/larastan`, `pestphp/pest`, `spatie/laravel-permission` (if approved), media processing libs (e.g. `intervention/image`).  
**Tests:** model factories, service tests, policy tests, event/job tests.  
**Risks:** schema scope creep, migration churn.

## Phase 3: Admin foundation
**Objective:** admin auth, roles, dashboard, CRUD, media library.  
**Create/modify:** admin layout, Livewire CRUD components, admin routes, controllers.  
**Schema changes:** admin activity logs, roles/permissions, inquiry notes.  
**Dependencies:** Livewire, Alpine (already required), queue driver config.  
**Tests:** admin auth, CRUD permissions, media upload.  
**Risks:** access control gaps, missing audit logs.

## Phase 4: Design system and motion
**Objective:** tokens, components, GSAP foundation, reduced-motion.  
**Create/modify:** Tailwind config, CSS tokens, Blade UI components, motion JS modules.  
**Dependencies:** `gsap`.  
**Tests:** visual regression checklist, reduced motion manual tests.  
**Risks:** performance regressions, motion duplication.

## Phase 5: Global public shell
**Objective:** navigation, footer, global CTA, page transitions.  
**Create/modify:** layout components, navigation Livewire/Alpine, global styles.  
**Tests:** keyboard navigation, mobile nav focus trapping.  
**Risks:** accessibility regressions.

## Phase 6: Homepage
**Objective:** build flagship marketing journey sections.  
**Create/modify:** new controller/view for home, Livewire modules, motion sequences.  
**Tests:** content rendering, reduced-motion fallbacks.  
**Risks:** heavy motion affecting CWV.

## Phase 7: Public pages
**Objective:** services, portfolio, case studies, process, pricing, about, resources, contact.  
**Create/modify:** controllers, views, Livewire explorers, data sources.  
**Tests:** route tests, SEO metadata tests.  
**Risks:** content gaps, large asset payloads.

## Phase 8: Integration
**Objective:** wire pages to data, admin, media, SEO, mail, queues.  
**Create/modify:** service bindings, caches, notifications, queue jobs.  
**Tests:** mail/notification dispatch, queue processing.  
**Risks:** background job reliability.

## Phase 9: Cleanup
**Objective:** remove dead or placeholder code in batches.  
**Create/modify:** remove legacy views/components, prune CSS/JS.  
**Tests:** full suite, build, route scan.  
**Risks:** accidental removal of needed assets.

## Phase 10: Quality and release readiness
**Objective:** accessibility, performance, SEO, full test run.  
**Tests:** `php artisan test`, `vendor/bin/pint --test`, `vendor/bin/phpstan analyse`, `npm run build`.  
**Risks:** performance and accessibility gaps.

## Completion requirements
- All public pages rebuilt and data-driven.
- Admin CRUD working with authorization.
- Motion system integrated with reduced-motion fallbacks.
- Dockerized dev stack working (app, nginx, mysql, redis, queue, scheduler, mailpit).
- SEO, performance, and accessibility targets met.
