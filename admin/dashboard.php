<?php
require_once '../includes/db.php';
session_start();
$base_url = '/EcoTrack';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}



// Stats
$user_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$complaint_count = $pdo->query("SELECT COUNT(*) FROM complaints")->fetchColumn();
$pending_complaints = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Processing'")->fetchColumn();

$dustbin_count = $pdo->query("SELECT COUNT(*) FROM dustbins")->fetchColumn();

// Pending Service Requests
$pending_dustbin_reqs = $pdo->query("SELECT COUNT(*) FROM requests WHERE request_type = 'New Dustbin' AND status = 'Pending'")->fetchColumn();
$pending_cleaning_reqs = $pdo->query("SELECT COUNT(*) FROM requests WHERE request_type = 'Environmental Cleaning' AND status = 'Pending'")->fetchColumn();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EcoTrack</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar glass-nav">
    <div class="container d-flex justify-between align-center">
        <a href="<?php echo $base_url; ?>/" class="navbar-brand">
            <i class="fa-solid fa-gauge"></i> EcoTrack Admin
        </a>
        <ul class="navbar-nav">
            <li><a href="<?php echo $base_url; ?>/admin/dashboard.php" class="nav-link active">Dashboard</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/dustbins.php" class="nav-link">Dustbins</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/complaints.php" class="nav-link">Complaints</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/gallery.php" class="nav-link">Gallery</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/notifications.php" class="nav-link">Announcements</a></li>
            <li><a href="<?php echo $base_url; ?>/logout.php" class="nav-link text-danger"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4 animate-fade-in">
    <div class="dashboard-header mb-4">
        <div>
            <h2>Admin Overview</h2>
            <p>System metrics and management</p>
        </div>
    </div>

    <style>
        .metric-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .metric-card {
            text-decoration: none;
            border-radius: 16px;
            padding: 2rem;
            color: #fff;
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            display: block;
        }
        .metric-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
        }
        .metric-card::before {
            content: '';
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            background: linear-gradient(rgba(255,255,255,0.1), rgba(255,255,255,0));
            z-index: 1;
        }
        .metric-card::after {
            content: '\\e0c0'; /* FontAwesome generic user icon, will override dynamically */
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            bottom: -20px;
            right: -10px;
            font-size: 8rem;
            opacity: 0.15;
            z-index: 0;
            transform: rotate(-15deg);
        }
        .metric-card > * { position: relative; z-index: 2; }
        
        .metric-users { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
        .metric-users::after { content: '\\f0c0'; } /* users */
        
        .metric-pending { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
        .metric-pending::after { content: '\\f252'; } /* hourglass */

        .metric-complaints { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .metric-complaints::after { content: '\\f46d'; } /* clipboard-list */

        .metric-dustbins { background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%); }
        .metric-dustbins::after { content: '\\f2ed'; } /* trash-can */

        .metric-title {
            font-size: 1.1rem;
            font-weight: 600;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }
        .metric-value {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.5rem;
        }
    </style>

    <div class="metric-grid">
        <!-- Total Users (No Link) -->
        <div class="metric-card metric-users">
            <div class="metric-title">Total Citizens</div>
            <div class="metric-value"><?= $user_count ?></div>
            <div style="font-size: 0.9rem; opacity: 0.8;">Registered to EcoTrack</div>
        </div>
        
        <!-- Pending Complaints Card Linked -->
        <a href="complaints.php" class="metric-card metric-pending">
            <div class="metric-title">Pending Tasks</div>
            <div class="metric-value"><?= $pending_complaints ?></div>
            <div style="font-size: 0.9rem; opacity: 0.8;">Issues awaiting processing <i class="fa-solid fa-arrow-right ml-1"></i></div>
        </a>

        <!-- Total Complaints Card Linked -->
        <a href="complaints.php" class="metric-card metric-complaints">
            <div class="metric-title">Total Reports</div>
            <div class="metric-value"><?= $complaint_count ?></div>
            <div style="font-size: 0.9rem; opacity: 0.8;">All-time complaints submitted <i class="fa-solid fa-arrow-right ml-1"></i></div>
        </a>

        <!-- Dustbins Card Linked -->
        <a href="dustbins.php" class="metric-card metric-dustbins">
            <div class="metric-title">Dustbins</div>
            <div class="metric-value"><?= $dustbin_count ?></div>
            <div style="font-size: 0.9rem; opacity: 0.8;">Monitored locations <i class="fa-solid fa-arrow-right ml-1"></i></div>
        </a>
    </div>

    <div class="grid grid-2 mt-4">
        <a href="gallery.php" class="card glass-panel text-center" style="text-decoration:none; color:inherit; transition: transform 0.2s;">
            <i class="fa-solid fa-camera mb-3 text-success" style="font-size: 2.5rem;"></i>
            <h3>Manage Gallery</h3>
            <p class="text-muted mt-2">Upload new images to the public community album.</p>
        </a>
        <a href="notifications.php" class="card glass-panel text-center" style="text-decoration:none; color:inherit; transition: transform 0.2s;">
            <i class="fa-solid fa-bullhorn mb-3 text-warning" style="font-size: 2.5rem;"></i>
            <h3>Broadcast Announcements</h3>
            <p class="text-muted mt-2">Publish notices or alerts on behalf of Grampanchayat officials.</p>
        </a>
        <a href="req_dustbins.php" class="card glass-panel text-center" style="text-decoration:none; color:inherit; transition: transform 0.2s; position: relative;">
            <?php if($pending_dustbin_reqs > 0): ?>
                <span class="badge badge-danger" style="position: absolute; top: 15px; right: 15px; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; padding: 0; box-shadow: 0 4px 6px rgba(220, 38, 38, 0.3);"><?= $pending_dustbin_reqs ?></span>
            <?php endif; ?>
            <i class="fa-solid fa-plus-circle mb-3 text-primary" style="font-size: 2.5rem;"></i>
            <h3>New Dustbin Requests</h3>
            <p class="text-muted mt-2">Review citizens demanding new bins in specific areas.</p>
        </a>
        <a href="req_cleaning.php" class="card glass-panel text-center" style="text-decoration:none; color:inherit; transition: transform 0.2s; position: relative;">
            <?php if($pending_cleaning_reqs > 0): ?>
                <span class="badge badge-danger" style="position: absolute; top: 15px; right: 15px; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; padding: 0; box-shadow: 0 4px 6px rgba(220, 38, 38, 0.3);"><?= $pending_cleaning_reqs ?></span>
            <?php endif; ?>
            <i class="fa-solid fa-broom mb-3 text-success" style="font-size: 2.5rem;"></i>
            <h3>Area Cleaning Requests</h3>
            <p class="text-muted mt-2">Coordinate municipal cleanup drives based on user reports.</p>
        </a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
