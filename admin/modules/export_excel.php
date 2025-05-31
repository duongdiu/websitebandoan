<?php
// Kết nối database
require 'vendor/autoload.php';
include '../../config.php';
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Truy vấn dữ liệu
$sql = "SELECT order_id, fullname, address, total_price, payment_method, order_status, created_at FROM orders WHERE order_status = 'completed' ORDER BY created_at DESC";
$result = $conn->query($sql);
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Tạo file Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setCellValue('A1', 'Mã Đơn')
      ->setCellValue('B1', 'Khách Hàng')
      ->setCellValue('C1', 'Địa Chỉ')
      ->setCellValue('D1', 'Tổng Tiền')
      ->setCellValue('E1', 'Thanh Toán')
      ->setCellValue('F1', 'Trạng Thái')
      ->setCellValue('G1', 'Ngày Đặt');

$rowNum = 2;
foreach ($data as $row) {
    $sheet->setCellValue("A$rowNum", $row['order_id'])
          ->setCellValue("B$rowNum", $row['fullname'])
          ->setCellValue("C$rowNum", $row['address'])
          ->setCellValue("D$rowNum", $row['total_price'])
          ->setCellValue("E$rowNum", $row['payment_method'])
          ->setCellValue("F$rowNum", $row['order_status'])
          ->setCellValue("G$rowNum", $row['created_at']);
    $rowNum++;
}

// Xuất file
$writer = new Xlsx($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="doanh_thu.xlsx"');
$writer->save('php://output');
$conn->close();
