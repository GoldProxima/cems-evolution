<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL);
    exit;
}

// Always take the creator from the logged-in session; never trust a client-supplied value
$created_by = intval($_SESSION['user_id']);
$event_name = trim($_POST['event_name'] ?? '');
$description = trim($_POST['description'] ?? '');
$category_id = intval($_POST['category_id'] ?? 0);
$venue = trim($_POST['venue'] ?? '');
$date = $_POST['date'] ?? null;
$participant_limit = !empty($_POST['participant_limit']) ? intval($_POST['participant_limit']) : null;
$visibility = in_array($_POST['visibility'] ?? 'Public', ['Public','Private']) ? $_POST['visibility'] : 'Public';

// If user sets Private but is Public category, force Public
$user_cat = null;
$u = $conn->prepare("SELECT category FROM users WHERE user_id = ? LIMIT 1");
if ($u !== false) {
    $u->bind_param('i', $created_by);
    $u->execute();
    $ur = $u->get_result()->fetch_assoc();
    $u->close();
    $user_cat = $ur['category'] ?? null;
}
if ($visibility === 'Private' && !in_array($user_cat, ['Staff','Student'])) {
    $visibility = 'Public';
}

// handle poster upload
$poster_filename = null;
if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = ROOT_PATH . '/uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    $filename = time() . '_' . basename($_FILES['poster']['name']);
    $target = $upload_dir . $filename;
    $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg','jpeg','png','gif'])) {
        if (move_uploaded_file($_FILES['poster']['tmp_name'], $target)) {
            $poster_filename = $filename;
        }
    }
}

$stmt = $conn->prepare("INSERT INTO events (event_name, description, category_id, venue, event_date, participant_limit, visibility, poster_path, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
if ($stmt === false) die('DB error: ' . $conn->error);
$stmt->bind_param('ssississi', $event_name, $description, $category_id, $venue, $date, $participant_limit, $visibility, $poster_filename, $created_by);
$ok = $stmt->execute();
$stmt->close();

if (!$ok) die('Could not create event: ' . $conn->error);

header('Location: ' . BASE_URL . '/dashboard.php');
exit;

?>
