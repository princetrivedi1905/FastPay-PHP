<?php
// Database connection
include 'config.php'; // Ensure this file has $conn

if(isset($_POST['user_id']) && isset($_POST['amount'])) {
    $user_id = $_POST['user_id'];
    $amount = $_POST['amount'];

    // Step 1: Insert into transactions table
    $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, created_at) VALUES (?, 'credit', ?, NOW())");
    $stmt->bind_param("id", $user_id, $amount);

    if($stmt->execute()) {
        // Step 2: Update wallet balance
        $update = $conn->query("UPDATE wallet SET balance = balance + $amount WHERE user_id='$user_id'");

        if($update) {
            // Step 3: Fetch updated balance
            $wallet = $conn->query("SELECT balance FROM wallet WHERE user_id='$user_id'")->fetch_assoc();
            $balance = $wallet['balance'];

            echo json_encode([
                "status" => "success",
                "message" => "Amount added and wallet updated.",
                "balance" => "₹" . number_format($balance, 2)
                
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Wallet update failed: " . $conn->error
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Transaction insert failed: " . $stmt->error
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "User ID and Amount required"
    ]);
}

$conn->close();
?>
