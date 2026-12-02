<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();
$page_title = 'Admin Dashboard';

$stats = [
    'schemes' => $pdo->query("SELECT COUNT(*) as c FROM schemes")->fetch()['c'],
    'users' => $pdo->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch()['c'],
    'applications' => $pdo->query("SELECT COUNT(*) as c FROM applications")->fetch()['c'],
    'pending' => $pdo->query("SELECT COUNT(*) as c FROM applications WHERE status='pending'")->fetch()['c'],
    'approved' => $pdo->query("SELECT COUNT(*) as c FROM applications WHERE status='approved'")->fetch()['c'],
    'rejected' => $pdo->query("SELECT COUNT(*) as c FROM applications WHERE status='rejected'")->fetch()['c'],
    'contacts' => $pdo->query("SELECT COUNT(*) as c FROM contacts WHERE status='unread'")->fetch()['c'],
    'active_schemes' => $pdo->query("SELECT COUNT(*) as c FROM schemes WHERE status='active'")->fetch()['c'],
];

$recent_apps = $pdo->query("SELECT a.*, u.name as uname, u.email, s.title as stitle FROM applications a JOIN users u ON a.user_id=u.id JOIN schemes s ON a.scheme_id=s.id ORDER BY a.applied_at DESC LIMIT 8")->fetchAll();
$recent_users = $pdo->query("SELECT * FROM users WHERE role='user' ORDER BY created_at DESC LIMIT 5")->fetchAll();

include '../includes/header.php';
?>

<div class="dashboard">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="user-info">
            <div class="avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            <h4><?= htmlspecialchars($_SESSION['user_name']) ?></h4>
            <p>Administrator</p>
        </div>
        <nav>
            <a href="<?= url('admin/dashboard.php') ?>" class="active"><span class="icon">📊</span> Dashboard</a>
            <a href="<?= url('admin/schemes.php') ?>"><span class="icon">📋</span> Manage Schemes</a>
            <a href="<?= url('admin/applications.php') ?>"><span class="icon">📝</span> Applications</a>
            <a href="<?= url('admin/users.php') ?>"><span class="icon">👥</span> Users</a>
            <a href="<?= url('admin/contacts.php') ?>"><span class="icon">📩</span> Messages <?= $stats['contacts'] > 0 ? "<span style='background:var(--danger);color:white;border-radius:10px;padding:1px 7px;font-size:10px;margin-left:4px;'>{$stats['contacts']}</span>" : '' ?></a>
            <a href="<?= url('admin/add-scheme.php') ?>"><span class="icon">➕</span> Add Scheme</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>Admin Dashboard</h2>
                <p>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>! Here's your overview.</p>
            </div>
            <a href="<?= url('admin/add-scheme.php') ?>" class="btn btn-saffron">➕ Add New Scheme</a>
        </div>

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon">📋</div>
                <h3><?= $stats['schemes'] ?></h3>
                <p>Total Schemes</p>
                <small style="color:var(--success);font-weight:600;"><?= $stats['active_schemes'] ?> active</small>
            </div>
            <div class="stat-card saffron">
                <div class="stat-icon">👥</div>
                <h3><?= $stats['users'] ?></h3>
                <p>Registered Citizens</p>
            </div>
            <div class="stat-card green">
                <div class="stat-icon">📝</div>
                <h3><?= $stats['applications'] ?></h3>
                <p>Total Applications</p>
            </div>
            <div class="stat-card red">
                <div class="stat-icon">⏳</div>
                <h3><?= $stats['pending'] ?></h3>
                <p>Pending Review</p>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
            <div class="stat-card green">
                <div class="stat-icon">✅</div>
                <h3><?= $stats['approved'] ?></h3>
                <p>Approved Applications</p>
            </div>
            <div class="stat-card red">
                <div class="stat-icon">❌</div>
                <h3><?= $stats['rejected'] ?></h3>
                <p>Rejected Applications</p>
            </div>
        </div>

        <!-- RECENT APPLICATIONS -->
        <div class="table-wrap" style="margin-bottom:24px;">
            <div class="table-header">
                <h3>📋 Recent Applications</h3>
                <a href="<?= url('admin/applications.php') ?>" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr><th>Applicant</th><th>Scheme</th><th>Applied On</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_apps as $app): ?>
                    <tr>
                        <td>
                            <strong><?= sanitize($app['uname']) ?></strong>
                            <div style="font-size:0.78rem;color:var(--muted);"><?= sanitize($app['email']) ?></div>
                        </td>
                        <td><?= sanitize(substr($app['stitle'],0,35)) ?>...</td>
                        <td style="white-space:nowrap;"><?= formatDate($app['applied_at']) ?></td>
                        <td><?= statusBadge($app['status']) ?></td>
                        <td><a href="<?= url('admin/view-application.php?id=') . $app['id'] ?>" class="btn btn-primary btn-sm">Review</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>

        <!-- RECENT USERS -->
        <div class="table-wrap">
            <div class="table-header">
                <h3>👥 Recent Registrations</h3>
                <a href="<?= url('admin/users.php') ?>" class="btn btn-outline btn-sm">View All</a>
            </div>
            <table>
                <thead>
                    <tr><th>Name</th><th>Email</th><th>State</th><th>Registered</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_users as $u): ?>
                    <tr>
                        <td><strong><?= sanitize($u['name']) ?></strong></td>
                        <td><?= sanitize($u['email']) ?></td>
                        <td><?= sanitize($u['state'] ?: 'N/A') ?></td>
                        <td><?= formatDate($u['created_at']) ?></td>
                        <td><?= statusBadge($u['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
