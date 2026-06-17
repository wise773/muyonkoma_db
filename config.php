<?php
// config.php - Database connection and configuration
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'muyonkoma_db';

// Create connection without selecting a database first
$conn = new mysqli($host, $user, $password);

// Check connection  
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create the database if it does not exist and then select it
if (!$conn->select_db($database)) {
    $createDbSql = "CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (!$conn->query($createDbSql)) {
        die("Database creation failed: " . $conn->error);
    }
    if (!$conn->select_db($database)) {
        die("Unable to select database: " . $conn->error);
    }
}

// Set charset to utf8
$conn->set_charset("utf8mb4");

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');

?>