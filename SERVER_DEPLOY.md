# Deploy Warcry CMS to your game server (SSH)

Use this when the CMS runs on the **same machine** as AzerothCore (or can reach its MySQL).

Your SSH alias (from `~/.ssh/config`):

```text
Host Doctorwow
    HostName 89.32.249.105
    User root
```

---

## Overview

| Database | Purpose | Typical name |
| -------- | ------- | -------------- |
| `warcry` | CMS only (news, store, settings) | separate DB |
| `acore_auth` | Game logins (AzerothCore) | shared with worldserver |
| `acore_characters` | Armory / realm data | shared with worldserver |

The CMS **must** point `authentication.local.php` at `acore_auth` and `realms.custom.php` at `acore_characters` + your realm IP/port.

---

## Step 1 — Upload files from Windows

In **PowerShell on your PC** (not on the server):

```powershell
cd d:\doctorwow
.\scripts\sync-to-server.ps1
```

Default remote path: `/var/www/warcry` on host `Doctorwow`.

Custom host/path:

```powershell
$env:WARCRY_SSH_HOST = "Doctorwow"
$env:WARCRY_REMOTE_PATH = "/var/www/warcry"
.\scripts\sync-to-server.ps1
```

Or manually with `scp`:

```powershell
scp -r "d:\doctorwow\WarcryCMS-V2-main" Doctorwow:/var/www/warcry
```

Do **not** upload `*.local.php` from your PC (local dev passwords). Create configs on the server instead.

---

## Step 2 — On the server: install web stack

SSH in:

```bash
ssh Doctorwow
```

### Debian/Ubuntu

```bash
apt update
apt install -y nginx php-fpm php-mysql php-mbstring php-xml php-curl php-gd mariadb-client unzip
```

### Find your AzerothCore MySQL settings

**Docker:**

```bash
docker ps
docker exec -it ac-database mysql -uroot -p -e "SHOW DATABASES;"
```

**Bare metal:** check `/etc/mysql/` or your AC install’s `worldserver.conf` / `authserver.conf` for DB host, user, password.

Typical Docker defaults:

| Setting | Value |
| ------- | ----- |
| Host | `127.0.0.1` |
| Port | `3306` |
| User / pass | `root` / `password` (change if you customized) |
| Auth DB | `acore_auth` |
| Characters DB | `acore_characters` |
| Realm port | `8085` (worldserver) |

---

## Step 3 — Create CMS database

```bash
mysql -h 127.0.0.1 -P 3306 -u root -p <<'SQL'
CREATE DATABASE IF NOT EXISTS warcry CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'warcry'@'localhost' IDENTIFIED BY 'CHANGE_ME_STRONG_PASSWORD';
GRANT ALL ON warcry.* TO 'warcry'@'localhost';
FLUSH PRIVILEGES;
SQL

mysql -h 127.0.0.1 -P 3306 -u warcry -p warcry < /var/www/warcry/_SQL\&Guide/Warcry_Database.sql
```

Also run payment migration if you use gateways:

```bash
mysql -h 127.0.0.1 -P 3306 -u warcry -p warcry < /var/www/warcry/_SQL\&Guide/payment_gateways_migration.sql
```

---

## Step 4 — Server config files

On the server:

```bash
cd /var/www/warcry/configuration
cp database.local.example.php database.local.php
cp authentication.docker.example.php authentication.local.php
cp realms.docker.example.php realms.custom.php
nano database.local.php
nano authentication.local.php
nano realms.custom.php
nano local.php
```

### `database.local.php` (CMS DB)

```php
$config['DatabaseHost'] = '127.0.0.1';
$config['DatabasePort'] = '3306';
$config['DatabaseUser'] = 'warcry';
$config['DatabasePass'] = 'CHANGE_ME_STRONG_PASSWORD';
$config['DatabaseName'] = 'warcry';
```

### `authentication.local.php` (game auth)

