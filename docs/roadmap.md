# Roadmap

Status as of 2026-04-17. Dashboard improvements are complete. The items below are pending.

---

## 1. Reports / Analytics `high priority`

### Goal
Turn the raw purchase data into decisions — revenue trends, top customers, and best-selling products.

### Pages

**`/reports`** — single page with tabbed or scrollable sections:

| Section | Description |
|---|---|
| Revenue over time | Monthly bar chart for the last 12 months (completed purchases only) |
| Top customers | Ranked by total spend, with purchase count and last purchase date |
| Top products | Ranked by units sold and revenue generated |
| Purchase status breakdown | Completed / pending / refunded counts and percentages |

### Data queries (no new migrations needed)

```php
// Monthly revenue — last 12 months
Purchase::completed()
    ->selectRaw('DATE_FORMAT(purchased_at, "%Y-%m") as month, SUM(total_amount) as revenue')
    ->where('purchased_at', '>=', now()->subYear())
    ->groupBy('month')
    ->orderBy('month')
    ->get();

// Top customers by spend
Customer::withSum(['purchases as total_spent' => fn ($q) => $q->completed()], 'total_amount')
    ->withCount('purchases')
    ->orderByDesc('total_spent')
    ->limit(10)
    ->get();

// Top products by revenue
PurchaseItem::selectRaw('product_id, SUM(quantity) as units_sold, SUM(subtotal) as revenue')
    ->whereHas('purchase', fn ($q) => $q->completed())
    ->with('product:id,name')
    ->groupBy('product_id')
    ->orderByDesc('revenue')
    ->limit(10)
    ->get();
```

### Chart rendering
Use **Chart.js** via CDN (no npm package needed) — inject data as JSON from the controller, initialise in a `@push('scripts')` block. No Livewire or real-time needed; the page is a full reload.

### Controller
`ReportController@index` — single action, passes all datasets to `reports/index.blade.php`.

### Routes
```php
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
```

### Navigation
Add "Reports" nav link alongside Purchases and Follow-ups.

### Implementation order
1. `ReportController` with all three queries
2. `resources/views/reports/index.blade.php` with Chart.js bar chart + two ranked tables
3. Route + nav link
4. `tests/Feature/ReportTest.php` — assert page loads, assert correct top customer appears

---

## 2. Settings Page `high priority`

### Goal
Let tenants update their business profile after onboarding — name, email, phone, address, and business type. These fields already exist on the `tenants` table.

### What needs building

**No migration needed** — all columns already exist:
`name`, `slug`, `email`, `business_type`, `business_phone`, `business_address`

### Controller
`SettingsController` with two actions:

| Method | Route | Description |
|---|---|---|
| `show` | `GET /settings` | Render form pre-filled from `auth()->user()->tenant` |
| `update` | `PUT /settings` | Validate and update tenant record |

```php
Route::get('settings', [SettingsController::class, 'show'])->name('settings.show');
Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
```

### Form Request: `UpdateSettingsRequest`
```
name           — required, string, max:255
email          — required, email, max:255
business_type  — nullable, string, max:255
business_phone — nullable, string, max:50
business_address — nullable, string, max:1000
```

Slug is derived from name but should not be editable by the tenant — it may be used for routing or identification.

### View: `settings/show.blade.php`
Single card form. Sections:
- **Business profile** — name, email, business type, phone, address
- Flash success message on save

### Navigation
Add "Settings" as a link in the user dropdown (alongside "Profile & Settings"), or as a standalone nav item.

### Implementation order
1. `SettingsController` (show + update)
2. `UpdateSettingsRequest`
3. Route
4. `resources/views/settings/show.blade.php`
5. Nav dropdown link
6. `tests/Feature/SettingsTest.php`

---

## 3. User Management `medium priority`

### Goal
Let a tenant owner invite teammates. Multiple users already share a `tenant_id` — there's just no UI to create them or assign roles.

### Schema changes

Add a `role` column to `users`:

```php
// Migration: add_role_to_users_table
$table->enum('role', ['owner', 'member'])->default('member')->after('tenant_id');
```

The user who completes onboarding gets `role = owner`. Invited users get `role = member`. Only owners can manage users.

### Pages

