<?php
require_once 'models/Teacher.php';
$teacherModel = new Teacher();
$teachers = $teacherModel->getAll();
$pageTitle = 'Teachers';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <h1 class="text-primary mb-4">Meet Our Teachers</h1>
    <div class="row">
        <?php if (count($teachers) > 0): ?>
            <?php foreach ($teachers as $t): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center shadow-sm">
                    <img src="assets/images/teachers/<?= clean($t['photo']) ?>" 
                         class="card-img-top rounded-circle mx-auto mt-3" 
                         style="width:120px; height:120px; object-fit:cover;" 
                         alt="<?= clean($t['full_name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= clean($t['full_name']) ?></h5>
                        <p class="text-muted"><?= clean($t['qualification']) ?></p>
                        <p><small><?= clean($t['experience']) ?></small></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">No teachers have been added yet. Please check back later.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>