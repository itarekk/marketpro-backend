# MarketPro Backend (my contribution)

This repository holds the backend work I did for **MarketPro**, our university graduation project (team of 8). It is an excerpt of my own work, not the whole application, so it will not run on its own.

Full project: https://github.com/LocalMarketAlert/local_market
My commits appear in that project's history under the name "Tarek Mostafa".

My part falls into three areas: the Laravel backend, the database, and the n8n + Google Gemini price-analysis automation.

---

## 1. Backend (Laravel, PHP)

- **Email OTP authentication** (`app/Http/Controllers/authcontroller.php`, `app/Mail/OtpMail.php`, `resources/views/emails/otp.blade.php`):
  - Registration saves the user, generates a 6-digit code, stores it in the `otps` table and emails it. A separate step verifies the code.
  - Verification only accepts codes created in the last minute (OTP validity is 1 minute).
- **Password reset with OTP**: send a reset code, verify it, then set a new password (`sendResetOtp`, `verifyResetOtp`, `updatePassword` and the `auth/` views). Reset codes use the same `otps` table with type `reset`.
- **Laravel Sanctum**: Sanctum configuration (`config/sanctum.php`) and the `personal_access_tokens` migration.
- **Feature controllers**: favorites (list and toggle), reviews (create), price alerts (list, create, delete), notifications (list, delete) and the user profile (show, update).
- **Notifications**: `PriceDrop` and `AIPricingNotification` notification classes, plus the notification bell view.
- **Middleware**: `ActiveVendor` blocks vendor accounts that are marked inactive from add, edit and delete actions.
- `create_admin.php` creates or updates an admin account (credentials come from environment variables, see Notes).

## 2. Database (migrations in `database/migrations/`)

Tables created by my migrations:

| Table | Columns | Relationships |
|---|---|---|
| `favorites` | id, user_id, commodity_id, timestamps | `user_id` references `users.id`, `commodity_id` references `commodities.commodity_id`, both cascade on delete. Unique on (user_id, commodity_id). |
| `reviews` | id, user_id, commodity_id, rating (default 5), comment, timestamps; later `reviewer_name` | Same two foreign keys as `favorites`, both cascade on delete. |
| `price_alerts` | id, user_id, commodity_id, target_price, timestamps | Same two foreign keys, both cascade on delete. |
| `otps` | id, email, code, type (`registration` or `reset`), created_at | No foreign key. Linked to a user by the email value only. |
| `personal_access_tokens` | Standard Sanctum columns (polymorphic `tokenable`, name, unique token, abilities, last_used_at, expires_at) | Polymorphic link to the token owner. |
| `notifications` | uuid id, type, polymorphic `notifiable`, data, read_at, timestamps | Polymorphic link to the notified model (the user). |

Changes my migrations make to existing tables:

- `users`: adds `type` (`user`, `vendor` or `admin`, default `user`), profile fields (`phone`, `company`, `address`, `bio`, `avatar`) and `is_active` (default true).
- `commodities`: adds `user_id` (foreign key to `users.id`, cascade on delete), `vendor_id` (nullable foreign key to `users.id`, cascade on delete), `location`, `image` and `price_amount`.

In short: a user can have many favorites, reviews and price alerts, each pointing at a commodity. A commodity points to the user who owns it (`user_id`) and, through my vendor migration, to a vendor (`vendor_id`). Note: the `commodities` table itself and a later migration that removes `vendor_id` were written by teammates and are not in this repo.

## 3. Automation (n8n + Google Gemini)

- An **n8n workflow using Google Gemini (an LLM)** analyses product prices and reports to the admin whether a price fits the market.
- **The n8n workflow file is not in this repository.** Only the endpoint it calls is included.
- `routes/api.php` defines `POST /ai-pricing`, the webhook that receives the workflow's result (`product_name` and `ai_data`). It logs the payload and stores an `AIPricingNotification` for the admin user (the target user can be set with `AI_PRICING_NOTIFY_EMAIL`; otherwise the first admin user, then the first user).

## Stack

Laravel (PHP), Blade, MySQL through Laravel migrations, Laravel Sanctum, n8n, Google Gemini.

## Notes

- Files keep their original Laravel folder structure.
- A few files received small later edits from teammates (`authcontroller.php`, `ReviewController.php`, `Review.php`).
- Defaults that were hardcoded in the original project (a test notification email in `routes/api.php`, the admin login in `create_admin.php`) are replaced here by the environment variables `AI_PRICING_NOTIFY_EMAIL`, `ADMIN_EMAIL` and `ADMIN_PASSWORD`.
