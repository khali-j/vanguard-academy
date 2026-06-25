<?php
require_once '../models/Course.php';
require_once '../config/functions.php';
include 'includes/admin_header.php';

$courseModel = new Course();
$courses = $courseModel->getAll();

// Add course
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) die('Invalid request');
    $data = [
        'course_name' => clean($_POST['course_name']),
        'description' => clean($_POST['description'])
    ];
    $db = new Database();
    $conn = $db->getConnection();
    $stmt = $conn->prepare("INSERT INTO courses (course_name, description) VALUES (:name, :desc)");
    $stmt->execute(['name' => $data['course_name'], 'desc' => $data['description']]);
    header('Location: courses.php?added=1');
    exit;
}
?>

<h2>Courses Management</h2>
<a href="?show=add" class="btn btn-primary mb-3">Add New Course</a>

<?php if (isset($_GET['show']) && $_GET['show'] == 'add'): ?>
<div class="card mb-4">
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="course_name" class="form-control" placeholder="Course Name" required>
                </div>
                <div class="col-md-6">
                    <textarea name="description" class="form-control" placeholder="Description" rows="2"></textarea>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="add_course" class="btn btn-success w-100">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<table class="table table-striped">
    <thead>
        <tr><th>ID</th><th>Course Name</th><th>Description</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($courses as $c): ?>
        <tr>
            <td><?= $c['course_id'] ?></td>
            <td><?= clean($c['course_name']) ?></td>
            <td><?= clean($c['description']) ?></td>
            <td>
                <a href="edit_course.php?id=<?= $c['course_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete_course.php?id=<?= $c['course_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/admin_footer.php'; ?>