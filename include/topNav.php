<?php include_once __DIR__ . '/../config.php'; ?>
<?php
// 1. Ensure Session is Started
if (session_status() === PHP_SESSION_NONE);

$is_logged = !empty($_SESSION['user_id']);
$user_id = $is_logged ? intval($_SESSION['user_id']) : 0;
$user_role = $_SESSION['role'] ?? 'User'; 
// [NEW] Get the user's name (default to 'User' if missing)
$user_name = $_SESSION['name'] ?? 'User';

// 2. Count Unread Messages
$unread_count = 0;
if ($is_logged && isset($conn)) {
    $sql_n = "SELECT COUNT(*) as cnt FROM notifications WHERE user_id = $user_id AND is_read = 0";
    $res_n = $conn->query($sql_n);
    if ($res_n) {
        $row_n = $res_n->fetch_assoc();
        $unread_count = intval($row_n['cnt']);
    }
}
?>
<nav class="navbar">
    <div class="nav-container">
      <a href="<?php echo BASE_URL; ?>/index.php" class="brand">UEMS</a>
      <div class="menu-icon" id="menu-icon">
        <i class="fas fa-bars"></i>
      </div>
      <ul class="nav-links" id="nav-links">
        <li><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
        
        <?php if ($is_logged): ?>
          
          <?php if ($user_role === 'Admin'): ?>
              <li><a href="<?php echo BASE_URL; ?>/admin/events/manage.php" style="color: #FFD56B;">Admin Panel</a></li>
          <?php else: ?>
              <li>
                  <a href="<?php echo BASE_URL; ?>/dashboard.php" style="font-weight: bold;">
                      Hi, <?php echo htmlspecialchars($user_name); ?>
                  </a>
              </li>
          <?php endif; ?>
          
          <li>
            <a href="<?php echo BASE_URL; ?>/auth/notifications.php" style="position: relative;">
                Notifications
                <?php if ($unread_count > 0): ?>
                    <span style="
                        background-color: red; 
                        color: white; 
                        border-radius: 50%; 
                        padding: 2px 6px; 
                        font-size: 10px; 
                        position: absolute;
                        top: 0;
                        right: -5px;
                        font-weight: bold;">
                        <?php echo $unread_count; ?>
                    </span>
                <?php endif; ?>
            </a>
          </li>
          
          <li><a href="<?php echo BASE_URL; ?>/auth/logout.php">Logout</a></li>
        <?php else: ?>
          <li><a href="<?php echo BASE_URL; ?>/auth/register.php">Register</a></li>
          <li><a href="<?php echo BASE_URL; ?>/auth/login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>