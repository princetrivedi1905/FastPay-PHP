<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $amount = $_POST['amount'];

    if ($amount > 0) {
        // Check wallet
        $check = $conn->query("SELECT * FROM wallet WHERE user_id='$user_id'");
        if ($check->num_rows > 0) {
            $conn->query("UPDATE wallet SET balance = balance + $amount WHERE user_id='$user_id'");
        } else {
            $conn->query("INSERT INTO wallet (user_id, balance) VALUES ('$user_id', '$amount')");
        }

        // Insert into transactions
        $conn->query("INSERT INTO transactions (user_id, type, amount) VALUES ('$user_id', 'credit', '$amount')");

        header("Location: dashboard.php");
        exit();
    } else {
        echo "⚠️ Invalid amount entered!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Money - FastPay</title>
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
      background: linear-gradient(90deg,#06b6d4,#3b82f6);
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
    <h2>💰 Add Money</h2>
    <form method="POST">
      <input type="number" name="amount" placeholder="Enter amount" required>
      <button type="submit">Add to Wallet</button>
    </form>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
