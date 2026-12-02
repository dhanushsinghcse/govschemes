<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();
if (isAdmin()) { header("Location: " . url('admin/dashboard.php')); exit(); }

$page_title = 'Change Password';
$uid = $_SESSION['user_id'];
$user = $pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$uid]);
$user = $user->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new_pwd = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_new_password'] ?? '';
    $errors  = [];

    if (!password_verify($current, $user['password'])) $errors[] = 'Current password is incorrect';
    if (strlen($new_pwd) < 6) $errors[] = 'New password must be at least 6 characters';
    if (!preg_match('/[A-Z]/', $new_pwd)) $errors[] = 'New password must contain at least one uppercase letter';
    if (!preg_match('/[0-9]/', $new_pwd)) $errors[] = 'New password must contain at least one number';
    if ($new_pwd !== $confirm) $errors[] = 'Passwords do not match';

    if (empty($errors)) {
        $hash = password_hash($new_pwd, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $uid]);
        flash('Password changed successfully!','success');
        header("Location: " . url('user/dashboard.php'));
        exit();
    }
}

include '../includes/header.php';
?>
<div class="dashboard">
    <div class="sidebar">
        <div class="user-info">
            <div class="avatar"><?= strtoupper(substr($user['name'],0,1)) ?></div>
            <h4><?= htmlspecialchars($user['name']) ?></h4>
            <p><?= htmlspecialchars($user['email']) ?></p>
        </div>
        <nav>
            <a href="<?= url('user/dashboard.php') ?>"><span class="icon">📊</span> Dashboard</a>
            <a href="<?= url('schemes.php') ?>"><span class="icon">📋</span> Browse Schemes</a>
            <a href="<?= url('user/my-applications.php') ?>"><span class="icon">📝</span> My Applications</a>
            <a href="<?= url('user/profile.php') ?>"><span class="icon">👤</span> My Profile</a>
            <a href="<?= url('user/change-password.php') ?>" class="active"><span class="icon">🔑</span> Change Password</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>🔑 Change Password</h2>
                <p>Update your account password</p>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger">⚠️ <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
        <?php endif; ?>

        <div style="background:white;border-radius:var(--radius);box-shadow:var(--shadow);padding:32px;border:1px solid var(--border);max-width:520px;">
            <form id="pwdChangeForm" method="POST" novalidate onsubmit="return validatePasswordChange(this)">
                <div class="form-group">
                    <label>Current Password <span class="req">*</span></label>
                    <input type="password" name="current_password" class="form-control" placeholder="Enter your current password">
                    <div class="error-msg"></div>
                </div>
                <div class="form-group">
                    <label>New Password <span class="req">*</span></label>
                    <input type="password" name="new_password" class="form-control" placeholder="Min 6 chars, 1 uppercase, 1 number">
                    <div class="error-msg"></div>
                    <div id="pwd-strength" style="font-size:0.78rem;font-weight:700;margin-top:4px;"></div>
                </div>
                <div class="form-group">
                    <label>Confirm New Password <span class="req">*</span></label>
                    <input type="password" name="confirm_new_password" class="form-control" placeholder="Repeat new password">
                    <div class="error-msg"></div>
                </div>

                <div style="background:#f0f9ff;border-radius:8px;padding:14px;margin-bottom:20px;font-size:0.8rem;color:#1e40af;border:1px solid #bae6fd;">
                    <strong>Password Requirements:</strong>
                    <ul style="margin:6px 0 0 16px;line-height:2;">
                        <li>At least 6 characters long</li>
                        <li>At least one uppercase letter (A-Z)</li>
                        <li>At least one number (0-9)</li>
                    </ul>
                </div>

                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary" style="padding:12px 28px;">🔑 Change Password</button>
                    <a href="<?= url('user/dashboard.php') ?>" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
