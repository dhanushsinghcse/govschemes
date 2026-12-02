<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();
if (isAdmin()) { header("Location: " . url('admin/dashboard.php')); exit(); }

$page_title = 'My Profile';
$uid = $_SESSION['user_id'];
$user = $pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$uid]);
$user = $user->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['name'] ?? '');
    $phone    = sanitize($_POST['phone'] ?? '');
    $aadhaar  = sanitize($_POST['aadhaar'] ?? '');
    $dob      = sanitize($_POST['dob'] ?? '');
    $gender   = sanitize($_POST['gender'] ?? '');
    $state    = sanitize($_POST['state'] ?? '');
    $income   = sanitize($_POST['income'] ?? '');
    $category = sanitize($_POST['category'] ?? '');

    $errors = [];
    if (!$name) $errors[] = 'Name is required';
    if ($phone && !preg_match('/^[6-9]\d{9}$/', $phone)) $errors[] = 'Invalid phone number';
    if ($aadhaar && !preg_match('/^\d{12}$/', $aadhaar)) $errors[] = 'Aadhaar must be 12 digits';

    if (empty($errors)) {
        $pdo->prepare("UPDATE users SET name=?,phone=?,aadhaar=?,dob=?,gender=?,state=?,income=?,category=? WHERE id=?")
            ->execute([$name,$phone,$aadhaar,$dob,$gender,$state,$income,$category,$uid]);
        $_SESSION['user_name'] = $name;
        flash('Profile updated successfully!','success');
        header("Location: " . url('user/profile.php'));
        exit();
    }
}

$states = ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Delhi','Jammu & Kashmir','Ladakh','Puducherry','Chandigarh'];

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
            <a href="<?= url('user/profile.php') ?>" class="active"><span class="icon">👤</span> My Profile</a>
            <a href="<?= url('user/change-password.php') ?>"><span class="icon">🔑</span> Change Password</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>👤 My Profile</h2>
                <p>Update your personal information</p>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger">⚠️ <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
        <?php endif; ?>

        <div style="background:white;border-radius:var(--radius);box-shadow:var(--shadow);padding:32px;border:1px solid var(--border);">
            <div style="display:flex;align-items:center;gap:20px;padding-bottom:24px;border-bottom:1px solid var(--border);margin-bottom:28px;">
                <div class="avatar-lg"><?= strtoupper(substr($user['name'],0,1)) ?></div>
                <div>
                    <h3 style="font-family:'Noto Serif',serif;color:var(--navy);"><?= sanitize($user['name']) ?></h3>
                    <p style="color:var(--muted);font-size:0.875rem;">📧 <?= sanitize($user['email']) ?></p>
                    <p style="color:var(--muted);font-size:0.75rem;margin-top:4px;">Member since <?= formatDate($user['created_at']) ?></p>
                </div>
            </div>

            <form id="profileForm" method="POST" novalidate onsubmit="return validateProfile(this)">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name <span class="req">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" placeholder="Enter full name">
                        <div class="error-msg"></div>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:#f8fafc;cursor:not-allowed;">
                        <small style="color:var(--muted);font-size:0.78rem;">Email cannot be changed</small>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Mobile Number <span class="req">*</span></label>
                        <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>" placeholder="10-digit mobile" maxlength="10">
                        <div class="error-msg"></div>
                    </div>
                    <div class="form-group">
                        <label>Aadhaar Number</label>
                        <input type="text" name="aadhaar" class="form-control" value="<?= htmlspecialchars($user['aadhaar']) ?>" placeholder="12-digit Aadhaar" maxlength="12">
                        <div class="error-msg"></div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" class="form-control" value="<?= htmlspecialchars($user['dob']) ?>" max="<?= date('Y-m-d', strtotime('-18 years')) ?>">
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" class="form-control">
                            <option value="">Select Gender</option>
                            <option value="male"   <?= $user['gender']==='male'?'selected':'' ?>>Male</option>
                            <option value="female" <?= $user['gender']==='female'?'selected':'' ?>>Female</option>
                            <option value="other"  <?= $user['gender']==='other'?'selected':'' ?>>Other</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>State</label>
                        <select name="state" class="form-control">
                            <option value="">Select State</option>
                            <?php foreach ($states as $st): ?>
                            <option value="<?= $st ?>" <?= $user['state']===$st?'selected':'' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control">
                            <option value="">Select Category</option>
                            <?php foreach (['General','OBC','SC','ST','EWS'] as $c): ?>
                            <option value="<?= $c ?>" <?= $user['category']===$c?'selected':'' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Annual Family Income</label>
                    <select name="income" class="form-control">
                        <option value="">Select Income Range</option>
                        <?php
                        $incomes = ['below_1L'=>'Below Rs. 1 Lakh','1L_3L'=>'Rs. 1 - 3 Lakh','3L_6L'=>'Rs. 3 - 6 Lakh','6L_12L'=>'Rs. 6 - 12 Lakh','above_12L'=>'Above Rs. 12 Lakh'];
                        foreach ($incomes as $k => $v): ?>
                        <option value="<?= $k ?>" <?= $user['income']===$k?'selected':'' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary" style="padding:12px 28px;">💾 Save Changes</button>
                    <a href="<?= url('user/dashboard.php') ?>" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
