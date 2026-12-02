<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();
if (isAdmin()) { header("Location: " . url("")); exit(); }

$scheme_id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM schemes WHERE id=? AND status='active'");
$stmt->execute([$scheme_id]);
$scheme = $stmt->fetch();
if (!$scheme) { flash('Scheme not found or no longer active.','danger'); header("Location: " . url('schemes.php')); exit(); }

$uid = $_SESSION['user_id'];
$already = $pdo->prepare("SELECT id FROM applications WHERE user_id=? AND scheme_id=?");
$already->execute([$uid, $scheme_id]);
if ($already->fetch()) { flash('You have already applied for this scheme.','warning'); header("Location: " . url('user/my-applications.php')); exit(); }

$user = $pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$uid]);
$user = $user->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Server-side validation
    $confirm = $_POST['confirm'] ?? '';
    $agree   = $_POST['agree'] ?? '';
    if ($confirm && $agree) {
        $pdo->prepare("INSERT INTO applications (user_id,scheme_id,status) VALUES (?,?,'pending')")->execute([$uid,$scheme_id]);
        flash('Application submitted successfully! You will be notified about the status.','success');
        header("Location: " . url('user/my-applications.php'));
        exit();
    } else {
        $error = 'Please confirm your details and agree to the declaration before submitting.';
    }
}

