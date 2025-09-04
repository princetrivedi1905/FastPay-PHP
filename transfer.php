<?php
include 'config.php';
session_start();

// ✅ User must be logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit;
}

$successMsg = "";
$errorMsg   = "";

// Fetch wallet balance + password
try {
    $stmt = $conn->prepare("
        SELECT w.balance, u.password 
        FROM wallet w 
        JOIN users u ON w.user_id = u.id 
        WHERE w.user_id = ? LIMIT 1
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $wallet = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$wallet) {
        // Create wallet if missing
        $stmt = $conn->prepare("INSERT INTO wallet (user_id, balance) VALUES (?, 0)");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        $wallet = ['balance' => 0, 'password' => ''];
    }

    $wallet_balance     = (float)($wallet['balance'] ?? 0);
    $user_password_hash = $wallet['password'] ?? '';

    if (isset($_POST['transfer'])) {
        $received_email = strtolower(trim($_POST['received_email'] ?? ''));
        $amount         = (float)($_POST['amount'] ?? 0);
        $description    = trim($_POST['description'] ?? '');
        $password       = $_POST['password'] ?? '';

        // ✅ Validations
        if ($received_email === "" || $amount <= 0 || $password === "") {
            $errorMsg = "⚠️ Please fill all required fields!";
        } elseif (!password_verify($password, $user_password_hash)) {
            $errorMsg = "❌ Incorrect password!";
        } else {
            // Find recipient
            $stmt = $conn->prepare("SELECT id FROM users WHERE LOWER(email) = ? LIMIT 1");
            $stmt->bind_param("s", $received_email);
            $stmt->execute();
            $rres = $stmt->get_result();
            $stmt->close();

            if ($rres->num_rows === 0) {
                $errorMsg = "⚠️ Recipient not found!";
            } else {
                $recipient_id = (int)$rres->fetch_assoc()['id'];
                if ($recipient_id === (int)$user_id) {
                    $errorMsg = "⚠️ You cannot transfer money to yourself!";
                } else {
                    // Make sure recipient wallet exists
                    $stmt = $conn->prepare("SELECT 1 FROM wallet WHERE user_id = ? LIMIT 1");
                    $stmt->bind_param("i", $recipient_id);
                    $stmt->execute();
                    $hasWallet = $stmt->get_result()->num_rows > 0;
                    $stmt->close();

                    if (!$hasWallet) {
                        $stmt = $conn->prepare("INSERT INTO wallet (user_id, balance) VALUES (?, 0)");
                        $stmt->bind_param("i", $recipient_id);
                        $stmt->execute();
                        $stmt->close();
                    }

                    // ✅ Transaction block
                    $conn->begin_transaction();
                    try {
                        // Lock sender wallet
                        $stmt = $conn->prepare("SELECT balance FROM wallet WHERE user_id = ? FOR UPDATE");
                        $stmt->bind_param("i", $user_id);
                        $stmt->execute();
                        $senderBal = (float)$stmt->get_result()->fetch_column();
                        $stmt->close();

                        if ($amount > $senderBal) {
                            throw new Exception("❌ Insufficient balance!");
                        }

                        // Deduct sender
                        $stmt = $conn->prepare("UPDATE wallet SET balance = balance - ? WHERE user_id = ?");
                        $stmt->bind_param("di", $amount, $user_id);
                        $stmt->execute();
                        $stmt->close();

                        // Credit recipient
                        $stmt = $conn->prepare("SELECT balance FROM wallet WHERE user_id = ? FOR UPDATE");
                        $stmt->bind_param("i", $recipient_id);
                        $stmt->execute();
                        $stmt->get_result(); // acquire lock
                        $stmt->close();

                        $stmt = $conn->prepare("UPDATE wallet SET balance = balance + ? WHERE user_id = ?");
                        $stmt->bind_param("di", $amount, $recipient_id);
                        $stmt->execute();
                        $stmt->close();

                        // Insert transactions
                        $desc_sender    = "Transfer to {$received_email}" . ($description ? " - {$description}" : "");
                        $desc_recipient = "Received from User#{$user_id}" . ($description ? " - {$description}" : "");

                        $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'debit', ?, ?)");
                        $stmt->bind_param("ids", $user_id, $amount, $desc_sender);
                        $stmt->execute();
                        $stmt->close();

                        $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'credit', ?, ?)");
                        $stmt->bind_param("ids", $recipient_id, $amount, $desc_recipient);
                        $stmt->execute();
                        $stmt->close();

                        $conn->commit();
                        $successMsg     = "✅ ₹" . number_format($amount, 2) . " successfully transferred!";
                        $wallet_balance = $senderBal - $amount;

                    } catch (Exception $e) {
                        $conn->rollback();
                        $errorMsg = $e->getMessage();
                    }
                }
            }
        }
    }
} catch (Throwable $e) {
    $errorMsg = "DB Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transfer Money</title>
<style>
body { font-family: Poppins, sans-serif; background:#0f2027; color:white; margin:0; padding:0;}
.transfer-box { background:#1b2735; padding:25px; border-radius:15px; max-width:500px; margin:40px auto; box-shadow:0 0 15px rgba(0,0,0,0.4); }
.transfer-box h2 { text-align:center; color:#00eaff; margin-bottom:20px; }
.transfer-box form { display:flex; flex-direction:column; gap:15px; }
.transfer-box input { padding:12px; border:none; border-radius:8px; outline:none; font-size:16px; }
.transfer-box button { padding:12px; border:none; border-radius:8px; font-weight:600; font-size:16px; cursor:pointer; background:linear-gradient(90deg,#00c6ff,#0072ff); color:white; }
.msg { text-align:center; margin:15px 0; font-weight:600; }
.success { color:#4CAF50; }
.error { color:#FF5252; }
.small { font-size:13px; opacity:.85; text-align:center; margin-top:10px; }
.link { color:#00eaff; text-decoration:none; }
.link:hover{ text-decoration:underline; }
</style>
</head>
<body>
<div class="transfer-box">
    <h2>📤 Transfer Money</h2>

    <?php if (!empty($successMsg)): ?>
        <p class="msg success"><?= htmlspecialchars($successMsg) ?></p>
    <?php endif; ?>
    <?php if (!empty($errorMsg)): ?>
        <p class="msg error"><?= htmlspecialchars($errorMsg) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="email" name="received_email" placeholder="Recipient Email" required>
        <input type="number" step="0.01" min="1" name="amount" placeholder="Amount (₹)" required>
        <input type="text" name="description" placeholder="Description (optional)">
        <input type="password" name="password" placeholder="Your Password" required>
        <button type="submit" name="transfer">🚀 Send Money</button>
    </form>

    <div class="small">💳 Your Balance: ₹<?= number_format((float)$wallet_balance, 2) ?></div>
    <div class="small"><a class="link" href="history.php">🧾 View Transaction History</a></div>
</div>
</body>
</html>
