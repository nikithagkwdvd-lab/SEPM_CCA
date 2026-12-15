<?php
// Database connection. Update these values if your MySQL settings differ.
$host = "localhost";
$dbname = "nirvaran_setu";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed. Check db.php and make sure MySQL is running.");
}
$conn->set_charset("utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>