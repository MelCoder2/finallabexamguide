<?php
// config.php — DATABASE CONNECTION FILE
// This file is required by every other PHP file using: require 'config.php'
// It creates a $pdo object that lets us talk to the MySQL database

$host   = "localhost"; // where the database server is (same machine)
$dbname = "pdo2";      // the name of your database
$username = "root";    // database username
$password = "";        // database password (empty for localhost)

try {
    // PDO = PHP Data Objects — a safe way to connect to databases
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    // This makes PDO throw errors instead of silently failing
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // If connection fails, stop everything and show the error
    die("Connection failed: " . $e->getMessage());
}
?>