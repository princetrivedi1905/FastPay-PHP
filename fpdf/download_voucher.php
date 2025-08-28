<?php
require("fpdf/fpdf.php");
include __DIR__ . "/config.php";

if (!isset($_GET['code'])) {
    die("Voucher code required");
}

$code = $_GET['code'];

// Voucher fetch karo DB mathi
$result = $conn->query("SELECT * FROM vouchers WHERE code='$code'");
if ($result->num_rows == 0) {
    die("Invalid voucher code");
}
$voucher = $result->fetch_assoc();

// PDF generate
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

$pdf->Cell(0, 10, "FastPay Voucher", 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', '', 14);
$pdf->Cell(0, 10, "Voucher Code: " . $voucher['code'], 0, 1);
$pdf->Cell(0, 10, "Amount: Rs. " . number_format($voucher['amount'], 2), 0, 1);
$pdf->Cell(0, 10, "Status: " . ucfirst($voucher['status']), 0, 1);
$pdf->Cell(0, 10, "Created At: " . $voucher['created_at'], 0, 1);

$pdf->Output("D", "voucher_" . $voucher['code'] . ".pdf");
?>
