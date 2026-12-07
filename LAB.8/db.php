<?php
require_once __DIR__ . "/config.php";

// same idea as db_connection() in the slides, $dbname is optional
// so we can connect to the server without picking a database (for SHOW DATABASES)
function db_connection($dbname = "")
{
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4";
    if ($dbname !== "") {
        $dsn .= ";dbname=$dbname";
    }
    try {
        $conn = new PDO($dsn, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        // stop here with a readable message instead of a blank page
        die("<p class='error'>Connection failed: " . htmlspecialchars($e->getMessage()) . "</p>");
    }
}
