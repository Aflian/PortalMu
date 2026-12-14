# PortalMu Repository Guide

## Project and documentation

PortalMu is a Laravel server-rendered web application for PCM Muhammadiyah Bangkinang Kota. It combines public news, Ortom/Ranting/AUM management, moderated publishing, statistics, assets, events, and documents.

Before implementing a feature or schema change, read the relevant design documents:
- `PRD.md`: feature scope and acceptance criteria; use feature IDs such as `FR-04` and `FR-05`.
- `DATABASE.md`: table design, privacy boundaries, indexes, cache keys, and scheduled jobs.
- `FLOWWORK.md`: role workflows, moderation state, validation, cache invalidation, and scheduled operations.
- `DESIGN.md`: Tailwind design tokens, typography, responsive breakpoints, and role-aware UI patterns.

The application currently uses PHP 8.3+, Laravel 13, Blade views, Eloquent, Tailwind CSS 4 via the CDN/browser package, Pest, Pint, and Larastan/PHPStan. SQLite is used for development and tests; MySQL utf8mb4 is the production target.

## Commands

Initial setup:

```bash
composer run setup
```

Run the application locally:

```bash
composer run dev
```

`composer run dev` starts `php artisan serve`; it does not start a Vite server. Tailwind is loaded through the CDN in server-rendered Blade views.

Quality and test commands:

```bash
composer run lint
composer run lint:check
composer run types:check
composer run test
php artisan test
php artisan test --filter=NamaTest
php artisan test tests/Feature/NamaFileTest.php
php artisan test tests/Feature/NamaFileTest.php --filter=NamaTest
```

Database commands:

```bash
php artisan migrate
php artisan migrate:fresh --seed
php artisan db:seed
php artisan schedule:work
```

CI runs `composer ci:check`, which executes `composer run test`: clear config, Pint check, PHPStan, then the Pest suite. GitHub Actions currently uses PHP 8.5.

Pest Feature tests extend `RefreshDatabase` and use in-memory SQLite from `phpunit.xml`. Inspect `tests/Pest.php` and `phpunit.xml` before changing test database or environment behavior.

## Architecture

The implementation is primarily controller-based:
- `routes/web.php` owns public and `/manage` route registration.
- `app/Http/Controllers/` contains request handling and response/view selection.
- `resources/views/` contains server-rendered Blade UI.
- `app/Models/` contains Eloquent relationships, scopes, cache invalidation, and domain invariants.
- `app/Http/Middleware/` enforces account activity, permission checks, and Ortom isolation.
- `app/Jobs/` implements scheduled counters, cache warming, cleanup, publishing, and pruning.
- `routes/console.php` is the schedule registry.

The active middleware aliases are:
- `active`: account must be active.
- `permission:<permission-name>`: account must hold the named permission.
- `ortom.isolation`: route/input Ortom targets must match the current user's Ortom, except for `super-admin` and `editor-mpi`.

The main domain models are `User`, `Role`, `Permission`, `Ortom`, `Post`, `Category`, `Tag`, `MediaFile`, and `Document`. RBAC and publication-related behavior are concentrated in these models and their controllers.

## RBAC and Ortom isolation

Role permission checks use `User::hasPermission()`, `hasAnyPermission()`, and `hasAllPermissions()`. Permission names are repository-specific strings such as `berita.buat`, `berita.moderasi`, `berita.hapus`, and `pengguna.kelola`; do not add ad hoc role-name checks when an existing permission expresses the access rule.

`Post` has an `ortom` global scope. For non-`super-admin`/`editor-mpi` users it limits Post queries to `auth()->user()->ortom_id`. Use `withoutGlobalScope('ortom')` only for explicit cross-scope actions, and always perform a user/role/Ortom authorization check at the action boundary.

Super Admin and Editor MPI can operate across Ortoms. Admin Ortom and Kontributor are Ortom-scoped. Cross-Ortom management routes must return `403` and should be covered by Feature tests.

Never expose these private fields through public endpoints or aggregate views:
- `cadre_members`
- `certificate_number`
- `estimated_value`

