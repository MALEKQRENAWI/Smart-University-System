<?php
// Update these values to match your local MySQL setup.
$host = "localhost";
$dbname = "smart_university";
$dbuser = "root";
$dbpass = "";

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit("Database connection failed. Import database.sql and check config.php.");
}
