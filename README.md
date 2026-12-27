# OrgTrack
**A Web-Based School Organization Event and Attendance Management System**  
IT 110 – Web System | BSIT | First Semester, SY 2026–2027

OrgTrack is a Laravel information system for registering school organization members, managing events, and recording participation. It uses Laravel Breeze authentication, Eloquent, server-side validation, Blade templates, and Chart.js.

## Features

- Breeze login and registration. New registrations become Staff.
- Admin and Staff roles: both can view, add and edit; only Admin can delete.
- Dashboard summary cards and Chart.js attendance breakdown, based on actual database data.
- Members: full CRUD, server-side unique student ID and email validation, search and pagination.
- Events: full CRUD, search, pagination, and related attendance list.
- Attendance: full CRUD; member and event dropdowns; Present, Absent, Late, Excused; filtering; one record per member per event.
- Shared Blade navigation, JavaScript delete confirmation and debounced search.
- All system pages require authentication. Foreign-key restrictions protect dependent records.
- Demo data: 12 fictional members, 10 events, 24 attendance records and 2 login accounts.

## Requirements
- PHP 8.2+ with PDO SQLite, mbstring, XML, OpenSSL and other standard Laravel extensions.
- Composer 2
- Node.js 20.19+ or 22.12+ (or newer supported LTS) and npm
- Git and a code editor (e.g. VS Code)

SQLite is used for ease of setup. No external database server is required.

## Setup (Windows / VS Code)

1. Extract the ZIP and open the `OrgTrack` folder in VS Code.
2. Open Terminal → New Terminal. Verify `php -v`, `composer --version`, `node -v`, and `npm -v`.
3. Run these commands in PowerShell:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File -Force
php artisan migrate --seed
npm install
npm run dev
```

4. Keep the Vite terminal open. Open a second terminal in the same project folder:

```powershell
php artisan serve
```

5. Visit http://127.0.0.1:8000 and sign in with a demo account.

In Bash/macOS/Linux, use `cp .env.example .env` and `touch database/database.sqlite` instead of the corresponding PowerShell commands. If using compiled assets, run `npm run build` rather than `npm run dev`, then `php artisan serve`.

Do not run `migrate:fresh --seed` on a database containing important records: it deletes all existing tables and data. For a disposable demo database, it resets the seed data.

## Demo login accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@orgtrack.test | OrgTrack123! |
| Staff | staff@orgtrack.test | OrgTrack123! |

These are deliberately public classroom demo credentials, not production credentials. Change them before any public deployment. Password reset is scaffolded by Breeze; the default local mail driver logs messages. A live email provider is needed for email delivery.

## Entity relationship diagram

![OrgTrack ERD](docs/erd.png)

A member has many attendance records; an event has many attendance records. Each attendance record belongs to exactly one member and one event. The unique member/event pair prevents duplicates. Users store login credentials/roles and are separate from member records.

## Screenshots

The following images were captured from the running Laravel application with seeded demo data.

| Module | Screenshot |
|---|---|
| Login | ![Login](docs/screenshots/01-login.png) |
| Dashboard | ![Dashboard](docs/screenshots/02-dashboard.png) |
| Members | ![Member list](docs/screenshots/03-members.png) |
| Events | ![Event list](docs/screenshots/06-events.png) |
| Attendance | ![Attendance list](docs/screenshots/09-attendance.png) |

Additional forms, detail views, validation and role examples are in `docs/screenshots`.



## References

- Instructor-provided *Final Project: Laravel Information Management System*, IT 110, SY 2026–2027.
- Laravel 12 documentation: https://laravel.com/docs/12.x
- Laravel Breeze: https://github.com/laravel/breeze
- Chart.js documentation: https://www.chartjs.org/docs/latest/
- SQLite documentation: https://sqlite.org/docs.html
