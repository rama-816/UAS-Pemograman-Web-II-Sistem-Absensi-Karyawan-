<?php
// config/database.php
// Koneksi PDO MySQL — Sistem Informasi Absensi Karyawan
// UAS Rama Achmad Fadillah (231011402168 / 07TPLE004)
//
// Lokal/XAMPP memakai nilai default di bawah. Di Railway, nilai koneksi
// dibaca dari environment variable service MySQL (DATABASE_URL/MYSQL_URL
// atau MYSQLHOST, MYSQLPORT, MYSQLDATABASE, MYSQLUSER, MYSQLPASSWORD).

$databaseUrl = getenv('DATABASE_URL') ?: getenv('MYSQL_URL') ?: '';
$parsedDatabaseUrl = $databaseUrl !== '' ? parse_url($databaseUrl) : false;

$firstEnv = static function (array $names) {
    foreach ($names as $name) {
        $value = getenv($name);
        if ($value !== false && $value !== '') {
            return $value;
        }
    }
    return null;
};

$dbHost = $firstEnv(['DB_HOST', 'MYSQLHOST']);
if ($dbHost === null && is_array($parsedDatabaseUrl) && !empty($parsedDatabaseUrl['host'])) {
    $dbHost = $parsedDatabaseUrl['host'];
}

$dbPort = $firstEnv(['DB_PORT', 'MYSQLPORT']);
if ($dbPort === null && is_array($parsedDatabaseUrl) && !empty($parsedDatabaseUrl['port'])) {
    $dbPort = (string) $parsedDatabaseUrl['port'];
}

$dbName = $firstEnv(['DB_NAME', 'MYSQLDATABASE']);
if ($dbName === null && is_array($parsedDatabaseUrl) && !empty($parsedDatabaseUrl['path'])) {
    $dbName = ltrim($parsedDatabaseUrl['path'], '/');
}

$dbUser = $firstEnv(['DB_USER', 'MYSQLUSER']);
if ($dbUser === null && is_array($parsedDatabaseUrl) && !empty($parsedDatabaseUrl['user'])) {
    $dbUser = urldecode($parsedDatabaseUrl['user']);
}

$dbPass = getenv('DB_PASS');
if ($dbPass === false) {
    $dbPass = getenv('MYSQLPASSWORD');
}
if ($dbPass === false && is_array($parsedDatabaseUrl) && array_key_exists('pass', $parsedDatabaseUrl)) {
    $dbPass = urldecode((string) $parsedDatabaseUrl['pass']);
}

define('DB_HOST', $dbHost ?: 'localhost');
define('DB_PORT', $dbPort ?: '3306');
define('DB_NAME', $dbName ?: 'absensi_karyawan');
define('DB_USER', $dbUser ?: 'root');
define('DB_PASS', $dbPass === false ? '' : $dbPass);
define('DB_CHARSET', $firstEnv(['DB_CHARSET']) ?: 'utf8mb4');

function getPDO()
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}
