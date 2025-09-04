<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$successMsg = "";
$errorMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)$_POST['amount'];
    $voucher = trim($_POST['voucher'] ?? '');

    if (empty($voucher)) {
        $errorMsg = "⚠️ Voucher ID required!";
    } elseif ($amount <= 0) {
        $errorMsg = "⚠️ Enter a valid amount!";
    } else {
        $conn->begin_transaction();
        try {
            // Lock wallet row
            $stmt = $conn->prepare("SELECT balance FROM wallet WHERE user_id=? FOR UPDATE");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $wallet = $stmt->get_result()->fetch_assoc();

            // Validate voucher
            $stmt = $conn->prepare("SELECT * FROM vouchers WHERE code=? AND status='unused'");
            $stmt->bind_param("s", $voucher);
            $stmt->execute();
            $v = $stmt->get_result()->fetch_assoc();

            if (!$v) {
                throw new Exception("⚠️ Invalid or used Voucher!");
            }

            $reward = (float)$v['reward_amount'];

            // Mark voucher as used
            $stmt = $conn->prepare("UPDATE vouchers SET status='used', used_by=? WHERE code=?");
            $stmt->bind_param("is", $user_id, $voucher);
            $stmt->execute();

            $newBalance = ($wallet['balance'] ?? 0) + $amount + $reward;

            // Update or insert wallet
            if ($wallet) {
                $stmt = $conn->prepare("UPDATE wallet SET balance=? WHERE user_id=?");
                $stmt->bind_param("di", $newBalance, $user_id);
                $stmt->execute();
            } else {
                $stmt = $conn->prepare("INSERT INTO wallet (user_id, balance) VALUES (?, ?)");
                $stmt->bind_param("id", $user_id, $newBalance);
                $stmt->execute();
            }

            // Insert transactions
            $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, remark) VALUES (?, 'credit', ?, 'Added Money')");
            $stmt->bind_param("id", $user_id, $amount);
            $stmt->execute();

            $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, remark) VALUES (?, 'reward', ?, 'Voucher Reward')");
            $stmt->bind_param("id", $user_id, $reward);
            $stmt->execute();

            $conn->commit();
            $successMsg = "✅ ₹".number_format($amount,2)." added! Voucher reward ₹".number_format($reward,2)." applied.";

        } catch (Exception $e) {
            $conn->rollback();
            $errorMsg = $e->getMessage();
        }
    }
}

// Fetch balance
$stmt = $conn->prepare("SELECT balance FROM wallet WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$wallet_balance = (float)$stmt->get_result()->fetch_column();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Money - FastPay</title>
<style>
body{font-family:Segoe UI,sans-serif;background:#0f172a;color:white;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;}
.box{background:#1e293b;padding:30px;border-radius:15px;width:350px;text-align:center;box-shadow:0 0 15px rgba(0,0,0,0.4);}
h2{color:#38bdf8;margin-bottom:20px;}
input{width:100%;padding:12px;border:none;border-radius:10px;margin-bottom:15px;font-size:1rem;}
button{background:linear-gradient(90deg,#06b6d4,#3b82f6);color:white;padding:12px;width:100%;border:none;border-radius:10px;font-size:1rem;cursor:pointer;font-weight:bold;}
button:hover{opacity:0.9;}
.msg{margin:10px 0;font-weight:bold;}
.success{color:#4CAF50;}
.error{color:#FF5252;}
.balance{font-size:14px;margin-top:10px;opacity:.85;}
a{display:block;margin-top:15px;color:#38bdf8;text-decoration:none;}
a:hover{text-decoration:underline;}
</style>
</head>
<body>
<div class="box">
<h2>💰 Add Money</h2>

<?php if($successMsg): ?><div class="msg success"><?= htmlspecialchars($successMsg) ?></div><?php endif; ?>
<?php if($errorMsg): ?><div class="msg error"><?= htmlspecialchars($errorMsg) ?></div><?php endif; ?>

<form method="POST">
<input type="number" step="0.01" min="1" name="amount" placeholder="Enter amount" required>
<input type="text" name="voucher" placeholder="Enter Voucher (required)" required>
<button type="submit">Add to Wallet</button>
</form>

<div class="balance">💳 Current Balance: ₹<?= number_format((float)$wallet_balance,2) ?></div>
<a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
