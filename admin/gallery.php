<?php
require_once '../includes/db.php';
session_start();
$base_url = '/EcoTrack';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Add Gallery Image (Multiple)
    if (isset($_POST['add_gallery'])) {
        $caption = $_POST['caption'];
        if (isset($_FILES['photos'])) {
            $upload_dir = '../assets/uploads/';
            $uploaded_files = [];
            
            foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['photos']['error'][$key] == UPLOAD_ERR_OK) {
                    $filename = time() . '_' . $key . '_gallery_' . basename($_FILES['photos']['name'][$key]);
                    if (move_uploaded_file($tmp_name, $upload_dir . $filename)) {
                        $uploaded_files[] = $filename;
                    }
                }
            }
            
            if (count($uploaded_files) > 0) {
                $image_paths = implode(',', $uploaded_files);
                $stmt = $pdo->prepare("INSERT INTO gallery (image_path, caption) VALUES (?, ?)");
                $stmt->execute([$image_paths, $caption]);
            }
        }
    }
    
    // Delete Gallery Image
    if (isset($_POST['delete_gallery'])) {
        $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->execute([$_POST['gallery_id']]);
    }
}

$gallery = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery - Admin EcoTrack</title>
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
            <li><a href="<?php echo $base_url; ?>/admin/gallery.php" class="nav-link active">Gallery</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/notifications.php" class="nav-link">Announcements</a></li>
            <li><a href="<?php echo $base_url; ?>/logout.php" class="nav-link text-danger"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4 animate-fade-in">
    <div class="dashboard-header mb-4">
        <div>
            <h2>Manage Photo Gallery</h2>
            <p>Upload and moderate images appearing on the public gallery.</p>
        </div>
    </div>

    <div class="grid grid-2">
        <!-- Add New Photo -->
        <div class="card glass-panel">
            <h3><i class="fa-solid fa-upload text-success"></i> Upload New Photo</h3>
            <form method="POST" action="" class="mt-3 form-group" enctype="multipart/form-data">
                <input type="hidden" name="add_gallery" value="1">
                <div class="mb-3">
                    <label class="form-label">Image Caption (Optional)</label>
                    <input type="text" name="caption" class="form-control" placeholder="A short description of this photo">
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Photo(s)</label>
                    <input type="file" name="photos[]" class="form-control" accept="image/*" multiple required>
                    <small class="text-muted">You can select multiple images to group them together into a slider.</small>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fa-solid fa-cloud-arrow-up"></i> Upload Photo</button>
            </form>
        </div>

        <!-- Manage Existing -->
        <div class="card glass-panel">
            <h3><i class="fa-solid fa-images text-primary"></i> Current Gallery Photos</h3>
            <div style="max-height: 500px; overflow-y: auto;" class="mt-3">
                <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 15px;">
                    <?php if(count($gallery) > 0): ?>
                        <?php 
                        foreach($gallery as $g): 
                            $paths = explode(',', $g['image_path']);
                            $first_image = trim($paths[0]);
                        ?>
                        <div style="position:relative; width: 100%; height: 130px; border-radius: 8px; overflow:hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <img src="<?= $base_url ?>/assets/uploads/<?= htmlspecialchars($first_image) ?>" style="width:100%; height:100%; object-fit:cover;">
                            <?php if(count($paths) > 1): ?>
                            <span style="position:absolute; bottom:4px; right:4px; background:rgba(0,0,0,0.7); color:white; font-size:0.7rem; padding: 2px 6px; border-radius:10px;"><i class="fa-solid fa-images"></i> +<?= count($paths)-1 ?></span>
                            <?php endif; ?>
                            <form method="POST" style="position:absolute; top:4px; right:4px;">
                                <input type="hidden" name="delete_gallery" value="1">
                                <input type="hidden" name="gallery_id" value="<?= $g['id'] ?>">
                                <button type="submit" class="btn text-danger" style="background:rgba(255,255,255,0.9); border-radius:50%; width: 28px; height: 28px; padding:0; display:flex; align-items:center; justify-content:center; box-shadow: 0 1px 3px rgba(0,0,0,0.2);"><i class="fa-solid fa-trash-can text-danger"></i></button>
                            </form>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted" style="grid-column: 1 / -1;">No photos uploaded yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
