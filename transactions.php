<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM transactions WHERE user_id=$uid ORDER BY created_at DESC");
?>
<h2>Transaction History</h2>
<table border="1">
    <tr><th>ID</th><th>Amount</th><th>Type</th><th>Description</th><th>Date</th></tr>
    <?php while($row = $result->fetch_assoc()){ ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['amount'] ?></td>
        <td><?= $row['type'] ?></td>
        <td><?= $row['description'] ?></td>
        <td><?= $row['created_at'] ?></td>
    </tr>
    <?php } ?>
</table>
