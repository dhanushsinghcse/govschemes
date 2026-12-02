<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();
$page_title = 'Add Scheme';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $ministry    = sanitize($_POST['ministry'] ?? '');
    $category    = sanitize($_POST['category'] ?? '');
    $eligibility = sanitize($_POST['eligibility'] ?? '');
    $benefits    = sanitize($_POST['benefits'] ?? '');
    $documents   = sanitize($_POST['documents'] ?? '');
    $deadline    = sanitize($_POST['deadline'] ?? '');
    $status      = sanitize($_POST['status'] ?? 'active');

    if ($title && $description && $ministry && $category && $eligibility && $benefits && $deadline) {
        $stmt = $pdo->prepare("INSERT INTO schemes (title,description,ministry,category,eligibility,benefits,documents,deadline,status) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$title,$description,$ministry,$category,$eligibility,$benefits,$documents,$deadline,$status]);
        flash('Scheme added successfully!', 'success');
        header("Location: " . url('admin/schemes.php'));
        exit();
    } else {
        $error = 'Please fill all required fields.';
    }
}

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
            <a href="<?= url('admin/contacts.php') ?>"><span class="icon">📩</span> Messages</a>
            <a href="<?= url('admin/add-scheme.php') ?>" class="active"><span class="icon">➕</span> Add Scheme</a>
            <a href="<?= url('logout.php') ?>"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>➕ Add New Scheme</h2>
                <p>Create a new government welfare scheme</p>
            </div>
            <a href="<?= url('admin/schemes.php') ?>" class="btn btn-outline">← Back to Schemes</a>
        </div>

        <?php if (!empty($error)): ?>
        <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div style="background:white;border-radius:var(--radius);box-shadow:var(--shadow);padding:32px;border:1px solid var(--border);">
            <form id="schemeForm" method="POST" novalidate onsubmit="return validateScheme(this)">
                <div class="form-row">
                    <div class="form-group">
                        <label>Scheme Title <span class="req">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Full name of the scheme" value="<?= htmlspecialchars($_POST['title']??'') ?>">
                        <div class="error-msg"></div>
                    </div>
                    <div class="form-group">
                        <label>Ministry / Department <span class="req">*</span></label>
                        <input type="text" name="ministry" class="form-control" placeholder="e.g. Ministry of Agriculture" value="<?= htmlspecialchars($_POST['ministry']??'') ?>">
                        <div class="error-msg"></div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Category <span class="req">*</span></label>
                        <select name="category" class="form-control">
                            <option value="">Select Category</option>
                            <?php foreach (['Agriculture','Health','Housing','Education','Finance','Energy','Business','Women','Rural','Urban'] as $c): ?>
                            <option value="<?= $c ?>" <?= ($_POST['category']??'')===$c?'selected':'' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="error-msg"></div>
                    </div>
                    <div class="form-group">
                        <label>Application Deadline <span class="req">*</span></label>
                        <input type="date" name="deadline" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['deadline']??'') ?>">
                        <div class="error-msg"></div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description <span class="req">*</span></label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Detailed description of the scheme (min 30 characters)..."><?= htmlspecialchars($_POST['description']??'') ?></textarea>
                    <div class="error-msg"></div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Eligibility Criteria <span class="req">*</span></label>
                        <textarea name="eligibility" class="form-control" rows="4" placeholder="Who is eligible for this scheme..."><?= htmlspecialchars($_POST['eligibility']??'') ?></textarea>
                        <div class="error-msg"></div>
                    </div>
                    <div class="form-group">
                        <label>Benefits <span class="req">*</span></label>
                        <textarea name="benefits" class="form-control" rows="4" placeholder="What benefits does the scheme provide..."><?= htmlspecialchars($_POST['benefits']??'') ?></textarea>
                        <div class="error-msg"></div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Required Documents</label>
                    <textarea name="documents" class="form-control" rows="3" placeholder="Documents required to apply (comma separated)..."><?= htmlspecialchars($_POST['documents']??'') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive (Draft)</option>
                    </select>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary" style="padding:12px 28px;">➕ Add Scheme</button>
                    <a href="<?= url('admin/schemes.php') ?>" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
