<?php
require_once '../config/functions.php';
requireAdminLogin();
require_once '../vendor/autoload.php';
require_once '../models/Student.php';

use Dompdf\Dompdf;

$studentModel = new Student();
$students = $studentModel->getAll();

$html = '<h1>Student List - Spoken English Camp</h1>';
$html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%">';
$html .= '<tr><th>ID</th><th>Name</th><th>Gender</th><th>Age</th><th>Level</th><th>Session</th><th>Phone</th></tr>';
foreach ($students as $s) {
    $html .= '<tr>';
    $html .= '<td>'.$s['student_id'].'</td>';
    $html .= '<td>'.clean($s['full_name']).'</td>';
    $html .= '<td>'.$s['gender'].'</td>';
    $html .= '<td>'.$s['age'].'</td>';
    $html .= '<td>'.$s['english_level'].'</td>';
    $html .= '<td>'.$s['session'].'</td>';
    $html .= '<td>'.clean($s['parent_phone']).'</td>';
    $html .= '</tr>';
}
$html .= '</table>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('student_list.pdf', ['Attachment' => true]);