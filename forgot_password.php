<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) header("Location: " . url(""));

$page_title = 'Forgot Password';
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $message_type = 'danger';
    } else {
        // Check if email exists in users table
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Generate secure token
            $token = bin2hex(random_bytes(32));
            $expires_at = date("Y-m-d H:i:s", strtotime("+1 hour"));

            // Delete old tokens for this email
            $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);

            // Save new token
            $stmt = $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$email, $token, $expires_at]);

            // Build reset link
            $reset_link = url('reset_password.php') . '?token=' . $token;

            // Send email
            $subject = "Password Reset Request - Gov Schemes Portal";
            $body = "Dear " . $user['name'] . ",\n\n";
            $body .= "We received a request to reset your password.\n\n";
            $body .= "Click the link below to reset your password (valid for 1 hour):\n\n";
            $body .= $reset_link . "\n\n";
            $body .= "If you did not request this, please ignore this email.\n\n";
            $body .= "Regards,\nGov Schemes Portal Team";

            $headers = "From: no-reply@govschemes.gov.in\r\n";
            $headers .= "Reply-To: no-reply@govschemes.gov.in\r\n";

            mail($email, $subject, $body, $headers);

            $message = 'Password reset link has been sent to your email. Please check your inbox (valid for 1 hour).';
            $message_type = 'success';
        } else {
            // Don't reveal if email exists or not (security best practice)
            $message = 'If this email is registered, a reset link will be sent shortly.';
            $message_type = 'success';
        }
    }
}

include 'includes/header.php';
?>

<div style="background:linear-gradient(135deg,var(--navy),#1a3a6e);padding:40px 2rem;text-align:center;color:white;">
    <h2 style="font-family:'Noto Serif',serif;font-size:2rem;">🔒 Forgot Password</h2>
    <p style="color:rgba(255,255,255,0.75);margin-top:8px;">Reset your account password securely</p>
</div>
<div class="tricolor-bar"><span></span><span></span><span></span></div>

<div class="form-container">
    <h2>🔑 Reset Password</h2>
    <p class="subtitle">Enter your registered email address. We'll send you a secure reset link.</p>

    <?php if ($message): ?>
    <div class="alert alert-<?= $message_type ?>">
        <?= $message_type === 'success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($message) ?>
    </div>
    <?php endif; ?>

    <?php if ($message_type !== 'success'): ?>
    <form method="POST" novalidate>
        <div class="form-group">
            <label>Registered Email Address <span class="req">*</span></label>
            <input type="email" name="email" class="form-control"
                   placeholder="Enter your registered email"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            <div class="error-msg"></div>
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="padding:14px;margin-top:8px;">
            📧 Send Reset Link
        </button>
    </form>
    <?php else: ?>
    <div style="text-align:center;margin-top:10px;">
        <a href="<?= url('login.php') ?>" class="btn btn-primary" style="padding:12px 28px;">← Back to Login</a>
    </div>
    <?php endif; ?>

    <p style="text-align:center;margin-top:20px;color:var(--muted);font-size:0.875rem;">
        Remember your password? <a href="<?= url('login.php') ?>" style="color:var(--navy);font-weight:700;">Login here</a>
    </p>
    <p style="text-align:center;margin-top:8px;color:var(--muted);font-size:0.875rem;">
        New citizen? <a href="<?= url('register.php') ?>" style="color:var(--navy);font-weight:700;">Register here</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>
