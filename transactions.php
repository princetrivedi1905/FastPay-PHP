<?php
session_start();
include("db.php");
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$msg = "";

if(isset($_POST['transfer'])){
    $to_user = intval($_POST['to_user']);
    $amount = floatval($_POST['amount']);
    $description = trim($_POST['description']);

    // Check sufficient balance
    $wallet = $conn->query("SELECT balance FROM users WHERE id='$user_id'")->fetch_assoc();
    if($amount > 0 && $wallet['balance'] >= $amount){
        // Deduct from sender
        $conn->query("UPDATE users SET balance=balance-$amount WHERE id='$user_id'");
        // Add to receiver
        $conn->query("UPDATE users SET balance=balance+$amount WHERE id='$to_user'");
        // Record transactions
        $stmt = $conn->prepare("INSERT INTO transactions (user_id,type,amount,description) VALUES (?,?,?,?)");
        $stmt->bind_param("isds",$user_id,$type='debit',$amount,$description);
        $stmt->execute();
        $stmt->bind_param("isds",$to_user,$type='credit',$amount,$description);
        $stmt->execute();
        $msg = "₹$amount transferred successfully!";
    } else $msg = "Insufficient balance or invalid amount!";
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
</style>
</head>
<body>
<h2>📤 Transfer Money</h2>
<?php if($msg) echo "<div class='msg'>$msg</div>"; ?>
<form method="post">
<input type="number" name="to_user" placeholder="Receiver User ID" required>
<input type="number" name="amount" placeholder="Amount" required>
<input type="text" name="description" placeholder="Description" required>
<button type="submit" name="transfer">Transfer</button>
</form>
</body>
</html>
