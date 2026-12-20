<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../include/functions.php';

// Simple registration handler: insert user with hashed password
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/auth/register.php');
    exit;
}

$category = $_POST['category'] ?? 'Public';
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($name) || empty($email) || empty($password)) {
    die('Name, email and password are required.');
}

// check duplicate email
$stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->close();
    die('An account with that email already exists.');
}
$stmt->close();

$hash = password_hash($password, PASSWORD_DEFAULT);
$role = 'User';

$ins = $conn->prepare("INSERT INTO users (category, name, email, phone, password, role) VALUES (?, ?, ?, ?, ?, ?)");
$ins->bind_param('ssssss', $category, $name, $email, $phone, $hash, $role);
$ok = $ins->execute();
$user_id = $ins->insert_id;
$ins->close();

if (!$ok) {
    die('Registration failed: ' . $conn->error);
}

// --- [CORRECTED SECTION] ---
// 1. Prepare the HTML message
$welcome_msg = "Hi <strong>" . htmlspecialchars($name) . "</strong>,<br><br>" .
               "Thank you for joining the UMS Event Management System.<br>" .
               "Your account has been successfully created. You can now login and browse upcoming events.";

// 2. Call the function with arguments in this EXACT order to match functions.php:
// ($conn, $user_id, $message, $email, $name)
sendNotification($conn, $user_id, $welcome_msg, $email, $name);
// --- [END CORRECTION] ---

// auto-login
if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION['user_id'] = $user_id;
$_SESSION['name'] = $name;
$_SESSION['role'] = $role;

header('Location: ' . BASE_URL . '/index.php');
exit;
?>
