<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../include/functions.php';

// Ensure user is logged in
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = intval($_POST['event_id']);
    $user_id  = $_SESSION['user_id'];

    // 1. Fetch Event Details AND the Organizer ID (created_by)
    // [UPDATED] Added 'created_by' to the select list
    $evt_sql = "SELECT created_by, event_name, event_date, participant_limit, 
                (SELECT COUNT(*) FROM event_registrations WHERE event_id = events.event_id AND status='Approved') as current_count 
                FROM events WHERE event_id = ?";
    $stmt = $conn->prepare($evt_sql);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $event = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$event) die("Event not found.");

    // Check Participant Limit
    if (!empty($event['participant_limit']) && $event['current_count'] >= $event['participant_limit']) {
        echo "<script>alert('Sorry, this event is full.'); window.history.back();</script>";
        exit;
    }

    // 2. Fetch User (Participant) Details
    $u_sql = "SELECT name, email, phone FROM users WHERE user_id = ?";
    $u_stmt = $conn->prepare($u_sql);
    $u_stmt->bind_param("i", $user_id);
    $u_stmt->execute();
    $user = $u_stmt->get_result()->fetch_assoc();
    $u_stmt->close();

    // 3. Check if already registered
    $check_sql = "SELECT registration_id FROM event_registrations WHERE event_id = ? AND user_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $event_id, $user_id);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows > 0) {
        echo "<script>alert('You are already registered for this event.'); window.history.back();</script>";
        exit;
    }
    $check_stmt->close();

    // 4. Insert Registration
    $ins_sql = "INSERT INTO event_registrations (event_id, user_id, name, email, phone, status) VALUES (?, ?, ?, ?, ?, 'Approved')";
    $ins_stmt = $conn->prepare($ins_sql);
    $ins_stmt->bind_param("iisss", $event_id, $user_id, $user['name'], $user['email'], $user['phone']);

    if ($ins_stmt->execute()) {
        $event_date = date('d M Y', strtotime($event['event_date']));
        $event_name = htmlspecialchars($event['event_name']);
        $participant_name = htmlspecialchars($user['name']);

        // --- NOTIFICATION 1: To the Participant ---
        $user_msg  = "<strong>Registration Confirmed!</strong><br>" .
                     "You have successfully joined: <strong>$event_name</strong>.<br>" .
                     "Date: " . $event_date;

        sendNotification($conn, $user_id, $user_msg, $user['email'], $user['name']);

        // --- [NEW] NOTIFICATION 2: To the Event Organizer ---
        $org_id = intval($event['created_by']);
        
        // Fetch Organizer's Email & Name
        $org_sql = "SELECT email, name FROM users WHERE user_id = ?";
        $ostmt = $conn->prepare($org_sql);
        $ostmt->bind_param("i", $org_id);
        $ostmt->execute();
        $org_data = $ostmt->get_result()->fetch_assoc();
        $ostmt->close();

        if ($org_data) {
            $org_msg = "<strong>New Participant!</strong><br>" .
                       "<strong>$participant_name</strong> has registered for your event: <strong>$event_name</strong>.";
            
            // Send to Organizer
            sendNotification($conn, $org_id, $org_msg, $org_data['email'], $org_data['name']);
        }
        // ------------------------------------------------

        echo "<script>alert('Registration successful! You are now on the list.'); window.location.href='" . BASE_URL . "/dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
    $ins_stmt->close();
} else {
    header("Location: ../index.php");
    exit;
}
?>