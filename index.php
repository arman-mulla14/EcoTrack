<?php require_once 'includes/header.php'; ?>

<section class="hero animate-fade-in">
    <div class="container">
        <h1>Smart Waste Management<br>for a Greener Kadoli</h1>
        <p>Join the movement! Track dustbins in real-time, report issues, request services, and keep our village clean, together.</p>
        <div class="d-flex justify-center gap-3">
            <a href="<?php echo $base_url; ?>/register.php" class="btn btn-primary">Get Started</a>
            <a href="<?php echo $base_url; ?>/#features" class="btn btn-outline">Explore Features</a>
        </div>
    </div>
</section>

<section id="features" class="container mt-4 mb-4">
    <div class="text-center mb-4">
        <h2>Why EcoTrack?</h2>
        <p>Designed for transparency, efficiency, and community participation.</p>
    </div>
    
    <div class="grid grid-3">
        <div class="card glass-panel text-center">
            <i class="fa-solid fa-trash-can card-icon"></i>
            <h3>Live Dustbin Status</h3>
            <p class="mt-2">Check if nearby dustbins are Empty, Filled, or Ready to Collect before stepping out.</p>
            <a href="<?php echo $base_url; ?>/features.php#live-dustbin" class="btn btn-outline btn-sm mt-3">Learn More</a>
        </div>
        
        <div class="card glass-panel text-center">
            <i class="fa-solid fa-camera card-icon"></i>
            <h3>Easy Reporting</h3>
             <p class="mt-2">Spotted an overflowing bin or dirty road? Snap a picture and report it instantly to authorities.</p>
             <a href="<?php echo $base_url; ?>/features.php#easy-reporting" class="btn btn-outline btn-sm mt-3">Learn More</a>
         </div>
        
        <div class="card glass-panel text-center">
            <i class="fa-solid fa-hand-holding-hand card-icon"></i>
            <h3>Request Services</h3>
             <p class="mt-2">Need a new dustbin or a cleaning drive in your area? Submit requests directly to the Grampanchayat.</p>
             <a href="<?php echo $base_url; ?>/features.php#request-services" class="btn btn-outline btn-sm mt-3">Learn More</a>
         </div>
        
        <div class="card glass-panel text-center">
            <i class="fa-solid fa-bell card-icon"></i>
            <h3>Real-time Updates</h3>
             <p class="mt-2">Get notified when your complaints are processing, approved, or resolved.</p>
             <a href="<?php echo $base_url; ?>/features.php#realtime-updates" class="btn btn-outline btn-sm mt-3">Learn More</a>
         </div>
        
        <div class="card glass-panel text-center">
            <i class="fa-solid fa-lightbulb card-icon"></i>
            <h3>Awareness Tips</h3>
             <p class="mt-2">Learn about waste segregation (e-waste, biodegradable, hazardous) and best practices.</p>
             <a href="<?php echo $base_url; ?>/features.php#awareness-tips" class="btn btn-outline btn-sm mt-3">Learn More</a>
         </div>

        <div class="card glass-panel text-center">
            <i class="fa-solid fa-trophy card-icon"></i>
            <h3>Cleanliness Leaderboard</h3>
             <p class="mt-2">Participate, provide feedback, and help your area top the cleanliness charts!</p>
             <a href="<?php echo $base_url; ?>/features.php#leaderboard" class="btn btn-outline btn-sm mt-3">Learn More</a>
         </div>
     </div>
</section>



<?php require_once 'includes/footer.php'; ?>
