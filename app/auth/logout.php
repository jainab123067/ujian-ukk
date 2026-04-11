<?php
/**
 * Logout
 * Destroy session dan redirect ke login
 */

session_start();

// Hapus semua data session
$_SESSION = [];

// Hapus session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect ke login
$base_url = (strpos($_SERVER['REQUEST_URI'], '/gudang') === 0) ? '/gudang' : '';
header('Location: ' . $base_url . '/app/auth/login.php');
exit;
