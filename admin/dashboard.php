<?php
require_once '../models/Student.php';
require_once '../models/Course.php';
require_once '../models/Teacher.php';
include 'includes/admin_header.php';
// ... page content ...
include 'includes/admin_footer.php';

$studentModel = new Student();
$totalStudents = $studentModel->countAll();
$maleCount = $studentModel->countByGender('Male');
$femaleCount = $studentModel->countByGender('Female');
$courseModel = new Course();
$totalCourses = count($courseModel->getAll());
$teacherModel = new Teacher();
$totalTeachers = count($teacherModel->getAll());
?>

<h2 class="mb-4"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Overview</h2>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white shadow">
            <div class="card-body">
                <h5>Total Students</h5>
                <h3><?= $totalStudents ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white shadow">
            <div class="card-body">
                <h5>Male Students</h5>
                <h3><?= $maleCount ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white shadow">
            <div class="card-body">
                <h5>Female Students</h5>
                <h3><?= $femaleCount ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark shadow">
            <div class="card-body">
                <h5>Courses</h5>
                <h3><?= $totalCourses ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <canvas id="genderChart" height="200"></canvas>
    </div>
    <div class="col-md-6">
        <canvas id="sessionChart" height="200"></canvas>
    </div>
</div>

<script>
// Chart.js data
const genderCtx = document.getElementById('genderChart').getContext('2d');
new Chart(genderCtx, {
    type: 'doughnut',
    data: {
        labels: ['Male', 'Female'],
        datasets: [{
            data: [<?= $maleCount ?>, <?= $femaleCount ?>],
            backgroundColor: ['#198754','#0dcaf0']
        }]
    }
});

const sessionCtx = document.getElementById('sessionChart').getContext('2d');
new Chart(sessionCtx, {
    type: 'bar',
    data: {
        labels: ['Morning', 'Afternoon', 'Evening'],
        datasets: [{
            label: 'Students per session',
            data: [
                <?= $studentModel->countBySession('Morning') ?>,
                <?= $studentModel->countBySession('Afternoon') ?>,
                <?= $studentModel->countBySession('Evening') ?>
            ],
            backgroundColor: '#0d6efd'
        }]
    }
});
</script>

<?php include 'includes/admin_footer.php'; ?>