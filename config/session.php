<?php
// Aktifkan output buffering untuk mencegah "headers already sent"
if (!ob_get_level()) {
    ob_start();
}

// Start session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header("Location: /bioskop_kita/views/main/login.php");
        exit();
    }
}

function getUserName() {
    return isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
}

function getUserId() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

function login($user_id, $username) {
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_name'] = $username;
}

function logout() {
    session_unset();
    session_destroy();
    header("Location: /bioskop_kita/views/main/index.php");
    exit();
}
?>
