<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';
require_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid event id.');
}
$event_id = intval($_GET['id']);

// Fetch Event Data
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

// Permission Check (Owner or Admin)
$is_owner = intval($event['created_by']) === intval($_SESSION['user_id']);
$is_admin = isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin';

if (!$is_owner && !$is_admin) {
    echo "<script>alert('Access denied.'); window.location.href='manage.php';</script>";
    exit;
}

// Fetch categories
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
  <title>Edit Event | UMS Admin</title>
  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
      /* --- LAYOUT OVERRIDES --- */
      body { background-color: #f1f5f9; margin: 0; }
      .main-wrapper { margin-left: 260px; padding: 30px 40px; transition: margin-left 0.3s ease; }
      @media (max-width: 768px) { .main-wrapper { margin-left: 0; padding: 20px; } }

      /* --- Page Header --- */
      .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
      .page-title h2 { margin: 0; color: #1e293b; font-size: 1.8rem; }
      .page-title p { margin: 5px 0 0; color: #64748b; }

      .btn-back {
          background: white; border: 1px solid #e2e8f0; color: #64748b;
          padding: 10px 20px; border-radius: 8px; text-decoration: none;
          font-weight: 600; display: inline-flex; align-items: center; gap: 8px;
          transition: 0.2s;
      }
      .btn-back:hover { background: #f8fafc; color: #1e293b; border-color: #cbd5e1; }

      /* --- Form Card --- */
      .form-card {
          background: white; border-radius: 16px; padding: 40px;
          box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;
          max-width: 900px; margin: 0 auto;
      }

      .form-group { margin-bottom: 25px; }
      .form-label { display: block; font-weight: 600; color: #1e293b; margin-bottom: 8px; }
      
      .form-input, .form-select, .form-textarea {
          width: 100%; padding: 12px 15px; border-radius: 8px;
          border: 1px solid #cbd5e1; background: #f8fafc;
          font-family: inherit; font-size: 1rem; color: #334155;
          transition: 0.2s; box-sizing: border-box;
      }
      .form-input:focus, .form-select:focus, .form-textarea:focus {
          outline: none; border-color: #6366f1; background: white;
          box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
      }

      /* Grid for inputs */
      .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
      @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }

      /* File Upload Area */
      .file-upload-box {
          border: 2px dashed #cbd5e1; border-radius: 12px;
          padding: 20px; text-align: center; background: #f8fafc;
          transition: 0.2s; position: relative;
      }
      .current-poster { margin-bottom: 15px; border-radius: 8px; border: 1px solid #e2e8f0; }

      /* Submit Buttons */
      .btn-submit {
          background: #6366f1; color: white;
          padding: 15px 30px; border-radius: 10px; border: none;
          font-size: 1rem; font-weight: 700; cursor: pointer;
          display: flex; align-items: center; justify-content: center; gap: 10px;
          transition: 0.2s; flex: 2;
      }
      .btn-submit:hover { background: #4f46e5; }

      .btn-cancel {
          background: #f1f5f9; color: #64748b;
          padding: 15px 30px; border-radius: 10px; text-decoration: none;
          font-weight: 700; text-align: center; flex: 1; transition: 0.2s;
      }
      .btn-cancel:hover { background: #e2e8f0; color: #1e293b; }
  </style>
</head>
<body>
<?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>

<div class="main-wrapper">
    
    <header class="page-header">
        <div class="page-title">
            <h2>Edit Event Details</h2>
            <p>Modifying: <strong><?= htmlspecialchars($event['event_name']) ?></strong></p>
        </div>
        <a href="manage.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </header>

    <main class="form-card">
        <form action="edit_action.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="event_id" value="<?= $event_id ?>">

            <div class="form-group">
                <label class="form-label">Event Name</label>
                <input type="text" name="event_name" class="form-input" value="<?= htmlspecialchars($event['event_name']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-textarea" rows="4" required><?= htmlspecialchars($event['description']) ?></textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>" <?= ($event['category_id'] == $cat['category_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['categoryName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Event Date</label>
                    <input type="date" name="date" class="form-input" value="<?= htmlspecialchars($event['event_date']) ?>" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Venue</label>
                    <input type="text" name="venue" class="form-input" value="<?= htmlspecialchars($event['venue']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Mode</label>
                    <select name="mode" class="form-select" required>
                        <?php foreach (['Physical','Online','Hybrid'] as $m): ?>
                            <option value="<?= $m ?>" <?= ($event['mode'] == $m) ? 'selected' : '' ?>><?= $m ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Organizer</label>
                    <input type="text" name="organizer" class="form-input" value="<?= htmlspecialchars($event['organizer'] ?? '') ?>" placeholder="e.g. Student Council">
                </div>
                <div class="form-group">
                    <label class="form-label">Visibility</label>
                    <select name="visibility" class="form-select">
                        <option value="Public" <?= ($event['visibility'] == 'Public') ? 'selected' : '' ?>>Public</option>
                        <option value="Private" <?= ($event['visibility'] == 'Private') ? 'selected' : '' ?>>Private</option>
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Participant Limit (Leave 0 for unlimited)</label>
                    <input type="number" name="participant_limit" class="form-input" value="<?= htmlspecialchars($event['participant_limit'] ?? 0) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Remarks / Notes</label>
                    <input type="text" name="remarks" class="form-input" value="<?= htmlspecialchars($event['remarks'] ?? '') ?>" placeholder="Internal notes...">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Update Poster</label>
                <div class="file-upload-box">
                    <?php if (!empty($event['poster_path'])): ?>
                        <div style="text-align:center; margin-bottom:10px;">
                            <img src="<?= BASE_PATH_UPLOADS . htmlspecialchars($event['poster_path']); ?>" class="current-poster" height="150">
                            <div style="font-size:0.85rem; color:#64748b;">Current Poster</div>
                        </div>
                    <?php endif; ?>
                    
                    <input type="file" name="poster" accept="image/*" style="margin-top:10px;">
                    <div style="font-size:0.8rem; color:#94a3b8; margin-top:5px;">Upload new to replace current image</div>
                </div>
            </div>

            <div style="display:flex; gap:15px; margin-top:30px;">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="manage.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </main>
</div>
</body>
</html>