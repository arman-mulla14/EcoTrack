<?php
require_once '../includes/db.php';
session_start();
$base_url = '/EcoTrack';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_dustbin'])) {
        $dustbin_id = $_POST['dustbin_id'];
        $new_status = $_POST['status'];
        $stmt = $pdo->prepare("UPDATE dustbins SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $dustbin_id]);
    }
    
    // Add New Dustbin
    if (isset($_POST['add_dustbin'])) {
        $location = trim($_POST['location']);
        if (!empty($location)) {
            $stmt = $pdo->prepare("INSERT INTO dustbins (location, status) VALUES (?, 'Empty')");
            $stmt->execute([$location]);
            header("Location: dustbins.php");
            exit;
        }
    }
}

$dustbins = $pdo->query("SELECT * FROM dustbins")->fetchAll();
$total_dustbins = count($dustbins);
$filled_dustbins = count(array_filter($dustbins, fn($b) => $b['status'] == 'Filled'));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Dustbins - Admin EcoTrack</title>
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
            <li><a href="<?php echo $base_url; ?>/admin/dustbins.php" class="nav-link active">Dustbins</a></li>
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
            <h2><i class="fa-solid fa-trash-can text-success"></i> Manage Dustbins</h2>
            <p>Update live status of community dustbins. Currently <?= $filled_dustbins ?> filled out of <?= $total_dustbins ?>.</p>
        </div>
    </div>

    <div class="grid" style="grid-template-columns: 1fr 2fr; gap: 1.5rem;">
        
        <!-- Add New Dustbin Panel -->
        <div class="card glass-panel" style="align-self: start;">
            <h3><i class="fa-solid fa-plus-circle text-primary"></i> Add New Location</h3>
            <p class="text-muted mt-1 mb-3" style="font-size: 0.9rem;">Register a new physical dustbin to track in the system.</p>
            <form method="POST" action="">
                <input type="hidden" name="add_dustbin" value="1">
                <div class="form-group mb-3">
                    <label class="form-label">Dustbin Location Area</label>
                    <input type="text" name="location" class="form-control" placeholder="e.g. Near Main Temple" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Add Dustbin</button>
            </form>
        </div>

        <!-- Dustbins Table Panel -->
        <div class="card glass-panel" style="max-height: 600px; overflow-y: auto;">
            <h3 class="mb-3"><i class="fa-solid fa-list text-success"></i> Monitored Locations</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($dustbins as $bin): ?>
                    <tr>
                        <td data-label="Location"><?= htmlspecialchars($bin['location']) ?></td>
                        <td data-label="Status">
                            <?php 
                                $badge = 'badge-primary';
                                if ($bin['status'] == 'Filled') $badge = 'badge-danger';
                                if ($bin['status'] == 'Ready to Collect') $badge = 'badge-warning';
                            ?>
                            <span class="badge <?= $badge ?>"><?= $bin['status'] ?></span>
                        </td>
                        <td data-label="Action">
                            <form method="POST" action="" style="display:flex; gap:0.5rem; justify-content: flex-end;">
                                <input type="hidden" name="update_dustbin" value="1">
                                <input type="hidden" name="dustbin_id" value="<?= $bin['id'] ?>">
                                <select name="status" class="form-control" style="padding:0.25rem; width: auto;" onchange="this.form.submit()">
                                    <option value="Empty" <?= $bin['status']=='Empty'?'selected':'' ?>>Empty</option>
                                    <option value="Filled" <?= $bin['status']=='Filled'?'selected':'' ?>>Filled</option>
                                    <option value="Ready to Collect" <?= $bin['status']=='Ready to Collect'?'selected':'' ?>>Ready to Collect</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
