# Devaura-LMS (UBNHS-LMS)

**QR Code-Integrated Library Management System** for **Upper Bicutan National High School (UBNHS)**.

Built by **Group 1 — Devaura** (PUP Taguig):
- **Ramon Anthony V. Dela Fuente** — Sole backend editor. [Backend rules](docs/BACKEND_RULES.md)
- **Shaina Cuevas** — Sole frontend editor. [Frontend rules](docs/UI_RULES.md)
- **Kyle E. Mata** — Document Analyst / Database Developer
- **Kristine P. Salazar** — Project Manager / Quality Assurance

---

## Tech Stack
- **Backend:** PHP 8.4+, Laravel 13
- **Frontend:** Blade, Bootstrap 5, JavaScript (ES6+) — local assets under `public/vendor/` for offline operation
- **Database:** MySQL 8.4+ (`devaura_lms`)
- **Local Environment:** Laragon 6.0.0 (`http://localhost:8000`)
- **Key Packages:** `spatie/laravel-permission`, `spatie/laravel-activitylog`, `milon/barcode`, `barryvdh/laravel-dompdf`, `maatwebsite/excel`

---

## Core Features
- **7-Role RBAC:** `superadmin` (Head Librarian), `admin` (Assigned Teacher), `staff` (Student Staff), `student`, `faculty`, `visitor`, and `maintenance`. The Head Librarian adds Student and Faculty accounts individually or by import and is the only role with Archive access. The Head Librarian and Admins can add books. Existing pending accounts can still verify their email.
- **Book Inventory & Archiving:** Digital catalog with stock counts, real-time availability, unique QR codes, soft-delete archiving, and QR-verified inventory audits.
- **Personnel schedules:** Assigned teachers and student staff can view their shifts. Schedule managers can add, edit, or remove shifts within their assigned permissions.
- **Sprint 5 development** adds role-scoped dashboards, personal transaction history, Operational Reports, and Audit Trail. See [Sprint Status](docs/SPRINT_STATUS.md) for release scope and team QA.

---

## Local Setup (Laragon 6.0.0)

Open the intended checkout in VS Code. Confirm its repository root, branch, and working tree in the integrated terminal before editing, pulling, or starting localhost. Follow the [repository working agreement](AGENTS.md) and [team workflow](docs/TEAM_WORKFLOW.md).

1. Clone the repository and install dependencies:
   ```bash
   git clone https://github.com/rmnthny/DevAura-LMS.git
   cd DevAura-LMS
   composer install
   ```
2. For a fresh checkout, copy `.env.example` to `.env`. Initialize the app key and configure your MySQL database (`devaura_lms`):
   ```bash
   cp .env.example .env
   php artisan library:ensure-app-key
   ```
3. Enable the PHP MySQL, GD, and Zip extensions. Run the migrations and seed the library settings:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
4. Start the web server and queue workers:
   ```bash
   composer dev
   ```

Rerunning `composer setup` keeps the existing app key. Rerunning `php artisan db:seed` keeps saved grants for editable roles. Use the Role Permissions Matrix to reset their grants to defaults.

On this Laragon setup, start its MySQL instance on port 3307 before running composer dev. The dev command checks the configured database first. Run `php artisan library:check-database` to check the connection on its own.

### Local services

| Service | Local address or command |
| --- | --- |
| Staff and member application | `http://localhost:8000` |
| Public attendance kiosk | `http://127.0.0.1:8001/kiosk` |
| Web servers and queue workers | `composer dev` |
| Due and overdue reminder scheduler | `php artisan schedule:work` in a separate terminal |

The table shows the default two-port setup. For the PostOral single-port Laragon setup, set `APP_URL=http://localhost:8000` and `KIOSK_URL=http://kiosk.localhost:8000`, then run `php artisan serve --host=127.0.0.1 --port=8000 --tries=1`. Open the kiosk at `http://kiosk.localhost:8000/kiosk` in its dedicated browser profile. The defense walkthrough and PHPUnit configuration use the two-port setup.

