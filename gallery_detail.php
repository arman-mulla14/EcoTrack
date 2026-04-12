<?php 
require_once 'includes/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: gallery.php");
    exit;
}

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM gallery WHERE id = ?");
$stmt->execute([$id]);
$gallery_item = $stmt->fetch();

if (!$gallery_item) {
    header("Location: gallery.php");
    exit;
}

$paths = explode(',', $gallery_item['image_path']);
require_once 'includes/header.php'; 
?>

<div class="hero" style="min-height: 20vh; background: linear-gradient(135deg, rgba(220, 252, 231, 0.8) 0%, rgba(248, 250, 252, 1) 100%); border-bottom: 1px solid var(--border-color);">
    <div class="container text-center">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem; color: var(--text-main);"><i class="fa-solid fa-camera-retro text-success"></i> Photo Details</h1>
        <p><a href="gallery.php" style="color: var(--primary); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Back to Gallery</a></p>
    </div>
</div>

<section class="container mt-4 mb-4" style="max-width: 800px;">
    <div class="card glass-panel" style="padding: 1rem;">
        
        <!-- Slider Container -->
        <div style="position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <div id="slider" style="display:flex; overflow-x:auto; scroll-snap-type: x mandatory; width: 100%; height: 500px; scrollbar-width: none; -ms-overflow-style: none;">
                <?php foreach($paths as $index => $p): ?>
                <div style="scroll-snap-align: center; flex: 0 0 100%; height: 100%; position: relative;">
                    <img src="<?php echo $base_url; ?>/assets/uploads/<?= htmlspecialchars(trim($p)) ?>" style="width:100%; height:100%; object-fit:contain; background: #000; display:block;">
                    <?php if(count($paths) > 1): ?>
                    <div style="position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.6); color: white; padding: 4px 12px; border-radius: 12px; font-size: 0.9rem;">
                        <?= $index + 1 ?> / <?= count($paths) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <style>
                #slider::-webkit-scrollbar { display: none; }
            </style>

            <?php if(count($paths) > 1): ?>
            <!-- Controls -->
            <button onclick="document.getElementById('slider').scrollBy({left: -document.getElementById('slider').offsetWidth, behavior: 'smooth'})" style="position: absolute; top: 50%; left: 10px; transform: translateY(-50%); background: rgba(255,255,255,0.8); border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; font-size: 1.2rem; box-shadow: 0 2px 5px rgba(0,0,0,0.2);"><i class="fa-solid fa-chevron-left"></i></button>
            <button onclick="document.getElementById('slider').scrollBy({left: document.getElementById('slider').offsetWidth, behavior: 'smooth'})" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); background: rgba(255,255,255,0.8); border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; font-size: 1.2rem; box-shadow: 0 2px 5px rgba(0,0,0,0.2);"><i class="fa-solid fa-chevron-right"></i></button>
            <?php endif; ?>
        </div>

        <div class="mt-4 text-center">
            <?php if($gallery_item['caption']): ?>
                <h3 style="margin-bottom: 0.5rem; font-size: 1.5rem; color: var(--text-main);"><?= htmlspecialchars($gallery_item['caption']) ?></h3>
            <?php endif; ?>
            <p class="text-muted"><i class="fa-regular fa-clock"></i> Uploaded on <?= date('F j, Y', strtotime($gallery_item['created_at'])) ?></p>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
