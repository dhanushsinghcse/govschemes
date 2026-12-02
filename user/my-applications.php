<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();
if (isAdmin()) { header("Location: " . url('admin/applications.php')); exit(); }

$page_title = 'My Applications';
$uid = $_SESSION['user_id'];

$status_f = sanitize($_GET['status'] ?? '');
$where = ["a.user_id=?"];
$params = [$uid];
if ($status_f && $status_f !== 'all') { $where[] = "a.status=?"; $params[] = $status_f; }

$stmt = $pdo->prepare("SELECT a.*, s.title as stitle, s.ministry, s.category, s.benefits FROM applications a JOIN schemes s ON a.scheme_id=s.id WHERE " . implode(' AND ',$where) . " ORDER BY a.applied_at DESC");
$stmt->execute($params);
$apps = $stmt->fetchAll();

$counts = [
    'all'      => $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=?"),
    'pending'  => $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=? AND status='pending'"),
    'approved' => $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=? AND status='approved'"),
    'rejected' => $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=? AND status='rejected'"),
];
foreach ($counts as $k => $s) { $s->execute([$uid]); $counts[$k] = $s->fetchColumn(); }

include '../includes/header.php';
?>
<div class="dashboard">
    <div class="sidebar">
        <div class="user-info">
            <div class="avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            <h4><?= htmlspecialchars($_SESSION['user_name']) ?></h4>
            <p><?= htmlspecialchars($_SESSION['user_email']) ?></p>
        </div>
        <nav>
            <a href="<?= url('user/dashboard.php') ?>"><span class="icon">📊</span> Dashboard</a>
            <a href="<?= url('schemes.php') ?>"><span class="icon">📋</span> Browse Schemes</a>
            <a href="<?= url('user/my-applications.php') ?>" class="active"><span class="icon">📝</span> My Applications</a>
            <a href="<?= url('user/profile.php') ?>"><span class="icon">👤</span> My Profile</a>
            <a href="<?= url('user/change-password.php') ?>"><span class="icon">🔑</span> Change Password</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>📝 My Applications</h2>
                <p>Track all your scheme applications</p>
            </div>
            <a href="<?= url('schemes.php') ?>" class="btn btn-saffron">➕ Apply for More</a>
        </div>

        <!-- STATUS FILTER TABS -->
        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:24px;">
            <?php
            $tabs = [['','All','#64748b'],['pending','Pending','#f59e0b'],['approved','Approved','#10b981'],['rejected','Rejected','#ef4444']];
            foreach ($tabs as [$val,$label,$color]):
                $active = ($status_f === $val || ($val==='' && !$status_f));
            ?>
            <a href="?status=<?= $val ?>" style="padding:10px 20px;border-radius:8px;font-weight:700;font-size:0.875rem;border:2px solid <?= $active ? $color : 'var(--border)' ?>;background:<?= $active ? $color : 'white' ?>;color:<?= $active ? 'white' : 'var(--muted)' ?>;">
                <?= $label ?>
                <span style="background:rgba(255,255,255,0.25);padding:2px 8px;border-radius:12px;margin-left:4px;font-size:0.75rem;"><?= $counts[$val === '' ? 'all' : $val] ?></span>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($apps)): ?>
        <div style="background:white;border-radius:var(--radius);box-shadow:var(--shadow);padding:60px;text-align:center;border:1px solid var(--border);">
            <div style="font-size:4rem;">📭</div>
            <h3 style="font-family:'Noto Serif',serif;color:var(--navy);margin:16px 0 8px;">No Applications Found</h3>
            <p style="color:var(--muted);">You haven't applied to any schemes <?= $status_f ? "with status '$status_f'" : '' ?> yet.</p>
            <a href="<?= url('schemes.php') ?>" class="btn btn-primary" style="margin-top:20px;">Browse Schemes</a>
        </div>
        <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:16px;">
            <?php foreach ($apps as $app): ?>
            <div style="background:white;border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);border-left:4px solid <?= $app['status']==='approved' ? 'var(--success)' : ($app['status']==='rejected' ? 'var(--danger)' : 'var(--warning)') ?>;padding:20px 24px;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;">
                    <div style="flex:1;">
                        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
                            <span class="badge badge-active"><?= sanitize($app['category']) ?></span>
                            <?= statusBadge($app['status']) ?>
                        </div>
                        <h4 style="font-family:'Noto Serif',serif;color:var(--navy);font-size:1.05rem;"><?= sanitize($app['stitle']) ?></h4>
                        <p style="color:var(--muted);font-size:0.8rem;margin-top:4px;">🏛️ <?= sanitize($app['ministry']) ?></p>
                        <div style="margin-top:10px;">
                            <strong style="font-size:0.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;">Benefits</strong>
                            <p style="font-size:0.875rem;color:var(--text);margin-top:2px;"><?= sanitize(substr($app['benefits'],0,100)) ?>...</p>
                        </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <p style="font-size:0.78rem;color:var(--muted);">Applied on</p>
                        <p style="font-weight:700;color:var(--navy);font-size:0.9rem;"><?= formatDate($app['applied_at']) ?></p>
                        <?php if ($app['status'] !== 'pending'): ?>
                        <p style="font-size:0.78rem;color:var(--muted);margin-top:6px;">Updated on</p>
                        <p style="font-weight:700;color:var(--navy);font-size:0.85rem;"><?= formatDate($app['updated_at']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($app['remarks']): ?>
                <div style="margin-top:12px;padding:10px 14px;background:<?= $app['status']==='approved' ? '#d1fae5' : ($app['status']==='rejected' ? '#fee2e2' : '#fef3c7') ?>;border-radius:8px;font-size:0.875rem;">
                    <strong>Admin Remarks:</strong> <?= sanitize($app['remarks']) ?>
                </div>
                <?php endif; ?>
                <div style="margin-top:14px;">
                    <a href="<?= url('scheme-detail.php?id=') . $app['scheme_id'] ?>" class="btn btn-outline btn-sm">View Scheme →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
