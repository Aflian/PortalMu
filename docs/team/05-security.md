# 05 — Security Review (Fondasi Phase)

Date: 2026-12-12. Scope: foundation-phase diff only (AuthController, UserManagementController, middleware EnsureOrtomIsolation / EnsureUserHasPermission / EnsureUserIsActive, routes/web.php, User/Role models, permissions migration + seeders, auth/manage Blade forms). No data-modifying commands executed.

## Summary

- **1 Critical** finding: permission-cache staleness in `Role::cachedPermissions()` can allow privilege escalation for up to 7 days after a role's permissions change.
- **1 High** finding: `AuthController::apply` self-registration exposes full Ortom master data and can create a valid `users` row before admin approval.
- **2 Medium** findings: weak seeded password, and session cookie not forced `secure` on `SESSION_SECURE_COOKIE` (Laravel default leaves it unset for local but production deployments must set it).
- **4 Low/Informational** notes.

## Findings

### S-01 · Critical · RBAC cache stale → privilege escalation

- **Location**: `app/Models/Role.php` lines 39-46 (cachedPermissions), `app/Models/User.php` line 49 (hasPermission uses cachedPermissions).
- **Repro / impact**: `Role::cachedPermissions()` stores permission lists in cache under `rbac:role:{id}:perms` with a 7-day TTL. If an admin grants a new permission to a role via `role_permissions` table (manually, migration, or future admin UI), existing users retain **old** permissions until either (a) the cache expires, or (b) someone calls `clearPermissionCache()` on that Role instance. `PermissionSeeder` does call it, but nothing else in the current diff does. A newly granted permission is **inert** for up to 7 days — meaning a security patch that revokes a role's permission (say, removing `pengguna.kelola` from `admin-ortom` due to a bug) also takes 7 days to propagate. Worse, because the check is `in_array($permission, $cachedPerms)`, a **revoked** permission keeps granting access to any user whose session was created before the revoke.
- **Fix**: In `app/Models/User.php` `hasPermission()`, do not use the 7-day cached array; either call `$this->role->permissions()->where('name', $permission)->exists()` directly (single row lookup, index on `role_permissions.permission_id`), or add a very short cache TTL (e.g., 60 seconds) to `cachedPermissions()`. The current `RoleSeeder`/`PermissionSeeder` clearing the cache is fine, but **all** permission writes must also call `clearPermissionCache()`. Add a `static` helper `Role::clearAllPermissionCaches()` and wire it to the seeder.
- **Severity**: Critical because a role permission revoke is a security-critical action that silently does not take effect.

### S-02 · High · Self-registration exposes Ortom master data

- **Location**: `resources/views/auth/login.blade.php` line 47 — the public registration form iterates `Ortom::query()->active()->orderBy('name')->get()` and renders every active Ortom's name and id into the HTML. This is served to unauthenticated visitors.
- **Impact**: An attacker can enumerate all active Ortom units (code, name, id) without any authentication. This is a data-disclosure finding: the organization's unit structure (names of local Muhammadiyah branches) becomes public.
- **Fix**: Either (a) restrict the public registration form to only allow Ortom selection by **code** (a short dropdown or free-text input validated server-side with `exists:ortoms,code`), so full names are not exposed; or (b) add a server-side rate-limit / CAPTCHA on the registration endpoint and accept the enumeration risk consciously.
- **Also**: `AuthController::apply` (line 118) calls `User::create([... 'is_active' => false, 'application_status' => 'pending'])`. This is fine (row is inert until approved), but the form exposes the Ortom list; the controller does not validate that the submitted `ortom_id` belongs to an **active** Ortom (the validation rule `exists:ortoms,id` does not filter by `is_active`). A stale Ortom id could be submitted.
- **Fix for apply()**: Change validation to `'ortom_id' => 'required|exists:ortoms,id'` → add a custom rule `Ortom::query()->where('is_active', true)` via `Rule::exists('ortoms')->where(fn($q)=>$q->where('is_active',true))`.

### S-03 · High · Seeded credentials use weak password

- **Location**: `database/seeders/DatabaseSeeder.php` lines 21, 26, 31.
- **Impact**: All three seeded users (super-admin, kontributor.pm, editor) are created with `password => 'password'`. `User::casts()` marks `password` as `hashed`, so Laravel's `Hash::check()` will compare against the bcrypt hash of the literal string `password`. In any non-production deploy where `DatabaseSeeder` is run, these accounts are **trivially guessable**.
- **Fix**: Use `Hash::make()` for a strong generated password, or better: generate a random 32-char hex token and store it in a one-time secret file or use `Password::defaults()` with a minimum length. For dev seeders, at minimum use a `env('SEED_ADMIN_PASSWORD')` fallback.
- **Severity**: High because these accounts have roles that bypass Ortom isolation (`super-admin`, `editor-mpi` pass `EnsureOrtomIsolation` unconditionally, lines 24-26 of the middleware).

### S-04 · Medium · Session cookie not `secure` by default

- **Location**: `config/session.php` line 172 — `'secure' => env('SESSION_SECURE_COOKIE')`. If `SESSION_SECURE_COOKIE` is not set in `.env`, the session cookie is sent over HTTP as well as HTTPS. The current `.env` file does not set it.
- **Impact**: On any non-localhost deployment behind HTTPS, the session cookie is transmissible over plain HTTP if a user is redirected to an HTTP URL (e.g., a link, a form action, or a misconfigured reverse proxy). An attacker on the network can steal the session.
- **Fix**: Add `SESSION_SECURE_COOKIE=true` to `.env.example` and document that it should be `true` in production. For local dev, `SESSION_SECURE_COOKIE=false` is acceptable.
- **Note**: The current `.env` (not committed) has `APP_ENV=local` so this is a config hardening gap, not an active vuln in the current dev environment.

