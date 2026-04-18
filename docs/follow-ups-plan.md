# Follow-ups Feature Plan

## Overview

Follow-ups are scheduled reminders to contact a customer — a call, email, WhatsApp message, or meeting. They live on a customer's profile and have a standalone index so the team can see everything due today or upcoming.

The "Schedule follow-up" button already exists on `customers/show.blade.php` (currently disabled). The dashboard already has a `followUpsDueToday` slot wired to `0`. This feature completes both.

---

## Data Model

### `follow_ups` table

| Column | Type | Notes |
|---|---|---|
| `id` | bigint PK | |
| `tenant_id` | bigint FK → tenants | scoped via `BelongsToTenant` |
| `customer_id` | bigint FK → customers | cascade delete |
| `user_id` | bigint FK → users, nullable | assigned to (null = unassigned) |
| `type` | enum | `call`, `email`, `whatsapp`, `meeting`, `other` |
| `due_at` | datetime | when the follow-up is due |
| `notes` | text, nullable | what to discuss / context |
| `status` | enum | `pending`, `completed`, `skipped` — default `pending` |
| `completed_at` | timestamp, nullable | set when marked done |
| `created_at` / `updated_at` | timestamps | |

**Indexes:** `tenant_id`, `customer_id`, `(tenant_id, status, due_at)` composite for dashboard/index queries.

---

## Models

### `FollowUp`
- Traits: `BelongsToTenant`, `HasFactory`
- Relationships: `belongsTo(Customer)`, `belongsTo(User)` (nullable)
- Scopes: `scopePending()`, `scopeDueToday()`, `scopeOverdue()`
- Methods: `isPending()`, `isCompleted()`, `isOverdue(): bool` (due_at < now && pending)
- Cast: `due_at` → `datetime`, `completed_at` → `datetime`

### `Customer` — add `followUps(): HasMany`
### `User` — add `followUps(): HasMany`

---

## Routes

```php
Route::resource('follow-ups', FollowUpController::class)->except(['show']);
Route::patch('follow-ups/{followUp}/complete', [FollowUpController::class, 'complete'])->name('follow-ups.complete');
Route::patch('follow-ups/{followUp}/skip', [FollowUpController::class, 'skip'])->name('follow-ups.skip');
```

No `show` route — detail lives on the customer page. `complete` and `skip` are quick-action PATCH endpoints.

---

## Controller: `FollowUpController`

| Method | Route | Notes |
|---|---|---|
| `index` | GET `/follow-ups` | filter by status, due date range; default shows pending ordered by `due_at` |
| `create` | GET `/follow-ups/create` | accepts `?customer_id=` query param to pre-select |
| `store` | POST `/follow-ups` | validates, creates, redirects to customer or index |
| `edit` | GET `/follow-ups/{id}/edit` | tenant-scoped 404 guard |
| `update` | PUT `/follow-ups/{id}` | replaces fields |
| `destroy` | DELETE `/follow-ups/{id}` | tenant-scoped 404 guard |
| `complete` | PATCH `/follow-ups/{id}/complete` | sets status=completed, completed_at=now |
| `skip` | PATCH `/follow-ups/{id}/skip` | sets status=skipped |

---

## Form Requests

### `StoreFollowUpRequest` / `UpdateFollowUpRequest`
```
customer_id  — required, exists:customers,id scoped to tenant
type         — required, in:call,email,whatsapp,meeting,other
due_at       — required, date, after_or_equal:today (store only)
notes        — nullable, string, max:2000
user_id      — nullable, exists:users,id scoped to tenant
```

---

## Views

### `follow-ups/index.blade.php`
- Table: customer name (link), type badge, due date (highlighted red if overdue), assigned user, status badge, quick Complete / Skip buttons
- Filters: status (pending/completed/skipped), due date (today/this week/all), customer search
- Empty state per filter

### `follow-ups/create.blade.php` & `edit.blade.php`
- Customer select (pre-populated from `?customer_id`)
- Type select with icons
- Date + time picker for `due_at`
- Notes textarea
- Assign to user select (optional)

### `customers/show.blade.php` — Follow-ups panel (already exists, currently empty)
- Enable the "Schedule follow-up" button (link to `follow-ups.create?customer_id=X`)
- List pending follow-ups for this customer: type, due date, notes, Complete / Skip inline buttons
- Completed/skipped shown collapsed or in a "History" toggle

---

## Dashboard

Update `DashboardController`:
```php
'followUpsDueToday' => FollowUp::pending()->dueToday()->count(),
```

The `followUpsDueToday` slot is already rendered on the dashboard view — just needs the real value.

---

## Navigation

Add a "Follow-ups" link to `navigation-menu.blade.php` alongside Customers, Products, Purchases.

---

## Implementation Order

1. Migration → `follow_ups` table
2. `FollowUp` model + factory
3. `StoreFollowUpRequest` + `UpdateFollowUpRequest`
4. `FollowUpController` (CRUD + complete/skip actions)
5. Routes
6. Views: index → create/edit → customer panel integration
7. Dashboard wired up
8. Navigation link
9. `tests/Feature/FollowUpTest.php`

---

## Out of Scope (for now)

- Email/push notifications when a follow-up is due
- Recurring follow-ups
- Calendar view
- Bulk actions (complete all overdue)
