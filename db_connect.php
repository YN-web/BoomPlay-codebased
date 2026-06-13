<?php
$host = "localhost";
$db_user = "root";       // Default XAMPP username
$db_pass = "1886";           // Default XAMPP password is empty
$db_name = "boomplay_db";

// Establish a secure link to the MySQL database server
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// If the database connection fails, stop everything and throw an error
if ($conn->connect_error) {
    die("❌ Database Connection Failed: " . $conn->connect_error);
}
?>