```php
$auth_config['DatabaseHost'] = '127.0.0.1';
$auth_config['DatabasePort'] = '3306';
$auth_config['DatabaseUser'] = 'root';
$auth_config['DatabasePass'] = 'YOUR_ACORE_MYSQL_PASSWORD';
$auth_config['DatabaseName'] = 'acore_auth';
```

### `realms.custom.php` (armory + realm status)

Edit `address` to your **public game IP or domain** (what players put in realmlist), not `127.0.0.1`:

```php
'address' => '89.32.249.105',   // or wow.yourdomain.com
'port'    => '8085',
```

Character DB block should match auth (host, user, pass, `acore_characters`).

### `local.php` (site URL)

If the site is at `https://wow.example.com` (document root = `/var/www/warcry`):

```php
$config['BaseURL'] = 'https://wow.example.com';
$config['StyleFolderURL'] = '/template/style/';
$config['DEBUG'] = false;
```

If the folder is a subpath, e.g. `https://example.com/warcry`, set `BaseURL` accordingly.

---

## Step 5 — Nginx site

```bash
cp /var/www/warcry/scripts/deploy/nginx-warcry.conf.example /etc/nginx/sites-available/warcry
nano /etc/nginx/sites-available/warcry
# Set server_name and root path

ln -sf /etc/nginx/sites-available/warcry /etc/nginx/sites-enabled/
nginx -t && systemctl reload nginx
```

Ensure PHP-FPM socket matches your distro (`php8.2-fpm.sock` vs `php8.1-fpm.sock`).

Permissions:

```bash
chown -R www-data:www-data /var/www/warcry/cache /var/www/warcry/admin/tempUploads
chmod -R 775 /var/www/warcry/cache /var/www/warcry/admin/tempUploads
```

---

## Step 6 — Create admin in game auth

From the server (uses `authentication.local.php`):

```bash
cd /var/www
php warcry/../scripts/create-admin.php --username=ADMIN --password='YourSecurePass123'
```

If `create-admin.php` is only on your PC repo root:

```bash
php /path/to/doctorwow/scripts/create-admin.php --username=ADMIN --password='YourSecurePass123'
```

Admin panel: `https://YOUR_DOMAIN/admin/login.php`

---

## Step 7 — Verify

1. Open the site — homepage loads, no DB errors.
2. **Register** — new row in `acore_auth.account`.
3. Log in with that account — same credentials work in the WoW client (after realmlist points to your realm).
4. **Armory** — shows characters from `acore_characters`.
5. Realm status — green if worldserver is up on `address:8085`.

---

## Firewall

Open for players:

- **80 / 443** — website
- **8085** (or your realm port) — game worldserver
- **3724** — authserver (if separate)

MySQL **3306** should stay **localhost only**, not public.

---

## Quick reference: what connects to what

```text
Browser → Nginx → PHP (Warcry CMS)
                    ├─ warcry DB        (CMS data)
                    ├─ acore_auth       (login / register)
                    └─ acore_characters (armory, per realm)

WoW client → authserver:3724 + worldserver:8085
```

---

## Troubleshooting

| Problem | Fix |
| ------- | --- |
| White page / 500 | `tail -f /var/log/nginx/error.log`; enable `$config['DEBUG'] = true` briefly in `local.php` |
| Cannot connect to database | Wrong port (3306 vs socket), firewall, or credentials in `*.local.php` |
| Login works on site but not in game | Account must exist in `acore_auth`; password hash is SRP/sha1 — use CMS register or `create-admin.php` |
| Armory empty | `realms.custom.php` characters DB credentials; realm id must match AC |
| Realm offline | `address`/`port` in `realms.custom.php`; worldserver running; firewall |

---

## Optional: run setup script on server

After upload:

```bash
bash /var/www/warcry/scripts/deploy/server-setup.sh
```

Interactive prompts for DB passwords and domain (see script).
