<?php
require_once '../models/Student.php';
include 'includes/admin_header.php';

$studentModel = new Student();
$filters = [];
if (isset($_GET['session']) && $_GET['session'] !== '') {
    $filters['session'] = clean($_GET['session']);
}
if (isset($_GET['level']) && $_GET['level'] !== '') {
    $filters['english_level'] = clean($_GET['level']);
}
if (isset($_GET['search'])) {
    $filters['search'] = clean($_GET['search']);
}
$students = $studentModel->getAll($filters);
?>

<h2 class="mb-4">Student Management</h2>

<!-- Filter form -->
<form method="get" class="row g-2 mb-4">
    <div class="col-md-3">
        <input type="text" name="search" class="form-control" placeholder="Search name/email" value="<?= $_GET['search'] ?? '' ?>">
    </div>
    <div class="col-md-2">
        <select name="session" class="form-select">
            <option value="">All Sessions</option>
            <option <?= ($_GET['session']??'')=='Morning'?'selected':'' ?>>Morning</option>
            <option <?= ($_GET['session']??'')=='Afternoon'?'selected':'' ?>>Afternoon</option>
            <option <?= ($_GET['session']??'')=='Evening'?'selected':'' ?>>Evening</option>
        </select>
    </div>
    <div class="col-md-2">
        <select name="level" class="form-select">
            <option value="">All Levels</option>
            <option <?= ($_GET['level']??'')=='Beginner'?'selected':'' ?>>Beginner</option>
            <option <?= ($_GET['level']??'')=='Intermediate'?'selected':'' ?>>Intermediate</option>
            <option <?= ($_GET['level']??'')=='Advanced'?'selected':'' ?>>Advanced</option>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Filter</button>
    </div>
    <div class="col-md-3">
        <a href="add_student.php" class="btn btn-success w-100"><i class="fas fa-plus me-1"></i> Add Student</a>
    </div>
</form>

<table id="studentsTable" class="table table-striped table-bordered">
    <thead class="table-primary">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Age</th>
            <th>English Level</th>
            <th>Session</th>
            <th>Parent Phone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s['student_id'] ?></td>
            <td><?= clean($s['full_name']) ?></td>
            <td><?= $s['gender'] ?></td>
            <td><?= $s['age'] ?></td>
            <td><?= $s['english_level'] ?></td>
            <td><?= $s['session'] ?></td>
            <td><?= clean($s['parent_phone']) ?></td>
            <td>
                <a href="edit_student.php?id=<?= $s['student_id'] ?>" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                <a href="delete_student.php?id=<?= $s['student_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this student?')" title="Delete"><i class="fas fa-trash"></i></a>
                <a href="print_card.php?id=<?= $s['student_id'] ?>" class="btn btn-sm btn-info" target="_blank"><i class="fas fa-print"></i></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
$(document).ready(function() {
    $('#studentsTable').DataTable({
        pageLength: 25,
        order: [[0, 'desc']]
    });
});
</script>

<?php include 'includes/admin_footer.php'; ?>