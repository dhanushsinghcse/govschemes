<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = 'All Schemes';

$q = sanitize($_GET['q'] ?? '');
$cat = sanitize($_GET['cat'] ?? '');
$ministry = sanitize($_GET['ministry'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 9;
$offset = ($page - 1) * $per_page;

$where = ["status='active'"];
$params = [];
if ($q) { $where[] = "(title LIKE ? OR description LIKE ? OR ministry LIKE ?)"; $params = array_merge($params, ["%$q%","%$q%","%$q%"]); }
if ($cat) { $where[] = "category=?"; $params[] = $cat; }
if ($ministry) { $where[] = "ministry LIKE ?"; $params[] = "%$ministry%"; }

$sql = "SELECT * FROM schemes WHERE " . implode(' AND ', $where);
$total = $pdo->prepare(str_replace('SELECT *', 'SELECT COUNT(*) as c', $sql));
$total->execute($params);
$total_count = $total->fetch()['c'];
$total_pages = ceil($total_count / $per_page);

$stmt = $pdo->prepare($sql . " ORDER BY created_at DESC LIMIT $per_page OFFSET $offset");
$stmt->execute($params);
$schemes = $stmt->fetchAll();

$categories = $pdo->query("SELECT DISTINCT category FROM schemes WHERE status='active'")->fetchAll(PDO::FETCH_COLUMN);
$ministries = $pdo->query("SELECT DISTINCT ministry FROM schemes WHERE status='active'")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<div style="background:linear-gradient(135deg,var(--navy),#1a3a6e);padding:40px 2rem;text-align:center;color:white;">
    <h2 style="font-family:'Noto Serif',serif;font-size:2.2rem;">Government Schemes</h2>
    <p style="color:rgba(255,255,255,0.75);margin-top:8px;">Browse all active welfare programs and apply online</p>
</div>
<div class="tricolor-bar"><span></span><span></span><span></span></div>

<div class="section">
    <!-- FILTERS -->
    <form method="GET" class="filter-bar">
        <input type="text" name="q" placeholder="🔍 Search schemes..." class="form-control" style="flex:1;min-width:200px;" value="<?= htmlspecialchars($q) ?>">
        <select name="cat" class="form-control" style="width:180px;">
            <option value="">All Categories</option>
            <?php foreach ($categories as $c): ?>
            <option value="<?= $c ?>" <?= $cat===$c?'selected':'' ?>><?= $c ?></option>
            <?php endforeach; ?>
        </select>
        <select name="ministry" class="form-control" style="width:220px;">
            <option value="">All Ministries</option>
            <?php foreach ($ministries as $m): ?>
            <option value="<?= $m ?>" <?= $ministry===$m?'selected':'' ?>><?= $m ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="<?= url('schemes.php') ?>" class="btn btn-outline">Reset</a>
    </form>

    <p style="color:var(--muted);font-size:0.875rem;margin-bottom:16px;">Showing <?= count($schemes) ?> of <?= $total_count ?> schemes<?= $q ? " for \"$q\"" : '' ?></p>

    <?php if (empty($schemes)): ?>
    <div style="text-align:center;padding:60px;color:var(--muted);">
        <div style="font-size:4rem;">🔍</div>
        <h3 style="margin:16px 0 8px;font-family:'Noto Serif',serif;color:var(--navy);">No Schemes Found</h3>
        <p>Try adjusting your search or filters</p>
        <a href="<?= url('schemes.php') ?>" class="btn btn-primary" style="margin-top:16px;">View All Schemes</a>
    </div>
    <?php else: ?>
    <div class="cards-grid">
        <?php foreach ($schemes as $scheme): ?>
        <div class="scheme-card">
            <div class="card-header">
                <div class="card-category"><?= sanitize($scheme['category']) ?></div>
                <h4><?= sanitize($scheme['title']) ?></h4>
            </div>
            <div class="card-body">
                <p><?= sanitize(substr($scheme['description'], 0, 110)) ?>...</p>
                <div class="card-meta">
                    <span>🏛️ <strong><?= sanitize($scheme['ministry']) ?></strong></span>
                    <span>📅 Deadline: <strong><?= formatDate($scheme['deadline']) ?></strong></span>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= url('scheme-detail.php?id=') . $scheme['id'] ?>" class="btn btn-outline btn-sm">View Details</a>
                <?php if (isLoggedIn() && !isAdmin()): ?>
                    <?php
                    $applied = $pdo->prepare("SELECT id FROM applications WHERE user_id=? AND scheme_id=?");
                    $applied->execute([$_SESSION['user_id'], $scheme['id']]);
                    if ($applied->fetch()):
                    ?>
                    <span class="btn btn-sm" style="background:#d1fae5;color:#065f46;cursor:default;">✓ Applied</span>
                    <?php else: ?>
                    <a href="<?= url('user/apply.php?id=') . $scheme['id'] ?>" class="btn btn-saffron btn-sm">Apply Now</a>
                    <?php endif; ?>
                <?php elseif (!isLoggedIn()): ?>
                <a href="<?= url('login.php') ?>" class="btn btn-primary btn-sm">Login to Apply</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- PAGINATION -->
    <?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
        <a href="?<?= http_build_query(array_merge($_GET,['page'=>$page-1])) ?>">← Prev</a>
        <?php endif; ?>
        <?php for ($i = max(1,$page-2); $i <= min($total_pages,$page+2); $i++): ?>
        <?php if ($i == $page): ?>
        <span class="active"><?= $i ?></span>
        <?php else: ?>
        <a href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>"><?= $i ?></a>
        <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $total_pages): ?>
        <a href="?<?= http_build_query(array_merge($_GET,['page'=>$page+1])) ?>">Next →</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
