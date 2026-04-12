<?php 
require_once 'includes/db.php';
$notifications = $pdo->query("SELECT * FROM notifications ORDER BY created_at DESC")->fetchAll();
require_once 'includes/header.php'; 
?>
<div class="hero" style="min-height: 30vh; background: linear-gradient(135deg, rgba(220, 252, 231, 0.8) 0%, rgba(248, 250, 252, 1) 100%); border-bottom: 1px solid var(--border-color);">
    <div class="container text-center">
        <h1 style="font-size: 3rem; margin-bottom: 1rem; color: var(--text-main);"><i class="fa-solid fa-bullhorn text-warning"></i> Announcements</h1>
        <p style="font-size: 1.1rem; max-width: 700px; margin: 0 auto; color: var(--text-muted);">Stay updated with the Grampanchayat's latest news, events, and important notices.</p>
    </div>
</div>
<section class="container mt-4 mb-4">
    <?php if(count($notifications) > 0): ?>
    <div class="grid grid-2">
        <?php foreach($notifications as $n): ?>
        <div class="card glass-panel" style="border-left: 4px solid var(--warning); margin-bottom: 1rem;">
            <h3 class="mb-1" style="color: var(--text-main);"><?= htmlspecialchars($n['title']) ?></h3>
            <p class="text-muted" style="font-size: 0.9rem; margin-bottom: 0.25rem;"><i class="fa-solid fa-user-tie"></i> From: <?= htmlspecialchars($n['author'] ?? 'Grampanchayat Admin') ?></p>
            <p class="text-muted" style="font-size: 0.85rem; margin-bottom: 1rem;"><i class="fa-regular fa-clock"></i> <?= date('F j, Y, g:i a', strtotime($n['created_at'])) ?></p>
            <p class="mt-2 text-main" style="line-height: 1.6;"><?= nl2br(htmlspecialchars($n['message'])) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <div style="padding: 5rem 0;" class="text-center text-muted">
            <i class="fa-solid fa-bell-slash mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
            <p style="font-size: 1.2rem;">No new announcements at this time.</p>
        </div>
    <?php endif; ?>
</section>
<?php require_once 'includes/footer.php'; ?>
