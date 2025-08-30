<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Date filter handling
$from_date = $_POST['from_date'] ?? '';
$to_date = $_POST['to_date'] ?? '';

$where = "user_id='$user_id'";
if($from_date && $to_date){
    $where .= " AND DATE(created_at) BETWEEN '$from_date' AND '$to_date'";
}

// Fetch transactions
$transactions = $conn->query("SELECT * FROM transactions WHERE $where ORDER BY created_at DESC");

// CSV Export
if(isset($_POST['export_csv'])){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename=transactions.csv');
    $output = fopen("php://output", "w");
    fputcsv($output, ['ID','Type','Amount','Description','Date']);

    while($row = $transactions->fetch_assoc()){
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
<title>Transaction History - FastPay</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: #0f2027; color: #fff; margin:0; padding:0;}
.topbar { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:#203a43;}
.topbar h2 { margin:0; color:#00eaff; }
.container { max-width: 1000px; margin: 40px auto; padding:20px; }
h3 { color:#00eaff; margin-bottom:20px; }
table { width:100%; border-collapse:collapse; background:#1b2735; border-radius:10px; overflow:hidden;}
th, td { padding:14px; text-align:center; }
th { background:#203a43; color:#00eaff; text-transform:uppercase; }
tr:nth-child(even){ background:#2c3e50;}
tr:nth-child(odd){ background:#1f2a38;}
tr:hover{ background:#00c6ff; color:#000; transform:scale(1.02); transition:0.3s; }
button { padding:10px 18px; border:none; border-radius:8px; font-weight:600; cursor:pointer; transition:0.3s; background: linear-gradient(90deg,#00c6ff,#0072ff); color:white;}
button:hover{ transform:scale(1.05); box-shadow:0 4px 12px rgba(0,0,0,0.3);}
input[type=date]{ padding:6px 10px; border-radius:6px; border:none; }
.filter-row { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:15px; align-items:center;}
.msg { margin:10px 0; font-weight:bold; color:#00ff90; text-align:center;}
</style>
</head>
<body>
<div class="topbar">
<h2>Transaction History</h2>
<a href="dashboard.php"><button>🏠 Dashboard</button></a>
</div>

<div class="container">
<h3>📜 Your Transactions</h3>

<!-- Filter + CSV Export -->
<form method="post" class="filter-row">
    <label>From: <input type="date" name="from_date" value="<?= $from_date ?>"></label>
    <label>To: <input type="date" name="to_date" value="<?= $to_date ?>"></label>
    <button type="submit" name="filter">Filter</button>
    <button type="submit" name="export_csv">Export CSV</button>
</form>

<?php if($transactions->num_rows > 0): ?>
<table>
<tr>
<th>ID</th><th>Type</th><th>Amount</th><th>Description</th><th>Date</th>
</tr>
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
<?php else: ?>
<div class="msg">No transactions found!</div>
<?php endif; ?>

</div>
</body>
</html>
