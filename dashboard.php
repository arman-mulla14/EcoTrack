<?php
require_once 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle new complaint
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_complaint'])) {
    $category = $_POST['waste_category'];
    $desc = $_POST['description'];
    $loc = $_POST['location'];
    
    $image_path = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'assets/uploads/';
        $filename = time() . '_' . basename($_FILES['photo']['name']);
        $target_file = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            $image_path = $filename;
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO complaints (user_id, waste_category, description, location, image_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $category, $desc, $loc, $image_path]);
    $msg = "Complaint submitted successfully!";
}

// Fetch user complaints
$stmt = $pdo->prepare("SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$complaints = $stmt->fetchAll();

// Fetch user requests
$stmtR = $pdo->prepare("SELECT * FROM requests WHERE user_id = ? ORDER BY created_at DESC");
$stmtR->execute([$user_id]);
$user_requests = $stmtR->fetchAll();

// Fetch dustbins
$stmt2 = $pdo->query("SELECT * FROM dustbins");
$dustbins = $stmt2->fetchAll();

// Calculate User Stats
$total_reports = count($complaints);
$approved_reports = count(array_filter($complaints, fn($c) => $c['status'] == 'Approved'));
$eco_points = $approved_reports * 10; // Simple gamification rule

$eco_tips = [
    "Did you know? Composting at home reduces your waste sent to landfill by up to 30%.",
    "Rinse your plastics before recycling them to avoid contamination.",
    "E-Waste should never go in the normal bin. Use specialized drop-offs.",
    "Using a reusable bag whenever you shop is the fastest way to shrink your plastic footprint."
];
$daily_tip = $eco_tips[date('z') % count($eco_tips)];

?>
<?php require_once 'includes/header.php'; ?>

<div class="container mt-4 animate-fade-in">
    <div class="dashboard-header">
        <div>
            <h2>Dashboard</h2>
            <p>Welcome back, <?= htmlspecialchars($_SESSION['full_name']) ?>!</p>
        </div>
    </div>

    <?php if(isset($msg)): ?>
        <div class="badge badge-success mb-4" style="display:inline-block; padding: 0.5rem 1rem;"><?= $msg ?></div>
    <?php endif; ?>
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'reapplied'): ?>
        <div class="badge badge-success mb-4" style="display:inline-block; padding: 0.5rem 1rem;">Request reapplied successfully!</div>
    <?php endif; ?>

    <!-- User Stats Summary -->
    <div class="grid grid-3 mb-4">
        <div class="card glass-panel text-center">
            <h2 class="text-primary" style="font-size: 2rem;"><?= $total_reports ?></h2>
            <p>Total Issues Reported</p>
        </div>
        <div class="card glass-panel text-center">
            <h2 class="text-success" style="font-size: 2rem;"><?= $approved_reports ?></h2>
            <p>Issues Resolved/Approved</p>
        </div>
        <div class="card glass-panel text-center">
            <h2 class="text-warning" style="font-size: 2rem;"><?= $eco_points ?></h2>
            <p>Total Eco Points Earned</p>
        </div>
    </div>

    <!-- Daily Tip -->
    <div class="card glass-panel mb-4" style="background-color: var(--secondary); border: none;">
        <h3 class="text-primary"><i class="fa-solid fa-lightbulb"></i> Eco Tip of the Day</h3>
        <p class="mt-2 text-main" style="font-weight: 500;"><?= $daily_tip ?></p>
    </div>

    <div class="grid grid-2">
        <!-- Live Dustbin Status -->
        <div class="card glass-panel">
            <h3><i class="fa-solid fa-trash-can"></i> Live Dustbin Status</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Location</th>
                            <th>Status</th>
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
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Submit Complaint -->
        <div class="card glass-panel">
            <h3><i class="fa-solid fa-camera"></i> Report an Issue</h3>
            <form method="POST" action="" class="mt-3" enctype="multipart/form-data">
                <input type="hidden" name="submit_complaint" value="1">
                <div class="form-group mb-2">
                    <label class="form-label">Waste Category</label>
                    <select name="waste_category" class="form-control" required>
                        <option value="Municipal">Municipal Waste</option>
                        <option value="Medical">Medical Waste</option>
                        <option value="Industrial">Industrial Waste</option>
                        <option value="Hazardous">Hazardous Waste</option>
                        <option value="Biodegradable">Biodegradable Waste</option>
                        <option value="Non-biodegradable">Non-biodegradable Waste</option>
                        <option value="E-waste">E-waste</option>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label class="form-label">Location in Kadoli</label>
                    <input type="text" name="location" class="form-control" placeholder="E.g., Near Main Square" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Describe the issue..." required></textarea>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Attach Photo (Optional)</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Report</button>
            </form>
        </div>
    </div>

    <!-- Additional Service Requests -->
    <div class="grid grid-2 mt-4">
        <div class="card glass-panel" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; background: linear-gradient(135deg, var(--secondary) 0%, white 100%);">
            <i class="fa-solid fa-trash-can text-primary mb-2" style="font-size: 2.5rem;"></i>
            <h3>Need a New Dustbin?</h3>
            <p class="mt-2 mb-3 text-muted">Request the Grampanchayat to install a new public dustbin in a high-need area.</p>
            <a href="request_dustbin.php" class="btn btn-outline"><i class="fa-solid fa-plus"></i> Request Dustbin</a>
        </div>
        <div class="card glass-panel" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; background: linear-gradient(135deg, var(--success-bg) 0%, white 100%);">
            <i class="fa-solid fa-broom text-success mb-2" style="font-size: 2.5rem;"></i>
            <h3>Area Cleaning Drive</h3>
            <p class="mt-2 mb-3 text-muted">Request a municipal cleanup for overgrown parks, dirty streets, or public areas.</p>
            <a href="request_cleaning.php" class="btn btn-outline" style="border-color: var(--success); color: var(--success);"><i class="fa-solid fa-hand-sparkles"></i> Request Cleaning</a>
        </div>
    </div>

    <!-- My Complaints -->
    <div class="card glass-panel mt-4">
        <h3><i class="fa-solid fa-list-check"></i> My Complaints</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($complaints) > 0): ?>
                        <?php foreach($complaints as $c): ?>
                        <tr>
                            <td data-label="Date"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
                            <td data-label="Category"><?= htmlspecialchars($c['waste_category']) ?></td>
                            <td data-label="Location"><?= htmlspecialchars($c['location']) ?></td>
                            <td data-label="Description">
                                <?= htmlspecialchars($c['description']) ?>
                                <?php if($c['image_path']): ?>
                                    <br><a href="javascript:void(0);" onclick="openModal('<?php echo $base_url; ?>/assets/uploads/<?= htmlspecialchars($c['image_path']) ?>')" style="font-size:0.8rem; display:inline-block; margin-top:0.5rem;"><i class="fa-solid fa-image"></i> View Photo</a>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status">
                                <?php 
                                    $sbadge = 'badge-warning';
                                    if ($c['status'] == 'Approved') $sbadge = 'badge-success';
                                    if ($c['status'] == 'Rejected') $sbadge = 'badge-danger';
                                ?>
                                <span class="badge <?= $sbadge ?>"><?= $c['status'] ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted">No complaints filed yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- My Service Requests -->
    <div class="card glass-panel mt-4">
        <h3><i class="fa-solid fa-clipboard-list"></i> My Service Requests</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($user_requests) > 0): ?>
                        <?php foreach($user_requests as $r): ?>
                        <tr>
                            <td data-label="Date"><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                            <td data-label="Type"><?= htmlspecialchars($r['request_type']) ?></td>
                            <td data-label="Location">
                                <?= htmlspecialchars($r['location']) ?>
                                <?php if($r['image_path']): ?>
                                    <br><a href="javascript:void(0);" onclick="openModal('<?php echo $base_url; ?>/assets/uploads/<?= htmlspecialchars($r['image_path']) ?>')" style="font-size:0.8rem; display:inline-block; margin-top:0.5rem;"><i class="fa-solid fa-image"></i> View Photo</a>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status">
                                <?php 
                                    $sbadge = 'badge-primary';
                                    if ($r['status'] == 'Approved' || $r['status'] == 'Completed') $sbadge = 'badge-success';
                                    if ($r['status'] == 'Rejected') $sbadge = 'badge-danger';
                                    if ($r['status'] == 'Under Survey' || $r['status'] == 'Pending') $sbadge = 'badge-warning';
                                ?>
                                <span class="badge <?= $sbadge ?>"><?= $r['status'] ?></span>
                            </td>
                            <td data-label="Action">
                                <?php if($r['status'] == 'Rejected'): ?>
                                    <a href="reapply_request.php?id=<?= $r['id'] ?>" class="btn btn-outline btn-sm" style="border-color: var(--danger); color: var(--danger);"><i class="fa-solid fa-rotate-right"></i> Reapply</a>
                                <?php else: ?>
                                    <span class="text-muted" style="font-size: 0.85rem;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted">No service requests filed yet.</td></tr>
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

<?php require_once 'includes/footer.php'; ?>
