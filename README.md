# Gandhwani Video Creative Contest – Laravel Site

Modern landing site (all content from the campaign PDF) + "Contact Us" popup
(saves to MySQL) + admin panel to view / search / export / delete submissions.

This package is an **overlay**: it contains only the files you add on top of a
fresh Laravel install. Follow the steps below.

## Requirements
PHP 8.2+, Composer, MySQL 5.7+/8 (XAMPP / Laragon / Herd all work).

## Step 1 – Create a fresh Laravel project
    composer create-project laravel/laravel gandhwani
    cd gandhwani

## Step 2 – Copy the overlay files
Copy everything from this package into the `gandhwani` folder, merging folders
and **overwriting `routes/web.php`**:

    routes/web.php
    config/contest.php                  <- all page text lives here
    app/Models/Contact.php
    app/Http/Controllers/ContactController.php
    app/Http/Controllers/Admin/AuthController.php
    app/Http/Controllers/Admin/ContactAdminController.php
    database/migrations/2026_12_16_000000_create_contacts_table.php
    database/seeders/AdminSeeder.php
    resources/views/...                 <- layout, home, modal, admin views
    public/css/site.css  public/js/site.js

## Step 3 – Create the MySQL database
    mysql -u root -p -e "CREATE DATABASE gandhwani CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

## Step 4 – Configure `.env`
Open `.env` and copy the values from `.env.additions` (DB credentials, admin
email/password, and `CONTEST_FORM_URL` = your Google Form / QR link).
Optional: in `config/app.php` set `'timezone' => 'Asia/Kolkata'` so dates show in IST.

## Step 5 – Migrate and seed the admin user
    php artisan key:generate        # only if APP_KEY is empty
    php artisan migrate
    php artisan db:seed --class=AdminSeeder

Add to `database/seeders/DatabaseSeeder.php` if you prefer: `$this->call(AdminSeeder::class);`

## Step 6 – Run
    php artisan serve

* Website:  http://127.0.0.1:8000
* Admin:    http://127.0.0.1:8000/admin   (login with ADMIN_EMAIL / ADMIN_PASSWORD)

**Change the admin password** after first login (or edit it in `.env` and re-run the seeder).

## How it works
| Piece | File |
|---|---|
| Page content (Hindi/English, exactly as in PDF) | `config/contest.php` |
| Page layout | `resources/views/home.blade.php` |
| Contact popup (HTML) | `resources/views/partials/contact-modal.blade.php` |
| Popup behaviour (open/close, add multiple links, AJAX submit) | `public/js/site.js` |
| Validation + save | `app/Http/Controllers/ContactController.php` |
| DB table `contacts` | migration file |
| Admin list/search/detail/delete/CSV export | `Admin/ContactAdminController.php` + `resources/views/admin/` |

Contact fields: Name*, Mobile* (10-digit Indian number, optional +91), Address*,
Email (optional), Links (optional, up to 10, stored as JSON).

## Deploying
    composer install --no-dev --optimize-autoloader
    php artisan config:cache && php artisan route:cache && php artisan view:cache
Point your web root to `public/`, set `APP_ENV=production`, `APP_DEBUG=false`.

## Next ideas
Add a real participation-entry form (video link, theme, format) as a second
table; add QR code image to the poster section; role-based admins.
