<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';
require_login();

$message = "";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $event_id = intval($_GET['id']);

    // check ownership or admin
    $s = $conn->prepare("SELECT created_by, poster_path FROM events WHERE event_id = ? LIMIT 1");
    $s->bind_param('i', $event_id);
    $s->execute();
    $res = $s->get_result();
    if (!$res || $res->num_rows === 0) {
        $message = "⚠️ Event not found.";
    } else {
        $row = $res->fetch_assoc();
        $created_by = intval($row['created_by']);
        $poster_path = $row['poster_path'];

        if ($created_by !== intval($_SESSION['user_id']) && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
            $message = '⚠️ You do not have permission to delete this event.';
        } else {
            $stmt_delete = $conn->prepare("DELETE FROM events WHERE event_id = ?");
            $stmt_delete->bind_param('i', $event_id);
            if ($stmt_delete->execute()) {
                if (!empty($poster_path)) {
                    $fullPosterPath = ROOT_PATH . '/uploads/' . $poster_path;
                    if (file_exists($fullPosterPath)) unlink($fullPosterPath);
                }
                $message = "✅ Event (ID: {$event_id}) deleted successfully.";
            } else {
                $message = "❌ Error deleting event: " . $stmt_delete->error;
            }
            $stmt_delete->close();
        }
    }
    $s->close();
} else {
    $message = "⚠️ Invalid event ID.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Delete Event</title>
  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>style.css">
  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
</head>
<body>
<?php include __DIR__ . '/../include/topNav.php'; ?>
<main class="container">
  <h2>Delete Event</h2>
  <p style="padding: 1rem; background-color: #f2f2f2; border-radius: 6px;">
    <?php echo $message; ?>
  </p>
  <p><a class="btn" href="<?= BASE_URL ?>/dashboard.php">&larr; Back to Dashboard</a></p>
</main>
</body>
</html>
