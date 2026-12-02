<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();
$page_title = 'Messages';

// Mark as read
if (isset($_GET['read'])) {
    $pdo->prepare("UPDATE contacts SET status='read' WHERE id=?")->execute([(int)$_GET['read']]);
    header("Location: " . url('admin/contacts.php'));
    exit();
}
// Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([(int)$_GET['delete']]);
    flash('Message deleted.','success');
    header("Location: " . url('admin/contacts.php'));
    exit();
}
// Mark all read
if (isset($_GET['readall'])) {
    $pdo->exec("UPDATE contacts SET status='read'");
    flash('All messages marked as read.','success');
    header("Location: " . url('admin/contacts.php'));
    exit();
}

$contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
$unread = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status='unread'")->fetchColumn();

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
            <a href="<?= url('admin/users.php') ?>"><span class="icon">👥</span> Users</a>
            <a href="<?= url('admin/contacts.php') ?>" class="active"><span class="icon">📩</span> Messages <?= $unread > 0 ? "<span style='background:var(--danger);color:white;border-radius:10px;padding:1px 7px;font-size:10px;margin-left:4px;'>$unread</span>" : '' ?></a>
            <a href="<?= url('admin/add-scheme.php') ?>"><span class="icon">➕</span> Add Scheme</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>📩 Contact Messages</h2>
                <p><?= $unread ?> unread message<?= $unread != 1 ? 's' : '' ?></p>
            </div>
            <?php if ($unread > 0): ?>
            <a href="<?= url('admin/contacts.php?readall=1') ?>" class="btn btn-outline">✅ Mark All Read</a>
            <?php endif; ?>
        </div>

        <div class="table-wrap">
            <div class="table-header">
                <h3>All Messages (<?= count($contacts) ?>)</h3>
            </div>
            <?php if (empty($contacts)): ?>
            <div style="padding:60px;text-align:center;color:var(--muted);">
                <div style="font-size:3rem;">📭</div>
                <p style="margin-top:12px;">No messages yet</p>
            </div>
            <?php else: ?>
            <div style="padding:0;">
                <?php foreach ($contacts as $c): ?>
                <div style="padding:20px 24px;border-bottom:1px solid var(--border);display:flex;gap:16px;align-items:flex-start;background:<?= $c['status']==='unread' ? '#fafff7' : 'white' ?>;">
                    <div style="width:42px;height:42px;background:<?= $c['status']==='unread' ? 'var(--navy)' : '#e2e8f0' ?>;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;">
                        <?= $c['status']==='unread' ? '📬' : '📭' ?>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:8px;">
                            <div>
                                <strong style="color:var(--navy);"><?= sanitize($c['name']) ?></strong>
                                <span style="color:var(--muted);font-size:0.8rem;margin-left:8px;"><?= sanitize($c['email']) ?></span>
                                <?php if ($c['status']==='unread'): ?>
                                <span style="background:var(--danger);color:white;font-size:10px;padding:1px 8px;border-radius:20px;margin-left:8px;font-weight:700;">NEW</span>
                                <?php endif; ?>
                            </div>
                            <span style="font-size:0.78rem;color:var(--muted);white-space:nowrap;"><?= formatDate($c['created_at']) ?></span>
                        </div>
                        <p style="font-weight:700;color:var(--text);margin:6px 0 4px;font-size:0.9rem;"><?= sanitize($c['subject']) ?></p>
                        <p style="color:var(--muted);font-size:0.875rem;line-height:1.6;"><?= nl2br(sanitize($c['message'])) ?></p>
                        <div style="display:flex;gap:10px;margin-top:10px;">
                            <?php if ($c['status']==='unread'): ?>
                            <a href="<?= url('admin/contacts.php?read=') . $c['id'] ?>" class="btn btn-outline btn-sm">✅ Mark Read</a>
                            <?php endif; ?>
                            <a href="mailto:<?= sanitize($c['email']) ?>?subject=Re: <?= urlencode($c['subject']) ?>" class="btn btn-primary btn-sm">📧 Reply</a>
                            <a href="<?= url('admin/contacts.php?delete=') . $c['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Delete this message?">🗑️ Delete</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
