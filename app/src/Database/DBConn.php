<?php
// DBConn.php - Database Connection File

$servername = getenv('MYSQL_HOST') ?: (getenv('DB_HOST') ?: 'db');
$username   = getenv('MYSQL_USER') ?: (getenv('DB_USER') ?: 'lera');
$password   = getenv('MYSQL_PASSWORD') ?: (getenv('DB_PASS') ?: '1234');
$database   = getenv('MYSQL_DATABASE') ?: (getenv('DB_NAME') ?: 'clothingstore');

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
?>