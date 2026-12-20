<?php 
require_once __DIR__ . '/config.php'; 
require_once __DIR__ . '/auth/session.php';

// [NEW] 1. Fetch User Category to handle "Private" visibility
// We need to know if the user is 'Student' or 'Staff'
$user_category = '';
if (isset($_SESSION['user_id'])) {
    $uid = intval($_SESSION['user_id']);
    $user_q = $conn->query("SELECT category FROM users WHERE user_id = $uid LIMIT 1");
    if ($user_q && $u_row = $user_q->fetch_assoc()) {
        $user_category = $u_row['category'];
    }
}
$user_role = $_SESSION['role'] ?? ''; // 'Admin' or 'User'

// Standard Event Fetching
$current_cat = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

$sql = "SELECT e.*, c.categoryName 
        FROM events e 
        LEFT JOIN event_category c ON e.category_id = c.category_id";

if ($current_cat != 0) { 
  $sql .= " WHERE e.category_id = $current_cat"; 
} 
$sql .= " ORDER BY e.event_date ASC"; 
 
$result = $conn->query($sql); 
?> 

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CEMS | Modern Event Management</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
      .event-grid {
          display: grid;
          grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
          gap: 30px;
          margin: 40px 0;
      }

      .event-card-link {
          text-decoration: none;
          background: #1e293b;
          border-radius: 28px;
          overflow: hidden;
          transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
          border: 1px solid rgba(255, 255, 255, 0.05);
          display: flex;
          flex-direction: column;
      }

      .event-card-link:hover {
          transform: translateY(-12px);
          border-color: #6366f1;
          box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
      }

      .card-img-wrap {
          height: 220px;
          position: relative;
          overflow: hidden;
      }
      
      .card-img-wrap img {
          width: 100%; height: 100%; object-fit: cover;
          transition: transform 0.6s ease;
      }

      .event-card-link:hover img { transform: scale(1.1); }

      .card-badge {
          position: absolute;
          top: 15px; right: 15px;
          padding: 6px 16px;
          border-radius: 12px; 
          font-size: 0.7rem; font-weight: 800;
          text-transform: uppercase;
          backdrop-filter: blur(8px);
          box-shadow: 0 4px 10px rgba(0,0,0,0.3);
          color: #fff;
      }

      .cat-workshop { background: rgba(99, 102, 241, 0.8); } 
      .cat-seminar { background: rgba(168, 85, 247, 0.8); }  
      .cat-competition { background: rgba(244, 63, 94, 0.8); } 
      .cat-sport { background: rgba(20, 184, 166, 0.8); }
      .cat-festival { background: rgba(20, 184, 166, 0.8); }
      .cat-default { background: rgba(255, 255, 255, 0.1); }

      .card-content { padding: 25px; }
      .card-content h3 { color: #fff; font-size: 1.4rem; margin-bottom: 10px; }
      .card-content .date { color: #94a3b8; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; }

      .filter-container {
          display: flex; gap: 12px; justify-content: center; margin: 40px 0;
      }

      .filter-chip {
          padding: 10px 22px;
          border-radius: 50px;
          background: #1e293b;
          color: #94a3b8;
          text-decoration: none;
          font-weight: 600;
          border: 1px solid #334155;
          transition: 0.3s;
      }

      .filter-chip.active {
          background: #6366f1;
          color: #fff;
          border-color: #6366f1;
          box-shadow: 0 0 20px rgba(99, 102, 241, 0.3);
      }
  </style>
</head>
<body>
  
  <header class="hero">
    <div class="hero-content">
      <img src="assets/img/logo.png" alt="Logo" class="logo">
      <h1>UMS Event Management System</h1>
      <p>Discovery, Participation, and Management in one place.</p>
    </div>
  </header>

  <?php include "include/topNav.php"; ?>  

  <main class="container" style="max-width: 1200px; margin: auto; padding: 0 20px;">
    
    <div class="filter-container">
        <?php 
        $cats = [0 => 'All', 1 => 'Workshop', 2 => 'Seminar', 3 => 'Competition', 4=> 'Festival', 5 => 'Sport'];
        foreach($cats as $id => $label): ?>
            <a class="filter-chip <?= ($current_cat == $id) ? 'active' : '' ?>" href="index.php?cat=<?= $id ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>

    <div class="event-grid">
        <?php
        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            
            // [NEW] 2. Visibility Filter
            $visibility = $row['visibility'] ?? 'Public';
            
            if (strtolower($visibility) === 'private') {
                // Allow if Admin OR (Student/Staff)
                // If the user is NOT Admin AND NOT Student AND NOT Staff, hide this event.
                if ($user_role !== 'Admin' && $user_category !== 'Student' && $user_category !== 'Staff') {
                    continue; // Skip this iteration
                }
            }

            $cat_name = $row['categoryName'] ?? 'Event';
            $badge_class = 'cat-' . strtolower(explode(' ', trim($cat_name))[0]);
            $img_src = !empty($row['poster_path']) ? "uploads/" . $row['poster_path'] : "assets/img/default.jpg";
            ?>
            
            <a href="events/event_details.php?id=<?= $row['event_id'] ?>" class="event-card-link">
                <div class="card-img-wrap">
                    <img src="<?= $img_src ?>" alt="<?= htmlspecialchars($row['event_name']) ?>">
                    <span class="card-badge <?= $badge_class ?>"><?= htmlspecialchars($cat_name) ?></span>
                </div>
                <div class="card-content">
                    <h3><?= htmlspecialchars($row['event_name']) ?></h3>
                    <div class="date"><i class="far fa-calendar-alt"></i> <?= date('d M Y', strtotime($row['event_date'])) ?></div>
                    <div style="margin-top:20px; color:#6366f1; font-weight:700;">Details &rarr;</div>
                </div>
            </a>
            <?php
          }
        } else {
          echo "<p style='grid-column: 1/-1; text-align:center; color:#94a3b8;'>No events found.</p>";
        }
        ?>
    </div>
  </main>

  <?php include 'include/footer.php'; ?>
</body>
</html>