Set `DB_PORT` to the port used by your MySQL instance. The example configuration uses 3306. The team's Laragon setup uses 3307. Configure mail in your local environment. Use synthetic recipients for SMTP QA.

### Tests

Create a separate MySQL database named `devaura_lms_test` on your local MySQL server (port `3307` on the team Laragon setup when a separate Windows `MySQL80` service occupies `3306`, or `3306` on a default MySQL install).

1. Copy `.env.testing.example` to `.env.testing` (kept untracked in `.gitignore`) and generate a testing key:
   ```bash
   cp .env.testing.example .env.testing
   php artisan key:generate --env=testing
   ```
   Set `DB_HOST`, `DB_PORT`, `DB_USERNAME`, and `DB_PASSWORD` in `.env.testing` to match the MySQL server that hosts `devaura_lms_test` (or omit `.env.testing` and supply those variables via `.env` or your shell environment).
2. Run the suite:
   ```bash
   php artisan test --compact
   ```

`phpunit.xml` forces `DB_CONNECTION=mysql` and `DB_DATABASE=devaura_lms_test`, and `tests/TestCase.php` aborts immediately if the configured database is not `devaura_lms_test` or if MySQL is unreachable at the configured `DB_HOST:DB_PORT`.

**CI differences:** [`.github/workflows/ci.yml`](.github/workflows/ci.yml) starts a MySQL 8.4 service container with `devaura_lms_test`, copies `.env.example` to `.env`, and injects `DB_HOST`, `DB_PORT`, `DB_USERNAME`, and `DB_PASSWORD` via job environment variables without creating `.env.testing`.

### Bulk imports

Use `composer dev` for localhost to start the staff web server, public attendance kiosk, import listener, and welcome email worker together.

The public kiosk runs at `http://127.0.0.1:8001/kiosk` locally. If you start the staff server with `php artisan serve`, start the kiosk in another terminal with `php artisan serve --host=127.0.0.1 --port=8001 --tries=1`. Set `KIOSK_URL` to the dedicated kiosk origin in a deployment and direct that origin to Laravel. Use a separate browser profile on the public terminal so its browser history and tabs start without a staff session.
Small imports of up to 20 members or 20 book copies finish during the upload request.
Larger imports use the configured queue. Welcome emails use a separate queue so an SMTP delay does not
hold up account creation. Email jobs are saved with the accounts and become available after commit.
If you run `php artisan serve` separately with `QUEUE_CONNECTION=database`, run
`php artisan queue:work` for imports and `php artisan queue:work member-mail` for welcome and library notification emails.
Enable PHP's `zip` extension in Laragon for XLSX imports and templates, then restart the existing web server.
The Head Librarian imports official Student and Faculty records from Members. The Head
Librarian and Assigned Teachers can import books from Books.
Upload an Excel workbook (`.xlsx` or `.xls`) with one worksheet or a CSV file (`.csv`).
Each import supports up to 2,000 data rows and 5 MB. Download an Excel or CSV template
from Members or Books. Keep the headers in the first row. The Excel templates include column notes
and format member references and ISBNs as text to preserve leading zeros.
Configure the SMTP mailer for welcome delivery. Temporary passwords are not sent through the log mailer.
For a fresh installation with no Head Librarian, an authorized operator can run
`php artisan library:bootstrap-head 1234567 --from=first-head.csv`. The file must use the
member template and contain only the designated Faculty record. Replace the sample
employee number with the matching value from that official record.

---

## Circulation and Notifications

Library personnel can check out a book by entering QR values or searching for the borrower and copy. Laravel assigns a due date three calendar days after checkout in Manila time. Open overdue loans prevent new checkout. Staff can record a normal return, damage, or loss.

The member inbox records account and circulation notices. The mail worker sends the corresponding emails. The scheduler finds due and overdue loans.

## Project Documentation

See the [documentation index](docs/README.md) for contribution rules, the defense walkthrough, and the sprint archive.
