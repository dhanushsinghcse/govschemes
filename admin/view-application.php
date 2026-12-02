<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT a.*, u.name as uname, u.email, u.phone, u.aadhaar, u.dob, u.gender, u.state, u.income, u.category as ucat, s.title as stitle, s.ministry, s.category, s.eligibility, s.benefits, s.documents FROM applications a JOIN users u ON a.user_id=u.id JOIN schemes s ON a.scheme_id=s.id WHERE a.id=?");
$stmt->execute([$id]);
$app = $stmt->fetch();
if (!$app) { flash('Application not found','danger'); header("Location: " . url('admin/applications.php')); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_status = sanitize($_POST['status'] ?? '');
    $remarks    = sanitize($_POST['remarks'] ?? '');
    if (in_array($new_status, ['pending','approved','rejected'])) {
        $pdo->prepare("UPDATE applications SET status=?, remarks=?, updated_at=datetime('now') WHERE id=?")->execute([$new_status,$remarks,$id]);
        flash('Application status updated!', 'success');
        header("Location: " . url("admin/view-application.php?id=$id"));
        exit();
    }
}

$page_title = 'Review Application';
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
                <h2>📋 Review Application #<?= $id ?></h2>
                <p>Application details and status update</p>
            </div>
            <a href="<?= url('admin/applications.php') ?>" class="btn btn-outline">← Back to Applications</a>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;">
            <!-- APPLICANT INFO -->
            <div>
                <div class="table-wrap" style="margin-bottom:20px;">
                    <div class="table-header"><h3>👤 Applicant Details</h3></div>
                    <div style="padding:20px;">
                        <div class="info-grid">
                            <div class="info-item"><label>Full Name</label><p><?= sanitize($app['uname']) ?></p></div>
                            <div class="info-item"><label>Email</label><p><?= sanitize($app['email']) ?></p></div>
                            <div class="info-item"><label>Phone</label><p><?= sanitize($app['phone'] ?: 'N/A') ?></p></div>
                            <div class="info-item"><label>Aadhaar</label><p><?= $app['aadhaar'] ? '****-****-' . substr($app['aadhaar'],-4) : 'N/A' ?></p></div>
                            <div class="info-item"><label>Date of Birth</label><p><?= formatDate($app['dob']) ?></p></div>
                            <div class="info-item"><label>Gender</label><p><?= sanitize($app['gender'] ? ucfirst($app['gender']) : 'N/A') ?></p></div>
                            <div class="info-item"><label>State</label><p><?= sanitize($app['state'] ?: 'N/A') ?></p></div>
                            <div class="info-item"><label>Category</label><p><?= sanitize($app['ucat'] ?: 'N/A') ?></p></div>
                            <div class="info-item"><label>Income</label><p><?= sanitize(str_replace(['_','L'],['  ','L '],$app['income'] ?: 'N/A')) ?></p></div>
                            <div class="info-item"><label>Applied On</label><p><?= formatDate($app['applied_at']) ?></p></div>
                        </div>
                    </div>
                </div>

                <!-- SCHEME INFO -->
                <div class="table-wrap">
                    <div class="table-header"><h3>📋 Scheme Details</h3></div>
                    <div style="padding:20px;">
                        <h4 style="color:var(--navy);font-family:'Noto Serif',serif;"><?= sanitize($app['stitle']) ?></h4>
                        <p style="color:var(--muted);font-size:0.8rem;margin:4px 0 12px;">🏛️ <?= sanitize($app['ministry']) ?> | <?= sanitize($app['category']) ?></p>
                        <div class="detail-section"><h4>Eligibility</h4><p style="font-size:0.85rem;"><?= sanitize($app['eligibility']) ?></p></div>
                        <div class="detail-section" style="margin-top:12px;"><h4>Benefits</h4><p style="font-size:0.85rem;"><?= sanitize($app['benefits']) ?></p></div>
                        <div class="detail-section" style="margin-top:12px;"><h4>Required Documents</h4><p style="font-size:0.85rem;"><?= sanitize($app['documents']) ?></p></div>
                    </div>
                </div>
            </div>

            <!-- STATUS UPDATE -->
            <div>
                <div class="table-wrap" style="margin-bottom:20px;">
                    <div class="table-header"><h3>📊 Current Status</h3></div>
                    <div style="padding:24px;text-align:center;">
                        <div style="font-size:3rem;margin-bottom:12px;">
                            <?= $app['status']==='approved' ? '✅' : ($app['status']==='rejected' ? '❌' : '⏳') ?>
                        </div>
                        <div><?= statusBadge($app['status']) ?></div>
                        <p style="color:var(--muted);font-size:0.8rem;margin-top:8px;">Last updated: <?= formatDate($app['updated_at']) ?></p>
                        <?php if ($app['remarks']): ?>
                        <div class="alert alert-info" style="text-align:left;margin-top:16px;">
                            <strong>Remarks:</strong> <?= sanitize($app['remarks']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="table-wrap">
                    <div class="table-header"><h3>🔄 Update Application Status</h3></div>
                    <div style="padding:24px;">
                        <form method="POST" onsubmit="return confirm('Update this application status?')">
                            <div class="form-group">
                                <label>New Status <span class="req">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="pending" <?= $app['status']==='pending'?'selected':'' ?>>⏳ Pending</option>
                                    <option value="approved" <?= $app['status']==='approved'?'selected':'' ?>>✅ Approved</option>
                                    <option value="rejected" <?= $app['status']==='rejected'?'selected':'' ?>>❌ Rejected</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Remarks / Reason</label>
                                <textarea name="remarks" class="form-control" rows="4" placeholder="Add remarks or reason for this decision..."><?= htmlspecialchars($app['remarks'] ?? '') ?></textarea>
                            </div>
                            <button type="submit" name="action" class="btn btn-primary btn-block" style="padding:12px;">💾 Update Status</button>
                        </form>
                        <div style="margin-top:16px;display:flex;gap:10px;">
                            <form method="POST" style="flex:1;">
                                <input type="hidden" name="status" value="approved">
                                <input type="hidden" name="remarks" value="Application meets all eligibility criteria.">
                                <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Approve this application?')">✅ Quick Approve</button>
                            </form>
                            <form method="POST" style="flex:1;">
                                <input type="hidden" name="status" value="rejected">
                                <input type="hidden" name="remarks" value="Application does not meet eligibility criteria.">
                                <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Reject this application?')">❌ Quick Reject</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
