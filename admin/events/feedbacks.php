<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';
require_admin();

// Matches the 'event_id' sent from manage.php
$event_id = intval($_GET['event_id'] ?? 0);

if ($event_id === 0) {
    header("Location: manage.php");
    exit;
}

// Fetch Event and Avg Rating
$evt_sql = "SELECT event_name, (SELECT AVG(rating) FROM event_feedback WHERE event_id = ?) as avg 
            FROM events WHERE event_id = ?";
$stmt_evt = $conn->prepare($evt_sql);
$stmt_evt->bind_param("ii", $event_id, $event_id);
$stmt_evt->execute();
$evt = $stmt_evt->get_result()->fetch_assoc();

if (!$evt) die("Error: Event not found.");

// Fetch individual comments with student names
$sql = "SELECT f.*, u.name FROM event_feedback f 
        LEFT JOIN users u ON f.user_id = u.user_id 
        WHERE f.event_id = ? ORDER BY f.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UMS Admin | Feedback Analysis</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* --- LAYOUT OVERRIDES --- */
        body {
            background-color: #f1f5f9;
            margin: 0;
        }

        .main-wrapper {
            margin-left: 260px; /* Sidebar Width */
            padding: 30px 40px;
            transition: margin-left 0.3s ease;
        }

        @media (max-width: 768px) {
            .main-wrapper { margin-left: 0; padding: 20px; }
        }

        /* --- Page Header --- */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .page-title h2 { margin: 0; color: #1e293b; font-size: 1.8rem; }
        .page-title p { margin: 5px 0 0; color: #64748b; }

        .btn-back {
            background: white;
            border: 1px solid #e2e8f0;
            color: #64748b;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }
        .btn-back:hover { background: #f8fafc; color: #1e293b; border-color: #cbd5e1; }

        /* --- Stats Summary Card --- */
        .summary-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .rating-big {
            font-size: 3rem;
            font-weight: 800;
            color: #1e293b;
            line-height: 1;
        }
        .rating-stars { color: #f59e0b; font-size: 1.2rem; margin-bottom: 5px; }
        .rating-label { color: #64748b; font-weight: 500; }

        /* --- Table Styling --- */
        .table-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        .table-responsive { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        
        th {
            text-align: left;
            padding: 15px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            border-bottom: 2px solid #f1f5f9;
        }

        td {
            padding: 20px 15px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: top;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #f8fafc; }

        /* Feedback Details Styling */
        .feedback-section { margin-bottom: 8px; }
        .feedback-label { 
            font-size: 0.75rem; 
            font-weight: 700; 
            color: #94a3b8; 
            text-transform: uppercase; 
            display: inline-block;
            width: 80px;
        }
        .feedback-content { color: #334155; }
        
        .user-avatar {
            width: 35px; height: 35px; 
            background: #e0e7ff; color: #4338ca;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 0.9rem;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>
    
    <div class="main-wrapper">
        
        <header class="page-header">
            <div class="page-title">
                <h2>Feedback Analysis</h2>
                <p>Viewing feedback for: <strong><?= htmlspecialchars($evt['event_name']) ?></strong></p>
            </div>
            <a href="manage.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Events
            </a>
        </header>

        <div class="summary-card">
            <div class="rating-big">
                <?= $evt['avg'] ? number_format($evt['avg'], 1) : '0.0' ?>
            </div>
            <div>
                <div class="rating-stars">
                    <?php 
                    $stars = round($evt['avg'] ?? 0);
                    for($i=1; $i<=5; $i++) {
                        echo ($i <= $stars) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star" style="color:#cbd5e1"></i>';
                    }
                    ?>
                </div>
                <div class="rating-label">Average Participant Rating</div>
            </div>
        </div>

        <main class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 25%;">Student</th>
                            <th style="width: 15%;">Rating</th>
                            <th style="width: 60%;">Detailed Feedback</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($res && $res->num_rows > 0): ?>
                            <?php while($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div style="display:flex; align-items:center;">
                                            <div class="user-avatar">
                                                <?= strtoupper(substr($row['name'] ?? 'U', 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div style="font-weight:600;"><?= htmlspecialchars($row['name'] ?? 'User Deleted') ?></div>
                                                <div style="font-size:0.8rem; color:#64748b;">
                                                    <?= date('d M Y', strtotime($row['created_at'])) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div style="color:#f59e0b; font-weight:700;">
                                            <i class="fas fa-star"></i> <?= $row['rating'] ?> / 5
                                        </div>
                                    </td>

                                    <td>
                                        <?php if(!empty($row['q_content'])): ?>
                                        <div class="feedback-section">
                                            <span class="feedback-label">Content</span>
                                            <span class="feedback-content"><?= htmlspecialchars($row['q_content']) ?></span>
                                        </div>
                                        <?php endif; ?>

                                        <?php if(!empty($row['q_venue'])): ?>
                                        <div class="feedback-section">
                                            <span class="feedback-label">Venue</span>
                                            <span class="feedback-content"><?= htmlspecialchars($row['q_venue']) ?></span>
                                        </div>
                                        <?php endif; ?>

                                        <?php if(!empty($row['suggestions'])): ?>
                                        <div class="feedback-section">
                                            <span class="feedback-label">Suggest</span>
                                            <span class="feedback-content" style="font-style:italic;"><?= htmlspecialchars($row['suggestions']) ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align:center; padding:50px; color:#94a3b8;">
                                    <i class="far fa-comment-dots" style="font-size: 2rem; display:block; margin-bottom:10px;"></i>
                                    No feedback received for this event yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>