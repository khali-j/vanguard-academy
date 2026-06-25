<?php
require_once '../models/Student.php';
include 'includes/admin_header.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $student = new Student();
        $data = [
            'full_name' => clean($_POST['full_name']),
            'gender' => clean($_POST['gender']),
            'age' => (int)$_POST['age'],
            'edu_level' => clean($_POST['educational_level']),
            'school' => clean($_POST['school_name']),
            'grade' => clean($_POST['grade']),
            'parent_name' => clean($_POST['parent_name']),
            'parent_phone' => clean($_POST['parent_phone']),
            'student_phone' => clean($_POST['student_phone']),
            'email' => clean($_POST['email']),
            'address' => clean($_POST['address']),
            'english_level' => clean($_POST['english_level']),
            'session' => clean($_POST['session']),
            'emergency' => clean($_POST['emergency_contact']),
            'reg_date' => date('Y-m-d'),
            'notes' => clean($_POST['notes'])
        ];
        if ($student->create($data)) {
            $success = true;
        } else {
            $error = 'Failed to add student.';
        }
    }
}
?>
<h2>Add New Student</h2>
<?php if ($success): ?>
    <div class="alert alert-success">Student added successfully.</div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>
<!-- Same form as register.php, but action empty -->
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
    <!-- ... fields identical to public registration form ... -->
    <button type="submit" class="btn btn-primary">Save Student</button>
</form>
<?php include 'includes/admin_footer.php'; ?>