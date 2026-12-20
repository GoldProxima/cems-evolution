<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';

$event_id = intval($_GET['id'] ?? 0);

// 1. Fetch Event Details
$sql = "SELECT * FROM events WHERE event_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) die("Event not found.");

// 2. Check Registration Status (if logged in)
$registration_status = null;
if (is_logged_in()) {
    $user_id = $_SESSION['user_id'];
    $reg_sql = "SELECT status FROM event_registrations WHERE event_id = ? AND user_id = ?";
    $r_stmt = $conn->prepare($reg_sql);
    $r_stmt->bind_param("ii", $event_id, $user_id);
    $r_stmt->execute();
    $r_res = $r_stmt->get_result();
    if ($r_row = $r_res->fetch_assoc()) {
        $registration_status = $r_row['status']; // Pending, Approved, Rejected
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($event['event_name']) ?> - Details</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* [IMPROVED LAYOUT] Grid System */
        .details-container { 
            display: grid; 
            grid-template-columns: 350px 1fr; /* Fixed width sidebar, flexible content */
            gap: 30px; 
            margin-top: 20px; 
            align-items: start;
        }

        /* Responsive: Stack on mobile */
        @media (max-width: 850px) {
            .details-container { grid-template-columns: 1fr; }
            .event-poster { max-height: 400px; object-fit: cover; }
        }
        
        /* Left Sidebar Styles */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .event-poster { 
            width: 100%; 
            border-radius: 12px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); 
            display: block;
        }

        /* Action Card (Register/Feedback) */
        .action-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        /* Right Content Styles */
        .info-card { 
            background: #fff; 
            padding: 40px; 
            border-radius: 16px; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
            border: 1px solid #e2e8f0;
        }
        
        .event-title {
            margin-top: 0;
            color: #1A1C2C;
            font-size: 2.2rem;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .description {
            color: #475569;
            line-height: 1.8;
            font-size: 1.05rem;
            margin-bottom: 40px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
        }

        .info-item label { 
            font-weight: 700; 
            display: block; 
            color: #64748b; 
            margin-bottom: 5px; 
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .info-item span { 
            color: #1e293b; 
            font-weight: 600;
            font-size: 1.1rem;
        }

        /* Feedback Form Styles */
        .feedback-header { margin-top: 0; margin-bottom: 15px; font-size: 1.2rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; }
        .star-rating { direction: rtl; display: inline-flex; font-size: 1.5rem; width: 100%; justify-content: center; margin-bottom: 10px; }
        .star-rating input { display: none; }
        .star-rating label { color: #ddd; cursor: pointer; transition: 0.2s; }
        .star-rating input:checked ~ label, .star-rating label:hover, .star-rating label:hover ~ label { color: #f39c12; }
        
        .form-input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; margin-bottom: 15px; font-family: inherit; }
        .form-input:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
        
        .btn-join { width:100%; font-size:1.1rem; padding: 12px; background-color: #6366f1; color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.2s; }
        .btn-join:hover { background-color: #4f46e5; transform: translateY(-2px); }
        
        .status-box { padding: 15px; border-radius: 8px; text-align: center; font-weight: 600; margin-bottom: 15px; }
        .status-approved { background:#dcfce7; color:#166534; }
        .status-pending { background:#f1f5f9; color:#475569; }
        .status-rejected { background:#fee2e2; color:#991b1b; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../include/topNav.php'; ?>

    <main>
        <div class="container">
            <p><a href="../index.php" style="text-decoration:none; color:#64748b; font-weight: 600;">&larr; Back to Events</a></p>

            <div class="details-container">
                
                <div class="sidebar">
                    <?php 
                        $poster = !empty($event['poster_path']) ? BASE_URL . "/uploads/" . $event['poster_path'] : "../assets/img/default.jpg";
                    ?>
                    <img src="<?= $poster ?>" alt="Poster" class="event-poster">

                    <div class="action-card">
                        <?php if (!is_logged_in()): ?>
                            <div style="background:#fff7ed; padding:15px; border-radius:8px; color:#9a3412; text-align:center; border: 1px solid #ffedd5;">
                                Please <a href="../auth/login.php" style="font-weight:bold; color:#c2410c;">Login</a> to join this event.
                            </div>
                        
                        <?php elseif (!$registration_status): ?>
                            <form method="POST" action="register_action.php">
                                <input type="hidden" name="event_id" value="<?= $event_id ?>">
                                <button type="submit" class="btn-join">
                                    Join This Event
                                </button>
                            </form>

                        <?php elseif ($registration_status === 'Pending'): ?>
                            <div class="status-box status-pending">
                                <i class="fas fa-clock"></i> Registration Pending
                            </div>
                            <button disabled class="btn-join" style="background:#cbd5e1; cursor:not-allowed;">Join Event</button>

                        <?php elseif ($registration_status === 'Rejected'): ?>
                            <div class="status-box status-rejected">
                                <i class="fas fa-times-circle"></i> Registration Rejected
                            </div>

                        <?php elseif ($registration_status === 'Approved'): ?>
                            <div class="status-box status-approved">
                                <i class="fas fa-check-circle"></i> You are registered!
                            </div>

                            <h3 class="feedback-header">Leave Feedback</h3>
                            
                            <form action="feedback_action.php" method="POST">
                                <input type="hidden" name="event_id" value="<?= $event_id ?>">
                                
                                <label style="display:block; font-weight:bold; font-size:0.9rem; text-align:center; color:#64748b;">Rate Experience</label>
                                <div class="star-rating">
                                    <input type="radio" id="s5" name="rating" value="5" required><label for="s5"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="s4" name="rating" value="4"><label for="s4"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="s3" name="rating" value="3"><label for="s3"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="s2" name="rating" value="2"><label for="s2"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="s1" name="rating" value="1"><label for="s1"><i class="fas fa-star"></i></label>
                                </div>

                                <div style="margin-bottom:10px;">
                                    <label style="font-weight:bold; font-size:0.9rem; display:block; margin-bottom:5px;">Content Quality</label>
                                    <input type="text" name="q_content" required class="form-input" placeholder="e.g. Very informative...">
                                </div>

                                <div style="margin-bottom:10px;">
                                    <label style="font-weight:bold; font-size:0.9rem; display:block; margin-bottom:5px;">Venue Comfort</label>
                                    <input type="text" name="q_venue" class="form-input" placeholder="e.g. Good AC, nice seats...">
                                </div>

                                <div style="margin-bottom:10px;">
                                    <label style="font-weight:bold; font-size:0.9rem; display:block; margin-bottom:5px;">Suggestions</label>
                                    <textarea name="suggestions" class="form-input" rows="3" placeholder="Any improvements?"></textarea>
                                </div>

                                <button type="submit" class="btn-join" style="background:#1A1C2C; color:#FFD56B;">Submit Feedback</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="info-card">
                    <h1 class="event-title"><?= htmlspecialchars($event['event_name']) ?></h1>
                    
                    <div class="description">
                        <?= nl2br(htmlspecialchars($event['description'])) ?>
                    </div>
                    
                    <div class="meta-grid">
                        <div class="info-item">
                            <label><i class="fas fa-calendar"></i> Date</label>
                            <span><?= date('l, d F Y', strtotime($event['event_date'])) ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label><i class="fas fa-map-marker-alt"></i> Venue</label>
                            <span><?= htmlspecialchars($event['venue']) ?></span>
                        </div>

                        <div class="info-item">
                            <label><i class="fas fa-users"></i> Organized By</label>
                            <span><?= htmlspecialchars($event['organizer'] ?? 'CEMS Committee') ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label><i class="fas fa-video"></i> Mode</label>
                            <span><?= htmlspecialchars($event['mode'] ?? 'Physical') ?></span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
    <?php include __DIR__ . '/../include/footer.php'; ?>
</body>
</html>