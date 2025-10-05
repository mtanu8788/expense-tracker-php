<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

session_start();
include("config/db.php");

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT category, amount, date, note FROM expenses WHERE user_id = $user_id");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Expenses");

$sheet->fromArray(['Category', 'Amount', 'Date', 'Note'], NULL, 'A1');
$row = 2;
while ($expense = $result->fetch_assoc()) {
    $sheet->setCellValue("A$row", $expense['category']);
    $sheet->setCellValue("B$row", $expense['amount']);
    $sheet->setCellValue("C$row", $expense['date']);
    $sheet->setCellValue("D$row", $expense['note']);
    $row++;
}

$writer = new Xlsx($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="expenses.xlsx"');
$writer->save("php://output");
exit();
?>
