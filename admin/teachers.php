<?php
require_once '../models/Teacher.php';
require_once '../config/functions.php';
include 'includes/admin_header.php';

$teacherModel = new Teacher();
$teachers = $teacherModel->getAll();

// Handle add teacher (simplified)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_teacher'])) {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) die('Invalid request');
    $data = [
        'full_name' => clean($_POST['full_name']),
        'qualification' => clean($_POST['qualification']),
        'experience' => clean($_POST['experience']),
        'photo' => 'default.jpg' // you can add file upload later
    ];
    // Assume a create() method exists in Teacher model (you can add it).
    // For now, we'll insert directly using PDO.
    $db = new Database();
    $conn = $db->getConnection();
    $stmt = $conn->prepare("INSERT INTO teachers (full_name, qualification, experience, photo) VALUES (:name, :qual, :exp, :photo)");
    $stmt->execute([
        'name' => $data['full_name'],
        'qual' => $data['qualification'],
        'exp' => $data['experience'],
        'photo' => $data['photo']
    ]);
    header('Location: teachers.php?added=1');
    exit;
}
?>

<h2>Teachers Management</h2>
<a href="?show=add" class="btn btn-primary mb-3">Add New Teacher</a>

<?php if (isset($_GET['show']) && $_GET['show'] == 'add'): ?>
<div class="card mb-4">
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="qualification" class="form-control" placeholder="Qualification">
                </div>
                <div class="col-md-3">
                    <input type="text" name="experience" class="form-control" placeholder="Experience">
                </div>
                <div class="col-md-3">
                    <button type="submit" name="add_teacher" class="btn btn-success w-100">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<table class="table table-striped">
    <thead>
        <tr><th>ID</th><th>Name</th><th>Qualification</th><th>Experience</th><th>Photo</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($teachers as $t): ?>
        <tr>
            <td><?= $t['teacher_id'] ?></td>
            <td><?= clean($t['full_name']) ?></td>
            <td><?= clean($t['qualification']) ?></td>
            <td><?= clean($t['experience']) ?></td>
            <td><img src="<?= base_url('assets/images/teachers/'.$t['photo']) ?>" width="50" height="50" class="rounded-circle"></td>
            <td>
                <a href="edit_teacher.php?id=<?= $t['teacher_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete_teacher.php?id=<?= $t['teacher_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/admin_footer.php'; ?>