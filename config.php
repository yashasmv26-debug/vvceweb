<?php
// Simple database configuration for InfinityFree
$host = "sql311.infinityfree.com";   // ← find in your cPanel
$username = "if0_39184628";          // ← your InfinityFree DB username
$password = "Yash0402";      // ← your InfinityFree DB password
$database = "if0_39184628_college_db"; // ← your InfinityFree DB name

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die(json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $e->getMessage()
    ]));
}
?>
