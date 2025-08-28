<?php
include("db.php");

// Darek user ma ₹2500 add karo
$conn->query("UPDATE users SET balance = balance + 2500");

// Darek user ne notification aapo
$conn->query("INSERT INTO notifications (user_id, message, created_at)
              SELECT id, '🎉 Welcome Bonus ₹2500 added to your wallet!', NOW() FROM users");

echo "All users credited with ₹2500 and notified successfully!";
?>
