<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
if (isLoggedIn()) header("Location: " . url(""));

$page_title = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter email and password';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND status='active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            flash('Welcome back, ' . $user['name'] . '!', 'success');
            if ($user['role'] === 'admin') header("Location: " . url('admin/dashboard.php'));
            else header("Location: " . url('user/dashboard.php'));
            exit();
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<div style="background:linear-gradient(135deg,var(--navy),#1a3a6e);padding:40px 2rem;text-align:center;color:white;">
    <h2 style="font-family:'Noto Serif',serif;font-size:2rem;">Citizen Login Portal</h2>
    <p style="color:rgba(255,255,255,0.75);margin-top:8px;">Access your personalized government schemes dashboard</p>
</div>
<div class="tricolor-bar"><span></span><span></span><span></span></div>

<div class="form-container">
    <h2>🔑 Login</h2>
    <p class="subtitle">Enter your credentials to access your account</p>

    <?php if ($error): ?>
    <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form id="loginForm" method="POST" novalidate onsubmit="return validateLogin(this)">
        <div class="form-group">
            <label>Email Address <span class="req">*</span></label>
            <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <div class="error-msg"></div>
        </div>
        <div class="form-group">
            <label>Password <span class="req">*</span></label>
            <input type="password" name="password" class="form-control" placeholder="Your password">
            <div class="error-msg"></div>
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="padding:14px;margin-top:8px;">🔑 Login to Portal</button>
    </form>
    <p style="text-align:center;margin-top:10px;">
    <a href="forgot_password.php" style="color:var(--navy);font-size:0.875rem;">🔒 Forgot Password?</a>
</p>

    <div style="background:#f0f9ff;border-radius:8px;padding:16px;margin-top:20px;border:1px solid #bae6fd;">
        <p style="font-size:0.8rem;font-weight:700;color:#0369a1;margin-bottom:8px;">🧪 Demo Credentials</p>
        <p style="font-size:0.8rem;color:#0c4a6e;"><strong>Admin:</strong> admin@gov.in / Admin@123</p>
        <p style="font-size:0.8rem;color:#0c4a6e;margin-top:4px;"><strong>User:</strong> Register a new account</p>
    </div>

    <p style="text-align:center;margin-top:20px;color:var(--muted);font-size:0.875rem;">
        New citizen? <a href="<?= url('register.php') ?>" style="color:var(--navy);font-weight:700;">Register here</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>
