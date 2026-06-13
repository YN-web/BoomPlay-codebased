<?php
// Database configuration variables
$db_host = 'localhost';
$db_user = 'root';       // Default username for local environments like XAMPP/MAMP
$db_pass = '1886';           // Default password is blank for local environments
$db_name = 'boomplay_db'; // Make sure this matches your actual database name

try {
    // Create a robust PDO connection instance
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // Fetch associative arrays by default
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Use real prepared statements for security
    ]);
} catch (PDOException $e) {
    // Stop execution if connection fails and show a clean error message
    die("Database connection failed critical error: " . $e->getMessage());
}
?>