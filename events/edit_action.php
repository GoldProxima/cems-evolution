<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL);
    exit;
}

$event_id = intval($_POST['event_id'] ?? 0);
if ($event_id <= 0) die('Invalid event id');

// verify ownership or admin
$s = $conn->prepare("SELECT created_by, poster_path FROM events WHERE event_id = ? LIMIT 1");
if ($s === false) die('DB error');
$s->bind_param('i', $event_id);
$s->execute();
$res = $s->get_result();
if (!$res || $res->num_rows === 0) die('Event not found');
$row = $res->fetch_assoc();
$s->close();

$created_by = intval($row['created_by']);
$old_poster = $row['poster_path'];

if ($created_by !== intval($_SESSION['user_id']) && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    die('Access denied');
}

$event_name  = trim($_POST['event_name'] ?? '');
$description = trim($_POST['description'] ?? '');
$category_id = intval($_POST['category_id'] ?? 0);
$venue = trim($_POST['venue'] ?? '');
$event_date = $_POST['date'] ?? null;
$mode = trim($_POST['mode'] ?? 'Physical');
$remarks = trim($_POST['remarks'] ?? '');
$participant_limit = (!empty($_POST['participant_limit'])) ? intval($_POST['participant_limit']) : null;
$organizer = trim($_POST['organizer'] ?? '');
$visibility = in_array($_POST['visibility'] ?? 'Public', ['Public','Private']) ? $_POST['visibility'] : 'Public';

// handle poster upload
$poster_path = $old_poster;
if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = ROOT_PATH . '/uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    $filename = time() . '_' . basename($_FILES['poster']['name']);
    $target = $upload_dir . $filename;
    $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg','jpeg','png','gif'])) {
        if (move_uploaded_file($_FILES['poster']['tmp_name'], $target)) {
            // remove old file
            if (!empty($old_poster)) {
                $oldFull = ROOT_PATH . '/uploads/' . $old_poster;
                if (file_exists($oldFull)) unlink($oldFull);
            }
            $poster_path = $filename;
        }
    }
}

$sql = "UPDATE events SET event_name = ?, description = ?, category_id = ?, venue = ?, event_date = ?, participant_limit = ?, visibility = ?, organizer = ?, mode = ?, remarks = ?, poster_path = ? WHERE event_id = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) die('DB prepare error: ' . $conn->error);
$stmt->bind_param('ssississsssi', $event_name, $description, $category_id, $venue, $event_date, $participant_limit, $visibility, $organizer, $mode, $remarks, $poster_path, $event_id);
$ok = $stmt->execute();
$stmt->close();

// --- UI Logic ---
$status = $ok ? 'success' : 'error';
$title = $ok ? 'Update Successful!' : 'Update Failed';
$message = $ok ? 'The event details have been successfully updated.' : 'An error occurred: ' . $conn->error;
$icon = $ok ? 'fa-check-circle' : 'fa-times-circle';
$color = $ok ? '#2ecc71' : '#e74c3c';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Update Event Result</title>

  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
      body {
          background-color: #f8fafc;
          display: flex;
          align-items: center;
          justify-content: center;
          min-height: 80vh;
      }
      .result-card {
          background: white;
          padding: 40px;
          border-radius: 20px;
          box-shadow: 0 10px 25px rgba(0,0,0,0.05);
          text-align: center;
          max-width: 500px;
          width: 90%;
          animation: slideUp 0.5s ease-out;
      }
      @keyframes slideUp {
          from { opacity: 0; transform: translateY(20px); }
          to { opacity: 1; transform: translateY(0); }
      }
      .icon-box {
          font-size: 4rem;
          color: <?= $color ?>;
          margin-bottom: 20px;
      }
      h2 {
          color: #1A1C2C;
          margin-bottom: 10px;
          font-size: 1.8rem;
      }
      p {
          color: #64748b;
          margin-bottom: 30px;
          font-size: 1rem;
          line-height: 1.5;
      }
      .btn-back {
          background-color: #1A1C2C;
          color: white;
          padding: 12px 25px;
          border-radius: 50px;
          text-decoration: none;
          font-weight: 600;
          transition: background 0.2s;
          display: inline-block;
      }
      .btn-back:hover {
          background-color: #3498db;
      }
      .countdown {
          margin-top: 15px;
          font-size: 0.85rem;
          color: #94a3b8;
      }
  </style>
</head>
<body>

<div class="result-card">
    <div class="icon-box">
        <i class="fas <?= $icon ?>"></i>
    </div>
    <h2><?= $title ?></h2>
    <p><?= $message ?></p>
    
    <a href="<?= BASE_URL ?>/dashboard.php" class="btn-back">
        Return to Dashboard
    </a>
    
    <?php if ($ok): ?>
    <div class="countdown">
        Redirecting in <span id="timer">3</span>s...
    </div>
    <script>
        let time = 3;
        const timer = document.getElementById('timer');
        setInterval(() => {
            time--;
            timer.innerText = time;
            if(time <= 0) window.location.href = "<?= BASE_URL ?>/dashboard.php";
        }, 1000);
    </script>
    <?php endif; ?>
</div>

</body>
</html>
<?php exit; ?>
