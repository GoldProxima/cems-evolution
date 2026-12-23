<?php
require_once __DIR__ . '/../../config.php'; //global config
require_once __DIR__ . '/../../auth/session.php';
require_admin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {    
    // Collect form data
    $event_name = $_POST['event_name'];
    $description = $_POST['description'];
    $category = intval($_POST['category']);
    $venue = $_POST['venue'];
    $date = $_POST['date'];
    $mode = $_POST['mode'];
    $remarks = $_POST['remarks'];
    $participant_limit = (!empty($_POST['participant_limit'])) ? intval($_POST['participant_limit']) : null;
    $organizer = trim($_POST['organizer'] ?? '');
    $visibility = in_array($_POST['visibility'] ?? 'Public', ['Public','Private']) ? $_POST['visibility'] : 'Public';
    $created_by = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

    // Handle file upload
    $poster_filename = "";
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
      $upload_dir = ROOT_PATH . '/uploads/';
      if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
      $filename = time() . '_' . basename($_FILES["poster"]["name"]); //basic rename file to avoid duplicate
      $poster_path = $upload_dir . $filename;
      // Only accept real images (extension allow-list + content check) so scripts can't be uploaded
      $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
      $is_image = @getimagesize($_FILES["poster"]["tmp_name"]) !== false;
      if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'], true) && $is_image) {
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $poster_path)) {
          $poster_filename = $filename; // store filename in DB
        }
      }
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO events (
      event_name, description, category_id, venue, event_date, participant_limit, visibility, organizer, mode, remarks, poster_path, created_by
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssississsssi",
      $event_name, $description, $category, $venue, $date, $participant_limit, $visibility, $organizer, $mode, $remarks, $poster_filename, $created_by
    );

    $message = "";
    if ($stmt->execute()) {
      $message = "✅ Event created successfully.";
    } else {
      $message = "❌ Error creating event: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CEMS - Admin Dashboard</title>

  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">      
      <h1>CEMS - Admin Dashboard</h1>
    </div>
  </header>

  <div class="admin-container">
    <!-- Include Sidebar -->
    <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>

    <!-- Main Content -->
    <main class="main-content" id="main-content">
      <h2>Create Event</h2>

      <p style="padding: 1rem; background-color: #eef; border-radius: 6px;">
        <?php echo $message; ?>
      </p>

      <a href="manage.php" style="display:inline-block; margin-top:10px;">&larr; Back to Manage Events</a>
    </main>
  </div>

  <?php include ROOT_PATH_ADMIN . 'include/footer.php'; ?>

  <script>
    // Toggle submenu
    document.querySelectorAll('.submenu-toggle').forEach(btn => {
      btn.addEventListener('click', () => {
        btn.nextElementSibling.classList.toggle('show');
      });
    });
  </script>
</body>
</html>