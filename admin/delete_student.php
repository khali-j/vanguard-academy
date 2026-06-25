<?php
require_once '../models/Student.php';
require_once '../config/functions.php';
requireAdminLogin();

$id = $_GET['id'] ?? 0;
if ($id) {
    $studentModel = new Student();
    $studentModel->delete($id);
}
header('Location: students.php?msg=deleted');
exit;