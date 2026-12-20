<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';

// 1. Ensure User is Logged In
require_login();

$event_id = intval($_GET['event_id'] ?? 0);
$current_user_id = $_SESSION['user_id'];

if ($event_id === 0) {
    echo "Invalid Event ID.";
    exit;
}

// 2. Security Check: Is this user the Creator?
$check_sql = "SELECT created_by, event_name FROM events WHERE event_id = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$res_chk = $stmt->get_result();
$evt_data = $res_chk->fetch_assoc();
$stmt->close();

if (!$evt_data) {
    die("Event not found.");
}

// If not Admin AND not the Creator, deny access
if ($_SESSION['role'] !== 'Admin' && $evt_data['created_by'] != $current_user_id) {
    die("Access Denied. You are not the creator of this event.");
}

// 3. Fetch Statistics
$stats_sql = "SELECT 
    (SELECT AVG(rating) FROM event_feedback WHERE event_id = $event_id) as avg_rating,
    (SELECT COUNT(*) FROM event_feedback WHERE event_id = $event_id) as total_feedback";
$stats = $conn->query($stats_sql)->fetch_assoc();

// 4. Fetch Feedback Data
$sql = "SELECT f.*, u.name as user_name 
        FROM event_feedback f 
        LEFT JOIN users u ON f.user_id = u.user_id 
        WHERE f.event_id = $event_id 
        ORDER BY f.created_at DESC";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback: <?= htmlspecialchars($evt_data['event_name']) ?></title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .container { max-width: 1000px; margin: 40px auto; }
        .stats-box {
            background: #fff; padding: 20px; border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px;
            border-left: 5px solid #1A1C2C;
        }
        .feedback-card {
            background: #fff; border: 1px solid #eee; border-radius: 8px;
            padding: 20px; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .rating-star { color: #f39c12; }
        .empty-star { color: #ddd; }
        .q-section { margin-top: 10px; font-size: 0.95rem; }
        .q-label { font-weight: bold; color: #555; display: inline-block; width: 120px; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../include/topNav.php'; ?>

    <main class="container">
        <a href="<?= BASE_URL ?>/dashboard.php" class="btn" style="background:#7f8c8d; margin-bottom:20px;">&larr; Back to Dashboard</a>

        <div class="stats-box">
            <h2 style="margin-top:0;">Feedback for: <?= htmlspecialchars($evt_data['event_name']) ?></h2>
            <div style="font-size: 1.2rem;">
                <strong>Average Rating:</strong> 
                <span style="color:#f39c12; font-weight:bold;">
                    <?= number_format((float)$stats['avg_rating'], 1) ?> / 5.0
                </span>
                <span style="color:#777; font-size:0.9rem;">(<?= $stats['total_feedback'] ?> responses)</span>
            </div>
        </div>

        <?php if ($res && $res->num_rows > 0): ?>
            <?php while ($row = $res->fetch_assoc()): ?>
                <div class="feedback-card">
                    <div style="display:flex; justify-content:space-between; border-bottom:1px solid #f0f0f0; padding-bottom:10px; margin-bottom:10px;">
                        <strong><?= htmlspecialchars($row['user_name'] ?? 'Anonymous') ?></strong>
                        <span>
                            <?php 
                            $stars = intval($row['rating']);
                            for ($i=1; $i<=5; $i++) echo ($i <= $stars) ? '<i class="fas fa-star rating-star"></i>' : '<i class="far fa-star empty-star"></i>';
                            ?>
                        </span>
                    </div>
                    
                    <div class="q-section"><span class="q-label">Content:</span> <?= htmlspecialchars($row['q_content']) ?></div>
                    <div class="q-section"><span class="q-label">Venue:</span> <?= htmlspecialchars($row['q_venue']) ?></div>
                    <div class="q-section"><span class="q-label">Suggestions:</span> <?= htmlspecialchars($row['suggestions']) ?></div>
                    
                    <div style="margin-top:10px; font-size:0.8rem; color:#999; text-align:right;">
                        Submitted on: <?= date('d M Y, h:i A', strtotime($row['created_at'])) ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:#666;">No feedback received yet.</p>
        <?php endif; ?>

    </main>
    <?php include __DIR__ . '/../include/footer.php'; ?>
</body>
</html>