<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
$successMsg = "";
$errorMsg = "";

// Wallet balance fetch
if ($user_id) {
    $wallet = $conn->query("SELECT balance FROM wallet WHERE user_id='$user_id'")->fetch_assoc();
    $wallet_balance = $wallet['balance'];
}

// Form submit
if (isset($_POST['transfer'])) {
    $recipient = trim($_POST['recipient']);
    $amount = floatval($_POST['amount']);
    $description = trim($_POST['description'] ?? '');

    // Validation
    if ($recipient == "" || $amount <= 0) {
        $errorMsg = "⚠️ Please enter valid details!";
    } elseif ($amount > $wallet_balance) {
        $errorMsg = "❌ Insufficient balance!";
    } elseif ($recipient == $user_id) {
        $errorMsg = "⚠️ You cannot transfer money to yourself!";
    } else {
        // Check if recipient exists (by email or ID)
        $recipient_check = $conn->query("SELECT id FROM users WHERE email='$recipient' OR id='$recipient'");
        if ($recipient_check->num_rows == 0) {
            $errorMsg = "⚠️ Recipient not found!";
        } else {
            $recipient_data = $recipient_check->fetch_assoc();
            $recipient_id = $recipient_data['id'];

            // Deduct from sender
            $conn->query("UPDATE wallet SET balance = balance - $amount WHERE user_id='$user_id'");

            // Add to recipient
            $conn->query("UPDATE wallet SET balance = balance + $amount WHERE user_id='$recipient_id'");

            // Insert transaction (Sender)
            $conn->query("INSERT INTO transactions (user_id, type, amount, description, date) 
                          VALUES ('$user_id', 'debit', '$amount', 'Transfer to $recipient - $description', NOW())");

            // Insert transaction (Recipient)
            $conn->query("INSERT INTO transactions (user_id, type, amount, description, date) 
                          VALUES ('$recipient_id', 'credit', '$amount', 'Received from $user_id - $description', NOW())");

            $successMsg = "✅ ₹" . number_format($amount, 2) . " successfully transferred!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Transfer Money</title>
  <style>
    body { font-family: Poppins, sans-serif; background:#0f2027; margin:0; padding:0; color:white; }
    .transfer-box {
      background:#1b2735; padding:25px; border-radius:15px; max-width:500px;
      margin:40px auto; color:white; box-shadow:0 0 15px rgba(0,0,0,0.4);
    }
    .transfer-box h2 { text-align:center; color:#00eaff; margin-bottom:20px; }
    .transfer-box form { display:flex; flex-direction:column; gap:15px; }
    .transfer-box input {
      padding:12px; border:none; border-radius:8px; outline:none; font-size:16px;
    }
    .transfer-box button {
      padding:12px; border:none; border-radius:8px; font-weight:600; font-size:16px;
      cursor:pointer; background:linear-gradient(90deg,#00c6ff,#0072ff); color:white;
    }
    .msg { text-align:center; margin:15px 0; font-weight:600; }
    .success { color:#4CAF50; }
    .error { color:#FF5252; }
  </style>
</head>
<body>

<div class="transfer-box">
  <h2>📤 Transfer Money</h2>

  <?php if ($successMsg) echo "<p class='msg success'>$successMsg</p>"; ?>
  <?php if ($errorMsg) echo "<p class='msg error'>$errorMsg</p>"; ?>

  <form method="POST" action="transfer.php">
    <!-- Recipient -->
    <input type="text" name="recipient" placeholder="Enter Recipient Email or ID" required>

    <!-- Amount -->
    <input type="number" step="0.01" min="1" name="amount" placeholder="Enter Amount (₹)" required>

    <!-- Description -->
    <input type="text" name="description" placeholder="Description (optional)">

    <!-- Submit -->
    <button type="submit" name="transfer">🚀 Send Money</button>
  </form>

  <div style="text-align:center; margin-top:20px; font-size:14px; opacity:0.8;">
    💳 Your Balance: ₹<?php echo number_format($wallet_balance, 2); ?>
  </div>
</div>

</body>
</html>
