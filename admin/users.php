<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();
$page_title = 'Manage Users';

// Toggle user status
if (isset($_GET['toggle'])) {
    $uid = (int)$_GET['toggle'];
    $cur = $pdo->prepare("SELECT status FROM users WHERE id=? AND role='user'");
    $cur->execute([$uid]);
    $cur = $cur->fetch();
    if ($cur) {
        $new = $cur['status'] === 'active' ? 'inactive' : 'active';
        $pdo->prepare("UPDATE users SET status=? WHERE id=?")->execute([$new, $uid]);
        flash('User status updated.', 'success');
    }
    header("Location: " . url('admin/users.php'));
    exit();
}

$q = sanitize($_GET['q'] ?? '');
$status_f = sanitize($_GET['status'] ?? '');
$where = ["role='user'"];
$params = [];
if ($q) { $where[] = "(name LIKE ? OR email LIKE ? OR phone LIKE ?)"; $params = array_merge($params,["%$q%","%$q%","%$q%"]); }
if ($status_f) { $where[] = "status=?"; $params[] = $status_f; }

$stmt = $pdo->prepare("SELECT u.*, (SELECT COUNT(*) FROM applications a WHERE a.user_id=u.id) as app_count FROM users u WHERE " . implode(' AND ',$where) . " ORDER BY created_at DESC");
$stmt->execute($params);
$users = $stmt->fetchAll();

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
            <a href="<?= url('admin/applications.php') ?>"><span class="icon">📝</span> Applications</a>
            <a href="<?= url('admin/users.php') ?>" class="active"><span class="icon">👥</span> Users</a>
            <a href="<?= url('admin/contacts.php') ?>"><span class="icon">📩</span> Messages</a>
            <a href="<?= url('admin/add-scheme.php') ?>"><span class="icon">➕</span> Add Scheme</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>👥 Manage Users</h2>
                <p>View and manage registered citizens</p>
            </div>
        </div>

        <form method="GET" class="filter-bar">
            <input type="text" name="q" placeholder="🔍 Search name, email, phone..." value="<?= htmlspecialchars($q) ?>" style="flex:1;min-width:200px;padding:9px 14px;border:2px solid var(--border);border-radius:8px;font-size:0.875rem;">
            <select name="status" style="padding:9px 14px;border:2px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="">All Status</option>
                <option value="active" <?= $status_f==='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= $status_f==='inactive'?'selected':'' ?>>Inactive</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="<?= url('admin/users.php') ?>" class="btn btn-outline">Reset</a>
        </form>

        <div class="table-wrap">
            <div class="table-header">
                <h3>Registered Citizens (<?= count($users) ?>)</h3>
            </div>
            <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>State</th><th>Category</th><th>Applications</th><th>Joined</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $i => $u): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:32px;height:32px;background:var(--navy);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--saffron);font-weight:800;font-size:0.75rem;flex-shrink:0;"><?= strtoupper(substr($u['name'],0,2)) ?></div>
                                <strong><?= sanitize($u['name']) ?></strong>
                            </div>
                        </td>
                        <td style="font-size:0.875rem;"><?= sanitize($u['email']) ?></td>
                        <td style="font-size:0.875rem;"><?= sanitize($u['phone'] ?: 'N/A') ?></td>
                        <td style="font-size:0.875rem;"><?= sanitize($u['state'] ?: 'N/A') ?></td>
                        <td><span class="badge badge-active"><?= sanitize($u['category'] ?: 'N/A') ?></span></td>
                        <td style="text-align:center;font-weight:700;color:var(--navy);"><?= $u['app_count'] ?></td>
                        <td style="font-size:0.8rem;white-space:nowrap;"><?= formatDate($u['created_at']) ?></td>
                        <td><?= statusBadge($u['status']) ?></td>
                        <td>
                            <a href="<?= url('admin/users.php?toggle=') . $u['id'] ?>" class="btn <?= $u['status']==='active' ? 'btn-warning' : 'btn-success' ?> btn-sm" data-confirm="Toggle user status?">
                                <?= $u['status']==='active' ? '🔒 Disable' : '✅ Enable' ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                    <tr><td colspan="10" style="text-align:center;padding:40px;color:var(--muted);">No users found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
