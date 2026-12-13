# Laravel Admin Base

A ready-made starting point for new Laravel admin projects. It already has sign-in, users, roles and
permissions, settings, languages, database backup and an admin panel styled like
[shadcn/ui](https://ui.shadcn.com/), with light and dark modes. A new project copies this base and
adds its own features as modules.

The first project built on it is a Hospital Management System, so some defaults (app name, logo
text) say "HMS". Change them per project (see [Start a new project](#start-a-new-project-from-this-base)).

---

## Contents

- [What is included](#what-is-included)
- [Tech stack](#tech-stack)
- [Requirements](#requirements)
- [Install on a local machine](#install-on-a-local-machine)
- [Start a new project from this base](#start-a-new-project-from-this-base)
- [Project structure](#project-structure)
- [Adding a feature module](#adding-a-feature-module)
- [Admin UI](#admin-ui)
- [Permissions and the sidebar](#permissions-and-the-sidebar)
- [Languages](#languages)
- [Database backup](#database-backup)
- [Tests](#tests)
- [Deploying to a server](#deploying-to-a-server)
- [Known issues and warnings](#known-issues-and-warnings)

---

## What is included

| Area | Features |
|---|---|
| Sign-in | Login with "remember me", forgot / reset password, email verification, profile page (photo, details, password) |
| User Management | Users, roles, permissions, permission menus, user types, password rules |
| Settings | Application (name, logos, favicon, footer), currencies, countries, mail (SMTP), SMS, activity log, database backup |
| Languages | Languages and translation strings, import/export of translations, language switcher in the header |
| Admin panel | Sidebar driven by a config file and by permissions, header, dashboard with KPI cards and a chart, error pages |
| API | JWT auth guard (`api`), ready for `/api/v1` endpoints |

Two roles are seeded: **Super Admin** (passes every permission check) and **Admin**.

## Tech stack

| Part | Used |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Modules | [nwidart/laravel-modules](https://docs.laravelmodules.com/) |
| Access control | spatie/laravel-permission, spatie/laravel-activitylog |
| Tables | yajra/laravel-datatables (server side) |
| Other | spatie/laravel-backup, maatwebsite/excel, intervention/image, brian2694/laravel-toastr, php-open-source-saver/jwt-auth |
| Frontend | Blade, Tailwind CSS v4, Alpine.js, Vite |
| Frontend libraries | jQuery, DataTables, Select2, SweetAlert2, Toastr (in `public/assets/vendor`) |
| Font | Geist, Geist Mono, Noto Sans Bengali (Google Fonts) |

## Requirements

- PHP 8.3 or newer with the `zip`, `gd`, `mbstring`, `openssl`, `pdo_mysql`, `fileinfo` and `curl` extensions
- Composer 2
- Node.js 20.19+ or 22.12+ (needed by Vite 8), with npm
- MySQL 8 or MariaDB 10.6+
- Apache with `mod_rewrite` (Laragon, XAMPP, or a server)

> The app is served from the **project folder itself** (`index.php` and `.htaccess` at the root),
> not from `public/`. Assets are under `public/` and are linked as `asset('public/...')`.
> Because of this, `php artisan serve` does not work: open the project through Apache instead,
> for example `http://localhost/my-project/`.

## Install on a local machine

Example with Laragon, project folder `D:\laragon\www\my-project`:

```bash
# 1. Get the code
git clone <repo-url> my-project
cd my-project

# 2. PHP and JS dependencies
composer install
npm install

# 3. Environment file
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

Edit `.env`:

```dotenv
APP_NAME="My Project"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/my-project/
IS_LOCALHOST=true

DB_DATABASE=my_project
DB_USERNAME=root
DB_PASSWORD=

SEED_ADMIN_EMAIL=admin@example.com
SEED_ADMIN_PASSWORD=          # leave empty to get a random password, printed once
```

Then create the database (utf8mb4) and finish:

```bash
# 4. Tables and starting data (roles, permissions, menus, languages, countries, first Super Admin)
php artisan migrate --seed

# 5. Public link for uploaded files (logos, profile photos)
php artisan storage:link

# 6. Build the CSS and JS
npm run build
```

Open `http://localhost/my-project/` and sign in with the Super Admin email and the password the
seeder printed (or the one you set in `.env`). **Change that password after the first sign-in.**

While working on the UI, run `npm run dev` instead of `npm run build`, so changes show at once.

## Start a new project from this base

1. **Copy the base.** Either use this repository as a template, or clone it and point it to a new
   remote:
   ```bash
   git clone <base-repo-url> new-project
   cd new-project
   git remote set-url origin <new-project-repo-url>
   ```
2. **Install** it as in [Install on a local machine](#install-on-a-local-machine), with a new
   database name.
3. **Name and branding**
   - `APP_NAME` and `APP_URL` in `.env`
   - Settings → Application in the admin: title, logos, favicon, footer text (stored in the database)
   - Default logos when none is uploaded: `public/assets/images/` (`logo.svg`, `logo-dark.svg`,
     `logo-icon.svg`, `favicon.svg`)
   - The tagline on the sign-in page: `resources/views/backend/layouts/auth.blade.php`
4. **Colour (optional).** The primary colour is near black in light mode and near white in dark
   mode, as in shadcn/ui. For a brand colour, change `--primary`, `--primary-foreground` and
   `--ring` in the `:root` and `.dark` blocks at the top of `resources/css/app.css`, then
   `npm run build`. Every button, switch, checkbox and active item follows.
5. **Roles.** Rename or add roles in `database/seeders/data/roles.json` before the first seed, or in
   the admin afterwards.
6. **Remove what the project does not need**, for example the `Localize` module (set it to `false`
   in `modules_statuses.json`) or the SMS settings.
7. **Build the features** as modules (next sections).

## Project structure

```
app/
  Helpers/Helpers.php        app_setting(), lang_setting(), getImage(), userAvatar() ...
  Http/Controllers/          sign-in, dashboard (HomeController), profile
  Support/Sidebar.php        builds the sidebar from config/sidebar.php and the user's permissions
config/
  sidebar.php                the admin menu
database/
  migrations/                core tables
  seeders/                   DatabaseSeeder runs the rest
  seeders/data/*.json        starting data: roles, permissions, menus, languages, countries ...
docs/
  UI-GUIDE.md                how to build admin pages (read this before writing views)
Modules/
  UserManagement/            users, roles, permissions, menus, user types, password rules
  Setting/                   application, currency, country, mail, SMS, activity log, backup
  Localize/                  languages and translations
public/
  assets/images/             default logos, avatar, placeholder
  assets/vendor/             jQuery, DataTables, Select2, SweetAlert2, Toastr
  build/                     compiled CSS and JS (npm run build)
resources/
  css/app.css                Tailwind theme: colours, fonts, component classes
  js/app.js                  Alpine, modals, confirmAction()
  views/components/          Blade components: x-card, x-button, x-input, x-modal ...
  views/backend/layouts/     admin layout, sidebar, header, sign-in layout
routes/
  web.php, api.php
```

## Adding a feature module

```bash
php artisan module:make Patient
```

1. Turn it on in `modules_statuses.json` (`"Patient": true`).
2. **Routes** in `Modules/Patient/Routes/web.php`, inside the `auth` middleware group, each with
   its `permission:` middleware.
3. **Views** extend `backend.layouts.app` and use the Blade components. See
   [docs/UI-GUIDE.md](docs/UI-GUIDE.md) for a full page example, forms, modals and tables.
4. **Permissions and menu** (next section).
5. `npm run build`, then check the page in light mode, dark mode and on a phone.

## Admin UI

The look follows shadcn/ui, built with Blade + Tailwind CSS v4 + Alpine.js (no React).

- **Components** (`resources/views/components`): `x-page-header`, `x-card`, `x-button`,
  `x-input`, `x-select`, `x-textarea`, `x-checkbox`, `x-radio-group`, `x-image-upload`,
  `x-modal`, `x-badge`, `x-alert`, `x-stat-card`, `x-empty-state`, `x-icon`. Each file starts
  with a usage example.
- **Colours** are semantic tokens that switch with dark mode by themselves: `bg-background`,
  `bg-card`, `bg-muted`, `bg-primary`, `text-foreground`, `text-muted-foreground`,
  `border-border` ...
- **HTML built in PHP or JS** (DataTables columns, AJAX responses) uses the CSS classes `btn
  btn-primary`, `badge badge-success`, `form-input`, `card` ..., so it looks the same.
- **Dark mode** is a toggle in the header, remembered in the browser.

Everything about writing pages is in **[docs/UI-GUIDE.md](docs/UI-GUIDE.md)**.

## Permissions and the sidebar

Permissions are grouped under **permission menus**, and the role form shows them by menu.

1. Add the menu to `database/seeders/data/per_menus.json` and its permissions
   (`read_patient`, `create_patient`, `update_patient`, `delete_patient`) to `permissions.json`.
2. Give them to roles in `role_has_permissions.json`.
3. Load them. This only adds what is missing and never changes what an admin has set:
   ```bash
   php artisan db:seed --class=AccessControlSeeder
   ```
   You can also add menus and permissions in the admin (User Management → Menu list /
   Permission list) and tick them on a role.
4. Add the sidebar item to `config/sidebar.php`. The keys (`label`, `icon`, `route`, `can`,
   `canany`, `active`, `children`, headings) are explained at the top of that file.

The sidebar only hides links. **Every route must still check its own permission.**
Super Admin passes all checks.

## Languages

- Translation strings live in the database and are written to `lang/{code}/language.php`. Use
  them as `__('language.key')`.
- Manage them in Settings → Language list / Language string list, including CSV import/export.
- English and Bangla are seeded. The header has a language switcher.
- Watch out: a bare key with the same name as a lang file (for example `__('Language')`)
  returns that whole file as an array on Windows. Use `language.xxx` keys or longer text.

## Database backup

Settings → Database Backup makes, downloads and deletes database backups.

- `BACKUP_ARCHIVE_PASSWORD` in `.env` protects the zip files.
- For automatic backups set `DB_BACKUP_SCHEDULE` (`daily` or `weekly`), `DB_BACKUP_TIME` and
  `DB_BACKUP_KEEP`, and run `php artisan schedule:run` every minute from cron (or Windows Task
  Scheduler).
- Backups are stored in `storage/app/backups/` and are never committed to git.

## Tests

```bash
php artisan test
```

The tests use the database in `.env`, inside transactions that are rolled back. They check
sign-in, that every admin page opens, the activity log and the backup page.

## Deploying to a server

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build          # or build locally and upload public/build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

In `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `IS_LOCALHOST=false`, the real `APP_URL`
(with a trailing slash), and `APP_HTTPS=true` behind a proxy that ends HTTPS. Point the web server
at the project folder. The root `.htaccess` sends requests to `index.php`.

## Known issues and warnings

- **Do not run `php artisan migrate:fresh` on a shared MySQL server.** On a server where the
  database user can see other databases, it did not drop the tables as expected. To start over,
  drop and recreate only this project's database, then run `php artisan migrate --seed`.
- **PHP 8.5:** `maatwebsite/excel` uses `phpoffice/phpspreadsheet` 1.x, which declares support
  only up to PHP 8.4. It works, but Composer refuses to install or update on PHP 8.5 unless you add
  `--ignore-platform-req=php`. Use PHP 8.3 or 8.4, or move to a newer Excel package when one
  supports PHP 8.5.
- **Composer audit** reports advisories for some installed packages. Run `composer audit` and
  update them at the start of each new project.
- **Debugbar** is a dev dependency and shows at the bottom of pages when `APP_DEBUG=true`.
