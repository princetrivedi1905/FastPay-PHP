<?php
session_start();
include("db.php");
if(!isset($_SESSION['user_id'])){ 
    header("Location: login.php"); 
    exit(); 
}

$user_id = $_SESSION['user_id'];
$msg = "";

if(isset($_POST['transfer'])){
    $to_user     = intval($_POST['to_user']);
    $amount      = floatval($_POST['amount']);
    $description = trim($_POST['description']);

    if($amount > 0 && $to_user > 0 && $to_user !== $user_id){
        $conn->begin_transaction();
        try {
            // Check sender balance
            $stmt = $conn->prepare("SELECT balance FROM wallet WHERE user_id=? FOR UPDATE");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $senderBal = $stmt->get_result()->fetch_assoc()['balance'] ?? 0;
            $stmt->close();

            if($senderBal < $amount){
                throw new Exception("❌ Insufficient balance!");
            }

            // Deduct sender
            $stmt = $conn->prepare("UPDATE wallet SET balance=balance-? WHERE user_id=?");
            $stmt->bind_param("di", $amount, $user_id);
            $stmt->execute();
            $stmt->close();

            // Ensure receiver wallet exists
            $stmt = $conn->prepare("SELECT 1 FROM wallet WHERE user_id=? LIMIT 1");
            $stmt->bind_param("i", $to_user);
            $stmt->execute();
            $hasWallet = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if(!$hasWallet){
                $stmt = $conn->prepare("INSERT INTO wallet (user_id, balance) VALUES (?, 0)");
                $stmt->bind_param("i", $to_user);
                $stmt->execute();
                $stmt->close();
            }

            // Credit receiver
            $stmt = $conn->prepare("UPDATE wallet SET balance=balance+? WHERE user_id=?");
            $stmt->bind_param("di", $amount, $to_user);
            $stmt->execute();
            $stmt->close();

            // Record sender transaction (debit)
            $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'debit', ?, ?)");
            $stmt->bind_param("ids", $user_id, $amount, $description);
            $stmt->execute();
            $stmt->close();

            // Record receiver transaction (credit)
            $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'credit', ?, ?)");
            $stmt->bind_param("ids", $to_user, $amount, $description);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
            $msg = "✅ ₹$amount transferred successfully!";
        } catch(Exception $e){
            $conn->rollback();
            $msg = $e->getMessage();
        }
    } else {
        $msg = "⚠️ Invalid transfer details!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Transfer Money</title>
<style>
body{font-family:sans-serif;background:#0f2027;color:#fff;padding:20px;}
input{padding:8px;margin:5px;border-radius:6px;border:none;}
button{padding:8px 14px;border:none;border-radius:6px;background:#ff6a00;color:#fff;cursor:pointer;}
.msg{margin:10px 0;color:#0f0;}
.error{color:#f33;}
</style>
</head>
<body>
<h2>📤 Transfer Money</h2>
<?php if($msg) echo "<div class='msg'>$msg</div>"; ?>
<form method="post">
    <input type="number" name="to_user" placeholder="Receiver User ID" required>
    <input type="number" step="0.01" name="amount" placeholder="Amount" required>
    <input type="text" name="description" placeholder="Description" required>
    <button type="submit" name="transfer">Transfer</button>
</form>
</body>
</html>
