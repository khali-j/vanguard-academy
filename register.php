<?php
require_once 'models/Student.php';
require_once 'config/functions.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        // Sanitize and prepare data
        $student = new Student();
        $data = [
            'full_name' => clean($_POST['full_name']),
            'gender' => clean($_POST['gender']),
            'age' => (int)$_POST['age'],
            'edu_level' => clean($_POST['educational_level']),
            'school' => clean($_POST['school_name']),
            'grade' => clean($_POST['grade']),
            'parent_name' => clean($_POST['parent_name']),
            'parent_phone' => clean($_POST['parent_phone']),
            'student_phone' => clean($_POST['student_phone']),
            'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
            'address' => clean($_POST['address']),
            'english_level' => clean($_POST['english_level']),
            'session' => clean($_POST['session']),
            'emergency' => clean($_POST['emergency_contact']),
            'reg_date' => date('Y-m-d'),
            'notes' => clean($_POST['notes'])
        ];

        if ($student->create($data)) {
            $success = true;
            // Send confirmation email (simplified)
            $to = $data['email'];
            $subject = "Registration Confirmed - English Camp";
            $message = "Dear {$data['full_name']},\n\nThank you for registering for the Spoken English Summer Camp.\nSession: {$data['session']}\nWe'll contact you soon.\n\nBest regards,\nEnglish Camp Team";
            mail($to, $subject, $message);
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}

$pageTitle = 'Register';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <h1 class="text-primary mb-4">Student Registration</h1>

    <?php if ($success): ?>
        <div class="alert alert-success">Registration successful! A confirmation email has been sent.</div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="row g-3 needs-validation" novalidate>
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

        <!-- Personal Info -->
        <div class="col-md-6">
            <label class="form-label">Full Name *</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Gender *</label>
            <select name="gender" class="form-select" required>
                <option value="">Choose...</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Age *</label>
            <input type="number" name="age" class="form-control" min="5" max="30" required>
        </div>
        <!-- Educational -->
        <div class="col-md-6">
            <label>Educational Level</label>
            <input type="text" name="educational_level" class="form-control">
        </div>
        <div class="col-md-6">
            <label>School Name</label>
            <input type="text" name="school_name" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Grade</label>
            <input type="text" name="grade" class="form-control">
        </div>
        <!-- Parent info -->
        <div class="col-md-6">
            <label>Parent Name</label>
            <input type="text" name="parent_name" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Parent Phone</label>
            <input type="tel" name="parent_phone" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Student Phone</label>
            <input type="tel" name="student_phone" class="form-control">
        </div>
        <div class="col-md-6">
            <label>Email *</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="2"></textarea>
        </div>
        <!-- Language -->
        <div class="col-md-4">
            <label>English Level *</label>
            <select name="english_level" class="form-select" required>
                <option value="">Select</option>
                <option>Beginner</option>
                <option>Intermediate</option>
                <option>Advanced</option>
            </select>
        </div>
        <div class="col-md-4">
            <label>Preferred Session *</label>
            <select name="session" class="form-select" required>
                <option value="">Select</option>
                <option>Morning</option>
                <option>Afternoon</option>
                <option>Evening</option>
            </select>
        </div>
        <div class="col-md-4">
            <label>Emergency Contact</label>
            <input type="text" name="emergency_contact" class="form-control">
        </div>
        <div class="col-12">
            <label>Notes</label>
            <textarea name="notes" class="form-control" rows="3"></textarea>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary btn-lg">Submit Registration</button>
        </div>
    </form>
</div>
<?php include 'includes/footer.php'; ?>