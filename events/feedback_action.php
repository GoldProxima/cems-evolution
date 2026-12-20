<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/session.php';

// 1. Ensure User is Logged In
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 2. Sanitize Inputs
    $event_id = intval($_POST['event_id'] ?? 0);
    $user_id  = $_SESSION['user_id'];
    $rating   = intval($_POST['rating'] ?? 0);
    $q_content = trim($_POST['q_content'] ?? '');
    $q_venue   = trim($_POST['q_venue'] ?? '');
    $suggestions = trim($_POST['suggestions'] ?? '');

    // Basic Validation
    if ($event_id <= 0 || $rating <= 0) {
        echo "<script>alert('Invalid data provided.'); window.history.back();</script>";
        exit;
    }

    // 3. Check for Duplicate Feedback
    // (Prevents a user from spamming reviews on the same event)
    $stmt_check = $conn->prepare("SELECT feedback_id FROM event_feedback WHERE event_id = ? AND user_id = ?");
    $stmt_check->bind_param("ii", $event_id, $user_id);
    $stmt_check->execute();
    
    if ($stmt_check->get_result()->num_rows > 0) {
        echo "<script>
                alert('You have already submitted feedback for this event.'); 
                window.location.href = 'event_details.php?id=$event_id';
              </script>";
        exit;
    }
    $stmt_check->close();

    // 4. Insert Feedback
    $sql = "INSERT INTO event_feedback (event_id, user_id, rating, q_content, q_venue, suggestions) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("iissss", $event_id, $user_id, $rating, $q_content, $q_venue, $suggestions);
        
        if ($stmt->execute()) {
            // Success: Redirect back to the Event Details page
            echo "<script>
                    alert('Thank you! Your feedback has been saved.'); 
                    window.location.href = 'event_details.php?id=$event_id';
                  </script>";
        } else {
            // Database Error
            echo "Error saving feedback: " . $conn->error;
        }
        $stmt->close();
    } else {
        echo "Prepare failed: " . $conn->error;
    }

} else {
    // If accessed directly without POST, go back to dashboard
    header('Location: ../dashboard.php');
    exit;
}
?>
