<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = 'Home';

$schemes = $pdo->query("SELECT * FROM schemes WHERE status='active' ORDER BY created_at DESC LIMIT 6")->fetchAll();
$total_schemes = $pdo->query("SELECT COUNT(*) as c FROM schemes WHERE status='active'")->fetch()['c'];
$total_users = $pdo->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch()['c'];
$total_apps = $pdo->query("SELECT COUNT(*) as c FROM applications")->fetch()['c'];

$categories = ['Agriculture'=>'🌾','Health'=>'🏥','Housing'=>'🏠','Education'=>'📚','Finance'=>'💰','Energy'=>'⚡','Business'=>'💼','Women'=>'👩'];
include 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div style="position:relative;z-index:1;">
        <div class="page-badge">🇮🇳 Digital India Initiative</div>
        <h2>Discover <span>Government Schemes</span><br>Made for Every Citizen</h2>
        <p>Your gateway to welfare programs, subsidies, and social security schemes from the Government of India</p>
        <div class="search-bar" style="position:relative;">
            <input type="text" id="heroSearch" placeholder="Search schemes by name or category..." autocomplete="off">
            <button onclick="window.location = '<?= url("schemes.php?q=") ?>'+document.getElementById('heroSearch').value">🔍 Search</button>
        </div>
        <div style="margin-top:12px;">
            <input type="text" id="heroSearch" style="display:none">
        </div>
        <script>
        document.querySelector('.search-bar input').addEventListener('keydown', e => {
            if(e.key === 'Enter') window.location = '<?= url("schemes.php?q=") ?>' + e.target.value;
        });
        </script>
    </div>
    <div class="hero-stats">
        <div class="stat"><strong><?= $total_schemes ?>+</strong><span>Active Schemes</span></div>
        <div class="stat"><strong><?= $total_users ?>+</strong><span>Registered Citizens</span></div>
        <div class="stat"><strong><?= $total_apps ?>+</strong><span>Applications</span></div>
        <div class="stat"><strong>28</strong><span>States Covered</span></div>
    </div>
</section>

<!-- CATEGORIES -->
<div class="section">
    <div class="section-title">
        <h3>Browse by Category</h3>
        <p>Find schemes relevant to your needs</p>
        <div class="line"></div>
    </div>
    <div class="categories">
        <?php foreach ($categories as $cat => $icon): ?>
        <a href="<?= url('schemes.php?cat=') . urlencode($cat) ?>" class="cat-card">
            <div class="icon"><?= $icon ?></div>
            <span><?= $cat ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- FEATURED SCHEMES -->
<div class="section" style="padding-top:0;">
    <div class="section-title">
        <h3>Featured Schemes</h3>
        <p>Most popular government welfare programs</p>
        <div class="line"></div>
    </div>
    <div class="cards-grid">
        <?php foreach ($schemes as $scheme): ?>
        <div class="scheme-card">
            <div class="card-header">
                <div class="card-category"><?= sanitize($scheme['category']) ?></div>
                <h4><?= sanitize($scheme['title']) ?></h4>
            </div>
            <div class="card-body">
                <p><?= sanitize(substr($scheme['description'], 0, 120)) ?>...</p>
                <div class="card-meta">
                    <span>🏛️ <strong><?= sanitize($scheme['ministry']) ?></strong></span>
                    <span>📅 <strong><?= formatDate($scheme['deadline']) ?></strong></span>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= url('scheme-detail.php?id=') . $scheme['id'] ?>" class="btn btn-outline btn-sm">View Details</a>
                <?php if (isLoggedIn() && !isAdmin()): ?>
                <a href="<?= url('user/apply.php?id=') . $scheme['id'] ?>" class="btn btn-saffron btn-sm">Apply Now</a>
                <?php elseif (!isLoggedIn()): ?>
                <a href="<?= url('login.php') ?>" class="btn btn-primary btn-sm">Login to Apply</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:32px;">
        <a href="<?= url('schemes.php') ?>" class="btn btn-primary">View All Schemes →</a>
    </div>
</div>

<!-- HOW IT WORKS -->
<div style="background:white;padding:60px 2rem;">
<div class="section" style="padding:0;">
    <div class="section-title">
        <h3>How It Works</h3>
        <p>3 simple steps to apply for government schemes</p>
        <div class="line"></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:32px;margin-top:40px;">
        <?php $steps = [
            ['01','Register & Verify','Create your account with Aadhaar and basic details to get started.','📝'],
            ['02','Browse Schemes','Explore hundreds of government schemes filtered by your eligibility.','🔍'],
            ['03','Apply Online','Submit your application digitally and track status in real-time.','✅'],
        ]; foreach ($steps as $step): ?>
        <div style="text-align:center;padding:32px 20px;">
            <div style="font-size:3rem;margin-bottom:12px;"><?= $step[3] ?></div>
            <div style="display:inline-block;background:var(--navy);color:var(--saffron);font-weight:800;font-size:0.75rem;padding:4px 12px;border-radius:20px;margin-bottom:12px;letter-spacing:2px;">STEP <?= $step[0] ?></div>
            <h4 style="font-family:'Noto Serif',serif;color:var(--navy);font-size:1.1rem;margin-bottom:8px;"><?= $step[1] ?></h4>
            <p style="color:var(--muted);font-size:0.875rem;line-height:1.6;"><?= $step[2] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <?php if (!isLoggedIn()): ?>
    <div style="text-align:center;margin-top:32px;">
        <a href="<?= url('register.php') ?>" class="btn btn-saffron" style="font-size:1rem;padding:14px 32px;">Register for Free →</a>
    </div>
    <?php endif; ?>
</div>
</div>

<?php include 'includes/footer.php'; ?>
