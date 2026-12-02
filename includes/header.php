<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$flash = getFlash();
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? htmlspecialchars($page_title) . ' | ' : '' ?>Gov Schemes Portal - India</title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🇮🇳</text></svg>">
</head>
<body>
<nav class="navbar">
    <div class="brand">
        <div class="logo-circle">ভা</div>
        <div>
            <h1>Government Schemes Portal</h1>
            <p>Ministry of Electronics &amp; IT, Government of India</p>
        </div>
    </div>
    <div class="nav-links">
        <a href="<?= url('') ?>" class="<?= $current_page === 'index' ? 'active' : '' ?>">🏠 Home</a>
        <a href="<?= url('schemes.php') ?>" class="<?= $current_page === 'schemes' ? 'active' : '' ?>">📋 Schemes</a>
        <a href="<?= url('contact.php') ?>" class="<?= $current_page === 'contact' ? 'active' : '' ?>">📞 Contact</a>
         
        <?php if (isLoggedIn()): ?>
            <?php if (isAdmin()): ?>
                <a href="<?= url('admin/dashboard.php') ?>" class="btn-nav btn">⚙️ Admin</a>
            <?php else: ?>
                <a href="<?= url('user/dashboard.php') ?>" class="btn-nav btn">👤 My Dashboard</a>
            <?php endif; ?>
            <a href="<?= url('logout.php') ?>">🚪 Logout</a>
        <?php else: ?>
            <a href="<?= url('login.php') ?>" class="<?= $current_page === 'login' ? 'active' : '' ?>">🔑 Login</a>
            <a href="<?= url('register.php') ?>" class="btn-nav btn">📝 Register</a>
           
        <?php endif; ?>
    </div>
</nav>
<div class="tricolor-bar"><span></span><span></span><span></span></div>

<?php if ($flash): ?>
<div style="max-width:1280px;margin:12px auto;padding:0 2rem;">
    <div class="alert alert-<?= $flash['type'] ?>">
        <?= htmlspecialchars($flash['msg']) ?>
    </div>
</div>
<?php endif; ?>