| Route | Description |
|---|---|
| `GET /settings/users` | List all users in the tenant |
| `GET /settings/users/invite` | Invite form (name + email) |
| `POST /settings/users/invite` | Send invitation email, create pending user |
| `DELETE /settings/users/{user}` | Remove user from tenant (owner only, cannot remove self) |

### Invitation flow
1. Owner enters name + email on invite form
2. A `UserInvitation` record is created (new table: `user_invitations` with `tenant_id`, `email`, `token`, `expires_at`)
3. An invitation email is sent with a link: `/invitations/{token}/accept`
4. Recipient sets their password and is associated with the tenant

### New table: `user_invitations`

| Column | Type |
|---|---|
| `id` | bigint PK |
| `tenant_id` | bigint FK |
| `email` | varchar |
| `token` | varchar (unique) |
| `expires_at` | timestamp |
| `accepted_at` | timestamp nullable |
| `created_at` / `updated_at` | timestamps |

### Authorization
Add a `UserPolicy` — only `role = owner` can invite or remove users. Members can view the list but not modify it. Gate check in `UserManagementController`.

### Implementation order
1. Migration: `add_role_to_users_table`
2. Migration: `create_user_invitations_table`
3. `UserInvitation` model
4. `UserManagementController` (index, invite, destroy)
5. `InvitationController` (show accept page, store — sets password and links tenant)
6. `UserInvited` mailable
7. Views: `settings/users/index`, `settings/users/invite`, `invitations/accept`
8. Routes
9. `tests/Feature/UserManagementTest.php`

---

## 4. Plans & Subscriptions Enforcement `medium priority`

### Goal
Gate features or impose limits based on the tenant's active subscription plan. The `plans` and `subscriptions` tables exist and are managed via the Filament super-admin panel.

### What `plans.features` (JSON) should store

```json
{
  "max_customers": 100,
  "max_users": 3,
  "reports": true,
  "export": false
}
```

### Enforcement points

| Limit | Where to enforce |
|---|---|
| `max_customers` | `CustomerController@store` — check count before creating |
| `max_users` | `UserManagementController@invite` — check count before inviting |
| `reports` | `ReportController@index` — 403 or upgrade prompt if false |
| `export` | Export controller — gate behind feature flag |

### Implementation approach

**`PlanFeatures` value object or helper:**
```php
// Reads the active subscription's plan features
auth()->user()->tenant->activeSubscription?->plan->features['max_customers'] ?? PHP_INT_MAX
```

**`CheckPlanLimit` middleware** (or inline in controllers) — used on store/invite routes to abort with a meaningful message before the action executes.

**Upgrade prompt component** — reusable Blade component shown when a feature is unavailable, with a call to action to contact the owner or upgrade.

### No new migrations needed
All required columns already exist on `plans` (`features` JSON, `max_users`) and `subscriptions` (`status`, `ends_at`).

