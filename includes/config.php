<?php
define('BASE_URL', '/govschemes');  // ← this is the fix

function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}
?>