# Earning Website - Agent Instructions

## Project Overview
PHP + MySQL earning website deployed on Railway via Docker. Users sign up, subscribe to packages, solve daily maths quizzes to earn, and withdraw via EasyPaisa/JazzCash.

## Stack & Deploy
- **Runtime**: PHP 8.3 + Apache (Docker: `php:8.3-apache`)
- **Database**: MySQL (Railway addon, auto-detected via `RAILWAY_MYSQL_URL` env var)
- **Deploy**: Dockerfile build on Railway (`railway.json` config)
- **No build step** - PHP files served directly by Apache

## Key Gotchas

### Database Auto-Setup
`setup.php` runs on first request when `RAILWAY_MYSQL_URL` is set. It splits `database/database.sql` by `;` and executes each statement. Creates a `.setup_done` marker file after success. **Problems**:
- `CREATE TABLE` statements lack `IF NOT EXISTS` - re-running setup on existing DB will throw errors. If setup fails, import `database/database.sql` manually via `railway connect`.
- `setup.php` is only included from `index.php` - first visit must be to the homepage.

### Known Bug: `commission_withdrawn` Column Missing
`getReferralCommission()` in `includes/functions.php:83` queries `commission_withdrawn` column, but `referrals` table in `database.sql` only has `has_active_referral`. This will cause a SQL error at runtime. Either add the column to the schema or fix the query to use `has_active_referral`.

### Admin Login (Seeded)
- Email: `admin@admin.com`
- Password: `password` (bcrypt hash in SQL seed)
- Admin panel: `/admin/`

### Business Rules (Hardcoded in `includes/functions.php` and `includes/config.php`)
- Signup bonus: Rs. 15 (display only, not withdrawable)
- Min withdrawal: Rs. 60
- Referral commission: 40% of referred user's package price
- Each withdrawal requires an unused active referral (`has_active_referral` flag)
- Package earnings capped at `profit_limit` (800% of package price), auto-marks as `completed`
- Daily quiz determines earning rate: correct = 100%, wrong = 50%, skipped = 0%

### Package Activation Flow
1. User submits payment proof on `packages.php` -> inserts into `package_payments` table (status: pending)
2. Admin approves in `admin/payments.php` -> creates `user_packages` record + credits referral commission
3. Daily earnings processed on login via `processDailyEarnings()` in `functions.php`

### File Structure
```
index.php, signup.php, login.php, logout.php  # Public pages
dashboard.php, quiz.php, packages.php, withdrawal.php  # Auth-required user pages
admin/  # Admin panel (users, packages, withdrawals, payments, quiz, stats, chatbot)
includes/  # config.php, functions.php, auth.php, header.php, footer.php
api/chatbot.php  # FAQ chatbot endpoint
database/database.sql  # Full schema + seed data
setup.php  # Auto-imports SQL on Railway first deploy
```

### No Composer / No Framework
Pure PHP, no autoloader. Every page includes `includes/functions.php` which includes `includes/config.php`. `global $conn` used everywhere for DB access.

### Uploads
Payment screenshots uploaded to `uploads/` directory (gitignored). Ensure `uploads/` exists and is writable in production.

### Environment
- `RAILWAY_MYSQL_URL` -> parsed for DB connection (host, user, pass, database)
- `RAILWAY_PUBLIC_DOMAIN` -> used for `BASE_URL` definition
- Local dev: MySQL on localhost, database `earning_website`, user `root`, no password

## Common Tasks
- **Add new page**: Create PHP file, add nav link in `includes/header.php`
- **Add new setting**: INSERT into `site_settings` table, access via `getSetting('key')`
- **Add new transaction type**: Add value to `type` ENUM in `transactions` table
- **Modify FAQ chatbot**: Admin panel -> Chatbot, or INSERT into `chatbot_faq` table
