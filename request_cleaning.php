<?php
require_once 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_cleaning_req'])) {
    $target_area = $_POST['target_area'];
    if ($target_area == 'Other') {
        $target_area = $_POST['other_area'];
    }
    
    $loc = $_POST['location'];
    $details = $_POST['description'];
    
    $desc = "Area Type: " . $target_area . ". Details: " . $details;
    
    $image_path = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'assets/uploads/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $filename = time() . '_' . basename($_FILES['photo']['name']);
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir . $filename)) {
            $image_path = $filename;
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO requests (user_id, request_type, description, location, image_path) VALUES (?, 'Environmental Cleaning', ?, ?, ?)");
    $stmt->execute([$user_id, $desc, $loc, $image_path]);
    $msg = "Cleaning drive request submitted successfully!";
}

?>
<?php require_once 'includes/header.php'; ?>

<div class="container mt-4 mb-4 animate-fade-in" style="max-width: 600px;">
    <div class="dashboard-header mb-4">
        <div>
            <h2><i class="fa-solid fa-broom text-success"></i> Request Area Cleaning</h2>
            <p><a href="dashboard.php" class="text-primary" style="text-decoration:none;"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a></p>
        </div>
    </div>

    <?php if(isset($msg)): ?>
        <div class="badge badge-success mb-4" style="display:inline-block; padding: 0.5rem 1rem; width: 100%; text-align: center; border-radius: 8px; font-size: 1rem;"><?= $msg ?></div>
    <?php endif; ?>

    <div class="card glass-panel">
        <p class="mb-4">Request a municipal cleaning drive for a specific public area that requires urgent attention.</p>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="submit_cleaning_req" value="1">
            
            <div class="form-group mb-3">
                <label class="form-label">Type of Area</label>
                <select name="target_area" class="form-control" id="targetAreaSelect" onchange="toggleOther()" required>
                    <option value="" disabled selected>Select an area type...</option>
                    <option value="Garden">Garden</option>
                    <option value="Park">Park</option>
                    <option value="Road">Road / Street</option>
                    <option value="Public Building">Public Building</option>
                    <option value="Other">Other (Please specify)</option>
                </select>
            </div>
            
            <div class="form-group mb-3" id="otherAreaDiv" style="display: none;">
                <label class="form-label">Specify Other Area</label>
                <input type="text" name="other_area" id="otherAreaInput" class="form-control" placeholder="E.g. Riverbank, Marketplace...">
            </div>
            
            <div class="form-group mb-3">
                <label class="form-label">Exact Location</label>
                <input type="text" name="location" class="form-control" placeholder="E.g. Central Park North Gate" required>
            </div>
            
            <div class="form-group mb-4">
                <label class="form-label">Details / Current Condition</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Describe the severity of the waste accumulation..." required></textarea>
            </div>
            
            <div class="form-group mb-4">
                <label class="form-label">Attach Photo (Optional)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            
            <button type="submit" class="btn btn-success" style="width: 100%;"><i class="fa-solid fa-broom"></i> Submit Cleaning Request</button>
        </form>
    </div>
</div>

<script>
function toggleOther() {
    const select = document.getElementById('targetAreaSelect');
    const otherDiv = document.getElementById('otherAreaDiv');
    const otherInput = document.getElementById('otherAreaInput');
    
    if (select.value === 'Other') {
        otherDiv.style.display = 'block';
        otherInput.required = true;
    } else {
        otherDiv.style.display = 'none';
        otherInput.required = false;
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
