<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();
$page_title = 'Manage Schemes';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("UPDATE schemes SET status='inactive' WHERE id=?")->execute([$id]);
    flash('Scheme deactivated successfully.', 'success');
    header("Location: " . url('admin/schemes.php'));
    exit();
}
// Handle restore
if (isset($_GET['restore'])) {
    $id = (int)$_GET['restore'];
    $pdo->prepare("UPDATE schemes SET status='active' WHERE id=?")->execute([$id]);
    flash('Scheme restored successfully.', 'success');
    header("Location: " . url('admin/schemes.php'));
    exit();
}

$filter = sanitize($_GET['status'] ?? '');
$q = sanitize($_GET['q'] ?? '');
$where = [];
$params = [];
if ($filter && $filter !== 'all') { $where[] = "status=?"; $params[] = $filter; }
if ($q) { $where[] = "(title LIKE ? OR ministry LIKE ? OR category LIKE ?)"; $params = array_merge($params, ["%$q%","%$q%","%$q%"]); }
$sql = "SELECT * FROM schemes" . ($where ? " WHERE " . implode(' AND ', $where) : "") . " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$schemes = $stmt->fetchAll();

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
            <a href="<?= url('admin/schemes.php') ?>" class="active"><span class="icon">📋</span> Manage Schemes</a>
            <a href="<?= url('admin/applications.php') ?>"><span class="icon">📝</span> Applications</a>
            <a href="<?= url('admin/users.php') ?>"><span class="icon">👥</span> Users</a>
            <a href="<?= url('admin/contacts.php') ?>"><span class="icon">📩</span> Messages</a>
            <a href="<?= url('admin/add-scheme.php') ?>"><span class="icon">➕</span> Add Scheme</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>📋 Manage Schemes</h2>
                <p>Add, edit and manage all government schemes</p>
            </div>
            <a href="<?= url('admin/add-scheme.php') ?>" class="btn btn-saffron">➕ Add New Scheme</a>
        </div>

        <!-- FILTER -->
        <form method="GET" class="filter-bar">
            <input type="text" name="q" placeholder="🔍 Search schemes..." value="<?= htmlspecialchars($q) ?>" style="flex:1;min-width:180px;padding:9px 14px;border:2px solid var(--border);border-radius:8px;font-size:0.875rem;">
            <select name="status" style="padding:9px 14px;border:2px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="all">All Status</option>
                <option value="active" <?= $filter==='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= $filter==='inactive'?'selected':'' ?>>Inactive</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="<?= url('admin/schemes.php') ?>" class="btn btn-outline">Reset</a>
        </form>

        <div class="table-wrap">
            <div class="table-header">
                <h3>All Schemes (<?= count($schemes) ?>)</h3>
            </div>
            <div style="overflow-x:auto;">
            <table id="schemesTable">
                <thead>
                    <tr><th>#</th><th>Title</th><th>Ministry</th><th>Category</th><th>Deadline</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($schemes as $i => $s): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><strong><?= sanitize($s['title']) ?></strong></td>
                        <td style="font-size:0.8rem;"><?= sanitize($s['ministry']) ?></td>
                        <td><span class="badge badge-active"><?= sanitize($s['category']) ?></span></td>
                        <td><?= formatDate($s['deadline']) ?></td>
                        <td><?= statusBadge($s['status']) ?></td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <a href="<?= url('admin/edit-scheme.php?id=') . $s['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                <a href="<?= url('scheme-detail.php?id=') . $s['id'] ?>" class="btn btn-outline btn-sm" target="_blank">👁️</a>
                                <?php if ($s['status']==='active'): ?>
                                <a href="<?= url('admin/schemes.php?delete=') . $s['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Deactivate this scheme?">🗑️</a>
                                <?php else: ?>
                                <a href="<?= url('admin/schemes.php?restore=') . $s['id'] ?>" class="btn btn-success btn-sm">♻️ Restore</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($schemes)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--muted);">No schemes found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
