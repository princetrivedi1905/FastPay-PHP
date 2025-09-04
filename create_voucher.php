<?php
header("Content-Type: application/json");
include __DIR__ . "/config.php";

$amount = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['amount'])) {
        $amount = $_POST['amount'];
    } else {
        $data = json_decode(file_get_contents("php://input"), true);
        if (isset($data['amount'])) {
            $amount = $data['amount'];
        }
    }
}

// Validate amount
if (empty($amount) || !is_numeric($amount) || $amount <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid amount"
    ]);
    exit;
}

// Generate unique code (12 chars)
$code = strtoupper(bin2hex(random_bytes(6)));

// Insert into DB
$stmt = $conn->prepare("INSERT INTO vouchers (code, amount) VALUES (?, ?)");
$stmt->bind_param("sd", $code, $amount);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "code" => $code,
        "amount" => $amount
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => $stmt->error
    ]);
}
$stmt->close();
?>