### Implementation order
1. Define a `PlanFeatures` class that reads from the tenant's active subscription plan
2. Add enforcement to `CustomerController@store`
3. Add enforcement to `UserManagementController@invite` (depends on #3 above)
4. Add `reports` and `export` gates
5. Reusable upgrade prompt Blade component
6. Tests for limit enforcement

---

## 5. CSV Export `nice to have`

### Goal
Let users download their data as a spreadsheet. No package needed — Laravel's `StreamedResponse` with `fputcsv` is sufficient.

### Endpoints

```php
Route::get('customers/export', [CustomerController::class, 'export'])->name('customers.export');
Route::get('purchases/export', [PurchaseController::class, 'export'])->name('purchases.export');
```

Both respect the same filters as the index page (query string params carried through).

### Customers export columns
`Name`, `Phone`, `Email`, `Notes`, `Total Purchases`, `Total Spent`, `Added`

### Purchases export columns
`Date`, `Customer`, `Status`, `Items`, `Total`, `Notes`

### Implementation
Each `export()` method streams the response directly — no temporary files:

```php
public function export(Request $request): StreamedResponse
{
    return response()->streamDownload(function () use ($request) {
        $handle = fopen('php://output', 'w');
        fputcsv($handle, ['Name', 'Phone', 'Email', ...]);

        Customer::query()
            ->when(...)
            ->chunk(200, function ($customers) use ($handle) {
                foreach ($customers as $customer) {
                    fputcsv($handle, [$customer->name, ...]);
                }
            });

        fclose($handle);
    }, 'customers-' . now()->format('Y-m-d') . '.csv');
}
```

`chunk(200)` avoids loading all rows into memory at once.

### UI
Add an "Export CSV" button to the index page filter bar (next to the Filter button).

### Implementation order
1. `export()` method on `CustomerController`
2. `export()` method on `PurchaseController`
3. Routes
4. Export buttons in index views
5. `tests/Feature/ExportTest.php` — assert response is a CSV with correct headers and rows

---

## 6. Follow-up Email Reminders `nice to have`

### Goal
Send an email to the assigned user (or tenant owner) when a follow-up is due, so the app is useful even when the user isn't logged in.

### New pieces

**Scheduled command: `SendFollowUpReminders`**
Runs daily (or hourly). Finds pending follow-ups due within the next 24 hours that haven't had a reminder sent, sends an email, and marks `reminder_sent_at`.

**Migration: add `reminder_sent_at` to `follow_ups`**
```php
$table->timestamp('reminder_sent_at')->nullable()->after('completed_at');
```

**Mailable: `FollowUpReminderMail`**
- To: assigned user if set, otherwise the tenant's email
- Subject: "Reminder: [type] with [customer name] due [time]"
- Body: customer name, follow-up type, due time, notes, link to customer profile

**Scheduled job registration** in `routes/console.php`:
```php
Schedule::command('follow-ups:send-reminders')->dailyAt('08:00');
```

### Command logic
```php
FollowUp::pending()
    ->whereNull('reminder_sent_at')
    ->whereBetween('due_at', [now(), now()->addDay()])
    ->with(['customer', 'user', 'tenant'])
    ->each(function (FollowUp $followUp) {
        $recipient = $followUp->user ?? /* tenant owner lookup */;
        Mail::to($recipient)->queue(new FollowUpReminderMail($followUp));
        $followUp->update(['reminder_sent_at' => now()]);
    });
```

### Implementation order
1. Migration: `add_reminder_sent_at_to_follow_ups_table`
2. `FollowUpReminderMail` mailable (Markdown template)
3. `SendFollowUpReminders` Artisan command
4. Register schedule in `routes/console.php`
5. `tests/Feature/FollowUpReminderTest.php` — assert mail queued, assert `reminder_sent_at` set, assert no duplicate sends

---

## 7. Global Search `nice to have`

### Goal
One search box in the nav that searches across customers, purchases, and follow-ups simultaneously.

### Route
```php
Route::get('search', [SearchController::class, 'index'])->name('search.index');
```

### `SearchController@index`
Runs three scoped queries in parallel using `Concurrency::run()` (Laravel 13):

```php
[$customers, $purchases, $followUps] = Concurrency::run([
    fn () => Customer::where('name', 'like', "%{$q}%")
                 ->orWhere('email', 'like', "%{$q}%")
                 ->limit(5)->get(),
    fn () => Purchase::with('customer')
                 ->whereHas('customer', fn ($cq) => $cq->where('name', 'like', "%{$q}%"))
                 ->limit(5)->get(),
    fn () => FollowUp::with('customer')
                 ->where('notes', 'like', "%{$q}%")
                 ->orWhereHas('customer', fn ($cq) => $cq->where('name', 'like', "%{$q}%"))
                 ->limit(5)->get(),
]);
```

### View: `search/index.blade.php`
Three result groups (Customers, Purchases, Follow-ups), each showing up to 5 results with a "View all →" link to the respective filtered index. Empty state if no results.

### Nav search box
Small search input in the top nav (desktop only, expands on focus). Submits `GET /search?q=`. No live/typeahead — a full page load is sufficient.

### Implementation order
1. `SearchController@index`
2. Route
3. `resources/views/search/index.blade.php`
4. Nav search input (desktop)
5. `tests/Feature/SearchTest.php` — assert results are tenant-scoped, assert cross-resource results appear

---

## Summary

| # | Feature | Priority | New migrations | Depends on |
|---|---|---|---|---|
| 1 | Reports / Analytics | High | None | — |
| 2 | Settings page | High | None | — |
| 3 | User management | Medium | `add_role_to_users`, `create_user_invitations` | — |
| 4 | Plan enforcement | Medium | None | #3 (for user limit) |
| 5 | CSV export | Nice to have | None | — |
| 6 | Follow-up reminders | Nice to have | `add_reminder_sent_at_to_follow_ups` | — |
| 7 | Global search | Nice to have | None | — |
