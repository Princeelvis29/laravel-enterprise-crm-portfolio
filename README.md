# ARKTECH Enterprise CRM Lab

An independently implemented Laravel enquiry-to-sales pipeline. This portfolio edition uses fictional contacts and organizations to illustrate the types of business workflow problems ARKTECH SOLUTIONS solves. It contains no customer source code, records, integrations or credentials.

## Engineering focus

- Session authentication, password hashing and login throttling.
- Manager and assigned-agent authorization enforced on both list queries and individual records.
- Filterable, paginated enquiries and role-scoped pipeline metrics.
- Manager-led assignment of new enquiries; agents can update their assigned records only.
- Transactional status changes and attributed activity notes.
- Responsive server-rendered Blade views and SQLite persistence.

```mermaid
flowchart LR
  U[Manager or agent] --> R[Authenticated routes]
  R --> C[Lead controller]
  C --> A[Role and ownership checks]
  A --> D[(SQLite leads and activities)]
  C --> V[Blade dashboard]
```

## Run locally

Requirements: PHP 8.3+, Composer 2, PHP SQLite/PDO, mbstring, XML and the framework's standard extensions. Keep this lab bound to loopback; do not deploy its seeded credentials.

1. From the repository root: `composer install`
2. Copy `.env.example` to `.env` (only if it does not exist).
3. Run `php artisan key:generate` for a newly created local environment.
4. Create the empty file `database/database.sqlite` if missing.
5. Run `php artisan migrate --seed`.
6. Start `php artisan serve --host=127.0.0.1 --port=8081` and visit http://127.0.0.1:8081.

Windows PowerShell:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env; php artisan key:generate }
if (-not (Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8081
```

## Demo flow

Local-only accounts (fictional password for all: `LocalDemoOnly!2026`).

| Account | Role |
| --- | --- |
| manager@example.test | Manager, all enquiries |
| agent@example.test | Assigned agent |
| agent2@example.test | Second assigned agent |

1. Sign in as manager, inspect pipeline totals and create an enquiry assigned to Demo Agent.
2. Sign out, sign in as the agent, update the enquiry to qualified and add a note.
3. Confirm the second agent's records do not appear in this workspace; direct access is forbidden.
4. Sign back in as manager and review the activity history.

## Verification

Run `composer test` (PHPUnit, isolated SQLite in memory). Tests cover authentication, creation, access isolation, assignment protection, status and audit changes, invalid status and filter behavior. GitHub Actions installs dependencies, runs PHP syntax checks and executes the feature suite. Validated on Windows using PHP 8.3.38, Laravel 12.78.0, Composer 2.11.4 and Laravel Herd. All 9 automated tests and 34 assertions passed. Manual browser validation confirmed manager and agent workspaces, enquiry creation, assignment, scoped record visibility, filtering, manager-led status updates and attributed activity history. Composer audit reported no vulnerability advisories at validation time.

## Scope and trade-offs

The sample intentionally omits live email, attachments, multi-tenancy, customer-data imports and production identity provisioning. The local-only route middleware prevents accidental exposure in production mode, but this is not a production security certification. Review session settings, rate limits, concurrency, backups and additional deployment requirements before adapting the design to a real service. No open-source license is granted by this demonstration.


## Laravel Herd alternative

On Windows with Herd running, execute `herd link arktech-career-crm` from the repository root and visit http://arktech-career-crm.test. This is a local demonstration only.
