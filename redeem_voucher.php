<?php
header("Content-Type: application/json");
include __DIR__ . "/config.php";

$code = null;
$user_id = null;

// ✅ Fetch JSON body
$input = json_decode(file_get_contents("php://input"), true);

if ($input && isset($input['code']) && isset($input['user_id'])) {
    $code = trim($input['code']);
    $user_id = intval($input['user_id']);
}
// ✅ Fallback for POST form
elseif (isset($_POST['code']) && isset($_POST['user_id'])) {
    $code = trim($_POST['code']);
    $user_id = intval($_POST['user_id']);
}

// ✅ Validate input
if (empty($code) || empty($user_id)) {
    echo json_encode([
        "status" => "error",
        "message" => "Voucher code and User ID required"
    ]);
    exit;
}

// ✅ Check voucher (prepared statement)
$stmt = $conn->prepare("SELECT * FROM vouchers WHERE code=? AND status='unused' LIMIT 1");
$stmt->bind_param("s", $code);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid or already used voucher"
    ]);
    exit;
}

$voucher = $res->fetch_assoc();
$amount = floatval($voucher['amount']);

// ✅ Begin transaction
$conn->begin_transaction();

try {
    // Update voucher
    $stmt = $conn->prepare("UPDATE vouchers SET status='used', user_id=?, used_at=NOW() WHERE id=?");
    $stmt->bind_param("ii", $user_id, $voucher['id']);
    $stmt->execute();

    // Update user wallet
    $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id=?");
    $stmt->bind_param("di", $amount, $user_id);
    $stmt->execute();

    // Add transaction
    $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, created_at) VALUES (?,?,?,NOW())");
    $type = 'credit';
    $stmt->bind_param("isd", $user_id, $type, $amount);
    $stmt->execute();

    // ✅ Commit transaction
    $conn->commit();

    echo json_encode([
        "status" => "success",
        "message" => "Voucher redeemed successfully",
        "amount" => $amount
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        "status" => "error",
        "message" => "Something went wrong: " . $e->getMessage()
    ]);
}
?>
