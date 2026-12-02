<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();
if (isAdmin()) { header("Location: " . url('admin/dashboard.php')); exit(); }

$page_title = 'My Dashboard';
$uid = $_SESSION['user_id'];
$user = $pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$uid]);
$user = $user->fetch();

$stats = [
    'total'    => $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=?"),
    'pending'  => $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=? AND status='pending'"),
    'approved' => $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=? AND status='approved'"),
    'rejected' => $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=? AND status='rejected'"),
];
foreach ($stats as $key => $s) { $s->execute([$uid]); $stats[$key] = $s->fetchColumn(); }

$recent_apps = $pdo->prepare("SELECT a.*, s.title as stitle, s.category FROM applications a JOIN schemes s ON a.scheme_id=s.id WHERE a.user_id=? ORDER BY a.applied_at DESC LIMIT 5");
$recent_apps->execute([$uid]);
$recent_apps = $recent_apps->fetchAll();

$recommended = $pdo->prepare("SELECT * FROM schemes WHERE status='active' AND id NOT IN (SELECT scheme_id FROM applications WHERE user_id=?) ORDER BY RAND() LIMIT 3");
$recommended->execute([$uid]);
$recommended = $recommended->fetchAll();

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
            <a href="<?= url('user/dashboard.php') ?>" class="active"><span class="icon">📊</span> Dashboard</a>
            <a href="<?= url('schemes.php') ?>"><span class="icon">📋</span> Browse Schemes</a>
            <a href="<?= url('user/my-applications.php') ?>"><span class="icon">📝</span> My Applications</a>
            <a href="<?= url('user/profile.php') ?>"><span class="icon">👤</span> My Profile</a>
            <a href="<?= url('user/change-password.php') ?>"><span class="icon">🔑</span> Change Password</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>🙏 Welcome, <?= htmlspecialchars(explode(' ',$user['name'])[0]) ?>!</h2>
                <p>Your personalized government schemes dashboard</p>
            </div>
            <a href="<?= url('schemes.php') ?>" class="btn btn-saffron">🔍 Browse Schemes</a>
        </div>

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon">📋</div>
                <h3><?= $stats['total'] ?></h3>
                <p>Total Applications</p>
            </div>
            <div class="stat-card saffron">
                <div class="stat-icon">⏳</div>
                <h3><?= $stats['pending'] ?></h3>
                <p>Pending Review</p>
            </div>
            <div class="stat-card green">
                <div class="stat-icon">✅</div>
                <h3><?= $stats['approved'] ?></h3>
                <p>Approved</p>
            </div>
            <div class="stat-card red">
                <div class="stat-icon">❌</div>
                <h3><?= $stats['rejected'] ?></h3>
                <p>Rejected</p>
            </div>
        </div>

        <!-- PROFILE COMPLETION -->
        <?php
        $fields = ['phone','aadhaar','dob','gender','state','income','category'];
        $filled = array_filter($fields, fn($f) => !empty($user[$f]));
        $pct = round((count($filled) / count($fields)) * 100);
        ?>
        <?php if ($pct < 100): ?>
        <div style="background:linear-gradient(135deg,var(--navy),#1a3a6e);border-radius:var(--radius);padding:24px;color:white;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
            <div>
                <h4 style="font-family:'Noto Serif',serif;margin-bottom:4px;">Complete Your Profile</h4>
                <p style="color:rgba(255,255,255,0.75);font-size:0.875rem;">Your profile is <?= $pct ?>% complete. A complete profile improves scheme matching.</p>
                <div style="margin-top:10px;background:rgba(255,255,255,0.2);border-radius:20px;height:8px;width:250px;max-width:100%;">
                    <div style="background:var(--saffron);height:100%;border-radius:20px;width:<?= $pct ?>%;transition:width 0.5s;"></div>
                </div>
            </div>
            <a href="<?= url('user/profile.php') ?>" class="btn btn-saffron">✏️ Update Profile</a>
        </div>
        <?php endif; ?>

        <!-- RECENT APPLICATIONS -->
        <div class="table-wrap" style="margin-bottom:24px;">
            <div class="table-header">
                <h3>📋 Recent Applications</h3>
                <a href="<?= url('user/my-applications.php') ?>" class="btn btn-outline btn-sm">View All</a>
            </div>
            <?php if (empty($recent_apps)): ?>
            <div style="padding:40px;text-align:center;color:var(--muted);">
                <div style="font-size:3rem;">📭</div>
                <p style="margin-top:12px;">You haven't applied to any schemes yet.</p>
                <a href="<?= url('schemes.php') ?>" class="btn btn-primary" style="margin-top:12px;">Browse Schemes</a>
            </div>
            <?php else: ?>
            <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr><th>Scheme</th><th>Category</th><th>Applied On</th><th>Status</th><th>Remarks</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_apps as $app): ?>
                    <tr>
                        <td><strong style="font-size:0.875rem;"><?= sanitize($app['stitle']) ?></strong></td>
                        <td><span class="badge badge-active"><?= sanitize($app['category']) ?></span></td>
                        <td style="font-size:0.8rem;white-space:nowrap;"><?= formatDate($app['applied_at']) ?></td>
                        <td><?= statusBadge($app['status']) ?></td>
                        <td style="font-size:0.8rem;color:var(--muted);"><?= sanitize($app['remarks'] ?: '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- RECOMMENDED SCHEMES -->
        <?php if (!empty($recommended)): ?>
        <h3 style="font-family:'Noto Serif',serif;color:var(--navy);margin-bottom:16px;">🌟 Recommended for You</h3>
        <div class="cards-grid" style="grid-template-columns:repeat(auto-fill,minmax(260px,1fr));">
            <?php foreach ($recommended as $s): ?>
            <div class="scheme-card">
                <div class="card-header">
                    <div class="card-category"><?= sanitize($s['category']) ?></div>
                    <h4><?= sanitize($s['title']) ?></h4>
                </div>
                <div class="card-body">
                    <p><?= sanitize(substr($s['description'],0,100)) ?>...</p>
                    <div class="card-meta">
                        <span>📅 <strong><?= formatDate($s['deadline']) ?></strong></span>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?= url('scheme-detail.php?id=') . $s['id'] ?>" class="btn btn-outline btn-sm">Details</a>
                    <a href="<?= url('user/apply.php?id=') . $s['id'] ?>" class="btn btn-saffron btn-sm">Apply Now</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
