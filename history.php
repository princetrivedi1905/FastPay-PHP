<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();

// Fetch transactions only for this user
$transactions = $conn->query("SELECT * FROM transactions WHERE user_id='$user_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Payment History - FastPay</title>
  <style>
    body { font-family: Poppins, sans-serif; background:#0f172a; color:#fff; margin:0; padding:20px;}
    .box { background:#1e293b; padding:20px; border-radius:12px; max-width:900px; margin:0 auto;}
    h2 {color:#38bdf8;}
    table { width:100%; border-collapse:collapse; margin-top:20px;}
    th, td { padding:12px; text-align:center; border-bottom:1px solid #334155;}
    th { background:#0f2027; color:#00eaff;}
    tr:nth-child(even){ background:#2c3e50;}
    .actions { margin-top:20px; display:flex; gap:15px; justify-content:center;}
    .btn {
      padding:10px 20px; border:none; border-radius:8px;
      cursor:pointer; font-weight:bold; font-size:14px;
    }
    .excel { background:#22c55e; color:#fff;}
    .pdf { background:#ef4444; color:#fff;}
    .print { background:#3b82f6; color:#fff;}
  </style>
</head>
<body>
  <div class="box">
    <h2>📜 My Transaction History</h2>
    <p><b>User:</b> <?= $user['name'] ?> (<?= $user['email'] ?>)</p>

    <table>
      <tr>
        <th>ID</th>
        <th>Type</th>
        <th>Amount</th>
        <th>Date</th>
      </tr>
      <?php while($row = $transactions->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= ucfirst($row['type']) ?></td>
          <td>₹<?= $row['amount'] ?></td>
          <td><?= $row['created_at'] ?></td>
        </tr>
      <?php endwhile; ?>
    </table>

    <div class="actions">
      <a href="export_excel.php" target="_blank"><button class="btn excel">⬇ Export Excel</button></a>
      <a href="export_pdf.php" target="_blank"><button class="btn pdf">⬇ Export PDF</button></a>
      <button onclick="window.print()" class="btn print">🖨 Print</button>
    </div>

    <a href="dashboard.php" style="color:#38bdf8;display:block;margin-top:20px;">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
