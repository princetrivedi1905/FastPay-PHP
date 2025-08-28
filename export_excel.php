<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    exit("Not authorized");
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=transaction_history.xls");

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM transactions WHERE user_id='$user_id' ORDER BY created_at DESC");

echo "ID\tType\tAmount\tDate\n";
while ($row = $result->fetch_assoc()) {
    echo $row['id']."\t".$row['type']."\t".$row['amount']."\t".$row['created_at']."\n";
}
?>
