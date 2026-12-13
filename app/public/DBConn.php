<?php
// DBConn.php - Database Connection File
// Include this file in all scripts that need database access

$servername = "db";
$username = "lera";
$password = "1234";
$database = "clothingstore";

$conn = mysqli_connect($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
