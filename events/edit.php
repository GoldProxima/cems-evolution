<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';
require_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid event id.');
}
$event_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ? LIMIT 1");
if ($stmt === false) die('DB error');
$stmt->bind_param('i', $event_id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    die('Event not found');
}
$event = $res->fetch_assoc();
$stmt->close();

// permission: owner or admin
$is_owner = intval($event['created_by']) === intval($_SESSION['user_id']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
if (! $is_owner && ! $is_admin) {
    http_response_code(403);
    echo 'Access denied.'; exit;
}

// fetch categories
$categories = [];
$cat_q = $conn->query("SELECT category_id, categoryName FROM event_category ORDER BY categoryName ASC");
if ($cat_q && $cat_q->num_rows) {
    while ($r = $cat_q->fetch_assoc()) $categories[] = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Event - CEMS</title>
  
  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>
      /* Page Specific Styles (Matching create.php) */
      body { background-color: #f8fafc; }
      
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
          background: #1A1C2C;
          color: white;
          padding: 30px;
          text-align: center;
      }
      
      .form-header h2 { margin: 0; font-size: 1.8rem; font-weight: 700; }
      .form-header p { margin: 10px 0 0; opacity: 0.8; font-size: 0.95rem; }

      .form-body { padding: 40px; }

      .form-grid {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 25px;
      }
      
      .full-width { grid-column: 1 / -1; }

      .form-group { margin-bottom: 5px; }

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

      textarea.form-control { resize: vertical; min-height: 100px; }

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

      .upload-icon { font-size: 2rem; color: #94a3b8; margin-bottom: 10px; }
      .upload-text { color: #64748b; font-size: 0.9rem; }

      /* Existing Image Preview */
      .current-poster {
          margin-bottom: 15px;
          border-radius: 8px;
          border: 1px solid #e2e8f0;
          padding: 5px;
          background: white;
      }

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
          text-decoration: none;
          display: inline-block;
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
      }

      @media (max-width: 768px) {
          .form-grid { grid-template-columns: 1fr; }
          .form-body { padding: 25px; }
      }
  </style>
</head>
<body>

<?php include __DIR__ . '/../include/topNav.php'; ?>

<main class="main-container">
  
  <div class="form-card">
    <div class="form-header">
        <h2><i class="fas fa-edit"></i> Edit Event</h2>
        <p>Update the details for <strong><?= htmlspecialchars($event['event_name']) ?></strong></p>
    </div>

    <div class="form-body">
      <form action="<?= BASE_URL ?>/events/edit_action.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="event_id" value="<?php echo intval($event['event_id']); ?>">

        <div class="form-grid">
            
            <div class="form-group full-width">
                <label for="event_name">Event Name</label>
                <input type="text" id="event_name" name="event_name" class="form-control" value="<?php echo htmlspecialchars($event['event_name']); ?>" required />
            </div>

            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" style="min-height: 120px;" required><?php echo htmlspecialchars($event['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="category_id"><i class="fas fa-tag"></i> Category</label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= intval($cat['category_id']) ?>" <?php echo ($event['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($cat['categoryName']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="mode"><i class="fas fa-video"></i> Mode</label>
                <select id="mode" name="mode" class="form-control" required>
                    <?php 
                    $modes = ['Physical','Online','Hybrid']; 
                    foreach ($modes as $m): 
                        $sel = ($event['mode'] == $m) ? 'selected' : ''; 
                        echo "<option value='$m' $sel>$m</option>"; 
                    endforeach; 
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="venue"><i class="fas fa-map-marker-alt"></i> Venue</label>
                <input type="text" id="venue" name="venue" class="form-control" value="<?php echo htmlspecialchars($event['venue']); ?>" required />
            </div>

            <div class="form-group">
                <label for="date"><i class="far fa-calendar-alt"></i> Date</label>
                <input type="date" id="date" name="date" class="form-control" value="<?php echo htmlspecialchars($event['event_date']); ?>" required />
            </div>

            <div class="form-group">
                <label for="participant_limit"><i class="fas fa-users"></i> Participant Limit</label>
                <input type="number" id="participant_limit" name="participant_limit" class="form-control" min="1" value="<?php echo htmlspecialchars($event['participant_limit'] ?? ''); ?>" />
            </div>

            <div class="form-group">
                <label for="visibility"><i class="fas fa-eye"></i> Visibility</label>
                <select id="visibility" name="visibility" class="form-control" required>
                    <option value="Public" <?php echo (($event['visibility'] ?? 'Public') === 'Public') ? 'selected' : ''; ?>>Public</option>
                    <option value="Private" <?php echo (($event['visibility'] ?? '') === 'Private') ? 'selected' : ''; ?>>Private (within university only)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="organizer"><i class="fas fa-user-tie"></i> Organizer Name</label>
                <input type="text" id="organizer" name="organizer" class="form-control" value="<?php echo htmlspecialchars($event['organizer'] ?? ''); ?>" />
            </div>

            <div class="form-group full-width">
                <label for="remarks">Remarks / Notes</label>
                <textarea id="remarks" name="remarks" class="form-control" placeholder="Any extra notes..."><?php echo htmlspecialchars($event['remarks'] ?? ''); ?></textarea>
            </div>

            <div class="form-group full-width">
                <label for="poster">Event Poster</label>
                
                <?php if (!empty($event['poster_path'])): ?>
                    <div style="margin-bottom: 10px;">
                        <span style="font-size: 0.85rem; color: #64748b; display:block; margin-bottom:5px;">Current Poster:</span>
                        <img src="<?= BASE_URL . "/uploads/" . htmlspecialchars($event['poster_path']); ?>" alt="Current Poster" height="100" class="current-poster">
                    </div>
                <?php endif; ?>

                <div class="file-upload-box" id="drop-area">
                    <input type="file" id="poster" name="poster" accept="image/*" onchange="previewFile()">
                    <div class="upload-content">
                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                        <p class="upload-text" id="file-label">
                            <?= !empty($event['poster_path']) ? "Click to change poster" : "Click or Drag & Drop to upload image" ?>
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn-secondary">Cancel</a>
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-save"></i> Update Event
            </button>
        </div>

      </form>
    </div>
  </div>
</main>

<script>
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
