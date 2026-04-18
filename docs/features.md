# Features

## Dashboard

**Route:** `GET /dashboard` → `DashboardController@index`

The main landing page after login. Shows:

- **Stat cards** — total customers, products, all-time revenue (completed purchases only), and follow-ups due today. The follow-ups card turns red and shows an overdue count when there are overdue items. All cards are clickable links.
- **Needs attention panel** — all pending follow-ups that are overdue or due today, with a one-click "Done" button. Shows "All caught up" empty state when there's nothing due.
- **Recent purchases panel** — last 5 purchases across all customers, with status badge and total.
- **Recently added customers** — last 5 customers with avatar initial and relative timestamp.
- **Getting started state** — replaces activity panels when no customers exist yet; links to create first customer and set up products.

---

## Customers

**Routes:** `Route::resource('customers', CustomerController::class)`

| Route | Description |
|---|---|
| `GET /customers` | Paginated list (20/page) with search across name, phone, email |
| `GET /customers/create` | Create form |
| `POST /customers` | Store new customer |
| `GET /customers/{customer}` | Customer profile |
| `GET /customers/{customer}/edit` | Edit form |
| `PUT /customers/{customer}` | Update |
| `DELETE /customers/{customer}` | Delete (with confirmation modal) |

**Fields:** name (required), phone, email, notes.

**Customer profile page** shows:
- Contact details panel
- Purchase history table — date, item count, total, status; links to each purchase; summary row with total spend
- Follow-ups panel — pending follow-ups with type badge, due date, "Done" quick action, and edit link; completed/skipped collapsed in a "History" toggle; "Schedule follow-up" button pre-selects the customer
- Danger zone with delete confirmation modal

**Business rules:**
- Deleting a customer cascades to all their purchases (and line items) and follow-ups.

---

## Products

**Routes:** `Route::resource('products', ProductController::class)`

| Route | Description |
|---|---|
| `GET /products` | Paginated list with search and status filter |
| `GET /products/create` | Create form |
| `POST /products` | Store new product |
| `GET /products/{product}` | Product detail |
| `GET /products/{product}/edit` | Edit form |
| `PUT /products/{product}` | Update |
| `DELETE /products/{product}` | Delete |

**Fields:** name (required), slug (auto-generated from name, unique per tenant), SKU (unique per tenant), description, image (single upload, max 2MB), price, status (`active` / `inactive` / `draft`), sort order.

**Business rules:**
- Slug and SKU uniqueness is scoped per tenant — two tenants can have the same slug/SKU without conflict.
- Images are stored under `storage/app/public/products/` and served via the `public` disk. The old image is deleted when a new one is uploaded or when the product is deleted.
- Only products with `status = active` appear in the purchase form product select.
- `scopeActive()` is available on the model for filtering active products.

---

## Purchases

**Routes:** `Route::resource('purchases', PurchaseController::class)`

| Route | Description |
|---|---|
| `GET /purchases` | Paginated list with status and customer filters |
| `GET /purchases/create` | Create form; accepts `?customer_id=` to pre-select |
| `POST /purchases` | Store purchase with line items |
| `GET /purchases/{purchase}` | Purchase detail with line items table |
| `GET /purchases/{purchase}/edit` | Edit form |
| `PUT /purchases/{purchase}` | Update purchase and replace all line items |
| `DELETE /purchases/{purchase}` | Delete purchase |

**Fields:** customer (required, tenant-scoped), date, status (`pending` / `completed` / `refunded`), notes, line items (one or more).

**Line item fields:** product (tenant-scoped active products), quantity (min 1), unit price.

**Business rules:**
- `total_amount` is calculated server-side as the sum of `quantity × unit_price` across all items — the frontend total display is informational only.
- Each line item stores `unit_price` and `subtotal` as a snapshot. Changing a product's price later does not affect existing purchases.
- On update, all existing line items are deleted and recreated from the submitted data.
- Deleting a purchase cascades to all its line items via database constraint.
- Only `completed` purchases contribute to the revenue stat on the dashboard.

**Alpine.js form behaviour:**
- Selecting a product auto-fills the unit price from the product catalogue.
- Subtotal per row updates live as quantity or price changes.
- Running total updates live.
- The `purchaseForm()` function is defined in `@push('scripts')` in each view — requires `@stack('scripts')` in the layout to render.

---

## Follow-ups

**Routes:**

```
Route::resource('follow-ups', FollowUpController::class)->except(['show']);
Route::patch('follow-ups/{followUp}/complete', ...)  // follow-ups.complete
Route::patch('follow-ups/{followUp}/skip', ...)       // follow-ups.skip
```

| Route | Description |
|---|---|
| `GET /follow-ups` | Paginated list with status and due-date filters |
| `GET /follow-ups/create` | Create form; accepts `?customer_id=` to pre-select |
| `POST /follow-ups` | Schedule follow-up |
| `GET /follow-ups/{id}/edit` | Edit form |
| `PUT /follow-ups/{id}` | Update |
| `DELETE /follow-ups/{id}` | Delete |
| `PATCH /follow-ups/{id}/complete` | Mark as completed (sets `completed_at`) |
| `PATCH /follow-ups/{id}/skip` | Mark as skipped |

**Fields:** customer (required, tenant-scoped), type (`call` / `email` / `whatsapp` / `meeting` / `other`), due date/time, notes, assigned user (optional, tenant-scoped).

**Status flow:** `pending → completed` or `pending → skipped`. Completed and skipped follow-ups are read-only from the UI (no re-open action yet).

**Business rules:**
- There is no `show` route — follow-up detail is accessed via the customer profile page.
- `store` accepts a `redirect_to=customer` hidden input; when present, redirects back to the customer profile instead of the index. The create form sets this automatically when launched via `?customer_id=`.
- `destroy` redirects to `url()->previous()` so deleting from a customer page returns to that page.
- Deleting a user sets `follow_ups.user_id` to null (not delete) — `nullOnDelete()` on the FK.
- `isOverdue()` returns true when `status = pending` and `due_at` is in the past.

**Model scopes:**

| Scope | Query |
|---|---|
| `scopePending()` | `WHERE status = 'pending'` |
| `scopeDueToday()` | `WHERE DATE(due_at) = today` |
| `scopeOverdue()` | `WHERE status = 'pending' AND due_at < now()` |

---

## Onboarding

**Routes:** `GET /onboarding`, `POST /onboarding`

After registration, users are redirected to `/onboarding` to set up their business profile (name, type, phone, address). The `onboarding` middleware blocks access to all protected routes until this is complete. Once submitted, the user lands on the dashboard.

---

## Super-Admin Panel

**URL:** `/super-admin` (Filament)

Restricted to `is_super_admin = true` users. Provides:

- **Tenants** — list, create, and edit tenant records
- **Plans** — manage subscription plans (name, price, features, limits)
- **Subscriptions** — assign plans to tenants, set billing cycle and dates

This panel operates outside the tenant global scope — it has full visibility across all tenants.

---

## Tenant Isolation Summary

Every resource (customers, products, purchases, follow-ups) is scoped to the authenticated user's tenant via the `BelongsToTenant` trait. Attempting to access another tenant's record via a route parameter resolves to a 404 — the global scope makes it look like the record doesn't exist.

The only resources that are **not** tenant-scoped: `tenants`, `plans`, `subscriptions`, `users` (users belong to a tenant but are not scoped by it at the model level).
