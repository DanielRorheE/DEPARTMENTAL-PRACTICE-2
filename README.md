# IT9aL — Pickleball Equipment Inventory Management System

A Laravel 12 MVC application for managing **pickleball equipment inventory records only**. It provides administrator login, equipment CRUD, filtered reports, and PDF/Excel exports. Rentals, sales, court reservations, and player transactions are intentionally out of scope.

## Working submission details

| Item | Value |
|---|---|
| Application URL | `http://127.0.0.1:8000` |
| Login page | `http://127.0.0.1:8000/login` |
| Administrator email | `admin@pickleball.local` |
| Administrator username | `admin` |
| Password | `Pickleball@123` |

Login accepts **either** the email address or the username. The account above is seeded by `php artisan db:seed` and is the only administrator by default.

## Features

- **Login management** — server-side validation, email **or** username login, rate-limited attempts, session regeneration, secure POST-only logout, and admin-only access to protected pages.
- **Equipment CRUD** — add, list, view, edit, and delete records with resource routes, CSRF protection, correct HTTP verbs, and a JavaScript delete confirmation.
- **Validation** — required fields, restricted category/status values, nonnegative numeric prices (max 2 decimals), clear messages, and old input preservation on failure.
- **Reports** — Available Equipment, Unavailable Equipment, Equipment by Category, and Equipment Price List. Category and availability filters work together and can be reset.
- **Exports** — PDF (DomPDF) and real `.xlsx` Excel workbook exports using the exact filters currently selected on screen.
- **Ownership** — `user_id` is assigned on the server; users cannot see or modify another user's equipment.

## Technology

- Laravel 12, PHP 8.2+, Blade, Eloquent
- MySQL via XAMPP (SQLite alternative supported)
- `barryvdh/laravel-dompdf` for PDF export
- Built-in OOXML/XLSX writer in `app/Services/ExcelExportService.php` (no GD or heavy spreadsheet package required)

## Setup guide (XAMPP MySQL)

1. Start **Apache** and **MySQL** in XAMPP.
2. Create the database in phpMyAdmin:

   ```sql
   CREATE DATABASE IF NOT EXISTS it9al_pickleball_inventory
     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Install PHP dependencies and create the environment file:

   ```powershell
   composer install
   copy .env.example .env
   php artisan key:generate
   ```

   `.env.example` already contains the XAMPP defaults:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=it9al_pickleball_inventory
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   If your XAMPP MySQL `root` account has a password, set `DB_PASSWORD` accordingly.

4. Migrate and seed the administrator plus eight demonstration equipment records:

   ```powershell
   php artisan migrate:fresh --seed
   ```

   Seeded data covers all four categories and both availability states.

5. Start the application:

   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```

6. Open `http://127.0.0.1:8000/login` and sign in with the credentials above.

> The UI uses `public/css/app.css`, so no `npm run build` step is required.

### SQLite alternative

If you prefer SQLite, set `DB_CONNECTION=sqlite` in `.env`, create an empty `database/database.sqlite` file, then run `php artisan migrate:fresh --seed`.

## Application structure

| Area | Files |
|---|---|
| Authentication | `app/Http/Controllers/Auth/LoginController.php`, `app/Http/Requests/Auth/LoginRequest.php`, `routes/auth.php`, `resources/views/auth/login.blade.php` |
| Equipment CRUD | `app/Http/Controllers/EquipmentController.php`, `app/Http/Requests/Equipment/*`, `app/Models/Equipment.php`, `resources/views/equipment/*` |
| Reports & exports | `app/Http/Controllers/ReportController.php`, `app/Services/EquipmentReportService.php`, `app/Services/ExcelExportService.php`, `resources/views/reports/*` |
| Models | `app/Models/User.php` (`hasMany equipment`), `app/Models/Equipment.php` (`belongsTo user`) |
| Database | `database/migrations/*`, `database/seeders/DatabaseSeeder.php`, `AdminUserSeeder.php`, `EquipmentSeeder.php` |
| Layouts | `resources/views/layouts/app.blade.php`, `resources/views/layouts/auth.blade.php` |
| Admin guard | `app/Http/Middleware/EnsureUserIsAdmin.php` (alias `admin` in `bootstrap/app.php`) |

### Key routes

| Method | URI | Name | Purpose |
|---|---|---|---|
| GET | `/login` | `login` | Login page |
| POST | `/login` | `login.attempt` | Validate credentials and sign in |
| POST | `/logout` | `logout` | Secure logout |
| GET/POST | `/equipment` | `equipment.index` / `equipment.store` | List / create |
| GET | `/equipment/create` | `equipment.create` | Add form |
| GET/PUT/DELETE | `/equipment/{equipment}` | `equipment.show` / `update` / `destroy` | View / edit / delete |
| GET | `/equipment/{equipment}/edit` | `equipment.edit` | Edit form |
| GET | `/reports` | `reports.index` | Filterable report page |
| GET | `/reports/pdf` | `reports.pdf` | PDF export |
| GET | `/reports/excel` | `reports.excel` | Excel export |

## Validation rules

| Field | Rule |
|---|---|
| `equipment_name` | required, string, 2–255 characters |
| `category` | required; `paddles`, `balls`, `nets`, or `accessories` |
| `unit_price` | required, numeric, `>= 0`, max 2 decimal places |
| `description` | required, string, 10–2000 characters |
| `availability_status` | required; `available` or `unavailable` |

## Reports and exports

- Report type, category, and availability are read from the query string and whitelisted.
- All three conditions are combined with `AND`; for example `report=available&category=balls` shows available balls only.
- The **Reset filters** link returns to `/reports` with no filters.
- Both export buttons carry the current query string, so PDF and Excel files match the on-screen table.
- An empty result shows a clear “No records match the selected filters” message.
- The `.xlsx` writer embeds the report title, generated timestamp, active filters, headers, and the filtered rows.

## Tests

```powershell
php artisan test
```

23 feature tests cover login by email/username, admin protection, CRUD, validation/old input, ownership, combined report filters, empty results, and both export endpoints.

## Screenshots

See [`docs/screenshots/README.md`](docs/screenshots/README.md) for the login page, equipment list, add/edit/view pages, filtered report, and exported reports.

## Submission checklist

- Include the Laravel source code.
- Exclude `vendor/`, `node_modules/`, and `.env`.
- Include all migrations and `.env.example`.
- Include this setup guide and the screenshots folder.
- Report the application URL and administrator credentials shown at the top of this README.
