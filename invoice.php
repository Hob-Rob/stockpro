<?php
require('fpdf/fpdf.php');
session_start();

$conn = new mysqli("127.0.0.1", "root", "root", "stockpro");

if (!isset($_SESSION['user'])) {
    die("Not logged in");
}

$order_id = $_GET['id'];

// Get order
$order = $conn->query("SELECT * FROM orders WHERE id=$order_id")->fetch_assoc();

// Security
if ($_SESSION['role'] !== 'admin' && $order['user_id'] != $_SESSION['user']) {
    die("Access denied");
}

// Get items
$items = $conn->query("
    SELECT oi.quantity, oi.price, p.name 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $order_id
");

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();

// ---------- HEADER ----------
$pdf->SetFont('Arial', 'B', 20);
$pdf->Cell(0, 10, 'StockPro', 0, 1);

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Inventory & Sales System', 0, 1);
$pdf->Ln(5);

// ---------- INVOICE TITLE ----------
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'INVOICE', 0, 1, 'R');
$pdf->Ln(5);

// ---------- ORDER INFO ----------
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(100, 8, 'Order ID: #' . $order['id'], 0, 0);
$pdf->Cell(0, 8, 'Date: ' . $order['created_at'], 0, 1);

$pdf->Ln(5);

// ---------- TABLE HEADER ----------
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(230, 230, 230);

$pdf->Cell(90, 8, 'Product', 1, 0, 'L', true);
$pdf->Cell(30, 8, 'Qty', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Price', 1, 1, 'R', true);

// ---------- ITEMS ----------
$pdf->SetFont('Arial', '', 12);

while ($item = $items->fetch_assoc()) {
    $pdf->Cell(90, 8, $item['name'], 1);
    $pdf->Cell(30, 8, $item['quantity'], 1, 0, 'C');
    $pdf->Cell(40, 8, '£' . number_format($item['price'], 2), 1, 1, 'R');
}

// ---------- TOTAL ----------
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(120);
$pdf->Cell(40, 10, 'Total:', 0, 0, 'R');
$pdf->Cell(30, 10, '£' . number_format($order['total'], 2), 0, 1, 'R');

// ---------- FOOTER ----------
$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 5, 'Thank you for your business!', 0, 1, 'C');

// Output
$pdf->Output("I", "invoice_" . $order['id'] . ".pdf");
?>