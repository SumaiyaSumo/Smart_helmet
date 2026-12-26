# Team software handoff — updated November 4, 2026

Start with [START-HERE.md](START-HERE.md).

# NexByte — Smart Safety Helmet software

NexByte CSE299 group project: a PHP/MySQL web application for worker safety monitoring.
[Live website](https://nexbyte.alwaysdata.net/) · [Setup guide](START-HERE.md) · [Database schema](docs/DATABASE-SCHEMA.md) · [Architecture](docs/architecture.md) · [Deployment](docs/architecture.md#deployment-boundary)

**Status:** web portal deployed; dashboard, ingestion, and worksite-based emergency search are implemented. Optional Gemini RAG recommendations use a server-side API key. Hardware firmware is not included.

Start with [START-HERE.md](START-HERE.md). See the [Alwaysdata hosting layout](docs/architecture.md#deployment-boundary).

For XAMPP/phpMyAdmin setup, see [the XAMPP guide](docs/XAMPP-SETUP.md).

## Technology stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+, MySQLi, cURL and prepared queries |
| Database | XAMPP MariaDB 10.4.28 locally; MariaDB 11.8 on Alwaysdata |
| Interface | HTML, CSS, JavaScript, vendored Tabler assets and Chart.js |
| Data tools and tests | Python 3, PHP CLI, unittest |
| Hosting | Alwaysdata, PHP 8.4, Apache routing, HTTPS |

## Implemented software

- Role-based admin and supervisor login, logout, sessions, and CSRF protection.
- Admin management of supervisors, workers, helmets, and current assignments; deletion of unlinked workers/supervisors.
- One permanent admin account, protected by a database unique index and triggers.
- Supervisor access restricted to assigned workers, readings, alert history and acknowledgment.
- API-key-protected JSON ingestion, input validation, sensor storage and hazard alerts.
- Dashboard polling and SAFE/DANGER/OFFLINE/UNKNOWN status, including stale readings.
- Worksite-based emergency search ranks nearby Dhaka hospitals and ambulance listings; optional Gemini RAG retrieves emergency records and generates a short recommendation; source-reviewed emergency phone numbers are shown from the local directory.
- PHP portal deployed on Alwaysdata with MariaDB, HTTPS, and a public allowlist router.

## Structure

`admin/`, `supervisor/`: role pages. `actions/`: form handlers.
`common/`: authentication, shared queries and page layout. `assets/`: UI and vendored licenses.
`api/`: endpoints, simulator and API checks. `config/`: connection helper and current fresh-install schema.
`database/`: historical baseline/migrations and labeled demo SQL. `datasets/`: actual importer inputs and provenance.
`tools/`: local account setup and data tools. `tests/`: validation and workflow checks.
`docs/`: software and database documentation. Personal reports, proposals and reference documents are excluded from this handoff.
`deployment-examples/`: credential-free hosting configuration. Local `deployment/` is private and ignored by Git.

## Runtime behavior and limits

Worker records are not login accounts. A worker's current supervisor controls access; historical assignments are not tracked.
Dates are stored as UTC. A fresh reading with no hazard and helmet_worn=true is SAFE; explicit hazards are DANGER;
readings older than 60 seconds are OFFLINE with their last-known state. Missing or incomplete data is UNKNOWN.
Worksite filtering stays within each supervisor’s assigned workers. Only acknowledged alerts enter history; acknowledgment never changes safety status.
Worker coordinates are removed. Battery is not shown; optional ingestion/storage remains reserved for later.
Worker details include three Chart.js graphs of the latest 60 sensor readings.
The dashboard polls every five seconds. Retried ingestion requests are not deduplicated.
The active databases were reset to admin-only on October 30, 2026; sample telemetry is not loaded. This repository does not include firmware. Emergency search currently covers Dhaka only; map listings are unverified and may be incomplete.

This is the current implementation, not a claim of production certification. XAMPP and Alwaysdata use a private, conflict-detecting background sync on this Mac; see [sync operation and limits](docs/DATABASE-SYNC.md).
Database exports and live credentials are not included in Git.

## Project documentation and attribution

This package contains the implemented software. Personal reports, proposals, presentations and research reference files are not included.
The interface uses vendored Tabler assets and Chart.js; its license is retained under assets/vendor/tabler/. Chart.js 4.4.9 and its MIT license are vendored under assets/vendor/chartjs/.
Dataset provenance and licensing are documented under datasets/.
This repository documents the software implementation of a group project; it does not claim sole authorship of all research or assets.

## Development and deployment

See [START-HERE.md](START-HERE.md) for local setup and verification.
See the [Alwaysdata hosting layout](docs/architecture.md#deployment-boundary) and [deployment files](deployment-examples/alwaysdata/).
The repository remains private. The live demo is linked above; no credentials are published here.
