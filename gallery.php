<?php
require_once 'models/Gallery.php';
$galleryModel = new Gallery();
$images = $galleryModel->getAll();
$pageTitle = 'Gallery';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<div class="container py-5">
    <h1 class="text-primary mb-4">Camp Gallery</h1>
    <div class="row">
        <?php foreach ($images as $img): ?>
        <div class="col-lg-4 col-md-6 mb-4">
            <a href="assets/images/gallery/<?= clean($img['image_path']) ?>" data-lightbox="gallery">
                <img src="assets/images/gallery/<?= clean($img['image_path']) ?>" class="img-fluid rounded shadow-sm" alt="<?= clean($img['image_name']) ?>">
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<!-- Lightbox CSS (simple) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<?php include 'includes/footer.php'; ?>