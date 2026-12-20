<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';

// Ensure user is logged in
if (!is_logged_in()) {
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

$event_id = intval($_GET['id'] ?? 0); // Changed 'event_id' to 'id' to match your links

// Fetch Event Details
$sql = "SELECT event_name, event_date, poster_path FROM events WHERE event_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) die("Event not found.");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback: <?= htmlspecialchars($event['event_name']) ?></title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .feedback-container { max-width: 600px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .event-summary { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
        .event-summary img { width: 80px; height: 80px; border-radius: 8px; object-fit: cover; }
        
        /* Star Rating */
        .star-rating { direction: rtl; display: inline-flex; font-size: 2rem; }
        .star-rating input { display: none; }
        .star-rating label { color: #ddd; cursor: pointer; transition: 0.2s; }
        .star-rating input:checked ~ label, .star-rating label:hover, .star-rating label:hover ~ label { color: #f39c12; }
        
        .q-group { margin-bottom: 20px; }
        .q-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #1A1C2C; }
        .q-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; height: 80px; }
        .btn-submit { width: 100%; padding: 12px; background: #1A1C2C; color: #FFD56B; border: none; font-weight: bold; cursor: pointer; border-radius: 6px; }
        .btn-submit:hover { background: #333; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../include/topNav.php'; ?>

    <main>
        <div class="feedback-container">
            <div class="event-summary">
                <?php 
                    $poster = !empty($event['poster_path']) ? BASE_URL . "/uploads/" . $event['poster_path'] : "https://placehold.co/100"; 
                ?>
                <img src="<?= $poster ?>" alt="Event">
                <div>
                    <h2><?= htmlspecialchars($event['event_name']) ?></h2>
                    <p class="muted"><?= date('d M Y', strtotime($event['event_date'])) ?></p>
                </div>
            </div>

            <form action="feedback_action.php" method="POST">
                <input type="hidden" name="event_id" value="<?= $event_id ?>">

                <div class="q-group" style="text-align:center;">
                    <label>Overall Rating</label>
                    <div class="star-rating">
                        <input type="radio" id="star5" name="rating" value="5" required /><label for="star5"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star4" name="rating" value="4" /><label for="star4"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star3" name="rating" value="3" /><label for="star3"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star2" name="rating" value="2" /><label for="star2"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star1" name="rating" value="1" /><label for="star1"><i class="fas fa-star"></i></label>
                    </div>
                </div>

                <div class="q-group">
                    <label>1. Content Quality</label>
                    <textarea name="q_content" placeholder="Was the content interesting?" required></textarea>
                </div>

                <div class="q-group">
                    <label>2. Venue/Environment</label>
                    <textarea name="q_venue" placeholder="Was the venue comfortable?"></textarea>
                </div>

                <div class="q-group">
                    <label>3. Suggestions</label>
                    <textarea name="suggestions" placeholder="Any suggestions for improvement?"></textarea>
                </div>

                <button type="submit" class="btn-submit">Submit Feedback</button>
            </form>
        </div>
    </main>
</body>
</html>