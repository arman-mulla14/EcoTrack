<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_url = '/EcoTrack';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoTrack - Kadoli Waste Management</title>
    <!-- FontAwesome for modern icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <meta name="description" content="EcoTrack: Smart Waste Management System for Kadoli Grampanchayat">
</head>
<body>

<nav class="navbar glass-nav">
    <div class="container d-flex justify-between align-center">
        <a href="<?php echo $base_url; ?>/" class="navbar-brand">
            <i class="fa-solid fa-leaf"></i> EcoTrack
        </a>
        <ul class="navbar-nav">
            <li><a href="<?php echo $base_url; ?>/" class="nav-link">Home</a></li>
            <li><a href="<?php echo $base_url; ?>/#features" class="nav-link">Features</a></li>
            <li><a href="<?php echo $base_url; ?>/gallery.php" class="nav-link">Gallery</a></li>
            <li><a href="<?php echo $base_url; ?>/notifications.php" class="nav-link">Announcements</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <li><a href="<?php echo $base_url; ?>/admin/dashboard.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-gauge"></i> Admin Panel</a></li>
                <?php else: ?>
                    <li><a href="<?php echo $base_url; ?>/dashboard.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <?php endif; ?>
                <li><a href="<?php echo $base_url; ?>/logout.php" class="nav-link text-danger"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
            <?php else: ?>
                <li><a href="<?php echo $base_url; ?>/login.php" class="nav-link">Login</a></li>
                <li><a href="<?php echo $base_url; ?>/register.php" class="btn btn-primary">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<main style="flex-grow: 1;">
