# Database Schema

## Current schema (baseline)
- `users`, `password_reset_tokens`, `sessions`
- `cache`, `cache_locks`
- `jobs`, `job_batches`, `failed_jobs`

## Target schema (planned)
High-level entity map for the rebuild. Final names and columns will be refined in Phase 2.

### Core content
- `services` -> hasMany `service_features`, `service_benefits`, `service_use_cases`
- `portfolio_projects` -> hasMany `portfolio_project_images`, `case_study_sections`
- `articles` -> belongsTo `article_categories`
- `faqs`
- `testimonials`
- `pages` (static page metadata)
- `menus` -> hasMany `menu_items`

### Pricing and offerings
- `pricing_plans` -> hasMany `pricing_plan_features`
- `hosting_plans` -> hasMany `hosting_plan_features`
- `maintenance_plans` -> hasMany `maintenance_plan_features`
- `service_add_ons`

### Inquiries and contacts
- `project_inquiries` -> hasMany `inquiry_notes`, `inquiry_activities`, `inquiry_attachments`
- `project_inquiry_types`
- `contact_messages`

### Media system
- `media` -> hasMany `media_variants` (or `media_files`)
- `media_usages` (polymorphic references to owning content)

### Admin and authorization
- `roles`, `permissions`, `role_user`, `permission_role` (or `model_has_roles`)
- `activity_logs`
- `users` (enhanced with role/active metadata)

### Settings
- `site_settings` (key/value or scoped)

## Relationship sketch
- `users` 1..* `project_inquiries` (assigned_to)
- `services` 1..* `service_features`
- `portfolio_projects` 1..* `case_study_sections`
- `portfolio_projects` 1..* `portfolio_project_images`
- `articles` *..1 `article_categories`
- `menus` 1..* `menu_items`
- `media` *..* `services`, `portfolio_projects`, `articles`, `case_study_sections` (polymorphic)
