<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../include/functions.php'; // Required for notification

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_id = intval($_POST['registration_id'] ?? 0);
    $user_id = intval($_SESSION['user_id']);

    // 1. Fetch Event Details BEFORE deleting (so we can say "You left Event X")
    $sql = "SELECT r.event_id, e.event_name, e.event_date 
            FROM event_registrations r
            JOIN events e ON r.event_id = e.event_id
            WHERE r.registration_id = ? AND r.user_id = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $reg_id, $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($res->num_rows === 0) {
        die("Registration not found or access denied.");
    }
    
    $row = $res->fetch_assoc();
    $stmt->close();

    // 2. Delete Registration
    $del = $conn->prepare("DELETE FROM event_registrations WHERE registration_id = ?");
    $del->bind_param("i", $reg_id);
    
    if ($del->execute()) {
        
        // 3. Send Notification (Using the correct function)
        // We need the user's email and name for the function
        // Let's quickly fetch them from the session or DB if not in session
        $u_email = $_SESSION['email'] ?? ''; 
        $u_name  = $_SESSION['name'] ?? 'User';

        // If email isn't in session, fetch it (Safety check)
        if (empty($u_email)) {
            $u = $conn->query("SELECT email, name FROM users WHERE user_id = $user_id");
            $udata = $u->fetch_assoc();
            $u_email = $udata['email'];
            $u_name = $udata['name'];
        }

        $msg = "<strong>Unregistered</strong><br>" .
               "You have successfully cancelled your registration for: <strong>" . htmlspecialchars($row['event_name']) . "</strong>.";

        // Correct Function Call: ($conn, $user_id, $message, $email, $name)
        sendNotification($conn, $user_id, $msg, $u_email, $u_name);

        echo "<script>alert('Successfully unregistered.'); window.location.href='" . BASE_URL . "/dashboard.php';</script>";
    } else {
        echo "Error deleting: " . $conn->error;
    }
    $del->close();

} else {
    header("Location: " . BASE_URL . "/dashboard.php");
    exit;
}
?>