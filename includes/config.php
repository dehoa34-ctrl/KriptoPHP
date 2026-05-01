<?php
// Database Configuration (MySQL / XAMPP)
define('DB_HOST', 'localhost');
define('DB_NAME', 'kriptophp_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// App Settings
define('SITE_NAME', 'CryptoX Premium');
define('BASE_URL', 'http://localhost/KriptoPHP');

try {
    // MySQL PDO Bağlantısı
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

session_start();
?>
