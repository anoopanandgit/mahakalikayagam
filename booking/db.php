<?php 
// Database configuration
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'bestowa5_mahakalikayagam');
// define('DB_USER', 'bestowa5_mahakalikayagam');
// define('DB_PASS', 'apV!=sE^5ZrjBD(~');
define('DB_HOST', 'localhost');
define('DB_NAME', 'mahakalikayagam');
define('DB_USER', 'root');
define('DB_PASS', '');

// Enable mysqli exceptions for consistent error handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$logFile = __DIR__ . "/error_log";
ini_set("log_errors", 1);
ini_set("error_log", $logFile);

try {
    // Create a new mysqli connection (OO interface)
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    // Set charset to avoid charset-related issues
    $conn->set_charset('utf8mb4');
    // Call function to create super admin if not exists
    // createsuperAdmin($conn);
} catch (mysqli_sql_exception $e) {
    // Log the error and show a generic message in production
    error_log('Database connection failed: ' . $e->getMessage());
    die('Database connection could not be established.');
}
    date_default_timezone_set('Asia/Kolkata');