<?php
$pageTitle = 'Home';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero bg-primary text-white text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Welcome to Spoken English Summer Camp</h1>
        <p class="lead">Improve your English speaking skills in a fun, interactive environment.</p>
        <a href="register.php" class="btn btn-light btn-lg text-primary fw-bold mt-3">Register Now</a>
    </div>
</section>

<!-- Welcome & Objectives -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <h2 class="text-primary">Our Mission</h2>
                <p>We aim to equip students with confident English communication skills through immersive activities, expert guidance, and a supportive community.</p>
                <h2 class="text-primary mt-4">Why Choose Us?</h2>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check-circle text-primary me-2"></i>Experienced native‑level instructors</li>
                    <li><i class="fas fa-check-circle text-primary me-2"></i>Small group sizes for personal attention</li>
                    <li><i class="fas fa-check-circle text-primary me-2"></i>Fun activities: debates, games, role‑plays</li>
                    <li><i class="fas fa-check-circle text-primary me-2"></i>Flexible morning, afternoon & evening sessions</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="assets/images/classroom.jpg" alt="Classroom" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="bg-light py-5 text-center">
    <div class="container">
        <h2>Ready to Speak Confidently?</h2>
        <p class="lead mb-4">Join hundreds of students who transformed their English this summer.</p>
        <a href="register.php" class="btn btn-primary btn-lg px-5">Enroll Now</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>