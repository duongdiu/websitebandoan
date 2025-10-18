<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Kết nối DB
include '../../config.php';

// Lấy filter
$filter = $_POST['filter'] ?? 'daily';

// Query dữ liệu
$sql = "SELECT order_id, created_at, order_status, final_total FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);

// Tạo Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// --- Header báo cáo ---
$storeName = "🍔 Tiệm ăn vặt";
$dateExport = date("d/m/Y H:i");

$sheet->setCellValue('A1', $storeName);
$sheet->mergeCells('A1:D1');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

$sheet->setCellValue('A2', "BÁO CÁO DOANH THU (" . strtoupper($filter) . ")");
$sheet->mergeCells('A2:D2');
$sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
$sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

$sheet->setCellValue('A3', "Ngày xuất: $dateExport");
$sheet->mergeCells('A3:D3');
$sheet->getStyle('A3')->getAlignment()->setHorizontal('center');

// --- Tiêu đề bảng ---
$sheet->setCellValue('A5', 'Mã đơn');
$sheet->setCellValue('B5', 'Ngày đặt');
$sheet->setCellValue('C5', 'Trạng thái');
$sheet->setCellValue('D5', 'Tổng tiền (VND)');

$sheet->getStyle('A5:D5')->getFont()->setBold(true);
$sheet->getStyle('A5:D5')->getAlignment()->setHorizontal('center');
$sheet->getStyle('A5:D5')->getFill()
      ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
      ->getStartColor()->setARGB('FFDB5112'); // màu cam

// --- Dữ liệu ---
$row = 6;
while ($order = $result->fetch_assoc()) {
    $sheet->setCellValue("A$row", $order['order_id']);
    $sheet->setCellValue("B$row", date("d/m/Y", strtotime($order['created_at'])));
    $sheet->setCellValue("C$row", $order['order_status']);
    $sheet->setCellValue("D$row", $order['final_total']);
    $row++;
}

// Auto width
foreach (range('A', 'D') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Xuất file
$filename = "Bao_cao_doanh_thu_" . date("Ymd_His") . ".xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;
