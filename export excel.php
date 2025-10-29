<?php
session_start();
if ($_SESSION['role'] != "admin") {
    die("Access denied");
}
require 'vendor/autoload.php';
include "config.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Fetch payments
$sql = "SELECT p.payment_id, u.name, p.amount, p.payment_date 
        FROM payments p JOIN users u ON p.user_id = u.user_id
        ORDER BY p.payment_date DESC";
$result = $conn->query($sql);

// Create spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setCellValue('A1', 'Payment ID');
$sheet->setCellValue('B1', 'Driver Name');
$sheet->setCellValue('C1', 'Amount');
$sheet->setCellValue('D1', 'Date');

$row = 2;
while ($r = $result->fetch_assoc()) {
    $sheet->setCellValue('A'.$row, $r['payment_id']);
    $sheet->setCellValue('B'.$row, $r['name']);
    $sheet->setCellValue('C'.$row, $r['amount']);
    $sheet->setCellValue('D'.$row, $r['payment_date']);
    $row++;
}

// Output as download
$filename = "payments.xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
