<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!function_exists('url')) require_once __DIR__ . '/config.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: " . url("login.php"));
        exit();
    }
}

function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        header("Location: " . url("login.php"));
        exit();
    }
}

function flash($msg, $type = 'success') {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function sanitize($val) {
    return htmlspecialchars(strip_tags(trim($val)));
}

function formatDate($d) {
    return $d ? date('d M Y', strtotime($d)) : 'N/A';
}

function statusBadge($status) {
    $colors = ['pending'=>'#f59e0b','approved'=>'#10b981','rejected'=>'#ef4444','active'=>'#10b981','inactive'=>'#6b7280'];
    $c = $colors[$status] ?? '#6b7280';
    return "<span style='background:$c;color:#fff;padding:2px 10px;border-radius:20px;font-size:12px;font-weight:600;'>".ucfirst($status)."</span>";
}
?>
