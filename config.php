<?php
$host = "localhost";   // XAMPP ma hamesha localhost
$user = "root";        // default username
$pass = "";            // default password blank
$db   = "fastpay_db";  // phpMyAdmin ma banavelu database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
