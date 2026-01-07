<?php
// Database configuration - In production, use environment variables
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'user_system';

try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $conn->set_charset("utf8");
    
    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        throw new Exception("Database connection failed");
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit("Service temporarily unavailable");
}
?>
