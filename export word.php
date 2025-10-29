<?php
session_start();
if ($_SESSION['role'] != "admin") {
    die("Access denied");
}
require 'vendor/autoload.php';
include "config.php";

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

// Fetch payments
$sql = "SELECT p.payment_id, u.name, p.amount, p.payment_date 
        FROM payments p JOIN users u ON p.user_id = u.user_id
        ORDER BY p.payment_date DESC";
$result = $conn->query($sql);

// Create Word document
$phpWord = new PhpWord();
$section = $phpWord->addSection();
$section->addTitle("Payments Report", 1);

// Add table
$table = $section->addTable();
$table->addRow();
$table->addCell()->addText("Payment ID");
$table->addCell()->addText("Driver Name");
$table->addCell()->addText("Amount");
$table->addCell()->addText("Date");

while ($r = $result->fetch_assoc()) {
    $table->addRow();
    $table->addCell()->addText($r['payment_id']);
    $table->addCell()->addText($r['name']);
    $table->addCell()->addText($r['amount']);
    $table->addCell()->addText($r['payment_date']);
}

// Output as download
$filename = "payments.docx";
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($phpWord, 'Word2007');
$writer->save("php://output");
exit;