$page_title = 'Apply: ' . $scheme['title'];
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
            <a href="<?= url('schemes.php') ?>" class="active"><span class="icon">📋</span> Browse Schemes</a>
            <a href="<?= url('user/my-applications.php') ?>"><span class="icon">📝</span> My Applications</a>
            <a href="<?= url('user/profile.php') ?>"><span class="icon">👤</span> My Profile</a>
            <a href="<?= url('user/change-password.php') ?>"><span class="icon">🔑</span> Change Password</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>📝 Apply for Scheme</h2>
                <p>Review and submit your application</p>
            </div>
            <a href="<?= url('scheme-detail.php?id=') . $scheme_id ?>" class="btn btn-outline">← Back to Scheme</a>
        </div>

        <?php if (!empty($error)): ?>
        <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;">
            <!-- SCHEME SUMMARY -->
            <div>
                <div class="scheme-detail">
                    <div class="detail-header" style="padding:24px;border-radius:var(--radius) var(--radius) 0 0;">
                        <div class="card-category"><?= sanitize($scheme['category']) ?></div>
                        <h2 style="font-size:1.3rem;"><?= sanitize($scheme['title']) ?></h2>
                        <p style="color:rgba(255,255,255,0.75);font-size:0.85rem;margin-top:6px;">🏛️ <?= sanitize($scheme['ministry']) ?></p>
                    </div>
                    <div class="detail-body">
                        <div class="detail-section">
                            <h4>Eligibility</h4>
                            <p><?= sanitize($scheme['eligibility']) ?></p>
                        </div>
                        <div class="detail-section" style="margin-top:16px;">
                            <h4>Benefits</h4>
                            <p><?= sanitize($scheme['benefits']) ?></p>
                        </div>
                        <div class="detail-section" style="margin-top:16px;">
                            <h4>📎 Required Documents</h4>
                            <p><?= sanitize($scheme['documents']) ?></p>
                        </div>
                        <div style="margin-top:12px;padding:12px;background:#fef3c7;border-radius:8px;font-size:0.8rem;color:#92400e;">
                            ⚠️ <strong>Deadline:</strong> <?= formatDate($scheme['deadline']) ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- APPLICATION FORM -->
            <div>
                <div style="background:white;border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);">
                    <div style="padding:20px 24px;border-bottom:1px solid var(--border);">
                        <h3 style="font-family:'Noto Serif',serif;color:var(--navy);">Your Details</h3>
                        <p style="color:var(--muted);font-size:0.8rem;margin-top:4px;">This information will be used for your application</p>
                    </div>
                    <div style="padding:24px;">
                        <div class="info-grid">
                            <div class="info-item"><label>Full Name</label><p><?= sanitize($user['name']) ?></p></div>
                            <div class="info-item"><label>Email</label><p><?= sanitize($user['email']) ?></p></div>
                            <div class="info-item"><label>Phone</label><p><?= sanitize($user['phone'] ?: '⚠️ Not set') ?></p></div>
                            <div class="info-item"><label>Aadhaar</label><p><?= $user['aadhaar'] ? '****-****-'.substr($user['aadhaar'],-4) : '⚠️ Not set' ?></p></div>
                            <div class="info-item"><label>Gender</label><p><?= sanitize($user['gender'] ? ucfirst($user['gender']) : '⚠️ Not set') ?></p></div>
                            <div class="info-item"><label>Date of Birth</label><p><?= $user['dob'] ? formatDate($user['dob']) : '⚠️ Not set' ?></p></div>
                            <div class="info-item"><label>State</label><p><?= sanitize($user['state'] ?: '⚠️ Not set') ?></p></div>
                            <div class="info-item"><label>Category</label><p><?= sanitize($user['category'] ?: '⚠️ Not set') ?></p></div>
                        </div>

                        <?php if (!$user['phone'] || !$user['state'] || !$user['dob']): ?>
                        <div class="alert alert-warning" style="margin-top:16px;">
                            ⚠️ Your profile is incomplete. <a href="<?= url('user/profile.php') ?>" style="font-weight:700;color:inherit;">Update your profile</a> before applying for best results.
                        </div>
                        <?php endif; ?>

                        <form method="POST" id="applyForm" onsubmit="return validateApply(this)" style="margin-top:20px;">
                            <div style="background:#f0f9ff;border-radius:8px;padding:16px;margin-bottom:16px;border:1px solid #bae6fd;">
                                <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:0.875rem;color:#1e40af;">
                                    <input type="checkbox" name="confirm" value="1" id="confirmCheck" style="margin-top:2px;width:16px;height:16px;flex-shrink:0;">
                                    <span>I confirm that the above information is correct and I am eligible for this scheme.</span>
                                </label>
                                <div class="error-msg" id="confirmErr" style="margin-top:4px;color:var(--danger);font-size:0.78rem;display:none;"></div>
                            </div>
                            <div style="background:#fef3c7;border-radius:8px;padding:16px;margin-bottom:20px;border:1px solid #fcd34d;">
                                <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:0.875rem;color:#92400e;">
                                    <input type="checkbox" name="agree" value="1" id="agreeCheck" style="margin-top:2px;width:16px;height:16px;flex-shrink:0;">
                                    <span>I hereby declare that all information provided is true and correct. I understand that any false information may lead to rejection of my application.</span>
                                </label>
                                <div class="error-msg" id="agreeErr" style="margin-top:4px;color:var(--danger);font-size:0.78rem;display:none;"></div>
                            </div>
                            <button type="submit" class="btn btn-saffron btn-block" style="padding:14px;font-size:1rem;">📤 Submit Application</button>
                            <a href="<?= url('user/profile.php') ?>" class="btn btn-outline btn-block" style="margin-top:10px;padding:12px;">✏️ Update Profile First</a>
                        </form>

                        <script>
                        function validateApply(form) {
                            let ok = true;
                            const confirm = document.getElementById('confirmCheck');
                            const agree   = document.getElementById('agreeCheck');
                            const cErr = document.getElementById('confirmErr');
                            const aErr = document.getElementById('agreeErr');
                            if (!confirm.checked) { cErr.textContent='Please confirm your information'; cErr.style.display='block'; ok=false; } else { cErr.style.display='none'; }
                            if (!agree.checked) { aErr.textContent='Please agree to the declaration'; aErr.style.display='block'; ok=false; } else { aErr.style.display='none'; }
                            return ok;
                        }
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
