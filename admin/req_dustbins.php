<?php
require_once '../includes/db.php';
session_start();
$base_url = '/EcoTrack';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_req'])) {
    $req_id = $_POST['req_id'];
    $new_status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE requests SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $req_id]);
}

$requests = $pdo->query("
    SELECT r.*, u.full_name, u.phone 
    FROM requests r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.request_type = 'New Dustbin'
    ORDER BY r.created_at DESC
")->fetchAll();

$pending_reqs = count(array_filter($requests, fn($r) => $r['status'] == 'Pending'));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Dustbin Requests - Admin EcoTrack</title>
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
            <li><a href="<?php echo $base_url; ?>/admin/req_dustbins.php" class="nav-link active">Dustbin Reqs</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/req_cleaning.php" class="nav-link">Cleaning Reqs</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/complaints.php" class="nav-link">Complaints</a></li>
            <li><a href="<?php echo $base_url; ?>/logout.php" class="nav-link text-danger"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4 animate-fade-in">
    <div class="dashboard-header mb-4">
        <div>
            <h2><i class="fa-solid fa-plus-circle text-primary"></i> New Dustbin Requests</h2>
            <p>Review and act upon citizen requests for new dustbin installations. Pending: <?= $pending_reqs ?>.</p>
        </div>
    </div>

    <div class="card glass-panel">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Citizen</th>
                        <th>Proposed Location & Justification</th>
                        <th>Status & Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($requests) > 0): ?>
                        <?php foreach($requests as $r): ?>
                        <tr>
                            <td data-label="Citizen">
                                <strong><?= htmlspecialchars($r['full_name']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($r['phone']) ?></small><br>
                                <small class="text-muted" style="font-size: 0.75rem;"><i class="fa-regular fa-clock"></i> <?= date('M d, Y', strtotime($r['created_at'])) ?></small>
                            </td>
                            <td data-label="Details">
                                <strong>Location:</strong> <?= htmlspecialchars($r['location']) ?><br>
                                <small class="text-muted"><?= htmlspecialchars($r['description']) ?></small>
                                <?php if(isset($r['image_path']) && $r['image_path']): ?>
                                    <br><a href="javascript:void(0);" onclick="openModal('<?php echo $base_url; ?>/assets/uploads/<?= htmlspecialchars($r['image_path']) ?>')" style="font-size:0.75rem; color: var(--primary);"><i class="fa-solid fa-image"></i> Attached Photo</a>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status & Action">
                                <?php 
                                    $badge = 'badge-primary';
                                    if ($r['status'] == 'Under Survey') $badge = 'badge-warning'; // or maybe custom badge-info
                                    if ($r['status'] == 'Approved') $badge = 'badge-success';
                                    if ($r['status'] == 'Completed') $badge = 'badge-success';
                                    if ($r['status'] == 'Rejected') $badge = 'badge-danger';
                                    if ($r['status'] == 'Pending') $badge = 'badge-warning';
                                ?>
                                <span class="badge <?= $badge ?> mb-2"><?= $r['status'] ?></span>
                                <form method="POST" action="">
                                    <input type="hidden" name="update_req" value="1">
                                    <input type="hidden" name="req_id" value="<?= $r['id'] ?>">
                                    <select name="status" class="form-control mb-1" style="padding:0.25rem;">
                                        <option value="Pending" <?= $r['status']=='Pending'?'selected':'' ?>>Pending</option>
                                        <option value="Under Survey" <?= $r['status']=='Under Survey'?'selected':'' ?>>Under Survey</option>
                                        <option value="Approved" <?= $r['status']=='Approved'?'selected':'' ?>>Approved</option>
                                        <option value="Completed" <?= $r['status']=='Completed'?'selected':'' ?>>Completed</option>
                                        <option value="Rejected" <?= $r['status']=='Rejected'?'selected':'' ?>>Rejected</option>
                                    </select>
                                    <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; width: 100%;">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="text-center text-muted" style="padding: 2rem;">No dustbin requests found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); z-index:9999; justify-content:center; align-items:center; backdrop-filter: blur(5px);">
    <span onclick="document.getElementById('imageModal').style.display='none'" style="position:absolute; top:20px; right:30px; font-size:40px; color:white; cursor:pointer; font-weight:bold; z-index:10000; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">&times;</span>
    <img id="modalImage" src="" style="max-width:90%; max-height:90vh; border-radius:12px; box-shadow:0 20px 40px rgba(0,0,0,0.6); object-fit: contain;">
</div>

<script>
function openModal(imgSrc) {
    document.getElementById("modalImage").src = imgSrc;
    document.getElementById("imageModal").style.display = "flex";
}
// Close on background click
document.getElementById("imageModal").addEventListener('click', function(e) {
    if(e.target === this) {
        this.style.display = 'none';
    }
});
// Close on escape key
document.addEventListener('keydown', function(e) {
    if(e.key === "Escape" && document.getElementById("imageModal").style.display === "flex") {
        document.getElementById("imageModal").style.display = "none";
    }
});
</script>

</body>
</html>
