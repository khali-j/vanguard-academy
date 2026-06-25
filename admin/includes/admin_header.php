<?php
// admin/includes/admin_header.php
require_once __DIR__ . '/../../config/functions.php';
requireAdminLogin();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Spoken English Summer Camp</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="bg-primary text-white vh-100 p-3" style="width: 250px;" id="sidebar-wrapper">
        <div class="text-center mb-4">
            <h5 class="fw-bold">Admin Panel</h5>
            <small>Welcome, <?= clean($_SESSION['admin_name'] ?? '') ?></small>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="dashboard.php" class="nav-link text-white"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="students.php" class="nav-link text-white"><i class="fas fa-users me-2"></i> Students</a></li>
            <li class="nav-item"><a href="add_student.php" class="nav-link text-white"><i class="fas fa-user-plus me-2"></i> Add Student</a></li>
            <li class="nav-item"><a href="teachers.php" class="nav-link text-white"><i class="fas fa-chalkboard-teacher me-2"></i> Teachers</a></li>
            <li class="nav-item"><a href="courses.php" class="nav-link text-white"><i class="fas fa-book me-2"></i> Courses</a></li>
            <li class="nav-item"><a href="reports.php" class="nav-link text-white"><i class="fas fa-file-pdf me-2"></i> Reports</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link text-white"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
        </ul>
    </div>
    <!-- Page content -->
    <div class="flex-grow-1 p-4">