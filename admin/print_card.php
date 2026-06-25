<?php
require_once '../config/functions.php';
requireAdminLogin();
require_once '../models/Student.php';

$id = $_GET['id'] ?? 0;
$studentModel = new Student();
$student = $studentModel->getById($id);
if (!$student) die('Student not found.');
?>
<!DOCTYPE html>
<html>
<head><title>Registration Card</title>
<style>
body { font-family: sans-serif; }
.card { border: 2px solid #0d6efd; width: 350px; padding: 20px; margin: 20px auto; }
</style>
</head>
<body onload="window.print()">
<div class="card">
    <h3>English Camp ID: <?= $student['student_id'] ?></h3>
    <p><strong>Name:</strong> <?= clean($student['full_name']) ?></p>
    <p><strong>Session:</strong> <?= $student['session'] ?></p>
    <p><strong>Level:</strong> <?= $student['english_level'] ?></p>
    <p><strong>Emergency:</strong> <?= clean($student['emergency_contact']) ?></p>
    <p><strong>Registration Date:</strong> <?= $student['registration_date'] ?></p>
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= $student['student_id'] ?>" alt="QR">
</div>
</body>
</html>