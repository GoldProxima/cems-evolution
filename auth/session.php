<?php
// Session helpers
require_once __DIR__ . '/../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}

function require_admin() {
    // Visitors who aren't logged in go to the login page; logged-in non-admins get 403.
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        echo "Access denied. Administrator role required.";
        exit;
    }
}
