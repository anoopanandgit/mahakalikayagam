<?php 
// Database configuration
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'bestowa3_futureeyes');
// define('DB_USER', 'bestowa3_futureeyes');
// define('DB_PASS', '4gJ2pdHDRhNT5UtyuaYE');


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
    createsuperAdmin($conn);
} catch (mysqli_sql_exception $e) {
    // Log the error and show a generic message in production
    error_log('Database connection failed: ' . $e->getMessage());
    die('Database connection could not be established.');
}
    date_default_timezone_set('Asia/Kolkata');

function createsuperAdmin($conn){

// Check if any user already exists
$sql = "SELECT COUNT(*) as count FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['count'] <= 0) {

        // Define user details
        $user = "admin";
        $email = "admin@gmail.com";
        $password = "admin@1";
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Hash the password
        
        $status = 0;
        $admin_role='admin';
        $sp="admin@1";

        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO users (user, email, password, status,role,sp) VALUES (?, ?, ?, ?, ?,?)");
        $stmt->bind_param("sssiss", $user, $email, $hashed_password, $status, $admin_role,$sp);

        // Execute the statement
        if ($stmt->execute()) {
            // echo "New admin user created successfully";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close connections
        $stmt->close();
    }
}
}


