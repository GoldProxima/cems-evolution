<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../include/functions.php'; // Ensure this path is correct for notifications
require_once __DIR__ . '/../../auth/session.php';

require_login();

$message = "";
$status_icon = "";
$status_color = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $event_id    = intval($_POST['event_id']);
    $event_name  = trim($_POST['event_name']);
    $description = trim($_POST['description']);
    $category_id = intval($_POST['category_id']);
    $venue       = trim($_POST['venue']);
    $event_date  = $_POST['date'];
    $mode        = trim($_POST['mode']);
    $remarks     = trim($_POST['remarks']);
    $participant_limit = (!empty($_POST['participant_limit'])) ? intval($_POST['participant_limit']) : null;
    $organizer   = trim($_POST['organizer'] ?? '');
    $visibility  = in_array($_POST['visibility'] ?? 'Public', ['Public','Private']) ? $_POST['visibility'] : 'Public';

    // 1. Fetch Existing Data (For Poster logic & Notification)
    $sql_old = "SELECT poster_path, created_by FROM events WHERE event_id = ?";
    $stmt_old = $conn->prepare($sql_old);
    $stmt_old->bind_param("i", $event_id);
    $stmt_old->execute();
    $result_old = $stmt_old->get_result();
    $old_data = $result_old->fetch_assoc();
    $stmt_old->close();

    $poster_path = $old_data['poster_path'];
    $creator_id  = $old_data['created_by'];

    // 2. Handle File Upload
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = ROOT_PATH . '/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES["poster"]["name"]);
        $target_file = $upload_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "gif"];

        if (in_array($file_type, $allowed)) {
            if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
                $poster_path = $file_name; // Update DB path
            }
        }
    }

    // 3. Update Database
    $sql = "UPDATE events 
            SET event_name = ?, description = ?, category_id = ?, venue = ?, event_date = ?, 
                participant_limit = ?, visibility = ?, organizer = ?, mode = ?, remarks = ?, poster_path = ?
            WHERE event_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssississsssi", $event_name, $description, $category_id, $venue, $event_date, 
                      $participant_limit, $visibility, $organizer, $mode, $remarks, $poster_path, $event_id);

    if ($stmt->execute()) {
        $message = "Event updated successfully!";
        $status_icon = "fa-check-circle";
        $status_color = "#10b981"; // Green

        // 4. Send Notification (If function exists)
        if (function_exists('sendNotification') && $creator_id) {
            $u_sql = "SELECT email FROM users WHERE user_id = ?";
            $u_stmt = $conn->prepare($u_sql);
            $u_stmt->bind_param("i", $creator_id);
            $u_stmt->execute();
            $u_res = $u_stmt->get_result();
            if ($u_row = $u_res->fetch_assoc()) {
                $creator_email = $u_row['email'];
                $subject = "Event Updated: $event_name";
                $notif_msg = "Your event <strong>$event_name</strong> details have been updated by the Admin.<br>Please review the changes.";
                sendNotification($conn, $creator_id, $creator_email, $subject, $notif_msg);
            }
            $u_stmt->close();
        }

    } else {
        $message = "Error updating event: " . $stmt->error;
        $status_icon = "fa-times-circle";
        $status_color = "#ef4444"; // Red
    }
    $stmt->close();

} else {
    // If accessed directly without POST
    header("Location: manage.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Action Status | UMS Admin</title>
  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
      /* --- LAYOUT OVERRIDES --- */
      body { background-color: #f1f5f9; margin: 0; }
      .main-wrapper { margin-left: 260px; padding: 50px; transition: margin-left 0.3s ease; display:flex; justify-content:center; align-items:center; height:90vh;}
      @media (max-width: 768px) { .main-wrapper { margin-left: 0; padding: 20px; } }

      .status-card {
          background: white; padding: 40px; border-radius: 20px;
          box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
          text-align: center; max-width: 500px; width: 100%;
      }
      .icon-box { font-size: 4rem; margin-bottom: 20px; color: <?= $status_color ?>; }
      .status-title { font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 10px; }
      .status-msg { color: #64748b; margin-bottom: 30px; }
      .btn-home {
          background: #6366f1; color: white; padding: 12px 25px; border-radius: 8px;
          text-decoration: none; font-weight: 600; display: inline-block;
          transition: 0.2s;
      }
      .btn-home:hover { background: #4f46e5; }
  </style>
</head>
<body>
  <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>

  <div class="main-wrapper">
    <div class="status-card">
        <div class="icon-box">
            <i class="fas <?= $status_icon ?>"></i>
        </div>
        <h2 class="status-title"><?= ($status_color === '#10b981') ? 'Success!' : 'Oops!' ?></h2>
        <p class="status-msg"><?= $message ?></p>
        <a href="manage.php" class="btn-home">Back to Events</a>
    </div>
  </div>
</body>
</html>