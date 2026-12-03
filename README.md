# MarketPro Backend (my contribution)

This repository holds the backend code I wrote for **MarketPro**, our university graduation project (team of 8). It is an excerpt of my own work, not the full application, so it will not run on its own.

The full project is here: https://github.com/LocalMarketAlert/local_market

My commits appear in that project's history under the name "Tarek Mostafa".

## What I built

- **Email OTP authentication**: OTP generation and verification, OTP email (`OtpMail`, `emails/otp.blade.php`), and the forgot-password and reset-password flow (`authcontroller.php`, the `auth/` views, `otps` migration).
- **Sanctum API auth**: Laravel Sanctum config and the personal access tokens migration.
- **Favorites, reviews, price alerts and notifications**: controllers, models, notification classes (`PriceDrop`) and the notification bell view.
- **Profile work**: profile controller and the profile-related user migrations.
- **Active-vendor middleware** (`ActiveVendor`) to restrict vendor accounts.
- **AI pricing webhook**: an API route (`routes/api.php`) that receives the price analysis produced by an n8n workflow using Google Gemini, and stores it as a notification (`AIPricingNotification`). The n8n workflow itself is not part of this repository.
- **Database migrations** for the features above (users, commodities, favorites, reviews, notifications, price alerts).

## Stack

Laravel (PHP), Blade, Laravel Sanctum, MySQL via Laravel migrations, n8n and Google Gemini for the price analysis.

## Notes

- Files are kept in their original Laravel folder structure.
- A few files received small later edits from teammates (`authcontroller.php`, `ReviewController.php`, `Review.php`).
- Defaults that were hardcoded in the original project (a test notification email in `routes/api.php`, the admin login in `create_admin.php`) are replaced here by environment variables: `AI_PRICING_NOTIFY_EMAIL`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`.
