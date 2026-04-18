# Architecture

## Multi-Tenancy

ClientFlow uses **spatie/laravel-multitenancy** with a single-database approach. Every tenant-scoped table has a `tenant_id` foreign key pointing to the `tenants` table.

### How isolation works

The `BelongsToTenant` trait (`app/Traits/BelongsToTenant.php`) is applied to every tenant-scoped model. It does two things:

1. **Global scope** — automatically appends `WHERE tenant_id = ?` to every query when a user is authenticated, so queries never return another tenant's data.
2. **Auto-fill on create** — sets `tenant_id` from `auth()->user()->tenant_id` before inserting, so controllers never need to pass it explicitly.

```php
// Every tenant-scoped model uses this trait
use BelongsToTenant, HasFactory;
```

This means tenant isolation is enforced at the model layer. Controllers just call `Model::create()` or `Model::query()` as if there is only one tenant in the database.

### Two migration directories

| Path | Purpose |
|---|---|
| `database/migrations/` | Tenant tables — `customers`, `products`, `purchases`, `purchase_items`, `follow_ups` |
| `database/migrations/landlord/` | Shared tables — `tenants`, `plans`, `subscriptions` |

Laravel's default `migrate` command only picks up `database/migrations/`. The landlord path is registered in `AppServiceProvider::boot()`:

```php
$this->loadMigrationsFrom(database_path('migrations/landlord'));
```

This registration is what makes `php artisan migrate:fresh` (used by `LazilyRefreshDatabase` in tests) discover the `tenants` table. Without it, tests fail with `no such table: tenants`.

### Onboarding flow

New users go through `/onboarding` before accessing the app. The `onboarding` middleware redirects any authenticated user without a completed tenant profile. `OnboardingController::store()` creates or updates the tenant record and associates it with the user.

---

## Data Model

```
tenants
  └── users (tenant_id)
  └── customers (tenant_id)
        └── purchases (customer_id, tenant_id)
              └── purchase_items (purchase_id)
                    └── products (product_id)
        └── follow_ups (customer_id, tenant_id)
  └── products (tenant_id)
  └── follow_ups (tenant_id)
  └── subscriptions (tenant_id)
        └── plans (plan_id)
```

### Key relationships

- A **tenant** has many users, customers, products, purchases, follow-ups, and subscriptions.
- A **customer** belongs to a tenant and has many purchases and follow-ups.
- A **purchase** has many purchase items; each item references a product and stores a snapshot of `unit_price` and `subtotal` at the time of sale (product price changes don't retroactively affect purchases).
- A **follow-up** belongs to a customer (and optionally a user for assignment); status flows `pending → completed | skipped`.
- **Plans** and **subscriptions** are landlord-level records (no `tenant_id` on plans; subscriptions belong to a tenant and a plan).

### Cascade deletes

All foreign keys use `cascadeOnDelete()`:
- Deleting a tenant removes all its customers, products, purchases, and follow-ups.
- Deleting a customer removes all their purchases and follow-ups.
- Deleting a purchase removes all its line items.
- Deleting a user sets `follow_ups.user_id` to null (`nullOnDelete`) rather than deleting the follow-up.

---

## Authentication & Authorization

Laravel Jetstream handles registration, login, two-factor auth, profile management, and session management. Sanctum provides API token support (not actively used in the web app).

Authorization is currently implicit via the `BelongsToTenant` global scope — if a model isn't in the authenticated user's tenant, the query returns nothing and route model binding resolves a 404. There are no explicit Policy classes yet.

### Super-admin

A separate Filament panel at `/super-admin` is restricted to users where `is_super_admin = true`. It manages tenants, plans, and subscriptions outside of tenant scope.

---

## Frontend Patterns

### Tailwind CSS

The project uses Tailwind v3 with a v4-style plugin via `@tailwindcss/vite`. Custom semantic tokens are defined in `resources/css/app.css`:

| Token | Meaning |
|---|---|
| `bg-canvas` | Page background |
| `bg-surface` | Card / panel background |
| `bg-subtle` | Muted fill (icon backgrounds, empty states) |
| `bg-input-bg` | Form input background |
| `border-line` | Default border colour |
| `text-ink` | Primary text |
| `text-ink-fg` | Text on dark/ink backgrounds |
| `text-dim` | Secondary / muted text |

### Alpine.js

Alpine is used for client-side interactivity that doesn't need a server round-trip:

- **Purchase create/edit forms** — dynamic line-item rows (`x-for`), auto-fill unit price on product select, live subtotal and total calculation.
- **Delete confirmation modals** — `x-data="{ confirmDelete: false }"` pattern used consistently across show/edit pages.
- **Image preview** — live preview before upload on product forms.
- **Navigation mobile menu** — open/close toggle.

#### Critical: `@stack('scripts')`

Alpine component functions (e.g. `purchaseForm()`) are defined in `@push('scripts')` blocks within individual views. The layout file (`resources/views/layouts/app.blade.php`) must include `@stack('scripts')` before `@livewireScripts` for these to render. Without it, Alpine initialisation silently fails.

### Livewire

Used only for the navigation menu component (`@livewire('navigation-menu')`) provided by Jetstream. The rest of the UI is standard Blade + Alpine.

---

## Testing Architecture

All feature tests use `LazilyRefreshDatabase`, which runs `migrate:fresh` lazily before the first database call per test class. This is why the landlord migrations must be registered in `AppServiceProvider` — the trait calls `migrate:fresh` without any path arguments, so it relies on all paths being registered globally.

Each test file follows the same structure:
- `actingAsUserWithTenant()` — creates a tenant + user, authenticates
- Tests cover: auth redirect, tenant isolation (own vs other tenant → 404), happy paths, validation failures

File uploads in tests use `UploadedFile::fake()->create('file.jpg', 100, 'image/jpeg')` rather than `->image()` because the GD PHP extension is not available in the test environment.

---

## What's Not Built Yet

| Feature | Notes |
|---|---|
| Settings page | Tenants can't update business details post-onboarding |
| Reports / Analytics | No revenue charts or top-customer queries yet |
| User management | Schema supports multi-user tenants; no invite UI yet |
| Plan enforcement | Plans and subscriptions exist but don't gate any features |
| CSV export | No download endpoints |
| Email notifications | No queued jobs for follow-up reminders |
