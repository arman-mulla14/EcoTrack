<?php
require_once 'includes/db.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if (empty($full_name) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            if ($insert->execute([$full_name, $email, $phone, $hashed])) {
                $success = "Registration successful! You can now <a href='login.php'>Login</a>.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="container d-flex justify-center align-center" style="min-height: 70vh;">
    <div class="card glass-panel animate-fade-in" style="width: 100%; max-width: 450px;">
        <h2 class="text-center mb-4">Create an Account</h2>
        
        <?php if($error): ?>
            <div class="badge badge-danger mb-3" style="display:block; text-align:center; padding: 0.75rem;"><?= $error ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="badge badge-success mb-3" style="display:block; text-align:center; padding: 0.75rem;"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="10-digit number">
            </div>
            <div class="form-group">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control" placeholder="Create a strong password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
        </form>
        <p class="text-center mt-3" style="font-size: 0.875rem;">Already have an account? <a href="<?php echo $base_url; ?>/login.php">Log in here</a>.</p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
