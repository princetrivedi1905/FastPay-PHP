<?php
$host = "localhost";
$user = "root"; // phpMyAdmin username
$pass = "";     // phpMyAdmin password (xampp default = blank)
$db   = "fastpay_db"; // 👈 your database

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
