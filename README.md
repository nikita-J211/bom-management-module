# BOM Management Module

Laravel 12 application for Bill of Materials (BOM) ingestion, inventory validation, purchase intent generation, and material allocation — built for the Sr. PHP Laravel Developer technical assignment.

## Features

- **BOM Upload** — `.xls`, `.xlsx`, `.csv` with validation; supports reference layouts **BOM_REV_1** and **BOM_REV_2** (auto-detected header row)
- **Immutable line items** — read-only UI badge; updates/deletes blocked at model observer level
- **Versioned BOMs** per project with timestamps
- **Background inventory check** — `ProcessBomInventoryJob` on database queue with UI polling
- **Purchase intents** — auto-created for partial/out-of-stock lines, grouped in intent batches; email + database notifications to Purchase Dept
- **Material allocation** — reserves stock for in-stock/partial lines; notifies assignee departments
- **Audit trail** — uploads, inventory results, intents, allocations
- **REST API** — Sanctum token auth (`/api/*`)
- **RBAC** — Admin, Purchase Dept, Engineer, Store Manager (Spatie Permission)

## Requirements

- PHP 8.2+ with extensions: **openssl**, **pdo_mysql**, **mbstring**, **zip**, **gd** (required by PhpSpreadsheet)
- MySQL 5.7+ / MariaDB
- Composer, Node.js (optional, for Vite assets)
- Queue worker for background processing

### Enable PHP extensions (XAMPP)

In `D:\xampp\php\php.ini`, uncomment:

```ini
extension=zip
extension=gd
```

Restart Apache after changes.

## Setup

```bash
cd d:\xampp\htdocs\bom-project
composer install
cp .env.example .env   # if needed
php artisan key:generate
```

Create MySQL database (matches `.env`):

```sql
CREATE DATABASE bob CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Update `.env`:

```env
DB_DATABASE=bob
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
```

Run migrations and seed demo data:

```bash
php artisan migrate --seed
```

Start the app and queue worker (two terminals):

```bash
php artisan serve
php artisan queue:work --tries=3
```

Open http://127.0.0.1:8000

## Test credentials

| Role           | Email               | Password  |
|----------------|---------------------|-----------|
| Admin          | admin@bom.local     | password  |
| Purchase Dept  | purchase@bom.local  | password  |
| Engineer       | engineer@bom.local  | password  |
| Store Manager  | store@bom.local     | password  |

## Sample BOM files

- Template: `public/samples/BOM_Template.csv`
- Reference files (assignment): `storage/app/BOM_REV_1.xls`, `storage/app/BOM_REV_2.xlsx`

Upload either reference file or the CSV template from **Upload BOM** after logging in as Admin or Engineer.

## Queue worker

Inventory processing runs asynchronously:

```bash
php artisan queue:work database --tries=3 --timeout=120
```

For development, `composer dev` runs server + queue + logs + Vite together.

Ensure `jobs` table exists (`php artisan queue:table && php artisan migrate` if missing).

## API usage

```bash
# Login
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@bom.local","password":"password"}'

# Upload BOM (use token from login)
curl -X POST http://127.0.0.1:8000/api/boms/upload \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "project_id=1" \
  -F "bom_file=@public/samples/BOM_Template.csv"

# Poll status
curl http://127.0.0.1:8000/api/boms/1/status \
  -H "Authorization: Bearer YOUR_TOKEN"
```

See `postman/BOM-API.postman_collection.json` for full endpoints.

## Project structure (high level)

```
app/Services/Bom/          # Parser, upload
app/Services/Inventory/    # Matching, processor
app/Services/Procurement/  # Intents, allocations
app/Jobs/                  # ProcessBomInventoryJob
database/migrations/       # Normalized schema
database/seeders/          # Roles, users, inventory samples
```

## Submission notes

- **Hosting**: Deploy to any PHP host (shared hosting, Laravel Forge, Railway, etc.). Netlify is static-only; use Render, Railway, or shared PHP hosting for Laravel.
- **GitHub**: Push to a private repo and grant reviewer access.
- **Loom**: Record upload → queue processing → intents → allocations walkthrough.

## License

MIT — assignment demonstration project.
