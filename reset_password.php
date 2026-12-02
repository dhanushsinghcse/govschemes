<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) header("Location: " . url(""));

$page_title = 'Reset Password';
$message = '';
$message_type = '';
$valid_token = false;
$token = sanitize($_GET['token'] ?? '');

// Validate token
if ($token) {
    $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? AND is_used = 0 AND expires_at > NOW()");
    $stmt->execute([$token]);
    $reset = $stmt->fetch();

    if ($reset) {
        $valid_token = true;
    } else {
        $message = 'This reset link is invalid or has expired. Please request a new one.';
        $message_type = 'danger';
    }
} else {
    $message = 'No reset token found. Please request a new password reset.';
    $message_type = 'danger';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid_token) {
    $new_password     = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];
    if (strlen($new_password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if (!preg_match('/[A-Z]/', $new_password)) {
        $errors[] = 'Password must contain at least 1 uppercase letter.';
    }
    if (!preg_match('/[0-9]/', $new_password)) {
        $errors[] = 'Password must contain at least 1 number.';
    }
    if ($new_password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);

        // Update user password
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashed, $reset['email']]);

        // Mark token as used
        $pdo->prepare("UPDATE password_resets SET is_used = 1 WHERE token = ?")->execute([$token]);

        $message = 'Your password has been updated successfully! You can now login with your new password.';
        $message_type = 'success';
        $valid_token = false;
    } else {
        $message = implode('<br>', $errors);
        $message_type = 'danger';
    }
}

include 'includes/header.php';
?>

<div style="background:linear-gradient(135deg,var(--navy),#1a3a6e);padding:40px 2rem;text-align:center;color:white;">
    <h2 style="font-family:'Noto Serif',serif;font-size:2rem;">🔐 Set New Password</h2>
    <p style="color:rgba(255,255,255,0.75);margin-top:8px;">Create a strong new password for your account</p>
</div>
<div class="tricolor-bar"><span></span><span></span><span></span></div>

<div class="form-container">
    <h2>🔑 New Password</h2>
    <p class="subtitle">Enter and confirm your new password below.</p>

    <?php if ($message): ?>
    <div class="alert alert-<?= $message_type ?>">
        <?= $message_type === 'success' ? '✅' : '⚠️' ?> <?= $message ?>
    </div>
    <?php endif; ?>

    <?php if ($message_type === 'success'): ?>
    <div style="text-align:center;margin-top:10px;">
        <a href="<?= url('login.php') ?>" class="btn btn-primary" style="padding:12px 28px;">🔑 Login Now</a>
    </div>

    <?php elseif ($valid_token): ?>
    <form method="POST" novalidate onsubmit="return validateReset(this)">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

        <div class="form-group">
            <label>New Password <span class="req">*</span></label>
            <input type="password" name="password" id="newPassword" class="form-control"
                   placeholder="Min 6 chars, 1 uppercase, 1 number">
            <div class="error-msg"></div>
            <div id="pwd-strength" style="font-size:0.78rem;font-weight:700;margin-top:4px;"></div>
        </div>

        <div class="form-group">
            <label>Confirm New Password <span class="req">*</span></label>
            <input type="password" name="confirm_password" class="form-control"
                   placeholder="Repeat your new password">
            <div class="error-msg"></div>
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="padding:14px;margin-top:8px;">
            ✅ Update Password
        </button>
    </form>

    <?php else: ?>
    <div style="text-align:center;margin-top:10px;">
        <a href="<?= url('forgot_password.php') ?>" class="btn btn-primary" style="padding:12px 28px;">🔄 Request New Reset Link</a>
    </div>
    <?php endif; ?>

    <p style="text-align:center;margin-top:20px;color:var(--muted);font-size:0.875rem;">
        Remember your password? <a href="<?= url('login.php') ?>" style="color:var(--navy);font-weight:700;">Login here</a>
    </p>
</div>

<script>
// Password strength meter (same as register.php)
const pwdInput = document.getElementById('newPassword');
const strengthEl = document.getElementById('pwd-strength');
if (pwdInput && strengthEl) {
    pwdInput.addEventListener('input', function () {
        const val = this.value;
        let score = 0;
        if (val.length >= 6) score++;
        if (val.length >= 10) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        const levels = ['', '🔴 Very Weak', '🟠 Weak', '🟡 Fair', '🟢 Strong', '💪 Very Strong'];
        strengthEl.textContent = val.length ? levels[score] || levels[1] : '';
    });
}

function validateReset(form) {
    let valid = true;
    const pwd = form.password.value;
    const cpwd = form.confirm_password.value;
    const pwdErr = form.password.nextElementSibling.nextElementSibling || form.password.parentElement.querySelector('.error-msg');
    const cpwdErr = form.confirm_password.parentElement.querySelector('.error-msg');

    // Reset errors
    form.querySelectorAll('.error-msg').forEach(e => e.textContent = '');
    form.querySelectorAll('.form-control').forEach(e => e.style.borderColor = '');

    if (pwd.length < 6 || !/[A-Z]/.test(pwd) || !/[0-9]/.test(pwd)) {
        form.password.parentElement.querySelector('.error-msg').textContent = 'Min 6 chars, 1 uppercase letter, 1 number required.';
        form.password.style.borderColor = 'var(--danger, #dc2626)';
        valid = false;
    }
    if (pwd !== cpwd) {
        form.confirm_password.parentElement.querySelector('.error-msg').textContent = 'Passwords do not match.';
        form.confirm_password.style.borderColor = 'var(--danger, #dc2626)';
        valid = false;
    }
    return valid;
}
</script>

<?php include 'includes/footer.php'; ?>
