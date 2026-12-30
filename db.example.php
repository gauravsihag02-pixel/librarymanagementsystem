<?php
// Copy this file to db.php and update with your local MySQL credentials.
$host = "localhost:3307"; // Use "localhost" or "localhost:3306" if using default XAMPP port
$user = "root";
$pass = "";
$dbname = "library_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");