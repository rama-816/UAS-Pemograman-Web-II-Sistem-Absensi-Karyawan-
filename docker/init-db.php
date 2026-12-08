<?php
// Inisialisasi database saat container Railway pertama kali berjalan.
// Script ini berada di luar document root dan tidak dapat diakses dari web.
// database.sql hanya di-import bila tabel users belum ada / masih kosong,
// sehingga data yang sudah berjalan tidak ditimpa pada deployment berikutnya.

require '/var/www/html/config/database.php';

function splitSqlStatements(string $sql): array
{
    $statements = [];
    $buffer = '';
    $inSingleQuote = false;
    $length = strlen($sql);

    for ($i = 0; $i < $length; $i++) {
        $char = $sql[$i];
        $buffer .= $char;

        if ($char === "'" && ($i === 0 || $sql[$i - 1] !== '\\')) {
            $inSingleQuote = !$inSingleQuote;
        }

        if ($char === ';' && !$inSingleQuote) {
            $statements[] = trim($buffer);
            $buffer = '';
        }
    }

    if (trim($buffer) !== '') {
        $statements[] = trim($buffer);
    }

    return array_values(array_filter($statements, static function (string $statement): bool {
        $withoutComments = preg_replace('/^\s*--.*$/m', '', $statement);
        return trim((string) $withoutComments) !== '';
    }));
}

$pdo = null;
$lastError = null;
$deadline = time() + 60;

while (time() <= $deadline) {
    try {
        $pdo = getPDO();
        break;
    } catch (Throwable $error) {
        $lastError = $error;
        sleep(2);
    }
}

if (!$pdo instanceof PDO) {
    fwrite(STDERR, "Database belum dapat dihubungi: " . ($lastError ? $lastError->getMessage() : 'unknown error') . PHP_EOL);
    exit(1);
}

$stmt = $pdo->prepare(
    'SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?'
);
$stmt->execute([DB_NAME, 'users']);
$usersTableExists = (int) $stmt->fetchColumn() > 0;

if ($usersTableExists) {
    $userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($userCount > 0) {
        echo "Database sudah terisi ({$userCount} user), import dilewati." . PHP_EOL;
        exit(0);
    }
}

$sql = file_get_contents('/var/www/html/database.sql');
if ($sql === false) {
    fwrite(STDERR, "File database.sql tidak dapat dibaca." . PHP_EOL);
    exit(1);
}

foreach (splitSqlStatements($sql) as $statement) {
    $pdo->exec($statement);
}

$userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
echo "Import database.sql selesai ({$userCount} user demo)." . PHP_EOL;
