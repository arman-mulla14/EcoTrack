<?php
require_once 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$req_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Verify ownership and status
$stmt = $pdo->prepare("SELECT * FROM requests WHERE id = ? AND user_id = ? AND status = 'Rejected'");
$stmt->execute([$req_id, $user_id]);
$request = $stmt->fetch();

if (!$request) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reapply_req'])) {
    $loc = $_POST['location'];
    $desc = $_POST['description'];
    
    $updateStmt = $pdo->prepare("UPDATE requests SET location = ?, description = ?, status = 'Pending', created_at = CURRENT_TIMESTAMP WHERE id = ?");
    $updateStmt->execute([$loc, $desc, $req_id]);
    
    header("Location: dashboard.php?msg=reapplied");
    exit;
}

?>
<?php require_once 'includes/header.php'; ?>

<div class="container mt-4 mb-4 animate-fade-in" style="max-width: 600px;">
    <div class="dashboard-header mb-4">
        <div>
            <h2><i class="fa-solid fa-rotate-right text-warning"></i> Reapply Request</h2>
            <p><a href="dashboard.php" class="text-primary" style="text-decoration:none;"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a></p>
        </div>
    </div>

    <div class="card glass-panel">
        <div class="badge badge-danger mb-3">Previous Status: Rejected</div>
        <p class="mb-4">Your previous request for <strong><?= htmlspecialchars($request['request_type']) ?></strong> was declined. Please update your details and justification to reapply.</p>
        
        <form method="POST" action="">
            <input type="hidden" name="reapply_req" value="1">
            <div class="form-group mb-3">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($request['location']) ?>" required>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Details / Justification</label>
                <textarea name="description" class="form-control" rows="5" required><?= htmlspecialchars($request['description']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-warning" style="width: 100%; color: white;"><i class="fa-solid fa-paper-plane"></i> Submit Reapplication</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
