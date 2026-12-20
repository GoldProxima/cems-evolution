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
    if (!is_logged_in() || !is_admin()) {
        header('HTTP/1.1 403 Forbidden');
        echo "Access denied.";
        exit;
    }
}
