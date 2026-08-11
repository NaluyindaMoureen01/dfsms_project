<?php
// Error handling
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__DIR__) . '/storage/logs/php-error.log');
error_reporting(E_ALL);

// Database connection. Production deployments should provide these values
// through the web server environment rather than storing secrets in source.
$dbHost = getenv('DFSMS_DB_HOST') ?: 'localhost';
$dbUser = getenv('DFSMS_DB_USER') ?: 'root';
$dbPass = getenv('DFSMS_DB_PASSWORD');
$dbName = getenv('DFSMS_DB_NAME') ?: 'dfsms';
$dbPass = ($dbPass === false) ? '' : $dbPass;

$con = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
if(mysqli_connect_errno()){
    error_log("DB Connection Failed: " . mysqli_connect_error());
    die("System error. Please try again later.");
}
mysqli_set_charset($con, "utf8mb4");
?>
