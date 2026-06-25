<?php
require_once '../config/functions.php';
requireAdminLogin();
require_once '../vendor/autoload.php';
require_once '../models/Student.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$studentModel = new Student();
$students = $studentModel->getAll();

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Name');
$sheet->setCellValue('C1', 'Gender');
$sheet->setCellValue('D1', 'Age');
$sheet->setCellValue('E1', 'English Level');
$sheet->setCellValue('F1', 'Session');
$sheet->setCellValue('G1', 'Parent Phone');
$row = 2;
foreach ($students as $s) {
    $sheet->setCellValue('A'.$row, $s['student_id']);
    $sheet->setCellValue('B'.$row, $s['full_name']);
    $sheet->setCellValue('C'.$row, $s['gender']);
    $sheet->setCellValue('D'.$row, $s['age']);
    $sheet->setCellValue('E'.$row, $s['english_level']);
    $sheet->setCellValue('F'.$row, $s['session']);
    $sheet->setCellValue('G'.$row, $s['parent_phone']);
    $row++;
}
$writer = new Xlsx($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="student_list.xlsx"');
header('Cache-Control: max-age=0');
$writer->save('php://output');
exit;