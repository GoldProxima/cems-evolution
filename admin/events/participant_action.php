<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth/session.php';
// --- [UPDATED] Include functions ---
require_once __DIR__ . '/../../include/functions.php';
require_admin();

// Handle export
if (isset($_GET['action']) && $_GET['action'] === 'export' && isset($_GET['event_id'])) {
    // ... (Export code remains exactly the same, omitted for brevity) ...
    $event_id = intval($_GET['event_id']);
    $fn = "registrations_event_{$event_id}.csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $fn . '"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['registration_id','event_id','name','email','phone','status','created_at','attendance_status','checked_in_at']);
    $q = $conn->prepare("SELECT registration_id,event_id,name,email,phone,status,created_at,attendance_status,checked_in_at FROM event_registrations WHERE event_id = ? ORDER BY created_at DESC");
    $q->bind_param('i', $event_id);
    $q->execute();
    $res = $q->get_result();
    while ($row = $res->fetch_assoc()) {
        fputcsv($out, [$row['registration_id'],$row['event_id'],$row['name'],$row['email'],$row['phone'],$row['status'],$row['created_at'],$row['attendance_status'],$row['checked_in_at']]);
    }
    $q->close();
    fclose($out);
    exit;
}

// Handle approve/reject/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registration_id'], $_POST['action'])) {
    $reg_id = intval($_POST['registration_id']);
    $actionOp = $_POST['action'];

    if ($actionOp === 'delete') {
        $d = $conn->prepare("DELETE FROM event_registrations WHERE registration_id = ?");
        $d->bind_param('i', $reg_id);
        $d->execute();
        $d->close();
        $return_event = intval($_POST['event_id'] ?? 0);
        header('Location: participants.php?id=' . $return_event);
        exit;
    }

    // attendance (CR-001)
    if ($actionOp === 'attended' || $actionOp === 'absent') {
        markAttendance($conn, $reg_id, ucfirst($actionOp));
        header('Location: participants.php?id=' . intval($_POST['event_id'] ?? 0));
        exit;
    }

    // keep approve/reject for manual override if needed
    $action = $actionOp === 'approve' ? 'Approved' : 'Rejected';

    $stmt = $conn->prepare("UPDATE event_registrations SET status = ? WHERE registration_id = ?");
    $stmt->bind_param('si', $action, $reg_id);
    $stmt->execute();

    // --- [UPDATED] SEND NOTIFICATION ---
    // Fetch registration details + EVENT NAME
    $sql = "SELECT r.email, r.user_id, r.event_id, e.event_name 
            FROM event_registrations r
            JOIN events e ON r.event_id = e.event_id 
            WHERE r.registration_id = {$reg_id} LIMIT 1";
            
    $r = $conn->query($sql);
    
    if ($r && $r->num_rows > 0) {
        $row = $r->fetch_assoc();
        $email = $row['email'];
        $user_id = intval($row['user_id']);
        $event_name = $row['event_name'];

        // Professional Message
        $subject = "Registration Status Update: $event_name";
        $message = "Your registration for event <strong>$event_name</strong> has been marked as <strong>$action</strong> by the Admin.";
        
        sendNotification($conn, $user_id, $email, $subject, $message);
    }

    // redirect back to participants list
    $return_event = intval($_POST['event_id'] ?? 0);
    header('Location: participants.php?id=' . $return_event);
    exit;
}

header('Location: ../manage.php');
exit;
?>
