# OrgTrack
**A Web-Based School Organization Event and Attendance Management System**  
IT 110 – Web System | BSIT | First Semester, SY 2026–2027

OrgTrack is a Laravel information system for registering school organization members, managing events, and recording participation. It uses Laravel Breeze authentication, Eloquent, server-side validation, Blade templates, and Chart.js.

## Group information (complete before submission)

- Section: [Your section]
- Member 1 / Group leader: [Full name]
- Member 2: [Full name]
- GitHub repository: [Your actual repository URL]

The instructor's PDF specifies a minimum of three members and requires Members 1–3 to handle the core modules. This two-student allocation is provisional until the instructor approves the exception; it covers all three functional areas.

| Member | Module | Proposed branch |
|---|---|---|
| Member 1 | Authentication, dashboard, integration and member management | `dev-member1-Surname` |
| Member 2 | Events and attendance (transaction module) | `dev-member2-Surname` |

If the instructor requires three members, assign the leader authentication/dashboard, Member 2 member management, and Member 3 events/attendance.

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

## Code map for defense

| Layer | File locations | Explanation |
|---|---|---|
| Migration | `database/migrations/` | Defines tables, columns, foreign keys, unique constraints |
| Model | `app/Models/Member.php`, `Event.php`, `Attendance.php`, `User.php` | Eloquent models and relationships |
| Controller | `app/Http/Controllers/` | Reads requests, validates input, performs Eloquent CRUD, returns views |
| Blade | `resources/views/` | Renders forms, tables, dashboard, validation, and feedback |
| Routes | `routes/web.php`, `routes/auth.php` | Maps web requests to controller methods, protects system pages |
| Seeder | `database/seeders/DatabaseSeeder.php` | Generates demo records and accounts |
| JS/CSS | `resources/js/app.js`, `resources/css/app.css` | Chart, search, confirmation dialog, shared visual design |
| Tests | `tests/Feature/OrgTrackTest.php` | Validates security, CRUD, relationships, seed counts |

Run `php artisan test` after installing dependencies, setting the application key and compiling frontend assets. The provided project was verified locally with 31 passing tests and 130 assertions.

## GitHub workflow required by the PDF

Use repository name `Final-Lara-Proj-Section-Surname1-Surname2-Surname3` (ask the instructor how to adapt it for the approved two-member group).

1. Group leader creates the repository and initial project branch; use the real surnames.
2. Each member creates their own work branch, completes and understands their assigned code, and makes at least 10 meaningful commits relating to real changes.
3. Push your branch. Create a pull request to `main`, review changes with the leader, then merge through the PR. Do not push module work directly to main.
4. Fill in the repository URL, member names, section and actual branch names here and in your final documentation.
5. Keep your actual commit/PR history. No GitHub repository, fabricated commits, or pull requests are included in this source package.

## Suggested 10-minute defense

First 5 minutes: Log in as Admin, review dashboard counts and chart, add a member, create an event, record/edit attendance, and show both detail pages. Log out and sign in as Staff to show that Delete is unavailable.

Next 5 minutes: Explain MVC, validation, relationships, role checks, Seeder and Chart.js. Each student explains their assigned files and demonstrates a small code change. Show actual GitHub branches, commits and PRs.

## References

- Instructor-provided *Final Project: Laravel Information Management System*, IT 110, SY 2026–2027.
- Laravel 12 documentation: https://laravel.com/docs/12.x
- Laravel Breeze: https://github.com/laravel/breeze
- Chart.js documentation: https://www.chartjs.org/docs/latest/
- SQLite documentation: https://sqlite.org/docs.html
