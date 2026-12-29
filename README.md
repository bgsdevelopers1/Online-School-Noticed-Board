# Online-School-Noticed-Board

PHP-based Online School Notice Board application configured to run on **Render** (via Docker + PHP 8.2 Apache) with **Cloudflare D1** as the database backend.

## Architecture

- **Web App**: PHP 8.2 + Apache (`Dockerfile`) serving `Online School Noticed Board/onliine_school_management_system/`
- **Database**: Cloudflare D1 SQLite database (`Online-School-Noticed-Board`) accessed over the Cloudflare D1 REST API from [`connection.php`](Online%20School%20Noticed%20Board/onliine_school_management_system/connection.php)
- **Schema & Migration**: [`db/schema_d1.sql`](db/schema_d1.sql) and [`scripts/init_d1.mjs`](scripts/init_d1.mjs)

## Environment Variables

Set these in Render (**Environment** tab, or via `render.yaml` Blueprint):

| Variable | Description |
| --- | --- |
| `CLOUDFLARE_ACCOUNT_ID` | Cloudflare Account ID (`0dbcbea290a6e9dcba8f629175c05f58`) |
| `CLOUDFLARE_D1_DATABASE_ID` | Cloudflare D1 Database ID (`8dbe2e48-6d22-4b99-8c8c-e924c2d8ccf3`) |
| `CLOUDFLARE_D1_DATABASE_NAME` | Database name (`Online-School-Noticed-Board`) |
| `CLOUDFLARE_API_TOKEN` | Cloudflare API token with D1 edit permissions (kept secret, not committed to Git) |

## Deploying on Render

1. Push this repository to GitHub.
2. On Render, click **New +** -> **Blueprint** (or **Web Service** with **Docker** runtime) and select this repository.
3. Add `CLOUDFLARE_API_TOKEN` in Render's Environment Variables.
4. Deploy! Verify database connectivity at `/health.php`.

## Database Initialization

To re-run schema creation and seed data against Cloudflare D1:

```bash
cp .env.example .env
# Fill CLOUDFLARE_API_TOKEN in .env
node scripts/init_d1.mjs
```

## Default Accounts

- **Admin Panel** (`/admin/login.php`): `admin@gmail.com` / `admin`
- **Sample User** (`/index.php?option=login`): `john@gmail.com` / `12345`
