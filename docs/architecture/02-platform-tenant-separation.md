# Platform and Tenant Application Separation

Status: accepted architectural decision  
Decision date: 2026-07-20

## Decision

The system has two security and product planes:

1. The **agency control platform** runs only on configured platform hosts. It owns agency staff, client representatives, projects, billing, support, provisioning, deployment status, and audit records in the landlord database.
2. A **tenant application** runs on domains assigned to one client. It owns operational users, authentication, roles, permissions, workflows, files, notifications, reports, and business data in that tenant's database.

They may share source code and deployment infrastructure, but they are not one application experience or one authentication realm.

## Non-negotiable invariants

- The hostname is the authoritative tenant identifier. Tenant IDs supplied by browsers are never trusted for context selection.
- Platform sessions never authenticate tenant users. Tenant sessions never authenticate platform users.
- Tenant cookies are host-only. A session issued for one tenant hostname is not valid on another hostname.
- Platform users live in the landlord database. Operational users live in the resolved tenant database.
- A client owner may have two records with the same email address; no authorization is inherited between them.
- Tenant application layouts and communications use tenant branding. Agency attribution is opt-in.
- Super-admin tenant access uses short-lived, reason-bound, audited support sessions. There is no permanent universal tenant login.
- Unknown, unverified, suspended, or mismatched domains fail closed before authentication or tenant data access.
- Tenant context and dynamic connections are cleared after every request and long-running job.

## Request boundaries

Platform requests:

```text
platform host -> platform routes -> platform session guard -> landlord policies -> landlord data
```

Tenant requests:

```text
hostname normalization
-> landlord domain lookup
-> domain/tenant status checks
-> application-surface selection
-> tenant context initialization
-> tenant database switch
-> tenant session/authentication
-> tenant authorization and module checks
-> tenant controller
-> context cleanup
```

Public agency marketing routes remain outside both authenticated boundaries.

## Domain model

The landlord database owns:

- `tenants`: lifecycle, database assignment, provisioning state, and tenant-wide configuration.
- `tenant_domains`: normalized hostnames, surface, verification, primary-domain selection, SSL state, suspension, aliases, and redirects.
- Platform users and future client memberships.
- Future projects, billing, support, deployments, support sessions, and audit events.

Each tenant database owns its own users, password resets, sessions, roles, permissions, operational records, notifications, jobs, and application configuration. Tenant database names are selected only from validated landlord records and never request input.

## Route and frontend ownership

Routes are separated into public marketing, platform, and tenant groups. Platform and tenant controllers do not share namespaces. Tenant middleware must run before tenant authentication.

Frontend code is separated into `platform`, `tenant`, and deliberately shared primitives. A tenant shell loads branding, terminology, navigation, permissions, modules, and theme from server-controlled tenant context. Agency layouts and branding are not reused as tenant defaults.

## Package decision

Use `spatie/laravel-multitenancy` 4.x for lifecycle orchestration, connection switching, tenant-aware queues, and session validation. Version 4.1.4 explicitly supports Illuminate 13 and PHP 8.2+. A custom domain finder remains necessary because this product requires verification, suspension, aliases, multiple application surfaces, and primary-domain behavior beyond a single `domain` column.

The package does not replace application authorization, provisioning, domain verification, authentication controllers, or audit policy.

## Session and authentication policy

- Platform and tenant guards use separate providers and explicit middleware.
- Platform cookies use a platform-specific name and platform host scope.
- Tenant cookies use a tenant-specific name and host-only scope; no shared wildcard cookie domain.
- Password reset and verification URLs are generated inside the intended realm and hostname.
- Rate-limit keys include realm and tenant identity.
- Tenant users are provisioned explicitly; landlord ownership does not imply tenant access.

## Support access

Support access requires an authorized platform user, tenant, target/restricted identity, reason, expiry, and immutable audit event. The tenant UI displays an impersonation banner and an exit action. Passwords are never exposed, and sensitive capabilities can be denied during support sessions.

## Testing requirements

Tests must prove hostname resolution, verified/active status enforcement, database switching, context cleanup, host-only cookies, realm isolation, cross-tenant rejection, tenant-aware resets and verification, role loading from the correct database, explicit owner provisioning, and audited expiring support access.

Database-per-tenant integration tests require isolated landlord and tenant databases. They must never target the developer's normal MySQL database.

## Incremental delivery

1. Add landlord tenant/domain records and fail-closed domain resolution.
2. Add separate route/controller/frontend entry boundaries.
3. Add tenant schema and separate guards, sessions, reset, and verification flows.
4. Add provisioning and domain verification.
5. Add tenant roles, permissions, modules, and white-label configuration.
6. Add explicit support sessions and audit enforcement.
7. Add tenant-aware queues, cache, files, notifications, search, and operational monitoring.

No operational tenant route may ship before steps 1–3 and their isolation tests pass.
