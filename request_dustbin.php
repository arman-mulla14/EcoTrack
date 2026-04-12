<?php
require_once 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_dustbin_req'])) {
    $loc = $_POST['location'];
    $desc = "Requested a new dustbin. Justification: " . $_POST['description'];
    
    $image_path = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'assets/uploads/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $filename = time() . '_' . basename($_FILES['photo']['name']);
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir . $filename)) {
            $image_path = $filename;
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO requests (user_id, request_type, description, location, image_path) VALUES (?, 'New Dustbin', ?, ?, ?)");
    $stmt->execute([$user_id, $desc, $loc, $image_path]);
    $msg = "Dustbin request submitted successfully!";
}

?>
<?php require_once 'includes/header.php'; ?>

<div class="container mt-4 mb-4 animate-fade-in" style="max-width: 600px;">
    <div class="dashboard-header mb-4">
        <div>
            <h2><i class="fa-solid fa-trash-can text-primary"></i> Request New Dustbin</h2>
            <p><a href="dashboard.php" class="text-primary" style="text-decoration:none;"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a></p>
        </div>
    </div>

    <?php if(isset($msg)): ?>
        <div class="badge badge-success mb-4" style="display:inline-block; padding: 0.5rem 1rem; width: 100%; text-align: center; border-radius: 8px; font-size: 1rem;"><?= $msg ?></div>
    <?php endif; ?>

    <div class="card glass-panel">
        <p class="mb-4">Do you feel a specific area in Kadoli needs a new dustbin installation? Please provide the exact location and reason.</p>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="submit_dustbin_req" value="1">
            <div class="form-group mb-3">
                <label class="form-label">Proposed Location</label>
                <input type="text" name="location" class="form-control" placeholder="E.g. Corner of Oak Street and 5th Avenue" required>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Why is it needed here?</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Frequent littering, high foot traffic, etc..." required></textarea>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Attach Photo (Optional)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fa-solid fa-paper-plane"></i> Submit Request</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
