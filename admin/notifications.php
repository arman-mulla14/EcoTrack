<?php
require_once '../includes/db.php';
session_start();
$base_url = '/EcoTrack';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Add Notification
    if (isset($_POST['add_notification'])) {
        $title = $_POST['title'];
        $message = $_POST['message'];
        $author = $_POST['author'];
        $stmt = $pdo->prepare("INSERT INTO notifications (title, message, author) VALUES (?, ?, ?)");
        $stmt->execute([$title, $message, $author]);
    }
    
    // Delete Notification
    if (isset($_POST['delete_notification'])) {
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ?");
        $stmt->execute([$_POST['notif_id']]);
    }
}

$notifications = $pdo->query("SELECT * FROM notifications ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Announcements - Admin EcoTrack</title>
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
            <li><a href="<?php echo $base_url; ?>/admin/dashboard.php" class="nav-link">Dashboard</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/dustbins.php" class="nav-link">Dustbins</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/complaints.php" class="nav-link">Complaints</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/gallery.php" class="nav-link">Gallery</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/notifications.php" class="nav-link active">Announcements</a></li>
            <li><a href="<?php echo $base_url; ?>/logout.php" class="nav-link text-danger"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4 animate-fade-in">
    <div class="dashboard-header mb-4">
        <div>
            <h2>Manage Announcements</h2>
            <p>Post and manage official notices for the Kadoli community.</p>
        </div>
    </div>

    <div class="grid grid-2">
        <!-- Add New Notification -->
        <div class="card glass-panel">
            <h3><i class="fa-solid fa-bullhorn text-warning"></i> Post New Announcement</h3>
            <form method="POST" action="" class="mt-4 form-group">
                <input type="hidden" name="add_notification" value="1">
                <div class="mb-3">
                    <label class="form-label">Announcement Title</label>
                    <input type="text" name="title" class="form-control" placeholder="E.g., Grampanchayat Meeting Tomorrow" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Announcement From</label>
                    <select name="author" class="form-control" required>
                        <option value="Grampanchayat Admin">Grampanchayat Admin</option>
                        <option value="Corporator">Corporator</option>
                        <option value="Mayor">Mayor</option>
                        <option value="Development Officer">Development Officer</option>
                        <option value="Gramsevak">Gramsevak</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Message Content</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Write your full message here..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fa-solid fa-paper-plane"></i> Publish Announcement</button>
            </form>
        </div>

        <!-- Manage Existing -->
        <div class="card glass-panel">
            <h3><i class="fa-solid fa-list text-primary"></i> Active Announcements</h3>
            <div style="max-height: 500px; overflow-y: auto;" class="mt-3">
                <ul style="list-style: none; padding: 0;">
                    <?php if(count($notifications) > 0): ?>
                        <?php foreach($notifications as $n): ?>
                        <li style="border: 1px solid var(--border-color); border-radius: 8px; padding: 1rem; margin-bottom: 1rem; display:flex; justify-content:space-between; align-items:flex-start; background: #fff;">
                            <div style="flex-grow: 1; padding-right: 1rem;">
                                <strong><?= htmlspecialchars($n['title']) ?></strong>
                                <div style="font-size: 0.8rem; color: #94a3b8; margin: 0.25rem 0 0.5rem 0;">
                                    <i class="fa-solid fa-user-tie"></i> <?= htmlspecialchars($n['author']) ?> &bull; 
                                    <i class="fa-regular fa-clock"></i> <?= date('M d, Y - h:i A', strtotime($n['created_at'])) ?>
                                </div>
                                <p style="font-size: 0.9rem;" class="text-muted"><?= htmlspecialchars($n['message']) ?></p>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="delete_notification" value="1">
                                <input type="hidden" name="notif_id" value="<?= $n['id'] ?>">
                                <button type="submit" style="background:none; border:none; color:var(--danger); cursor:pointer; padding: 0.5rem;"><i class="fa-solid fa-trash-can fa-lg"></i></button>
                            </form>
                        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="text-muted">No announcements posted yet.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
