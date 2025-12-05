<?php
// app/init.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// koneksi database
$host = 'localhost';
$db   = 'manajemen_tugas';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// fungsi is_logged_in() hanya di sini
function is_logged_in() {
    return isset($_SESSION['user']);
}
