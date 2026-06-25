<?php
$pageTitle = 'Contact';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<div class="container py-5">
    <h1 class="text-primary mb-4">Contact Us</h1>
    <div class="row">
        <div class="col-md-6">
            <p><i class="fas fa-phone me-2"></i> +123 456 7890</p>
            <p><i class="fas fa-envelope me-2"></i> info@englishcamp.com</p>
            <p><i class="fas fa-map-marker-alt me-2"></i> 123 Main Street, City</p>
            <a href="https://wa.me/1234567890" class="btn btn-success" target="_blank">
                <i class="fab fa-whatsapp me-1"></i> Chat on WhatsApp
            </a>
        </div>
        <div class="col-md-6">
            <form method="post" action="">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <div class="mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                </div>
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                </div>
                <div class="mb-3">
                    <textarea name="message" rows="4" class="form-control" placeholder="Message" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>