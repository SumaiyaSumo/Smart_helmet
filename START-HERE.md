# Team setup guide — latest software handoff

Updated November 2, 2026. This is a source-code handoff, not a copy of the live database or your teammate's personal machine configuration.

## Included software

The package includes the current PHP pages/actions, assets and Chart.js, seven-table SQL schema, migration history, XAMPP connection example, supervisor/worker/helmet management, tests, API ingestion/simulator, directory utilities, private CLI synchronization implementation and credential-free hosting examples. Hardware firmware is not implemented here. Emergency search is available on worker details using registered Dhaka worksites and bundled OpenStreetMap listings; Gemini RAG recommendations use a server-side Gemini API key. Nearby results and reviewed hotline numbers remain available when Gemini is not configured or available.

The active databases were reset on October 30 while preserving their admins; later team-created records may now exist. This package intentionally contains no live records, account passwords, SSH keys or database exports. SQL examples and optional demo files are not a live-data snapshot.

## Install on your own machine

1. Install XAMPP (PHP 8.2+ with mysqli, mbstring and cURL; MariaDB/MySQL), plus Python 3 for utilities/tests. No npm build is needed for the website. Start Apache and MySQL.
2. Open phpMyAdmin. Import `config/schema.sql` at server level only if `smart_helmet` does not exist. It creates the current seven tables. Do not import `database/schema.sql` or rerun migrations on top of the fresh schema; those files document historical upgrades.
3. Copy `config/local.php.example` to `config/local.php`. Set your own database host, port, socket, username and password. The example uses the original Mac's XAMPP socket and port 3307; your installation may use port 3306. On Windows use host `127.0.0.1` and `socket => null`. Environment variables `HELMET_DB_*` override the file.
4. Choose one account setup below. Keep your generated credentials private.
5. From this folder run `php -S 127.0.0.1:8299 router.php` and open http://127.0.0.1:8299/. On macOS you may use `/Applications/XAMPP/xamppfiles/bin/php` if PHP is not on PATH.

### Blank installation with one admin

After importing the schema, insert the first record in `users` through phpMyAdmin: set your own name/email, `role = admin`, and a PHP `password_hash()` result in `password_hash`. Leave `user_id` and `created_at` at their defaults and leave generated `admin_slot` alone. Do not use a plaintext password, MD5 or a MySQL hashing function. The admin form then creates supervisors and hashes their passwords automatically. See [record management](docs/MANAGE-RECORDS.md).

### Optional local demonstration

For a disposable local development database only, run `php tools/setup_demo.php`. It creates an admin, a supervisor, sample workers and helmets; generated credentials go into `.local-credentials.json`. This is not an admin-only setup. Do not run it against the live website or an existing synchronized database.

### Optional gateway simulation

Generate a new local key with:

```sh
php -r 'file_put_contents("api/.api-key", bin2hex(random_bytes(32))); chmod("api/.api-key", 0600);'
```

With the local server running and the demo helmet registered, run `python api/simulate_gateway.py --event sos` from the project root. The simulator sends a reading for `DEMO-H01` to `http://127.0.0.1:8299/api/readings` using the key in `api/.api-key`. Run the same command with `--help` for the available events. A local key does not grant access to the hosted API.

Emergency directory data supports nearby hospital and ambulance search. To enable Gemini RAG, set `gemini_api_key` in the ignored `config/local.php` or provide `HELMET_GEMINI_API_KEY` in the environment. Run `python ai_service/build_vector_index.py` from the project root to build the index. Never commit or share the key.

## Database and deployment references

- [Current schema and diagram mapping](docs/DATABASE-SCHEMA.md)
- [XAMPP setup and troubleshooting context](docs/XAMPP-SETUP.md)
- [Worker/supervisor management and fixed admin](docs/MANAGE-RECORDS.md)
- [Synchronization behavior and limits](docs/DATABASE-SYNC.md)
- [Alwaysdata hosting layout](docs/architecture.md#deployment-boundary) and [deployment files](deployment-examples/alwaysdata/)

Some reference guides describe the original Mac and its private backup/service paths. Those paths and files are not included in this package. Use your own local configuration. The original Mac's background synchronization is not installed or enabled by copying this folder. Its private configuration, baseline, journal and LaunchAgent are excluded. Do not connect a new team database to production synchronization without a reviewed baseline and authorized credentials.

The live site is https://nexbyte.alwaysdata.net/. Team access must be arranged separately. Never import fresh schemas, demo data or historical exports into the existing hosted database. Use the isolated wrapper in the deployment examples; do not expose the entire source folder as an Apache document root.

## Verification

Use a disposable development database, never production. Put PHP and mysql on PATH. Isolated database tests require permission to create/drop their randomly named test databases; set `HELMET_TEST_SOCKET` for your XAMPP socket. `test_portal.py` expects the local server to be running; workflow tests also require locally generated credentials. Browser tests additionally require Node, Playwright and Chromium.

Pure synchronization checks, without any database or hosted access:

```sh
python3 -m unittest discover -s tests -p test_sync_merge.py -v
python3 -m unittest discover -s tests -p test_sync_recovery.py -v
```

Personal files and credentials are excluded. `Drive` remains ignored by the project's Git repository.
