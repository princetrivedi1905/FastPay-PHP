<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Wallet balance
$balance_res = $conn->query("SELECT balance FROM users WHERE id='$user_id'");
$user = $balance_res->fetch_assoc();
$wallet_balance = $user['balance'];

// Transactions (last 10)
$transactions = $conn->query("SELECT * FROM transactions WHERE user_id='$user_id' ORDER BY id DESC LIMIT 10");

// Notifications (last 5)
$notify = $conn->query("SELECT * FROM notifications WHERE user_id='$user_id' ORDER BY created_at DESC LIMIT 5");

// Vouchers (last 5)
$vouchers = $conn->query("SELECT * FROM vouchers WHERE user_id='$user_id' ORDER BY id DESC LIMIT 5");

// Handle Add Money Inline
$add_money_msg = "";
if(isset($_POST['add_money'])){
    $amount = floatval($_POST['amount']);
    $description = trim($_POST['description']);

    if($amount > 0){
        // Update wallet
        $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        $stmt->bind_param("di", $amount, $user_id);
        $stmt->execute();

        // Record transaction
        $stmt2 = $conn->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'credit', ?, ?)");
        $stmt2->bind_param("ids", $user_id, $amount, $description);
        $stmt2->execute();

        $wallet_balance += $amount;
        $add_money_msg = "₹$amount added successfully!";
    } else {
        $add_money_msg = "Enter a valid amount!";
    }
}

// Handle Export CSV
if(isset($_POST['export_csv'])){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename=wallet_statement.csv');
    $output = fopen("php://output", "w");
    fputcsv($output, ['ID','Type','Amount','Description','Date']);

    $stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()){
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FastPay Dashboard</title>
<style>
body { font-family: 'Poppins', sans-serif; background: #0f2027; margin: 0; padding: 0; color: #fff; }
.topbar { display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background: #203a43; }
.topbar h2 { margin: 0; color: #00eaff; }
.container { max-width: 900px; margin: 40px auto; padding: 20px; text-align: center; }
.wallet, .transactions, .notifications, .vouchers { background: #1b2735; padding: 20px; border-radius: 15px; margin-bottom: 25px; }
.wallet-balance { font-size: 28px; margin: 15px 0; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { padding: 12px; text-align: center; }
th { background: #203a43; color: #00eaff; }
tr:nth-child(even) { background: #2c3e50; }
button { padding: 10px 18px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.3s; color: white; }
.btn-add { background: linear-gradient(90deg,#00c6ff,#0072ff); }
.btn-transfer { background: linear-gradient(90deg,#ff6a00,#ee0979); }
.btn-history { background: linear-gradient(90deg,#00b09b,#96c93d); }
.btn-excel { background: linear-gradient(90deg,#11998e,#38ef7d); }
.btn-pdf { background: linear-gradient(90deg,#f7971e,#ffd200); }
button:hover { transform: scale(1.05); box-shadow: 0 4px 12px rgba(0,0,0,0.3); }
input { padding:8px; border-radius:6px; border:none; width:200px; }
.msg { margin:10px 0; font-weight:bold; color:#00ff90; }
</style>
</head>
<body>
<div class="topbar">
<h2>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>
<form action="logout.php" method="POST" style="margin:0;">
  <button type="submit" class="btn-logout" style="background:#e74c3c;">Logout</button>
</form>
</div>

<div class="container">
  <!-- Notifications -->
  <div class="notifications">
    <h3>🔔 Notifications</h3>
    <ul style="list-style:none; padding:0;">
      <?php if ($notify->num_rows > 0): ?>
        <?php while($n = $notify->fetch_assoc()): ?>
          <li>👉 <?= $n['message'] ?> <br><small style="color:#9ca3af;">(<?= $n['created_at'] ?>)</small></li>
        <?php endwhile; ?>
      <?php else: ?>
        <li>No notifications yet.</li>
      <?php endif; ?>
    </ul>
  </div>

  <!-- ===== WALLET SECTION ===== -->
  <div class="wallet">
      <h3>💳 Wallet Balance</h3>
      <div class="wallet-balance">₹<?php echo number_format($wallet_balance, 2); ?></div>

      <!-- Inline Add Money Form -->
      <form method="POST" style="margin-top:15px; display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">
          <input type="number" name="amount" placeholder="Enter amount" required step="0.01" min="1">
          <input type="text" name="description" placeholder="Description" required>
          <button type="submit" name="add_money" class="btn-add">➕ Add Money</button>
      </form>

      <!-- Success / Error message -->
      <?php if(!empty($add_money_msg)): ?>
          <div class="msg"><?= $add_money_msg ?></div>
      <?php endif; ?>

      <!-- Action Buttons -->
      <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap; margin-top:15px;">
          <a href="transfer.php"><button class="btn-transfer">📤 Transfer Money</button></a>
          <a href="history.php"><button class="btn-history">📜 History</button></a>
          <a href="export_excel.php"><button class="btn-excel">📊 Export Excel</button></a>
          <a href="export_pdf.php"><button class="btn-pdf">📝 Export PDF</button></a>
      </div>
  </div>
  <!-- ===== END WALLET SECTION ===== -->

  <!-- Transactions -->
  <div class="transactions">
    <h3>📜 Recent Transactions</h3>
    <table>
      <tr><th>ID</th><th>Type</th><th>Amount</th><th>Description</th><th>Date</th></tr>
      <?php while($txn = $transactions->fetch_assoc()): ?>
      <tr>
        <td><?= $txn['id'] ?></td>
        <td><?= ucfirst($txn['type']) ?></td>
        <td>₹<?= number_format($txn['amount'],2) ?></td>
        <td><?= $txn['description'] ?></td>
        <td><?= $txn['created_at'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- Vouchers -->
  <div class="vouchers">
    <h3>🎟 My Vouchers</h3>
    <form action="generate_voucher.php" method="POST" style="margin-bottom:20px;">
      <input type="number" name="amount" placeholder="Enter Amount" required>
      <button type="submit" style="padding:8px 16px; background:#00c6ff; color:#fff; border:none; border-radius:6px; cursor:pointer;">Generate Voucher</button>
    </form>
    <table>
      <tr><th>Code</th><th>Amount</th><th>Expiry</th><th>Download</th></tr>
      <?php while($v = $vouchers->fetch_assoc()): ?>
      <tr>
        <td><?= $v['code'] ?></td>
        <td>₹<?= number_format($v['amount'],2) ?></td>
        <td><?= $v['expiry'] ?></td>
        <td><a href="download_voucher.php?code=<?= $v['code'] ?>" style="padding:6px 12px; background:#38ef7d; color:#fff; text-decoration:none; border-radius:5px;">Download PDF</a></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>
