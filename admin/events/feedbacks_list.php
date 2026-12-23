<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';
require_admin(); 

// Fetch all events and their feedback statistics
$sql = "SELECT e.event_id, e.event_name, e.event_date, 
        COUNT(f.feedback_id) as total_reviews, 
        AVG(f.rating) as avg_rating 
        FROM events e 
        LEFT JOIN event_feedback f ON e.event_id = f.event_id 
        GROUP BY e.event_id 
        ORDER BY e.event_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UMS Admin | Feedback Overview</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* --- LAYOUT OVERRIDES --- */
        body { background-color: #f1f5f9; margin: 0; }
        .main-wrapper { margin-left: 260px; padding: 30px 40px; transition: margin-left 0.3s ease; }
        @media (max-width: 768px) { .main-wrapper { margin-left: 0; padding: 20px; } }

        /* --- Page Header --- */
        .page-header { margin-bottom: 30px; }
        .page-title h2 { margin: 0; color: #1e293b; font-size: 1.8rem; }
        .page-title p { margin: 5px 0 0; color: #64748b; }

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
            text-align: left; padding: 15px;
            color: #64748b; font-weight: 600; font-size: 0.85rem;
            text-transform: uppercase; border-bottom: 2px solid #f1f5f9;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b; vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #f8fafc; }

        /* Custom Elements */
        .review-pill {
            background: #f1f5f9; color: #475569;
            padding: 5px 12px; border-radius: 20px;
            font-size: 0.8rem; font-weight: 600;
        }

        .rating-box {
            display: inline-flex; align-items: center; gap: 6px;
            font-weight: 700; color: #1e293b;
        }
        .star-icon { color: #f59e0b; font-size: 0.9rem; }

        .btn-action {
            background: #eff6ff; color: #3b82f6;
            padding: 8px 16px; border-radius: 8px;
            text-decoration: none; font-weight: 600; font-size: 0.85rem;
            transition: 0.2s; display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-action:hover { background: #3b82f6; color: white; }
    </style>
</head>
<body>
    <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>
    
    <div class="main-wrapper">
        
        <header class="page-header">
            <div class="page-title">
                <h2>Feedback Overview</h2>
                <p>Monitor student satisfaction and event performance.</p>
            </div>
        </header>

        <main class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width:40%;">Event Name</th>
                            <th>Reviews</th>
                            <th>Avg Rating</th>
                            <th style="text-align:right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div style="font-weight:700; font-size:1rem; margin-bottom:4px;">
                                        <?= htmlspecialchars($row['event_name']) ?>
                                    </div>
                                    <div style="font-size:0.85rem; color:#64748b;">
                                        <i class="far fa-calendar" style="margin-right:4px;"></i>
                                        <?= date('d M Y', strtotime($row['event_date'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="review-pill"><?= $row['total_reviews'] ?> Reviews</span>
                                </td>
                                <td>
                                    <div class="rating-box">
                                        <i class="fas fa-star star-icon"></i> 
                                        <span><?= ($row['avg_rating'] !== null) ? number_format((float)$row['avg_rating'], 1) : '0.0' ?></span>
                                    </div>
                                </td>
                                <td style="text-align:right;">
                                    <a href="feedbacks.php?event_id=<?= $row['event_id'] ?>" class="btn-action">
                                        View Analysis <i class="fas fa-arrow-right"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align:center; padding:50px; color:#94a3b8;">
                                    No events found in database.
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