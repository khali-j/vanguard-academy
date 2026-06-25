<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url() ?>">
            <i class="fas fa-language me-2"></i>English Camp
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('index.php') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('about.php') ?>">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('courses.php') ?>">Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('teachers.php') ?>">Teachers</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('gallery.php') ?>">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('contact.php') ?>">Contact</a></li>
                <li class="nav-item"><a class="btn btn-light text-primary fw-bold ms-2" href="<?= base_url('register.php') ?>">Register Now</a></li>
            </ul>
            <!-- Dark mode toggle -->
            <button id="darkModeToggle" class="btn btn-outline-light ms-3 rounded-circle" title="Toggle dark mode">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </div>
</nav>
<main class="flex-shrink-0">