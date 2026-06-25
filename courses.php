<?php
require_once 'models/Course.php';
$courseModel = new Course();
$courses = $courseModel->getAll();
$pageTitle = 'Courses';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<div class="container py-5">
    <h1 class="text-primary mb-4">Our Courses</h1>
    <div class="row">
        <?php foreach ($courses as $course): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-primary"><?= clean($course['course_name']) ?></h5>
                    <p class="card-text"><?= clean($course['description']) ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>