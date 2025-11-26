<?php
// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Default WampServer user
define('DB_PASS', '');     // Default WampServer password (empty)
define('DB_NAME', 'user_auth'); // CHANGE THIS to your database name

// Establish the database connection using PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=3308;dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS
    );
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If connection fails, stop script and display error
    die("Database connection failed: " . $e->getMessage());
}
