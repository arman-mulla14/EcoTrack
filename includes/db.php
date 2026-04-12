<?php
// includes/db.php

$host = '127.0.0.1';
$db   = 'ecotrack';
$user = 'root'; // default XAMPP username
$pass = ''; // default XAMPP password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // If database doesn't exist yet, we could trigger an error or handle gracefully
    die("Database connection failed: " . $e->getMessage());
}
?>
