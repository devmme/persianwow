#!/usr/bin/env bash
# Run ON the Linux server after CMS files are in /var/www/warcry (or set WARCRY_ROOT).
set -euo pipefail

WARCRY_ROOT="${WARCRY_ROOT:-/var/www/warcry}"
CFG="${WARCRY_ROOT}/configuration"
SQL_DIR="${WARCRY_ROOT}/_SQL&Guide"

if [[ ! -f "${WARCRY_ROOT}/index.php" ]]; then
  echo "CMS not found at ${WARCRY_ROOT}"
  exit 1
fi

read -r -p "MySQL host [127.0.0.1]: " DB_HOST
DB_HOST="${DB_HOST:-127.0.0.1}"
read -r -p "MySQL port [3306]: " DB_PORT
DB_PORT="${DB_PORT:-3306}"
read -r -p "AzerothCore MySQL root/user: " AC_USER
read -r -s -p "AzerothCore MySQL password: " AC_PASS
echo
read -r -p "Auth database name [acore_auth]: " AUTH_DB
AUTH_DB="${AUTH_DB:-acore_auth}"
read -r -p "Characters database name [acore_characters]: " CHAR_DB
CHAR_DB="${CHAR_DB:-acore_characters}"
read -r -s -p "New warcry DB password (CMS only): " WARCRY_PASS
echo
read -r -p "Public realm address (IP or domain for players): " REALM_ADDR
read -r -p "Realm port [8085]: " REALM_PORT
REALM_PORT="${REALM_PORT:-8085}"
read -r -p "Site BaseURL (e.g. https://wow.example.com): " BASE_URL

echo "Creating warcry database and user..."
mysql -h "$DB_HOST" -P "$DB_PORT" -u "$AC_USER" -p"$AC_PASS" <<SQL
CREATE DATABASE IF NOT EXISTS warcry CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'warcry'@'localhost' IDENTIFIED BY '${WARCRY_PASS}';
GRANT ALL ON warcry.* TO 'warcry'@'localhost';
FLUSH PRIVILEGES;
SQL

echo "Importing CMS schema..."
mysql -h "$DB_HOST" -P "$DB_PORT" -u warcry -p"$WARCRY_PASS" warcry < "${SQL_DIR}/Warcry_Database.sql"
if [[ -f "${SQL_DIR}/payment_gateways_migration.sql" ]]; then
  mysql -h "$DB_HOST" -P "$DB_PORT" -u warcry -p"$WARCRY_PASS" warcry < "${SQL_DIR}/payment_gateways_migration.sql"
fi

mkdir -p "$CFG"
cat > "${CFG}/database.local.php" <<PHP
<?php
if (!defined('init_config')) { header('HTTP/1.0 404 not found'); exit; }
\$config['DatabaseHost'] = '${DB_HOST}';
\$config['DatabasePort'] = '${DB_PORT}';
\$config['DatabaseUser'] = 'warcry';
\$config['DatabasePass'] = '${WARCRY_PASS}';
\$config['DatabaseName'] = 'warcry';
\$config['DatabaseEncoding'] = 'utf8mb4';
PHP

cat > "${CFG}/authentication.local.php" <<PHP
<?php
if (!defined('init_config')) { header('HTTP/1.0 404 not found'); exit; }
\$auth_config['DatabaseHost'] = '${DB_HOST}';
\$auth_config['DatabasePort'] = '${DB_PORT}';
\$auth_config['DatabaseUser'] = '${AC_USER}';
\$auth_config['DatabasePass'] = '${AC_PASS}';
\$auth_config['DatabaseName'] = '${AUTH_DB}';
\$auth_config['DatabaseEncoding'] = 'utf8mb4';
PHP

cat > "${CFG}/realms.custom.php" <<PHP
<?php
if (!defined('init_config')) { header('HTTP/1.0 404 not found'); exit; }
\$realms_config[1] = array(
    'name'          => 'Main Realm',
    'descr'         => 'AzerothCore',
    'realm_type'    => 'Blizzlike',
    'expansion'     => 'Wrath of the Lich King',
    'rates'         => '1x',
    'website_note'  => '',
    'active'        => 1,
    'Database'      => array(
        'host'      => '${DB_HOST}',
        'port'      => '${DB_PORT}',
        'name'      => '${CHAR_DB}',
        'user'      => '${AC_USER}',
        'pass'      => '${AC_PASS}',
        'encoding'  => 'utf8mb4'
    ),
    'address'       => '${REALM_ADDR}',
    'port'          => '${REALM_PORT}',
    'soap_protocol' => 'http',
    'soap_address'  => '127.0.0.1',
    'soap_port'     => '7878',
    'soap_user'     => '',
    'soap_pass'     => '',
    'UPDATE_TIME'   => '10 minutes',
);
PHP

cat > "${CFG}/local.php" <<PHP
<?php
if (!defined('init_config')) { header('HTTP/1.0 404 not found'); exit; }
\$config['BaseURL'] = '${BASE_URL}';
\$config['StyleFolderURL'] = '/template/style/';
\$config['DEBUG'] = false;
PHP

chown -R www-data:www-data "${WARCRY_ROOT}/cache" "${WARCRY_ROOT}/admin/tempUploads" 2>/dev/null || true
chmod -R 775 "${WARCRY_ROOT}/cache" "${WARCRY_ROOT}/admin/tempUploads" 2>/dev/null || true

echo "Config written under ${CFG}/"
echo "Create admin: cd /var/www && php path/to/scripts/create-admin.php --username=ADMIN --password='YourPass'"
echo "Enable nginx site from scripts/deploy/nginx-warcry.conf.example"
