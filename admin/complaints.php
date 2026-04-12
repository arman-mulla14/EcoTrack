<?php
require_once '../includes/db.php';
session_start();
$base_url = '/EcoTrack';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_complaint'])) {
        $complaint_id = $_POST['complaint_id'];
        $new_status = $_POST['status'];
        $stmt = $pdo->prepare("UPDATE complaints SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $complaint_id]);
    }
}

$complaints = $pdo->query("
    SELECT c.*, u.full_name, u.phone 
    FROM complaints c 
    JOIN users u ON c.user_id = u.id 
    ORDER BY c.created_at DESC
")->fetchAll();

$total_complaints = count($complaints);
$pending_complaints = count(array_filter($complaints, fn($c) => $c['status'] == 'Processing'));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Complaints - Admin EcoTrack</title>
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
            <li><a href="<?php echo $base_url; ?>/admin/complaints.php" class="nav-link active">Complaints</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/gallery.php" class="nav-link">Gallery</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/notifications.php" class="nav-link">Announcements</a></li>
            <li><a href="<?php echo $base_url; ?>/logout.php" class="nav-link text-danger"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4 animate-fade-in">
    <div class="dashboard-header mb-4">
        <div>
            <h2><i class="fa-solid fa-list-check text-warning"></i> Manage Complaints</h2>
            <p>Review user reports and update resolution status. Pending: <?= $pending_complaints ?> / Total: <?= $total_complaints ?>.</p>
        </div>
    </div>

    <div class="card glass-panel">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Details</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($complaints) > 0): ?>
                        <?php foreach($complaints as $c): ?>
                        <tr>
                            <td data-label="User">
                                <strong><?= htmlspecialchars($c['full_name']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($c['phone']) ?></small><br>
                                <small class="text-muted" style="font-size: 0.75rem;"><i class="fa-regular fa-clock"></i> <?= date('M d, Y', strtotime($c['created_at'])) ?></small>
                            </td>
                            <td data-label="Details">
                                <span class="badge badge-primary mb-1"><?= htmlspecialchars($c['waste_category']) ?></span><br>
                                <small>Loc: <?= htmlspecialchars($c['location']) ?></small><br>
                                <small class="text-muted"><?= htmlspecialchars($c['description']) ?></small>
                                <?php if(isset($c['image_path']) && $c['image_path']): ?>
                                    <br><a href="javascript:void(0);" onclick="openModal('<?php echo $base_url; ?>/assets/uploads/<?= htmlspecialchars($c['image_path']) ?>')" style="font-size:0.75rem; color: var(--primary);"><i class="fa-solid fa-image"></i> Attached Photo</a>
                                <?php endif; ?>
                            </td>
                            <td data-label="Action">
                                <form method="POST" action="">
                                    <input type="hidden" name="update_complaint" value="1">
                                    <input type="hidden" name="complaint_id" value="<?= $c['id'] ?>">
                                    <select name="status" class="form-control mb-1" style="padding:0.25rem;">
                                        <option value="Processing" <?= $c['status']=='Processing'?'selected':'' ?>>Processing</option>
                                        <option value="Approved" <?= $c['status']=='Approved'?'selected':'' ?>>Approved</option>
                                        <option value="Rejected" <?= $c['status']=='Rejected'?'selected':'' ?>>Rejected</option>
                                    </select>
                                    <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; width: 100%;">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="text-center text-muted" style="padding: 3rem;">No complaints found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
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

<?php require_once '../includes/footer.php'; ?>
