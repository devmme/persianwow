<?php
/**
 * Create a Warcry CMS admin account (auth + account_data + acp_permissions).
 *
 * Usage:
 *   php scripts/create-admin.php
 *   php scripts/create-admin.php --username=ADMIN --password=YourPass123 --email=admin@localhost
 */
$root = realpath(__DIR__ . '/../WarcryCMS-V2-main');
if ($root === false) {
    fwrite(STDERR, "WarcryCMS-V2-main folder not found.\n");
    exit(1);
}

chdir($root);
$_SERVER['HTTP_HOST'] = '127.0.0.1:8888';
$_SERVER['HTTPS'] = 'off';

require $root . '/engine/core.php';

$opts = getopt('', ['username:', 'password:', 'email:', 'display:']);
$username = isset($opts['username']) ? trim($opts['username']) : 'ADMIN';
$password = isset($opts['password']) ? (string)$opts['password'] : 'Admin123!';
$email = isset($opts['email']) ? trim($opts['email']) : 'admin@localhost';
$display = isset($opts['display']) ? trim($opts['display']) : 'Site Admin';

if (strlen($password) < 6) {
    fwrite(STDERR, "Password must be at least 6 characters.\n");
    exit(1);
}

$CORE = new CORE();
$DB = $CORE->DatabaseConnection();
$AUTH_DB = $CORE->AuthDatabaseConnection();

$userUpper = strtoupper($username);

$check = $AUTH_DB->prepare('SELECT `id` FROM `account` WHERE UPPER(`username`) = :u LIMIT 1');
$check->bindValue(':u', $userUpper, PDO::PARAM_STR);
$check->execute();
$existingId = $check->fetchColumn();
if ($existingId) {
    $accId = (int)$existingId;
    fwrite(STDERR, "Auth account exists (id {$accId}); completing CMS admin records...\n");
}

if (!isset($accId)) {
    $shaPass = sha1($userUpper . ':' . strtoupper($password));
    $now = date('Y-m-d H:i:s');
    $authInsert = $AUTH_DB->prepare(
        'INSERT INTO `account` (`username`, `sha_pass_hash`, `email`, `joindate`, `last_ip`, `expansion`, `recruiter`)
         VALUES (:username, :hash, :email, :joindate, :lastip, 2, 0)'
    );
    $authInsert->execute(array(
        ':username' => $userUpper,
        ':hash' => $shaPass,
        ':email' => $email,
        ':joindate' => $now,
        ':lastip' => '127.0.0.1',
    ));
    $accId = (int)$AUTH_DB->lastInsertId();
    if ($accId <= 0) {
        fwrite(STDERR, "Failed to create auth account.\n");
        exit(1);
    }
} else {
    $now = date('Y-m-d H:i:s');
}

$empty = '';
$country = 'US';
$status = 'active';
$event = 'NONE';
$realm = 1;

$webCheck = $DB->prepare('SELECT `id` FROM `account_data` WHERE `id` = :id LIMIT 1');
$webCheck->bindValue(':id', $accId, PDO::PARAM_INT);
$webCheck->execute();

if ($webCheck->rowCount() === 0) {
    $insert = $DB->prepare(
        'INSERT INTO `account_data`
        (`id`, `displayName`, `silver`, `gold`, `cooldowns`, `socialData`, `birthday`, `gender`, `country`,
         `secretQuestion`, `secretAnswer`, `avatar`, `avatarType`, `rank`, `last_ip`, `admin_last_ip`, `reg_ip`,
         `last_login`, `last_login2`, `admin_last_login`, `admin_last_login2`, `status`, `event`, `salt`, `selected_realm`, `bt_milestone`)
        VALUES
        (:id, :displayName, 0, 0, :empty1, :empty2, :birthday, :gender, :country,
         0, :empty3, :empty4, 0, :rank, :ip, :adminip, :regip,
         :now, :now2, :now3, :now4, :status, :event, :salt, :realm, 0)'
    );
    $insert->bindValue(':id', $accId, PDO::PARAM_INT);
    $insert->bindValue(':displayName', $display, PDO::PARAM_STR);
    $insert->bindValue(':empty1', $empty, PDO::PARAM_STR);
    $insert->bindValue(':empty2', $empty, PDO::PARAM_STR);
    $insert->bindValue(':birthday', '01/01/1990', PDO::PARAM_STR);
    $insert->bindValue(':gender', 'male', PDO::PARAM_STR);
    $insert->bindValue(':country', $country, PDO::PARAM_STR);
    $insert->bindValue(':empty3', $empty, PDO::PARAM_STR);
    $insert->bindValue(':empty4', $empty, PDO::PARAM_STR);
    $insert->bindValue(':rank', RANK_MANAGEMENT, PDO::PARAM_INT);
    $insert->bindValue(':ip', '127.0.0.1', PDO::PARAM_STR);
    $insert->bindValue(':adminip', '127.0.0.1', PDO::PARAM_STR);
    $insert->bindValue(':regip', '127.0.0.1', PDO::PARAM_STR);
    $insert->bindValue(':now', $now, PDO::PARAM_STR);
    $insert->bindValue(':now2', $now, PDO::PARAM_STR);
    $insert->bindValue(':now3', $now, PDO::PARAM_STR);
    $insert->bindValue(':now4', $now, PDO::PARAM_STR);
    $insert->bindValue(':salt', sha1(uniqid((string)$accId, true)), PDO::PARAM_STR);
    $insert->bindValue(':status', $status, PDO::PARAM_STR);
    $insert->bindValue(':event', $event, PDO::PARAM_STR);
    $insert->bindValue(':realm', $realm, PDO::PARAM_INT);
    $insert->execute();
} else {
    $update = $DB->prepare('UPDATE `account_data` SET `rank` = :rank, `status` = :status, `displayName` = :display WHERE `id` = :id LIMIT 1');
    $update->bindValue(':rank', RANK_MANAGEMENT, PDO::PARAM_INT);
    $update->bindValue(':status', $status, PDO::PARAM_STR);
    $update->bindValue(':display', $display, PDO::PARAM_STR);
    $update->bindValue(':id', $accId, PDO::PARAM_INT);
    $update->execute();
}

$permCols = array('1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16');
$permCheck = $DB->prepare('SELECT `id` FROM `acp_permissions` WHERE `id` = :id LIMIT 1');
$permCheck->bindValue(':id', $accId, PDO::PARAM_INT);
$permCheck->execute();

if ($permCheck->rowCount() === 0) {
    $DB->prepare('INSERT INTO `acp_permissions` (`id`) VALUES (:id)')->execute(array(':id' => $accId));
}

$sets = array();
foreach ($permCols as $col) {
    $sets[] = '`' . $col . '` = 1';
}
$sql = 'UPDATE `acp_permissions` SET ' . implode(', ', $sets) . ' WHERE `id` = :id LIMIT 1';
$permUpdate = $DB->prepare($sql);
$permUpdate->bindValue(':id', $accId, PDO::PARAM_INT);
$permUpdate->execute();

echo "Admin account created.\n";
echo "  Username : {$userUpper}\n";
echo "  Password : {$password}\n";
echo "  Account ID: {$accId}\n";
echo "  Site login: {$config['BaseURL']}/index.php?page=login\n";
echo "  Admin panel: {$config['BaseURL']}/admin/login.php\n";
echo "  Admin gate code (if prompted): check login page hint or configuration/Admin_panel.php\n";
