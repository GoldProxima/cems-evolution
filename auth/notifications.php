<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/session.php'; // Ensure user is logged in

// 1. Get current User ID
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

// 2. LOGIC HANDLERS
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $nid = intval($_GET['mark_read']);
    $conn->query("UPDATE notifications SET is_read = 1 WHERE id = {$nid} AND user_id = {$user_id}");
    header('Location: notifications.php');
    exit;
}

if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $did = intval($_GET['delete_id']);
    $conn->query("DELETE FROM notifications WHERE id = {$did} AND user_id = {$user_id}");
    header('Location: notifications.php');
    exit;
}

if (isset($_GET['delete_all']) && $_GET['delete_all'] === 'true') {
    $conn->query("DELETE FROM notifications WHERE user_id = {$user_id}");
    header('Location: notifications.php');
    exit;
}

// 3. FETCH NOTIFICATIONS
$sql = "SELECT * FROM notifications WHERE user_id = $user_id ORDER BY created_at DESC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifications | CEMS</title>
  <link rel="stylesheet" href="<?php echo BASE_PATH_CSS; ?>style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
      :root {
          --bg-light: #f8fafc;
          --card-bg: #ffffff;
          --primary: #6366f1;
          --primary-soft: #eef2ff;
          --text-main: #1e293b;
          --text-muted: #64748b;
          --border: #e2e8f0;
          --danger: #ef4444;
          --danger-soft: #fef2f2;
      }

      body {
          background-color: var(--bg-light);
          color: var(--text-main);
          font-family: 'Inter', system-ui, -apple-system, sans-serif;
          margin: 0;
      }

      .notif-container {
          max-width: 800px;
          margin: 100px auto 50px;
          padding: 0 20px;
      }

      .page-header {
          display: flex;
          justify-content: space-between;
          align-items: center;
          margin-bottom: 30px;
      }

      .page-header h1 {
          font-size: 1.8rem;
          font-weight: 800;
          letter-spacing: -0.025em;
          margin: 0;
      }

      /* --- CLEAR ALL BUTTON --- */
      .btn-clear {
          background: var(--danger-soft);
          color: var(--danger);
          padding: 8px 16px;
          border-radius: 10px;
          text-decoration: none;
          font-size: 0.85rem;
          font-weight: 700;
          transition: 0.2s;
          border: 1px solid transparent;
      }

      .btn-clear:hover {
          background: var(--danger);
          color: white;
      }

      /* --- NOTIFICATION ITEMS --- */
      .notif-list {
          list-style: none;
          padding: 0;
          margin: 0;
      }

      .notif-item {
          background: var(--card-bg);
          border: 1px solid var(--border);
          border-radius: 16px;
          padding: 20px;
          margin-bottom: 12px;
          display: flex;
          gap: 15px;
          transition: all 0.3s ease;
          position: relative;
          box-shadow: 0 1px 3px rgba(0,0,0,0.05);
      }

      .notif-item:hover {
          transform: translateY(-2px);
          box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
          border-color: var(--primary);
      }

      /* Indicator for unread */
      .notif-item.unread {
          border-left: 4px solid var(--primary);
          background: var(--primary-soft);
      }

      .icon-box {
          width: 45px;
          height: 45px;
          background: white;
          border-radius: 12px;
          display: flex;
          align-items: center;
          justify-content: center;
          color: var(--primary);
          font-size: 1.2rem;
          box-shadow: 0 2px 5px rgba(0,0,0,0.05);
          flex-shrink: 0;
      }

      .content-box {
          flex-grow: 1;
      }

      .notif-message {
          font-size: 1rem;
          line-height: 1.5;
          font-weight: 500;
          margin-bottom: 8px;
          color: var(--text-main);
      }

      .notif-meta {
          font-size: 0.85rem;
          color: var(--text-muted);
          display: flex;
          justify-content: space-between;
          align-items: center;
      }

      /* --- ACTION LINKS --- */
      .notif-actions {
          display: flex;
          gap: 15px;
      }

      .notif-actions a {
          text-decoration: none;
          font-weight: 700;
          font-size: 0.8rem;
          transition: 0.2s;
      }

      .mark-read-link { color: var(--primary); }
      .delete-link { color: var(--text-muted); }
      .delete-link:hover { color: var(--danger); }

      .new-badge {
          background: var(--primary);
          color: white;
          padding: 2px 8px;
          border-radius: 6px;
          font-size: 0.65rem;
          font-weight: 800;
          text-transform: uppercase;
          margin-right: 8px;
          vertical-align: middle;
      }

      .empty-state {
          text-align: center;
          padding: 80px 20px;
          background: white;
          border-radius: 20px;
          border: 2px dashed var(--border);
      }

      .empty-state i {
          font-size: 3rem;
          color: var(--border);
          margin-bottom: 15px;
      }
  </style>
</head>
<body>

<?php include_once __DIR__ . '/../include/topNav.php'; ?>

<main class="notif-container">
    <div class="page-header">
        <h1>Notifications</h1>
        <?php if ($res && $res->num_rows > 0): ?>
            <a href="?delete_all=true" class="btn-clear" onclick="return confirm('Clear all notifications?');">
                <i class="fas fa-trash-alt"></i> Clear All
            </a>
        <?php endif; ?>
    </div>

    <?php if ($res && $res->num_rows > 0): ?>
        <ul class="notif-list">
            <?php while ($n = $res->fetch_assoc()): ?>
                <li class="notif-item <?php echo !$n['is_read'] ? 'unread' : ''; ?>">
                    <div class="icon-box">
                        <i class="fas <?php echo !$n['is_read'] ? 'fa-bell' : 'fa-envelope-open'; ?>"></i>
                    </div>
                    
                    <div class="content-box">
                        <div class="notif-message">
                            <?php if (!$n['is_read']): ?>
                                <span class="new-badge">New</span>
                            <?php endif; ?>
                            <?php echo $n['message']; ?>
                        </div>
                        
                        <div class="notif-meta">
                            <span><i class="far fa-clock"></i> <?php echo date('d M, h:i A', strtotime($n['created_at'])); ?></span>
                            
                            <div class="notif-actions">
                                <?php if (!$n['is_read']): ?>
                                    <a href="?mark_read=<?php echo $n['id']; ?>" class="mark-read-link">
                                        <i class="fas fa-check"></i> Mark read
                                    </a>
                                <?php endif; ?>
                                <a href="?delete_id=<?php echo $n['id']; ?>" class="delete-link" onclick="return confirm('Delete?');">
                                    <i class="fas fa-times"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-bell-slash"></i>
            <h3>All caught up!</h3>
            <p>You have no notifications at the moment.</p>
        </div>
    <?php endif; ?>
</main>

    <?php include __DIR__ . '/../include/footer.php'; ?>
</body>
</html>