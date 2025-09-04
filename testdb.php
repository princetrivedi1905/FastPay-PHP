<?php
$host = "sql310.infinityfree.com";
$user = "if0_39850107";
$pass = "JOBzTorfZPGRk";
$db   = "if0_39850107_fastpay";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_errno) {
    echo "❌ Failed to connect: " . $conn->connect_error;
} else {
    echo "✅ Connection successful!";
}
?>
