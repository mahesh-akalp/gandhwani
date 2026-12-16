# Gandhwani Video Creative Contest

A Laravel web application for the **Gandhwani Video Creative Contest** (*कंटेंट बनाओ – इनाम पाओ*).
Visitors read the contest details and submit an application through a popup form. Applications are
stored in MySQL and managed from a secured admin panel.

---

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the Application](#running-the-application)
- [Usage](#usage)
- [Editing Site Content](#editing-site-content)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Routes](#routes)
- [Deployment](#deployment)
- [Security](#security)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)

---

## Features

**Public website**
- Responsive single-page site: campaign overview, objectives, 9 themes, 5 video formats, content ideas,
  rewards, how to participate, selection criteria, timeline, rules, guidelines, benefits, success metrics
  and Hindi / English poster copy.
- **Apply Now** popup form with validation and AJAX submission (no page reload).
- Multiple video links per application (up to 10).
- Hover effects, scroll reveal and active-section highlighting (respects `prefers-reduced-motion`).

**Admin panel**
- Secure login (session-based, rate-limited).
- Dashboard with totals, a 7-day chart, top themes and formats, and recent applications.
- Applications list with search, theme / format / date filters and pagination.
- Application detail page with clickable video links and Call / WhatsApp / Email shortcuts.
- Delete applications.
- CSV export (UTF-8 with BOM, opens correctly in Excel with Hindi text) — see [Export behaviour](#export-behaviour).

## Tech Stack

| Layer      | Technology                                   |
|------------|----------------------------------------------|
| Backend    | PHP 8.2+, Laravel 11 / 12                    |
| Database   | MySQL 8 (or MariaDB 10.6+)                   |
| Frontend   | Blade, plain CSS and vanilla JavaScript (no build step) |
| Fonts      | Poppins, Noto Sans Devanagari (Google Fonts) |

## Prerequisites

Make sure the following are installed before you begin:

| Requirement | Version | Notes |
|-------------|---------|-------|
| PHP         | 8.2 or higher | Extensions: `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo` |
| Composer    | 2.x     | https://getcomposer.org |
| MySQL       | 8.0+ (or MariaDB 10.6+) | Database and user with create/alter privileges |
| Git         | any     | To clone the repository |

Node.js is **not** required — the project uses plain CSS/JS served from `public/`.

Local stacks such as XAMPP, Laragon, Laravel Herd or Docker (Laravel Sail) all work.

## Installation

```bash
# 1. Clone the repository
git clone <your-repository-url> gandhwani
cd gandhwani

# 2. Install PHP dependencies
composer install

# 3. Create your environment file and application key
cp .env.example .env
php artisan key:generate

# 4. Create the database (MySQL)
mysql -u root -p -e "CREATE DATABASE gandhwani CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Configure .env (see the Configuration section), then run migrations and seed the admin user
php artisan migrate --seed
```

## Configuration

Edit `.env` and set the following values.

| Variable         | Example                  | Description |
|------------------|--------------------------|-------------|
| `APP_NAME`       | `Gandhwani Video Creative Contest` | Application name |
| `APP_ENV`        | `local` / `production`   | Environment |
| `APP_DEBUG`      | `true` / `false`         | **Must be `false` in production** |
| `APP_URL`        | `http://127.0.0.1:8000`  | Public URL of the site |
| `DB_CONNECTION`  | `mysql`                  | Database driver |
| `DB_HOST`        | `127.0.0.1`              | Database host |
| `DB_PORT`        | `3306`                   | Database port |
| `DB_DATABASE`    | `gandhwani`              | Database name |
| `DB_USERNAME`    | `root`                   | Database user |
| `DB_PASSWORD`    |                          | Database password |
| `ADMIN_EMAIL`    | `admin@example.com`      | Admin login email (used by the seeder) |
| `ADMIN_PASSWORD` | `ChangeMe@123`           | Admin login password (used by the seeder) — **change it** |

> Add `ADMIN_EMAIL` and `ADMIN_PASSWORD` to `.env.example` as well so new developers know about them.

**Timezone:** dates are shown in UTC by default. For Indian Standard Time set
`'timezone' => 'Asia/Kolkata'` in `config/app.php`.

**Changing the admin password:** update `ADMIN_PASSWORD` in `.env` and run
`php artisan db:seed --class=AdminSeeder` (the admin user is updated, not duplicated).

## Running the Application

```bash
php artisan serve
```

| URL | Purpose |
|-----|---------|
| http://127.0.0.1:8000 | Public website |
| http://127.0.0.1:8000/admin | Admin panel (log in with `ADMIN_EMAIL` / `ADMIN_PASSWORD`) |

## Usage

### Applying (visitors)
1. Click **Apply Now** (navbar, hero, footer or the floating button).
2. Fill in the form:

   | Field | Rule |
   |-------|------|
   | Name | required |
   | Mobile | required, 10-digit Indian number (optional `+91`) |
   | Address | required |
   | Email | optional |
   | Theme | required, one of the 9 contest themes |
   | Video format | required: Reel, Short Film, Documentary, Monologue or Memories |
   | Video link(s) | required, at least one valid URL; up to 10 |

3. Submit. A confirmation message is shown and the application is saved.

### Managing applications (admin)
- **Dashboard** – overview of totals and trends.
- **Applications** – search by name, mobile, email or address; filter by theme, format and date range.
- **View** – full details and links; call, WhatsApp or email the applicant.
- **Delete** – permanently removes an application (confirmation required).

### Export behaviour
The **Export CSV** button on the Applications page works as follows:

| Situation | Result |
|-----------|--------|
| One or more rows are ticked | Only the ticked rows are exported |
| No rows are ticked | **All** applications matching the current search / filters are exported, across every page |

Ticked rows apply to the current page only; to export across pages use the filters.
CSV columns: `Name, Mobile, Email, Address, Theme, Format, Video Links, Submitted At`.

## Editing Site Content

All page text (Hindi and English) lives in **`config/contest.php`**: stats, themes, formats, rewards,
timeline, rules, poster copy and more. Edit the values there — no changes to the Blade templates are needed.
After editing in production run `php artisan config:clear` (or `config:cache` again).

> The popup's Theme and Format dropdowns read from the same file, so they stay in sync with the page.

## Project Structure

```
app/
├── Http/Controllers/
│   ├── ApplicationController.php          # Public: validates and stores an application
│   └── Admin/
│       ├── AuthController.php             # Admin login / logout
│       └── ApplicationAdminController.php # Dashboard, list, detail, delete, CSV export
└── Models/Application.php
config/contest.php                         # All site content
database/
├── migrations/…create_applications_table.php
└── seeders/ (AdminSeeder, DatabaseSeeder)
public/
├── css/site.css  css/admin.css
└── js/site.js                             # Popup, validation, effects
resources/views/
├── layouts/app.blade.php
├── home.blade.php                         # Public page
├── partials/apply-modal.blade.php         # Apply Now popup
└── admin/ (layout, login, dashboard, applications/)
routes/web.php
```

## Database Schema

Table **`applications`**

| Column       | Type            | Notes |
|--------------|-----------------|-------|
| `id`         | bigint, PK      | |
| `name`       | varchar(255)    | |
| `mobile`     | varchar(20)     | |
| `address`    | text            | |
| `email`      | varchar(255)    | nullable |
| `theme`      | varchar(255)    | indexed |
| `format`     | varchar(50)     | indexed |
| `urls`       | json            | list of video links |
| `ip_address` | varchar(45)     | nullable |
| `created_at` / `updated_at` | timestamps | `created_at` indexed |

Admin accounts use Laravel's default `users` table.

## Routes

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET    | `/` | `home` | Public website |
| POST   | `/apply` | `apply.store` | Submit an application (JSON, throttled 10/min) |
| GET    | `/admin/login` | `login` | Admin login form |
| POST   | `/admin/login` | `admin.login.post` | Authenticate (throttled 10/min) |
| POST   | `/admin/logout` | `admin.logout` | Log out |
| GET    | `/admin` | `admin.dashboard` | Dashboard |
| GET    | `/admin/applications` | `admin.applications.index` | List, search, filter |
| GET    | `/admin/applications/export` | `admin.applications.export` | CSV export |
| GET    | `/admin/applications/{application}` | `admin.applications.show` | Detail |
| DELETE | `/admin/applications/{application}` | `admin.applications.destroy` | Delete |

All `/admin` routes except login require authentication.

## Deployment

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force   # first deploy only
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

- Point the web server's document root to the `public/` directory.
- Set `APP_ENV=production` and `APP_DEBUG=false`, and use HTTPS.
- Make `storage/` and `bootstrap/cache/` writable by the web server user.
- Use a strong `ADMIN_PASSWORD`.

## Security

- CSRF protection on all forms; admin routes protected by authentication middleware.
- Login and application endpoints are rate-limited.
- Server-side validation of every field, including theme / format against the allowed lists.
- Output is escaped by Blade; video links open with `rel="noopener noreferrer"`.
- Applicant personal data (name, mobile, address) is stored — restrict database and admin access accordingly
  and comply with applicable data-protection rules.

## Troubleshooting

| Problem | Fix |
|---------|-----|
| `Access denied for user` | Check `DB_USERNAME` / `DB_PASSWORD` in `.env`, then `php artisan config:clear` |
| `Unknown database 'gandhwani'` | Create the database (installation step 4) |
| `No application encryption key` | Run `php artisan key:generate` |
| Admin login fails | Re-run `php artisan db:seed --class=AdminSeeder` and use the `.env` credentials |
| `419 Page Expired` on submit | Reload the page (CSRF token expired) |
| Old styles / scripts after an update | Hard refresh (Ctrl + F5) |
| Hindi text garbled in Excel | Open the CSV via *Data → From Text/CSV* with UTF-8 encoding |

## Contributing

1. Create a feature branch: `git checkout -b feature/short-description`
2. Keep changes focused; follow PSR-12 for PHP (`./vendor/bin/pint` if installed).
3. Test manually: submit an application, check validation errors, and verify the admin list and export.
4. Open a pull request describing the change.

## License

This project is proprietary to its organisers unless a licence file states otherwise.
Laravel is open-sourced software licensed under the [MIT licence](https://opensource.org/licenses/MIT).
