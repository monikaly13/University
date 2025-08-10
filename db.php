<?php
$host = "localhost";      // Wamp runs MySQL locally
$dbname = "mydb"; // Your database name from Step 1
$username = "root";       // Default Wamp MySQL user
$password = "unipassword";           // Leave blank unless you set a password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Set PDO to throw exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
