
<?php

/*
|--------------------------------------------------------------------------
| Database Configuration
|--------------------------------------------------------------------------
| Supports Railway MySQL and Local XAMPP
|--------------------------------------------------------------------------
*/

$host = getenv('MYSQLHOST') ?: 'localhost';
$port = getenv('MYSQLPORT') ?: 3306;
$user = getenv('MYSQLUSER') ?: 'root';
$password = getenv('MYSQLPASSWORD');

if ($password === false) {
    $password = '';
}

$database = getenv('MYSQLDATABASE') ?: 'library_db';

/*
|--------------------------------------------------------------------------
| Database Connection
|--------------------------------------------------------------------------
*/

mysqli_report(MYSQLI_REPORT_OFF);

$mysqli = new mysqli(
    $host,
    $user,
    $password,
    $database,
    (int)$port
);

if ($mysqli->connect_errno) {
    error_log("Database connection error: " . $mysqli->connect_error);
    die("Database connection failed. Please check database configuration.");
}

$mysqli->set_charset('utf8mb4');

?>
