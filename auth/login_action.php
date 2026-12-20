<?php
require_once __DIR__ . '/../config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    die('Email and password required.');
}

$stmt = $conn->prepare("SELECT user_id, password, role, name FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows == 0) {
    $stmt->close();
    die('Invalid credentials.');
}
$u = $res->fetch_assoc();
$stmt->close();

if (!password_verify($password, $u['password'])) {
    die('Invalid credentials.');
}

if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION['user_id'] = intval($u['user_id']);
$_SESSION['role'] = $u['role'];
$_SESSION['name'] = $u['name'];

// redirect
if ($u['role'] === 'Admin') {
    header('Location: ' . BASE_URL . '/admin/events/manage.php');
} else {
    header('Location: ' . BASE_URL . '/index.php');
}
exit;