### S-05 · Medium · `auth` route group missing `EnsureOrtomIsolation`

- **Location**: `routes/web.php` line 12 — `Route::middleware(['auth', 'active'])->group(...)` wraps `logout` and `me`. This is intentional (a user should be able to log out even if Ortom isolation fails). No issue here.
- **But**: `me` (line 14) returns the user's `ortom_id` and `role` in JSON to any authenticated active user, including `kontributor` role. This is not a vulnerability per se (the user is expected to know their own data), but the response does not include any data from **other** users. Confirmed: `AuthController::me` only reads `$user->role?->name` and `$user->ortom_id`. **No cross-user data leak.** This is fine.

### S-06 · Low · `EnsureOrtomIsolation` — `editor-mpi` bypass

- **Location**: `app/Http/Middleware/EnsureOrtomIsolation.php` line 24.
- **Impact**: `editor-mpi` is granted the same bypass as `super-admin`. This is a design choice (the editor sees all Ortom data for MPI moderation), not a vulnerability in the current diff, but it is worth documenting explicitly so a future developer does not inadvertently grant this bypass to other roles.
- **Recommendation**: Add a comment or a dedicated middleware `EnsureCanViewAllOrtoms` with explicit role checks, so the bypass is not coupled to the Ortom-isolation middleware.

### S-07 · Low · `auth.login` rate-limiter key uses `hash('sha256', identity)` but `RateLimiter::tooManyAttempts` is checked before `RateLimiter::hit`

- **Location**: `app/Http/Controllers/AuthController.php` lines 42-57.
- **Analysis**: The key is `login:{ip}:{sha256(identity)}`. On failure, `RateLimiter::hit($key, 300)` records the attempt with a 300-second decay. On the next request within 300 s, `tooManyAttempts($key, 5)` returns true after 5 failures. This is correct. **However**, the key is IP-based, so a shared NAT (e.g., a campus network) can be locked out by 5 users in the same IP space failing within 300 s. This is a usability concern, not a vulnerability.
- **Recommendation**: For high-traffic deployments, key the rate limiter by `ip + identity` (as done) but document the 5-attempt-per-IP-per-5-minutes limit.

### S-08 · Informational · No CSRF on API endpoints (if used from JS)

- **Location**: `routes/web.php` — `POST /users`, `PATCH /users/{user}`, `POST /users/{user}/application` are all under the `manage` prefix with `auth` + `active` + `ortom.isolation` middleware but **no explicit CSRF verification**.
- **Analysis**: These routes are in `routes/web.php`, which in Laravel automatically applies the `VerifyCsrfToken` middleware to all POST/PUT/PATCH/DELETE requests. So CSRF tokens **are** required. The Blade forms (`manage/users/index.blade.php` lines 24, 25) do include `@csrf`. This is correct.
- **Gap**: If these endpoints are ever called from JavaScript (Livewire) without a CSRF token, the `VerifyCsrfToken` middleware will reject them with 419. Livewire handles CSRF automatically via the `@csrf` in the layout. No action needed.

### S-09 · Informational · `User::Fillable` includes `application_status` and `application_note`

- **Location**: `app/Models/User.php` line 33.
- **Impact**: `application_status` and `application_note` are in the `#[Fillable]` attribute. This means a mass-assignment of these fields via `User::create()` or `User::update()` is permitted. In the current diff, `UserManagementController::update` (line 72) calls `$user->update($data)` where `$data` only contains `name`, `email`, `nbm`, `is_active` (from the validation rules on lines 65-70). `application_status` is **not** in the update validation, so it cannot be mass-assigned via this endpoint. However, `AuthController::apply` (line 118) explicitly passes `'application_status' => 'pending'`, which is fine.
- **Risk**: If a future endpoint validates `application_status` from user input and passes it to `User::update()`, a user could escalate their own status to `approved` and set `is_active` to `true` without admin review.
- **Fix**: Remove `application_status` and `application_note` from the `#[Fillable]` attribute in `User.php`. These fields should only be set by the admin application-processing endpoint via `DB::transaction` + explicit update (as done in `UserManagementController::processApplication` line 91-98, which uses `update()` with a specific array — this is safe because the keys are hardcoded).

### S-10 · Informational · `OrtomSeeder` not in diff

The `OrtomSeeder` is referenced in `DatabaseSeeder` but not in the diff. The `ortoms` table migration (line 15) uses `enum('type', ['pcm', 'ortom', 'ranting', 'aum'])` and `softDeletes()`. No security issue.

## Recommendations (Priority Order)

1. **Fix S-01** (Critical): Replace 7-day permission cache with a 60-second TTL or direct DB lookup in `hasPermission()`.
2. **Fix S-02** (High): Restrict public Ortom enumeration in the registration form.
3. **Fix S-03** (High): Remove weak seeded passwords.
4. **Fix S-04** (Medium): Set `SESSION_SECURE_COOKIE=true` in `.env.example`.
5. **Fix S-09** (Medium): Remove `application_status`/`application_note` from `User` `#[Fillable]`.
6. **S-06, S-07**: Document, no code change needed.
