<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';
require_login();

$event_id = intval($_GET['id'] ?? 0);
$current_user = $_SESSION['user_id'];

// 1. Fetch Event Info to verify ownership
$evt_sql = "SELECT event_name, created_by FROM events WHERE event_id = ?";
$stmt = $conn->prepare($evt_sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) die("Event not found");

// Check permission (Creator or Admin)
if ($_SESSION['role'] !== 'Admin' && $event['created_by'] != $current_user) {
    die("Access Denied. You do not own this event.");
}

// 2. Fetch Participants
$sql = "SELECT r.*, u.name as user_name, u.email as user_email 
        FROM event_registrations r 
        JOIN users u ON r.user_id = u.user_id 
        WHERE r.event_id = ? 
        ORDER BY r.created_at DESC";
$p_stmt = $conn->prepare($sql);
$p_stmt->bind_param("i", $event_id);
$p_stmt->execute();
$res = $p_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Participants</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .container { max-width: 1000px; margin: 40px auto; }
        
        /* Broadcast Box Style */
        .broadcast-box {
            background: #fff;
            border: 1px solid #3498db;
            border-left: 5px solid #3498db;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(52, 152, 219, 0.1);
        }
        .broadcast-box h3 { margin-top:0; color: #2980b9; }
        
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; font-weight: bold; }
        
        .badge { padding: 4px 8px; border-radius: 4px; color: white; font-size: 0.8rem; }
        .bg-green { background: #2ecc71; }
        .bg-orange { background: #f39c12; }
        .bg-red { background: #e74c3c; }
        
        .btn-action { padding: 5px 10px; border-radius: 4px; color: white; text-decoration: none; font-size: 0.85rem; margin-right: 5px;}
        .bg-grey { background: #95a5a6; }
        .attendance-form { display: inline; }
        .attendance-form button { border: none; cursor: pointer; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../include/topNav.php'; ?>

    <main class="container">
        <a href="<?= BASE_URL ?>/dashboard.php" class="btn" style="background:#7f8c8d; margin-bottom: 15px;">&larr; Back to Dashboard</a>
        
        <h1 style="margin-bottom: 20px;">Participants: <?= htmlspecialchars($event['event_name']) ?></h1>

        <div class="broadcast-box">
            <h3><i class="fas fa-bullhorn"></i> Send Announcement</h3>
            <p style="font-size: 0.9rem; color: #666; margin-bottom: 10px;">
                Send a message to all <strong>Approved</strong> participants (e.g., updates, reminders).
            </p>
            <form action="broadcast_action.php" method="POST">
                <input type="hidden" name="event_id" value="<?= $event_id ?>">
                
                <div style="margin-bottom: 10px;">
                    <input type="text" name="subject" placeholder="Subject (e.g., Important Update)" required 
                           style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                </div>
                
                <div style="margin-bottom: 10px;">
                    <textarea name="message" placeholder="Type your message here..." required rows="3"
                              style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
                </div>
                
                <button type="submit" class="btn" style="background: #3498db; color: white; border: none;">
                    <i class="fas fa-paper-plane"></i> Send Broadcast
                </button>
            </form>
        </div>
        <p style="text-align: right;">
            <a href="participant_action.php?action=export&event_id=<?= $event_id ?>" class="btn-action" style="background:#2c3e50;"><i class="fas fa-file-csv"></i> Export CSV</a>
        </p>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Registered At</th>
                    <th>Attendance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && $res->num_rows > 0): ?>
                    <?php while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['user_name']) ?></td>
                            <td><?= htmlspecialchars($row['user_email']) ?></td>
                            <td>
                                <?php 
                                    $status = $row['status'];
                                    $color = ($status == 'Approved') ? 'bg-green' : (($status == 'Rejected') ? 'bg-red' : 'bg-orange');
                                ?>
                                <span class="badge <?= $color ?>"><?= $status ?></span>
                            </td>
                            <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                            <td>
                                <?php
                                    $attendance = $row['attendance_status'];
                                    $att_color = ($attendance == 'Attended') ? 'bg-green' : (($attendance == 'Absent') ? 'bg-red' : 'bg-grey');
                                ?>
                                <span class="badge <?= $att_color ?>"><?= htmlspecialchars($attendance) ?></span>
                                <?php if ($row['checked_in_at']): ?>
                                    <br><small><?= date('d M Y, h:i A', strtotime($row['checked_in_at'])) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($status == 'Pending'): ?>
                                    <a href="participant_action.php?id=<?= $row['registration_id'] ?>&action=approve" class="btn-action bg-green" title="Approve"><i class="fas fa-check"></i></a>
                                    <a href="participant_action.php?id=<?= $row['registration_id'] ?>&action=reject" class="btn-action bg-red" title="Reject"><i class="fas fa-times"></i></a>
                                <?php elseif ($status == 'Approved'): ?>
                                    <form action="participant_action.php" method="POST" class="attendance-form">
                                        <input type="hidden" name="registration_id" value="<?= $row['registration_id'] ?>">
                                        <button type="submit" name="action" value="attended" class="btn-action bg-green">Attended</button>
                                        <button type="submit" name="action" value="absent" class="btn-action bg-red">Absent</button>
                                    </form>
                                <?php else: ?>
                                    <span class="muted" style="font-size:0.8rem;">No actions</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center; padding: 20px;">No participants found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

    </main>
    <?php include __DIR__ . '/../include/footer.php'; ?>
</body>
</html>
