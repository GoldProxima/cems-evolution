<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';
require_login();

// fetch categories
$cats = [];
$cr = $conn->query("SELECT category_id, categoryName FROM event_category ORDER BY categoryName ASC");
if ($cr) {
    while ($c = $cr->fetch_assoc()) $cats[] = $c;
}

// get user defaults
$user_id = intval($_SESSION['user_id']);
$user = null;
$u = $conn->prepare("SELECT name, email, category FROM users WHERE user_id = ? LIMIT 1");
if ($u !== false) {
    $u->bind_param('i', $user_id);
    $u->execute();
    $user = $u->get_result()->fetch_assoc();
    $u->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Event - CEMS</title>
  
  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>
      /* Page Specific Styles */
      body {
          background-color: #f8fafc;
      }
      
      .main-container {
          max-width: 800px;
          margin: 40px auto;
          padding: 0 20px;
      }

      .form-card {
          background: white;
          border-radius: 16px;
          box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
          overflow: hidden;
      }

      .form-header {
          background: #1A1C2C; /* Matches your dark theme */
          color: white;
          padding: 30px;
          text-align: center;
      }
      
      .form-header h2 { margin: 0; font-size: 1.8rem; font-weight: 700; }
      .form-header p { margin: 10px 0 0; opacity: 0.8; font-size: 0.95rem; }

      .form-body {
          padding: 40px;
      }

      /* Grid Layout for Form */
      .form-grid {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 25px;
      }
      
      .full-width { grid-column: 1 / -1; }

      /* Input Groups */
      .form-group {
          margin-bottom: 5px;
      }

      .form-group label {
          display: block;
          margin-bottom: 8px;
          font-weight: 600;
          color: #334155;
          font-size: 0.9rem;
      }

      .form-control {
          width: 100%;
          padding: 12px 16px;
          border: 1px solid #e2e8f0;
          border-radius: 8px;
          font-size: 1rem;
          transition: border-color 0.2s, box-shadow 0.2s;
          background-color: #f8fafc;
      }

      .form-control:focus {
          outline: none;
          border-color: #6366f1;
          box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
          background-color: white;
      }

      textarea.form-control {
          resize: vertical;
          min-height: 120px;
      }

      /* Custom File Upload */
      .file-upload-box {
          border: 2px dashed #cbd5e1;
          border-radius: 12px;
          padding: 30px;
          text-align: center;
          background: #f8fafc;
          cursor: pointer;
          transition: all 0.2s;
          position: relative;
      }

      .file-upload-box:hover {
          border-color: #6366f1;
          background: #eff6ff;
      }

      .file-upload-box input[type="file"] {
          position: absolute;
          width: 100%;
          height: 100%;
          top: 0; left: 0;
          opacity: 0;
          cursor: pointer;
      }

      .upload-icon {
          font-size: 2rem;
          color: #94a3b8;
          margin-bottom: 10px;
      }

      .upload-text {
          color: #64748b;
          font-size: 0.9rem;
      }

      /* Buttons */
      .form-actions {
          margin-top: 30px;
          display: flex;
          justify-content: flex-end;
          gap: 15px;
          padding-top: 20px;
          border-top: 1px solid #f1f5f9;
      }

      .btn {
          padding: 12px 24px;
          border-radius: 8px;
          font-weight: 600;
          cursor: pointer;
          border: none;
          transition: transform 0.1s;
      }

      .btn:active { transform: scale(0.98); }

      .btn-primary {
          background-color: #6366f1;
          color: white;
          box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.4);
      }
      
      .btn-secondary {
          background-color: white;
          color: #64748b;
          border: 1px solid #e2e8f0;
          text-decoration: none;
          display: inline-block;
      }

      @media (max-width: 768px) {
          .form-grid { grid-template-columns: 1fr; }
          .form-body { padding: 25px; }
      }
  </style>
</head>
<body>

<?php include_once __DIR__ . '/../include/topNav.php'; ?>

<main class="main-container">
  
  <div class="form-card">
    <div class="form-header">
        <h2><i class="fas fa-calendar-plus"></i> Create New Event</h2>
        <p>Fill in the details below to host a new event on campus.</p>
    </div>

    <div class="form-body">
      <form action="create_action.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="created_by" value="<?= $user_id ?>">
        
        <div class="form-grid">
            
            <div class="form-group full-width">
                <label for="event_name">Event Name</label>
                <input type="text" id="event_name" name="event_name" class="form-control" placeholder="e.g. Annual Tech Symposium 2025" required />
            </div>

            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" placeholder="Describe what the event is about..." required></textarea>
            </div>

            <div class="form-group">
                <label for="category_id"><i class="fas fa-tag"></i> Category</label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($cats as $c): ?>
                    <option value="<?= intval($c['category_id']) ?>"><?= htmlspecialchars($c['categoryName']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="venue"><i class="fas fa-map-marker-alt"></i> Venue</label>
                <input type="text" id="venue" name="venue" class="form-control" placeholder="e.g. Main Auditorium" required />
            </div>

            <div class="form-group">
                <label for="date"><i class="far fa-calendar-alt"></i> Date</label>
                <input type="date" id="date" name="date" class="form-control" required />
            </div>

            <div class="form-group">
                <label for="participant_limit"><i class="fas fa-users"></i> Participant Limit</label>
                <input type="number" id="participant_limit" name="participant_limit" class="form-control" min="1" placeholder="Leave empty for unlimited" />
            </div>

            <div class="form-group">
                <label for="visibility"><i class="fas fa-eye"></i> Visibility</label>
                <select id="visibility" name="visibility" class="form-control" required>
                    <option value="Public">Public (Everyone)</option>
                    <option value="Private">Private (University Only)</option>
                </select>
            </div>

            <div class="form-group full-width">
                <label for="poster">Event Poster</label>
                <div class="file-upload-box" id="drop-area">
                    <input type="file" id="poster" name="poster" accept="image/*" onchange="previewFile()">
                    <div class="upload-content">
                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                        <p class="upload-text" id="file-label">Click or Drag & Drop to upload image</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="form-actions">
            <a href="../dashboard.php" class="btn btn-secondary">Cancel</a>
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-check"></i> Publish Event
            </button>
        </div>

      </form>
    </div>
  </div>

</main>

<script>
    // Simple script to update the file label when user picks a file
    function previewFile() {
        const input = document.getElementById('poster');
        const label = document.getElementById('file-label');
        if (input.files && input.files[0]) {
            label.innerText = "Selected: " + input.files[0].name;
            label.style.color = "#6366f1";
            label.style.fontWeight = "bold";
        }
    }
</script>

</body>
</html>
