<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();
$page_title = 'Applications';

$status_filter = sanitize($_GET['status'] ?? '');
$q = sanitize($_GET['q'] ?? '');

$where = [];
$params = [];
if ($status_filter && $status_filter !== 'all') { $where[] = "a.status=?"; $params[] = $status_filter; }
if ($q) { $where[] = "(u.name LIKE ? OR u.email LIKE ? OR s.title LIKE ?)"; $params = array_merge($params, ["%$q%","%$q%","%$q%"]); }

$sql = "SELECT a.*, u.name as uname, u.email, u.phone, s.title as stitle, s.category
        FROM applications a
        JOIN users u ON a.user_id=u.id
        JOIN schemes s ON a.scheme_id=s.id"
     . ($where ? " WHERE " . implode(' AND ', $where) : '')
     . " ORDER BY a.applied_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll();

$counts = [
    'all'      => $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn(),
    'pending'  => $pdo->query("SELECT COUNT(*) FROM applications WHERE status='pending'")->fetchColumn(),
    'approved' => $pdo->query("SELECT COUNT(*) FROM applications WHERE status='approved'")->fetchColumn(),
    'rejected' => $pdo->query("SELECT COUNT(*) FROM applications WHERE status='rejected'")->fetchColumn(),
];

include '../includes/header.php';
?>
<div class="dashboard">
    <div class="sidebar">
        <div class="user-info">
            <div class="avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            <h4><?= htmlspecialchars($_SESSION['user_name']) ?></h4>
            <p>Administrator</p>
        </div>
        <nav>
            <a href="<?= url('admin/dashboard.php') ?>"><span class="icon">📊</span> Dashboard</a>
            <a href="<?= url('admin/schemes.php') ?>"><span class="icon">📋</span> Manage Schemes</a>
            <a href="<?= url('admin/applications.php') ?>" class="active"><span class="icon">📝</span> Applications</a>
            <a href="<?= url('admin/users.php') ?>"><span class="icon">👥</span> Users</a>
            <a href="<?= url('admin/contacts.php') ?>"><span class="icon">📩</span> Messages</a>
            <a href="<?= url('admin/add-scheme.php') ?>"><span class="icon">➕</span> Add Scheme</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>📝 Applications</h2>
                <p>Review and manage citizen scheme applications</p>
            </div>
        </div>

        <!-- QUICK STATS -->
        <div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:24px;">
            <?php
            $tabs = [['all','All','#64748b'],['pending','Pending','#f59e0b'],['approved','Approved','#10b981'],['rejected','Rejected','#ef4444']];
            foreach ($tabs as [$val,$label,$color]):
                $active = ($status_filter === $val || ($val==='all' && !$status_filter));
            ?>
            <a href="?status=<?= $val ?>" style="padding:10px 20px;border-radius:8px;font-weight:700;font-size:0.875rem;border:2px solid <?= $active ? $color : 'var(--border)' ?>;background:<?= $active ? $color : 'white' ?>;color:<?= $active ? 'white' : 'var(--muted)' ?>;">
                <?= $label ?> <span style="background:rgba(255,255,255,0.25);padding:2px 8px;border-radius:12px;margin-left:4px;font-size:0.75rem;"><?= $counts[$val] ?></span>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- SEARCH -->
        <form method="GET" class="filter-bar">
            <input type="hidden" name="status" value="<?= htmlspecialchars($status_filter) ?>">
            <input type="text" name="q" placeholder="🔍 Search by name, email, scheme..." value="<?= htmlspecialchars($q) ?>" style="flex:1;min-width:200px;padding:9px 14px;border:2px solid var(--border);border-radius:8px;font-size:0.875rem;">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="<?= url('admin/applications.php') ?>" class="btn btn-outline">Reset</a>
        </form>

        <div class="table-wrap">
            <div class="table-header">
                <h3>Applications (<?= count($applications) ?>)</h3>
            </div>
            <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr><th>#</th><th>Applicant</th><th>Scheme</th><th>Category</th><th>Applied On</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $i => $app): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td>
                            <strong><?= sanitize($app['uname']) ?></strong>
                            <div style="font-size:0.75rem;color:var(--muted);"><?= sanitize($app['email']) ?></div>
                            <?php if ($app['phone']): ?><div style="font-size:0.75rem;color:var(--muted);">📞 <?= sanitize($app['phone']) ?></div><?php endif; ?>
                        </td>
                        <td style="max-width:200px;font-size:0.875rem;"><?= sanitize($app['stitle']) ?></td>
                        <td><span class="badge badge-active"><?= sanitize($app['category']) ?></span></td>
                        <td style="white-space:nowrap;font-size:0.875rem;"><?= formatDate($app['applied_at']) ?></td>
                        <td><?= statusBadge($app['status']) ?></td>
                        <td>
                            <a href="<?= url('admin/view-application.php?id=') . $app['id'] ?>" class="btn btn-primary btn-sm">Review →</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($applications)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--muted);">No applications found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
