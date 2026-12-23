<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';
require_admin();

// fetch categories for the dropdown
$cats = [];
$cr = $conn->query("SELECT category_id, categoryName FROM event_category ORDER BY categoryName ASC");
if ($cr) {
    while ($c = $cr->fetch_assoc()) $cats[] = $c;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Event | UMS Admin</title>
  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
      /* --- LAYOUT OVERRIDES --- */
      body { background-color: #f1f5f9; margin: 0; }
      .main-wrapper { margin-left: 260px; padding: 30px 40px; transition: margin-left 0.3s ease; }
      @media (max-width: 768px) { .main-wrapper { margin-left: 0; padding: 20px; } }

      /* --- Header --- */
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
          max-width: 800px; margin: 0 auto;
      }

      .form-group { margin-bottom: 25px; }
      .form-label { display: block; font-weight: 600; color: #1e293b; margin-bottom: 8px; }
      
      .form-input, .form-select, .form-textarea {
          width: 100%; padding: 12px 15px; border-radius: 8px;
          border: 1px solid #cbd5e1; background: #f8fafc;
          font-family: inherit; font-size: 1rem; color: #334155;
          transition: 0.2s; box-sizing: border-box; /* Fix padding issue */
      }
      
      .form-input:focus, .form-select:focus, .form-textarea:focus {
          outline: none; border-color: #6366f1; background: white;
          box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
      }

      /* File Upload Area */
      .file-upload-box {
          border: 2px dashed #cbd5e1; border-radius: 12px;
          padding: 30px; text-align: center; background: #f8fafc;
          transition: 0.2s; cursor: pointer; position: relative;
      }
      .file-upload-box:hover { border-color: #6366f1; background: #eef2ff; }
      
      .upload-icon { font-size: 2rem; color: #6366f1; margin-bottom: 10px; }
      .upload-text { color: #64748b; font-weight: 500; }
      
      /* Hide default file input */
      input[type="file"] {
          position: absolute; top: 0; left: 0; width: 100%; height: 100%;
          opacity: 0; cursor: pointer;
      }

      /* Submit Button */
      .btn-submit {
          background: #6366f1; color: white;
          width: 100%; padding: 15px; border-radius: 10px; border: none;
          font-size: 1.1rem; font-weight: 700; cursor: pointer;
          display: flex; align-items: center; justify-content: center; gap: 10px;
          transition: 0.2s;
          box-shadow: 0 4px 6px rgba(99, 102, 241, 0.2);
      }
      .btn-submit:hover { background: #4f46e5; transform: translateY(-2px); }

      /* Grid for side-by-side inputs */
      .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
      @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>

  <div class="main-wrapper">
    
    <header class="page-header">
      <div class="page-title">
        <h2>Create New Event</h2>
        <p>Fill in the details to launch a new campus activity.</p>
      </div>
      <a href="manage.php" class="btn-back">
          <i class="fas fa-arrow-left"></i> Back to List
      </a>
    </header>

    <main class="form-card">
        
        <form action="create_action.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="created_by" value="<?= $_SESSION['user_id'] ?>">
          
          <div class="form-group">
            <label class="form-label">Event Name</label>
            <input type="text" name="event_name" class="form-input" placeholder="e.g. Annual Tech Symposium" required>
          </div>

          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-textarea" rows="4" placeholder="Describe what the event is about..." required></textarea>
          </div>

          <div class="form-grid">
              <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                  <option value="" disabled selected>Select Category</option>
                  <?php foreach ($cats as $c): ?>
                    <option value="<?= $c['category_id'] ?>"><?= htmlspecialchars($c['categoryName']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              
              <div class="form-group">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-input" required>
              </div>
          </div>

          <div class="form-group">
            <label class="form-label">Venue</label>
            <input type="text" name="venue" class="form-input" placeholder="e.g. Main Hall, Block A" required>
          </div>

          <div class="form-group">
            <label class="form-label">Event Poster</label>
            <div class="file-upload-box">
                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                <div class="upload-text">Click or Drag to Upload Poster</div>
                <small style="color:#94a3b8;">(JPG, PNG, GIF up to 5MB)</small>
                <input type="file" name="poster" id="poster" accept="image/*" onchange="previewFile()">
            </div>
            <div id="preview-text" style="margin-top:10px; font-weight:600; color:#6366f1;"></div>
          </div>

          <button type="submit" class="btn-submit">
            <i class="fas fa-rocket"></i> Publish Event
          </button>
        </form>
    </main>
  </div>

  <script>
      function previewFile() {
          const input = document.getElementById('poster');
          const txt = document.getElementById('preview-text');
          if (input.files && input.files[0]) {
              txt.textContent = "Selected: " + input.files[0].name;
          }
      }
  </script>
</body>
</html>