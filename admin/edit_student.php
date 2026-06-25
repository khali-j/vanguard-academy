<?php
require_once '../models/Student.php';
include 'includes/admin_header.php';

$studentModel = new Student();
$id = $_GET['id'] ?? 0;
$student = $studentModel->getById($id);
if (!$student) {
    echo '<div class="alert alert-danger">Student not found.</div>';
    include 'includes/admin_footer.php';
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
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
            'notes' => clean($_POST['notes'])
        ];
        if ($studentModel->update($id, $data)) {
            header('Location: students.php?msg=updated');
            exit;
        } else {
            $error = 'Update failed.';
        }
    }
}
?>
<h2>Edit Student: <?= clean($student['full_name']) ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
    <!-- Pre-filled fields using $student array -->
    <div class="row g-3">
        <div class="col-md-6">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" value="<?= clean($student['full_name']) ?>" required>
        </div>
        <!-- ... all other fields, with value="<?= clean($student['field']) ?>" ... -->
        <div class="col-md-3">
            <label>Gender</label>
            <select name="gender" class="form-select">
                <option <?= $student['gender']=='Male'?'selected':'' ?>>Male</option>
                <option <?= $student['gender']=='Female'?'selected':'' ?>>Female</option>
                <option <?= $student['gender']=='Other'?'selected':'' ?>>Other</option>
            </select>
        </div>
        <!-- similar for english_level, session, etc. -->
    </div>
    <button type="submit" class="btn btn-primary mt-3">Update Student</button>
    <a href="students.php" class="btn btn-secondary mt-3">Cancel</a>
</form>
<?php include 'includes/admin_footer.php'; ?>