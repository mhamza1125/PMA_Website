# Project plan

A bilingual (Urdu/English) single-page site that sells one book with cash on delivery, plus a private admin panel.

**Stack:** Laravel 12, PHP 8.2+, Blade, Tailwind CSS, Alpine.js, Vite, MySQL (SQLite for local development and tests).

## Milestones

- [x] 1. Project setup: Laravel, Tailwind, Alpine, Vite, lang files, layout, base config, `.env.example`
- [x] 2. Database: orders, status history, settings, models, order number generator, phone normalizer
- [x] 3. Public page: all sections, bilingual draft content, RTL, video and gallery components
- [x] 4. Order form: validation, totals, spam and duplicate protection, thank-you screen
- [x] 5. Order tracking
- [x] 6. Confirmation email
- [ ] 7. Admin: auth, orders list, details, status, notes, WhatsApp button, settings
- [ ] 8. Printing and CSV export
- [ ] 9. Meta Pixel
- [ ] 10. Security pass, full test run, deployment guide, content TODO, README

## Database tables

All money columns are unsigned integers holding whole rupees. Timestamps are stored in UTC.

### `orders`
| Column | Type | Notes |
|---|---|---|
| id | bigint | |
| order_number | string, unique | `BK-10001`, sequential |
| form_token | uuid, unique | one-time form token; makes a repeated submit harmless |
| name | string | |
| phone | string(12), indexed | `923XXXXXXXXX` |
| whatsapp | string(12), null | `923XXXXXXXXX` |
| email | string, null | |
| city, area, address | string | |
| landmark | string, null | |
| quantity | tinyint | 1–10 |
| notes | text, null | written by the buyer |
| unit_price, delivery_charge, total | unsigned int | snapshot at the time of ordering |
| status | string, indexed | see "Status flow" |
| cancel_reason | string, null | `buyer_cancelled`, `fake_order`, `no_answer`, `other` |
| duplicate_of_id | FK orders, null | earlier order from the same phone |
| courier_name, tracking_number | string, null | shown on the tracking page |
| printed_at | timestamp, null | last time the slip was printed |
| purchase_tracked_at | timestamp, null | when the Pixel `Purchase` event was output |
| created_at, updated_at | timestamps | |

### `order_status_histories`
`id`, `order_id` (FK, cascade), `from_status` (null for the first row), `to_status`, `cancel_reason` (null), `created_at`

### `order_notes`
`id`, `order_id` (FK, cascade), `body`, timestamps. Admin-only.

### `settings`
`key` (primary), `value`, timestamps. Keys: `book_price`, `delivery_mode` (`free`/`fixed`), `delivery_charge`, `meta_pixel_id`.

### `sequences`
`name` (primary), `value`. One row, `orders`, holding the last order number issued.

Laravel's own `users`, `sessions`, `cache` and `jobs` tables are kept.

## Routes

| Method | URI | Purpose |
|---|---|---|
| GET | `/` | The page. `?lang=ur` / `?lang=en` switches language on any public page |
| POST | `/order` | Place an order |
| GET | `/thank-you` | Thank-you screen for the order in this session |
| GET / POST | `/track` | Tracking result / lookup |
| GET / POST | `/admin/login` | Login |
| POST | `/admin/logout` | Logout |
| GET / PUT | `/admin/password` | Change password |
| GET | `/admin/orders` | List, search, filters, counts |
| GET | `/admin/orders/export` | CSV of the filtered list |
| GET / POST | `/admin/orders/print` | Slip page / mark as printed, then go to the slip page |
| GET | `/admin/orders/{order}` | Details |
| PATCH | `/admin/orders/{order}/status` | Change status |
| PATCH | `/admin/orders/{order}/courier` | Courier name and tracking number |
| POST | `/admin/orders/{order}/notes` | Add an internal note |
| GET / PUT | `/admin/settings` | Price, delivery, Pixel ID |

## Folder layout

```
app/
  Console/Commands/CreateAdmin.php
  Enums/                 OrderStatus, CancelReason
  Http/Controllers/      HomeController, OrderController, TrackingController
  Http/Controllers/Admin/
  Http/Middleware/       SetLocale, ForceEnglish, SecurityHeaders
  Http/Requests/         StoreOrderRequest, TrackOrderRequest, Admin/*
  Jobs/                  SendOrderConfirmation
  Mail/                  OrderConfirmation
  Models/                Order, OrderStatusHistory, OrderNote, Setting, User
  Services/              PlaceOrder, OrderNumberGenerator, Pricing
  Support/               PhoneNumber, OrderFormToken, Contact, Money
config/site.php          videos, gallery, phone, WhatsApp, limits
lang/en, lang/ur         all public text
resources/views/         layouts, home + sections, orders, tracking, emails, admin
public/images/           placeholder images
public/build/            committed production assets
docs/                    PLAN, DEPLOYMENT, CONTENT_TODO
```

## Status flow

```
Pending confirmation → Confirmed → Dispatched → Delivered
        └───────────────┴→ Cancelled (reason)        └→ Returned
```

## Decisions

Choices the brief left open. Each is the simplest standard option.

1. **Urdu is the default language** because the buyers are mainly Urdu readers. Change it with `APP_LOCALE`. Ads can link straight to a language with `/?lang=en`.
2. **Order numbers come from a counter row** incremented inside the order's transaction. The row lock serialises concurrent orders, and a rolled-back order leaves no gap.
3. **The form token is an encrypted value** holding a UUID, the time the form was shown and the prices shown. It covers double submits (UUID is unique on `orders`) and the minimum time on page, with no extra table.
4. **If the price changes while a buyer has the page open**, the order is returned with the new total to review, never silently charged at a different price.
5. **Only accepted orders count towards the order rate limits**, so fixing a validation mistake never locks a buyer out.
6. **The thank-you and tracking pages read the order from the session**, so no order link can be guessed or leaked to Meta through the page URL.
7. **The status flow allows one correction step back** (for example Confirmed → Pending, Cancelled → Pending). Every move is recorded.
8. **The delivery charge is per order**, not per copy.
9. **The admin panel is in English only.** Buyer-facing text and the WhatsApp message live in the lang files.
10. **City names are stored in English** whichever language the buyer used, so search, CSV and slips are consistent.
11. **Slips are marked as printed when the print page is opened**, because a browser cannot report whether paper came out. Reprinting updates the date.
12. **No queue worker is needed:** the confirmation email is sent by the web process after the response has gone out.
