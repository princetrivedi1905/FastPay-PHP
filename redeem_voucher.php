<?php
header("Content-Type: application/json");
include __DIR__ . "/config.php";

// JSON / Form data fetch
$input = json_decode(file_get_contents("php://input"), true);

$code = null;
$user_id = null;

// Case 1: JSON body
if ($input && isset($input['code']) && isset($input['user_id'])) {
    $code = $input['code'];
    $user_id = $input['user_id'];
}
// Case 2: x-www-form-urlencoded / form-data
elseif (isset($_POST['code']) && isset($_POST['user_id'])) {
    $code = $_POST['code'];
    $user_id = $_POST['user_id'];
}

if (empty($code) || empty($user_id)) {
    echo json_encode([
        "status" => "error",
        "message" => "Voucher code and User ID required"
    ]);
    exit;
}

// Voucher check
$res = $conn->query("SELECT * FROM vouchers WHERE code='$code' AND status='unused' LIMIT 1");
if ($res->num_rows == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid or already used voucher"
    ]);
    exit;
}

$voucher = $res->fetch_assoc();
$amount = $voucher['amount'];

// Update voucher
$conn->query("UPDATE vouchers SET status='used', user_id='$user_id', used_at=NOW() WHERE id=" . $voucher['id']);

// Update wallet balance
$conn->query("UPDATE users SET balance = balance + $amount WHERE id='$user_id'");

// Add transaction
$conn->query("INSERT INTO transactions (user_id, type, amount, created_at) VALUES ('$user_id','credit','$amount',NOW())");

// Response
echo json_encode([
    "status" => "success",
    "message" => "Voucher redeemed successfully",
    "amount" => $amount
]);
?>
