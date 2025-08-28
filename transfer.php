<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sender_id = $_SESSION['user_id'];
    $email = $_POST['email'];     // Receiver email
    $amount = $_POST['amount'];
    $password = $_POST['password'];

    // Check sender details
    $sender_check = $conn->query("SELECT * FROM users WHERE id='$sender_id'");
    $sender = $sender_check->fetch_assoc();

    // Verify password
    if (!password_verify($password, $sender['password'])) {
        $message = "<p style='color:#f87171;'>❌ Incorrect password</p>";
    } else {
        // Check receiver
        $receiver_check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($receiver_check->num_rows == 0) {
            $message = "<p style='color:#facc15;'>⚠️ User not found with this email</p>";
        } else {
            $receiver = $receiver_check->fetch_assoc();
            $receiver_id = $receiver['id'];

            // Check sender balance
            if ($sender['balance'] < $amount) {
                $message = "<p style='color:#f87171;'>❌ Insufficient balance</p>";
            } else {
                // Deduct sender
                $conn->query("UPDATE users SET balance = balance - $amount WHERE id='$sender_id'");
                // Credit receiver
                $conn->query("UPDATE users SET balance = balance + $amount WHERE id='$receiver_id'");

                // Transaction entries
                $conn->query("INSERT INTO transactions (user_id, type, amount) VALUES ('$sender_id','debit','$amount')");
                $conn->query("INSERT INTO transactions (user_id, type, amount) VALUES ('$receiver_id','credit','$amount')");

                // Notification for receiver
                $conn->query("INSERT INTO notifications (user_id, message) 
                              VALUES ('$receiver_id', '💰 You received ₹$amount from ".$sender['email']."')");

                $message = "<p style='color:#22c55e;'>✅ Transfer Successful!</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transfer Money - FastPay</title>
  <style>
    body {
      font-family: Segoe UI, sans-serif;
      background: #0f172a;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .box {
      background: #1e293b;
      padding: 30px;
      border-radius: 15px;
      width: 350px;
      text-align: center;
    }
    h2 { color: #38bdf8; margin-bottom: 20px; }
    input {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      margin-bottom: 15px;
      font-size: 1rem;
    }
    button {
      background: linear-gradient(90deg,#3b82f6,#06b6d4);
      color: white;
      padding: 12px;
      width: 100%;
      border: none;
      border-radius: 10px;
      font-size: 1rem;
      cursor: pointer;
      font-weight: bold;
    }
    button:hover { opacity: 0.9; }
    a { display:block; margin-top:15px; color:#38bdf8; text-decoration:none; }
    a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="box">
    <h2>🔁 Transfer Money</h2>
    <?php if($message) echo $message; ?>
    <form method="POST">
      <input type="email" name="email" placeholder="Receiver Email" required>
      <input type="number" name="amount" placeholder="Enter Amount" required>
      <input type="password" name="password" placeholder="Your Password" required>
      <button type="submit">Send Money</button>
    </form>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
