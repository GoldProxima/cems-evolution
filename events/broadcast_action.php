<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../include/functions.php';

// 1. Security Checks
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = intval($_POST['event_id']);
    $subject  = trim($_POST['subject']); 
    $message  = trim($_POST['message']); 
    $current_user = $_SESSION['user_id'];

    // 2. Verify Ownership (Is this user the Event Creator?)
    $check = $conn->prepare("SELECT created_by, event_name FROM events WHERE event_id = ?");
    $check->bind_param("i", $event_id);
    $check->execute();
    $evt = $check->get_result()->fetch_assoc();

    if (!$evt) die("Event not found.");
    
    // Allow if Admin OR Creator
    if ($_SESSION['role'] !== 'Admin' && $evt['created_by'] != $current_user) {
        die("Access Denied.");
    }

    // 3. Fetch All APPROVED Participants AND their Details (Name, Email)
    // [FIX] Added JOIN users to get name and email
    $sql = "SELECT r.user_id, u.email, u.name 
            FROM event_registrations r 
            JOIN users u ON r.user_id = u.user_id 
            WHERE r.event_id = ? AND r.status = 'Approved'";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $count = 0;
    
    // 4. Loop and Send
    $full_message = "<strong>" . htmlspecialchars($subject) . "</strong><br>" . 
                    "<span style='font-size:0.9rem; color:#666;'>Event: " . htmlspecialchars($evt['event_name']) . "</span><br><br>" . 
                    nl2br(htmlspecialchars($message));

    while ($row = $result->fetch_assoc()) {
        $pid   = $row['user_id'];
        $email = $row['email'];
        $name  = $row['name'];
        
        sendNotification($conn, $pid, $full_message, $email, $name); 
        $count++;
    }

    while ($row = $result->fetch_assoc()) {
        $pid   = $row['user_id'];
        $email = $row['email'];
        $name  = $row['name'];
        
        // [FIX] Now passing all 5 arguments: $conn, $id, $message, $email, $name
        sendNotification($conn, $pid, $full_message, $email, $name); 
        $count++;
    }

    // 5. Success
    echo "<script>
            alert('Broadcast sent successfully to $count participants.');
            window.location.href = 'participants.php?id=$event_id';
          </script>";
}
?>