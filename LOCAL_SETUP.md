# Local development (doctorwow / Warcry CMS)

## Quick start

1. **MySQL** must be running (this machine uses port **3307**, not 3306).
2. Start the site:

   ```powershell
   cd d:\doctorwow
   .\scripts\start-dev.ps1
   ```

3. Open **http://127.0.0.1:8888** in your browser.

Default port is **8888** so it does not clash with 8000, 8080, etc. Use another port:

```powershell
$env:WARCRY_PORT = "9090"
.\scripts\start-dev.ps1
```

## Database (already set up on this machine)

| Setting  | Value              |
| -------- | ------------------ |
| Host     | 127.0.0.1          |
| Port     | 3307               |
| Database | warcry             |
| User     | warcry             |
| Password | warcry_local_dev   |

Schema file: `WarcryCMS-V2-main/_SQL&Guide/Warcry_Database.sql`

Re-import:

```cmd
mysql -h 127.0.0.1 -P 3307 -u warcry -pwarcry_local_dev warcry < "WarcryCMS-V2-main\_SQL&Guide\Warcry_Database.sql"
```

## Config files (gitignored)

Copy examples and edit for your PC:

- `configuration/database.local.php` ← from `database.local.example.php`
- `configuration/authentication.local.php` ← AzerothCore `auth` database
- `configuration/local.php` ← `BaseURL`, debug flags

## Push to GitHub

```powershell
cd d:\doctorwow
git init
git add .
git commit -m "Initial local Warcry CMS setup"
git remote add origin https://github.com/YOUR_USER/YOUR_REPO.git
git push -u origin main
```

Do **not** commit `*.local.php` files (they are in `.gitignore`).

## Auth database (local stub)

A minimal `auth` database was created so the site loads without a game server:

```powershell
Get-Content -LiteralPath 'WarcryCMS-V2-main\_SQL&Guide\Auth_Stub_Local.sql' -Raw | mysql -h 127.0.0.1 -P 3307 -u root
```

## Admin account

Created for local use:

| Field | Value |
| ----- | ----- |
| Username | `ADMIN` |
| Password | `Admin123!` |
| Admin URL | http://127.0.0.1:8888/admin/login.php |
| Admin gate code | `Admin` (first screen, if prompted) |

Create another admin:

```powershell
php scripts/create-admin.php --username=MYNAME --password=MyPass123
```

## Connect to AzerothCore Docker

1. Start **Docker Desktop**, then start your AzerothCore stack (`docker compose up -d`).
2. Apply Docker database settings:

   ```powershell
   .\scripts\use-docker-databases.ps1
   ```

   This copies `authentication.docker.example.php` → `authentication.local.php` and `realms.docker.example.php` → `realms.custom.php`.

3. Default Docker DB (from typical `docker-compose.yml`):

   | Setting | Value |
   | ------- | ----- |
   | Host | `127.0.0.1` |
   | Port | `3306` (container mapped port) |
   | User / pass | `root` / `password` |
   | Auth DB | `acore_auth` |
   | Characters DB | `acore_characters` |
   | World port (realm status) | `8085` |

4. Run `php scripts/create-admin.php` again **after** switching to Docker auth if you want the same admin in `acore_auth` (or register on the site).

**Note:** CMS data stays in the `warcry` database on port **3307**. Only game auth/characters use Docker MySQL on **3306**.

Edit `configuration/authentication.docker.example.php` if your compose uses different passwords or database names.
