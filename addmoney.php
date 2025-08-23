<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'];
    $uid = $_SESSION['user_id'];

    $conn->query("UPDATE users SET balance = balance + $amount WHERE id=$uid");
    $conn->query("INSERT INTO transactions (user_id, amount, type, description) VALUES ($uid, $amount, 'credit', 'Added money to account')");
    echo "<script>alert('Money Added!');window.location='dashboard.php';</script>";
}
?>
<form method="post">
    <h2>Add Money</h2>
    <input type="number" name="amount" placeholder="Enter amount" required>
    <button type="submit">Add</button>
</form>
