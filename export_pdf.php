<?php
include("db.php");
require __DIR__ . "/fpdf/fpdf.php";  // ✅ path set

session_start();
$user_id = $_SESSION['user_id'];

// Fetch transactions
$res = $conn->query("SELECT id, type, amount, created_at FROM transactions WHERE user_id='$user_id' ORDER BY id DESC");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont("Arial", "B", 16);
$pdf->Cell(0, 10, "FastPay - Transactions Report", 0, 1, "C");
$pdf->Ln(5);

// Table header
$pdf->SetFont("Arial", "B", 12);
$pdf->Cell(20, 10, "ID", 1);
$pdf->Cell(40, 10, "Type", 1);
$pdf->Cell(40, 10, "Amount", 1);
$pdf->Cell(60, 10, "Date", 1);
$pdf->Ln();

// Table data
$pdf->SetFont("Arial", "", 12);
while($row = $res->fetch_assoc()) {
    $pdf->Cell(20, 10, $row['id'], 1);
    $pdf->Cell(40, 10, ucfirst($row['type']), 1);

    // ✅ Rupee symbol ne avoid karva Rs. lakhyo
    $pdf->Cell(40, 10, "Rs. ".$row['amount'], 1);

    $pdf->Cell(60, 10, $row['created_at'], 1);
    $pdf->Ln();
}

$pdf->Output("D", "FastPay_Transactions.pdf"); // Download as PDF
