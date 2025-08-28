<?php
header("Content-Type: application/json");
include __DIR__ . "/config.php";



// POST amount check
$amount = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Case 1: x-www-form-urlencoded or form-data
    if (isset($_POST['amount'])) {
        $amount = $_POST['amount'];
    }
    // Case 2: raw JSON body
    else {
        $data = json_decode(file_get_contents("php://input"), true);
        if (isset($data['amount'])) {
            $amount = $data['amount'];
        }
    }
}

if (empty($amount) || !is_numeric($amount)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid amount"
    ]);
    exit;
}

// unique code generate
$code = strtoupper(bin2hex(random_bytes(4)));

$sql = "INSERT INTO vouchers (code, amount) VALUES ('$code', '$amount')";
if ($conn->query($sql)) {
    echo json_encode([
        "status" => "success",
        "code" => $code,
        "amount" => $amount
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => $conn->error
    ]);
}
?>
