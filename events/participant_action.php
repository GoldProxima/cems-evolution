<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../include/functions.php';
require_login();

// helper to check ownership or admin
function user_can_manage_event($conn, $event_id) {
    if (is_admin()) return true;
    $s = $conn->prepare("SELECT created_by FROM events WHERE event_id = ? LIMIT 1");
    if ($s === false) return false;
    $s->bind_param('i', $event_id);
    $s->execute();
    $r = $s->get_result();
    if ($r && $row = $r->fetch_assoc()) {
        return intval($row['created_by']) === intval($_SESSION['user_id']);
    }
    return false;
}

// Handle export
if (isset($_GET['action']) && $_GET['action'] === 'export' && isset($_GET['event_id'])) {
    $event_id = intval($_GET['event_id']);
    if (!user_can_manage_event($conn, $event_id)) {
        http_response_code(403); echo 'Access denied.'; exit;
    }

    $fn = "registrations_event_{$event_id}.csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $fn . '"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['registration_id','event_id','name','email','phone','status','created_at','attendance_status','checked_in_at']);
    $q = $conn->prepare("SELECT registration_id,event_id,name,email,phone,status,created_at,attendance_status,checked_in_at FROM event_registrations WHERE event_id = ? ORDER BY created_at DESC");
    if ($q === false) {
        http_response_code(500);
        echo 'Database error.';
        exit;
    }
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
    $posted_action = $_POST['action'];

    // fetch registration to find event_id
    $r = $conn->prepare("SELECT event_id, user_id, email FROM event_registrations WHERE registration_id = ? LIMIT 1");
    if ($r === false) {
        header('Location: ' . BASE_URL . '/dashboard.php'); exit;
    }
    $r->bind_param('i', $reg_id);
    $r->execute();
    $res = $r->get_result();
    if (!$res || $res->num_rows === 0) {
        header('Location: ' . BASE_URL . '/dashboard.php'); exit;
    }
    $row = $res->fetch_assoc();
    $event_id = intval($row['event_id']);
    $user_id = intval($row['user_id']);
    $email = $row['email'];
    $r->close();

    if (!user_can_manage_event($conn, $event_id)) {
        http_response_code(403); echo 'Access denied.'; exit;
    }

    if ($posted_action === 'delete') {
        $d = $conn->prepare("DELETE FROM event_registrations WHERE registration_id = ?");
        if ($d === false) {
            http_response_code(500); echo 'Database error.'; exit;
        }
        $d->bind_param('i', $reg_id);
        $d->execute();
        $d->close();

        $return_event = intval($_POST['event_id'] ?? 0);
        header('Location: ' . BASE_URL . '/events/participants.php?id=' . $return_event);
        exit;
    }

    // attendance (CR-001)
    if ($posted_action === 'attended' || $posted_action === 'absent') {
        markAttendance($conn, $reg_id, ucfirst($posted_action));
        header('Location: ' . BASE_URL . '/events/participants.php?id=' . $event_id);
        exit;
    }

    // approve/reject
    $status = $posted_action === 'approve' ? 'Approved' : 'Rejected';

    $stmt = $conn->prepare("UPDATE event_registrations SET status = ? WHERE registration_id = ?");
    if ($stmt === false) {
        http_response_code(500); echo 'Database error.'; exit;
    }
    $stmt->bind_param('si', $status, $reg_id);
    $stmt->execute();

    $message = "Your registration (ID: {$reg_id}) for event ID {$event_id} has been marked as {$status}.";
    $st = $conn->prepare("INSERT INTO notifications (user_id, email, message, is_read) VALUES (?, ?, ?, 0)");
    if ($st !== false) {
        $st->bind_param('iss', $user_id, $email, $message);
        $st->execute();
        $st->close();
    }

    $return_event = intval($_POST['event_id'] ?? 0);
    header('Location: ' . BASE_URL . '/events/participants.php?id=' . $return_event);
    exit;
}

header('Location: ' . BASE_URL . '/dashboard.php');
exit;
