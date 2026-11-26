<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$host = 'localhost';
$dbname = 'booknest_db';
$username = 'root';
$password = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    die('Database connection failed. Please check db.php and import database.sql.');
}
// Update these details for your own bookstore/contact page.
define('BOOKNEST_PHONE', '+91 98765 43210');
define('BOOKNEST_EMAIL', 'hello@booknest.example');
define('BOOKNEST_ADDRESS', 'Your Bookstore Address, Your City, India');
// Simple shared password for the message-management pages. Change before using online.
define('MESSAGE_MANAGER_PASSWORD', '123');
