<?php 
require_once 'includes/db.php';
$gallery = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
require_once 'includes/header.php'; 
?>
<div class="hero" style="min-height: 30vh; background: linear-gradient(135deg, rgba(220, 252, 231, 0.8) 0%, rgba(248, 250, 252, 1) 100%); border-bottom: 1px solid var(--border-color);">
    <div class="container text-center">
        <h1 style="font-size: 3rem; margin-bottom: 1rem; color: var(--text-main);"><i class="fa-solid fa-images text-success"></i> Community Gallery</h1>
        <p style="font-size: 1.1rem; max-width: 700px; margin: 0 auto; color: var(--text-muted);">Highlights of events, cleaning drives, and progress in Kadoli.</p>
    </div>
</div>
<section class="container mt-4 mb-4">
    <?php if(count($gallery) > 0): ?>
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap:1.5rem;">
        <?php 
        foreach($gallery as $g): 
            $paths = explode(',', $g['image_path']);
            $first_img = trim($paths[0]);
        ?>
        <a href="gallery_detail.php?id=<?= $g['id'] ?>" class="card" style="padding:0; overflow:hidden; border-radius:12px; position:relative; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06); text-decoration:none; display:block; transition: transform 0.2s; height: 250px;">
            
            <img src="<?php echo $base_url; ?>/assets/uploads/<?= htmlspecialchars($first_img) ?>" alt="Gallery Image" style="width:100%; height:100%; object-fit:cover; display:block;">

            <?php if(count($paths) > 1): ?>
            <div style="position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.7); color: white; padding: 4px 10px; border-radius: 12px; font-size: 0.85rem; z-index: 10;">
                <i class="fa-solid fa-images"></i> +<?= count($paths) - 1 ?> Photos
            </div>
            <?php endif; ?>

            <?php if($g['caption']): ?>
            <div style="position:absolute; bottom:0; left:0; right:0; background:rgba(0,0,0,0.75); color:#fff; padding:0.75rem; text-align:center; font-size:0.95rem; z-index: 10;">
                <?= htmlspecialchars($g['caption']) ?>
            </div>
            <?php endif; ?>
            
            <!-- Hover Overlay -->
            <div style="position:absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.2); opacity: 0; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'"></div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <div style="padding: 5rem 0;" class="text-center text-muted">
            <i class="fa-solid fa-camera mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
            <p style="font-size: 1.2rem;">No photos have been uploaded to the gallery yet.</p>
        </div>
    <?php endif; ?>
</section>
<?php require_once 'includes/footer.php'; ?>
