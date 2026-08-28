<?php
require 'vendor/autoload.php'; // Load PhpSpreadsheet
include 'db_connect.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Handle filters
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM feedback WHERE 1";

if (!empty($type_filter)) {
    $sql .= " AND type = '" . mysqli_real_escape_string($conn, $type_filter) . "'";
}

if (!empty($search)) {
    $search_esc = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (name LIKE '%$search_esc%' OR email LIKE '%$search_esc%' OR message LIKE '%$search_esc%')";
}

$sql .= " ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

// Create spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Title row
$sheet->setCellValue('A1', 'Customer Feedback Report');
$sheet->mergeCells('A1:F1');
$sheet->getStyle('A1')->getFont()->setSize(16)->setBold(true)->getColor()->setARGB('1565C0');
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Header row
$headers = ['ID', 'Name', 'Email', 'Type', 'Message', 'Date'];
$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '2', $header);
    $col++;
}

// Style header row
$sheet->getStyle('A2:F2')->applyFromArray([
    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2E7D32']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
]);

// Insert data
$rowNum = 3;
while ($row = mysqli_fetch_assoc($result)) {
    $sheet->setCellValue('A' . $rowNum, $row['id']);
    $sheet->setCellValue('B' . $rowNum, $row['name']);
    $sheet->setCellValue('C' . $rowNum, $row['email']);
    $sheet->setCellValue('D' . $rowNum, ucfirst($row['type']));
    $sheet->setCellValue('E' . $rowNum, $row['message']);
    $sheet->setCellValue('F' . $rowNum, $row['created_at']);

    // Zebra stripe effect
    if ($rowNum % 2 == 0) {
        $sheet->getStyle("A{$rowNum}:F{$rowNum}")->getFill()->setFillType(Fill::FILL_SOLID)
              ->getStartColor()->setRGB('F1F8E9');
    }

    $rowNum++;
}

// Auto size columns
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Borders for neatness
$sheet->getStyle("A2:F" . ($rowNum - 1))->getBorders()->getAllBorders()
      ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
      ->getColor()->setRGB('AAAAAA');

// File name
$filename = "feedback_report_" . date('Y-m-d_H-i-s') . ".xlsx";

// Output file to browser
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