Public Post queries must require `status = published`, a non-null `published_at`, and a publication time not later than now.

## Posts and moderation

The post workflow is `draft -> pending -> revision -> published/rejected`. Moderation changes belong in `PostManagementController::review()` and must be accompanied by a workflow log or notification behavior consistent with `Post` model events.

Post writes must preserve the author's Ortom automatically and prevent users from moving a post across Ortoms without the relevant permission. Slugs must remain unique and URL-safe.

Posts use soft deletes. They can be restored for 14 days and require permanent deletion to have been trashed for at least 14 days. `Post` model events flush public caches and create workflow records for relevant status transitions.

## Cache and background jobs

Use the repository's existing cache keys rather than inventing new equivalents:
- `portal:home`
- `portal:post:{slug}`
- `portal:channel:{ortomId}:p1`
- `portal:ortoms:nav`
- `rbac:role:{roleId}:perms`

Role permission cache is invalidated by `Role::setPermissions()`/`clearPermissionCache()`. `Ortom` invalidates navigation cache on save/delete/restore. `Post` invalidates home, article, and channel cache through model events.

Views and document downloads use buffered counters with scheduled jobs. `PostViewController` also uses hashed IP guards to avoid counting repeated views within 15 minutes. Add or change schedules in `routes/console.php` and implement the batch behavior in `app/Jobs/`.

## Media and storage

Upload paths must pass `MediaFile::normalizePath()` before storage or deletion. This method rejects absolute and traversal paths.

The media model and jobs distinguish committed files from orphan uploads. Stale uncommitted files are removed by `GarbageCollectOrphanMedia`; thumbnails and media associated with permanent post deletion must be removed from storage as part of the delete flow.

## Testing conventions

Tests are named and grouped in Pest files under `tests/Feature/` and `tests/Unit/`. Feature tests seed `DatabaseSeeder` before each test and use `actingAs()` plus route names for authorization checks.

When changing RBAC or data isolation, test:
- access denied with `403` on direct routes;
- Ortom-scoped users cannot query or mutate another Ortom;
- Super Admin/Editor MPI retain the intended cross-Ortom scope;
- public endpoints do not contain the private field names listed above.

Run the smallest relevant test first:

```bash
php artisan test tests/Feature/PostManagementTest.php
php artisan test --filter="isolates post queries"
```

Before claiming a significant feature is complete, run `composer run test` or at minimum the relevant Pest file plus `composer run lint:check` and `composer run types:check`.

## Browser verification with Playwright MCP

When Playwright MCP is available, use it for end-to-end verification of real browser flows after server-side tests pass. Start the app with `composer run dev` before browser testing.

Prioritize these flows:
- login with email/NBM and inactive-account rejection;
- Kontributor, Admin Ortom, Editor MPI, and Super Admin role behavior;
- article creation, submission, moderation, revision, and publication;
- cross-Ortom access attempts returning `403`;
- public article visibility and unpublished-post rejection;
- mobile layouts at `<640px`, tablet layouts at `640–1023px`, and desktop layouts at `>=1024px`.

For feature changes, first record or run the focused Pest test, then use Playwright MCP for the relevant browser path. Do not treat screenshot or browser-only checks as a substitute for Pest authorization and isolation coverage.

## UI conventions

Use the tokens and breakpoints in `DESIGN.md`. The primary palette includes `#006837`, `#064E3B`, `#D4AF37`, `#0B5FA5`, `#F8FAFC`, and `#FFFFFF`; Latin text uses Plus Jakarta Sans and Arabic text uses Amiri with `direction: rtl`.

Views are Blade templates. The management UI should expose the user's role and Ortom scope clearly. `ortoms.badge_color` is the source for Ortom badge colors.

## Repository maintenance

For significant behavior changes, update `log/CHANGELOG.md`, `log/AGENT_MEMORY.md`, and `task/TASK_TRACKER.md` when project status or decisions change. Do not mark tracker backlog items complete unless implementation and verification have actually occurred.

Commit messages follow Conventional Commits in Indonesian and the repository's `SKILL.md` workflow. Keep one logical change per commit and verify the diff before staging.
