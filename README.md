# ClientFlow

A multi-tenant CRM for small businesses — manage customers, products, purchases, and follow-ups from a single workspace. Each business gets its own isolated tenant with full data separation.

## Tech Stack

| Layer | Package | Version |
|---|---|---|
| Framework | Laravel | 13 |
| PHP | | 8.3+ |
| Multi-tenancy | spatie/laravel-multitenancy | 4.x |
| Auth & profile | Laravel Jetstream (Livewire stack) | 5.x |
| Super-admin panel | Filament | 4.x |
| CSS | Tailwind CSS | 3.x |
| Interactivity | Alpine.js | (via Jetstream) |
| Build tool | Vite | 8.x |
| Testing | PHPUnit | 12.x |
| Code style | Laravel Pint | 1.x |

## Requirements

- PHP 8.3+
- Composer
- Node.js 18+
- SQLite (default) or MySQL 8+ / PostgreSQL 15+

## Local Setup

```bash
# 1. Install dependencies
composer install
npm install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Database — SQLite works out of the box
touch database/database.sqlite
php artisan migrate

# 4. Build frontend assets
npm run build
```

Or run all of the above in one step:

```bash
composer setup
```

## Running Locally

```bash
composer dev
```

Starts four processes concurrently:

| Process | Command |
|---|---|
| Laravel dev server | `php artisan serve` |
| Vite (HMR) | `npm run dev` |
| Queue worker | `php artisan queue:listen` |
| Log viewer | `php artisan pail` |

The app will be available at `http://localhost:8000`.

## Testing

```bash
# All tests
composer test

# Single file
php artisan test --compact tests/Feature/CustomerTest.php

# Filter by name
php artisan test --compact --filter=test_store_creates_customer
```

After editing any PHP file, format with Pint before committing:

```bash
vendor/bin/pint --dirty
```

## Key Commands

```bash
php artisan route:list --except-vendor   # All app routes
php artisan migrate:fresh                # Reset database (dev only)
php artisan config:show app.name         # Read config values
php artisan tinker                       # REPL in app context
```

## Project Structure

```
app/
  Http/
    Controllers/        # One controller per resource
    Requests/           # Form Request classes (validation)
  Models/               # Eloquent models
  Traits/
    BelongsToTenant.php # Global scope + auto-sets tenant_id on create
  Providers/
    AppServiceProvider  # Registers landlord migrations for test runner

database/
  migrations/           # Tenant tables (customers, products, purchases, follow_ups)
  migrations/landlord/  # Shared tables (tenants, plans, subscriptions)
  factories/            # Model factories used in tests

resources/views/
  customers/            # index, create, edit, show
  products/             # index, create, edit, show
  purchases/            # index, create, edit, show
  follow-ups/           # index, create, edit + _type-badge, _status-badge partials
  dashboard.blade.php
  layouts/app.blade.php

tests/Feature/          # PHPUnit feature tests — one file per resource
docs/                   # Architecture and feature documentation
```

## Super-Admin Panel

Available at `/super-admin` — managed by Filament. Used to create tenants, manage plans, and assign subscriptions. Requires `is_super_admin = true` on the user record.

## Environment Variables

| Variable | Purpose | Default |
|---|---|---|
| `DB_CONNECTION` | Database driver | `sqlite` |
| `APP_CURRENCY` | Currency symbol in UI (e.g. `$`, `₹`, `€`) | `$` |
| `FILESYSTEM_DISK` | Storage disk for product images | `local` (set to `public` for web access) |
| `QUEUE_CONNECTION` | Queue driver | `database` |
| `MAIL_MAILER` | Mail driver | `log` (emails logged, not sent) |

## Documentation

- [`docs/architecture.md`](docs/architecture.md) — multi-tenancy internals, data model, patterns
- [`docs/features.md`](docs/features.md) — feature map, routes, business rules
- [`docs/follow-ups-plan.md`](docs/follow-ups-plan.md) — follow-ups feature planning reference
