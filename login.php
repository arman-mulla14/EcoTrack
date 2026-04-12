<?php
require_once 'includes/db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="container d-flex justify-center align-center" style="min-height: 70vh;">
    <div class="card glass-panel animate-fade-in" style="width: 100%; max-width: 400px;">
        <div class="text-center mb-4">
            <h2 class="mb-1">Welcome Back</h2>
            <p>Log in to manage your EcoTrack profile</p>
        </div>
        
        <?php if($error): ?>
            <div class="badge badge-danger mb-3" style="display:block; text-align:center; padding: 0.75rem;"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Registered Email" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        <p class="text-center mt-3" style="font-size: 0.875rem;">New to EcoTrack? <a href="<?php echo $base_url; ?>/register.php">Create an account</a>.</p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
